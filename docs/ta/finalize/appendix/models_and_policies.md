Appendix: Representative Models and Policies (actual excerpts)

1) `app/Models/User.php` (excerpt)

```php
public function roles(): BelongsToMany
{
    return $this->belongsToMany(Role::class, 'user_role')->withTimestamps();
}

public function hasPermission(string $permission): bool
{
    if ($this->isAdmin()) {
        return true;
    }

    if (!$this->relationLoaded('roles')) {
        $this->loadMissing('roles.permissions');
    }

    if ($this->roles->contains(fn (Role $role) => $role->permissions->contains('name', $permission))) {
        return true;
    }

    // Fallback for legacy single-role authorization
    return match ($this->role) {
        'editor' => in_array($permission, [/* editor perms */], true),
        'writer' => in_array($permission, [/* writer perms */], true),
        'user' => $permission === Permissions::ARTICLE_VIEW_ANY,
        default => false,
    };
}
```

2) `app/Models/Article.php` (excerpt)

```php
public function scopePublished($query)
{
    return $query->where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now());
}
```

3) `app/Policies/ArticlePolicy.php` (excerpt)

```php
public function view(User $user, Article $article): bool
{
    if ($user->hasPermission(Permissions::ARTICLE_VIEW_ANY)) {
        return true;
    }

    return $user->hasPermission(Permissions::ARTICLE_VIEW_OWN) && $article->user_id === $user->id;
}

private function canTransition(User $user, Article $article, WorkflowStatus $to, array $allowedFrom, string $permission): bool
{
    if (!$user->hasPermission($permission)) {
        return false;
    }

    $currentStatus = $article->workflow_status ?? $article->status ?? WorkflowStatus::Draft->value;

    return in_array($currentStatus, array_map(static fn (WorkflowStatus $status) => $status->value, $allowedFrom), true)
        && $to->value !== $currentStatus;
}
```

Replace these excerpts with full functions where you want to show more detail.

4) `app/Services/ArticleWorkflowService.php` (excerpt)

```php
public function transition(Article $article, WorkflowStatus $to, User $actor, ?string $revisionNotes = null): Article
{
    $policyAbility = match ($to) {
        WorkflowStatus::Submitted => 'submit',
        WorkflowStatus::UnderReview => 'startReview',
        WorkflowStatus::RevisionRequested => 'requestRevisions',
        WorkflowStatus::ApprovedByEditor => 'approveByEditor',
        WorkflowStatus::Published => 'publish',
        WorkflowStatus::Archived => 'archive',
        default => 'update',
    };

    if (!$actor->can($policyAbility, $article)) {
        throw new AuthorizationException('Unauthorized workflow transition.');
    }

    $article->workflow_status = $to->value;
    // timestamps and other fields are updated depending on $to
    $article->save();

    $this->auditLogService->log(...);

    return $article;
}
```

