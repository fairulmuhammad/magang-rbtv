<?php

namespace App\Policies;

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Support\Permissions;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_VIEW_ANY)
            || $user->hasPermission(Permissions::ARTICLE_VIEW_OWN);
    }

    public function view(User $user, Article $article): bool
    {
        if ($user->hasPermission(Permissions::ARTICLE_VIEW_ANY)) {
            return true;
        }

        return $user->hasPermission(Permissions::ARTICLE_VIEW_OWN) && $article->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_CREATE);
    }

    public function update(User $user, Article $article): bool
    {
        if ($user->hasPermission(Permissions::ARTICLE_UPDATE_ANY)) {
            return true;
        }

        return $user->hasPermission(Permissions::ARTICLE_UPDATE_OWN) && $user->id === $article->user_id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_ARCHIVE);
    }

    public function submit(User $user, Article $article): bool
    {
        if ($article->user_id !== $user->id) {
            return false;
        }

        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Submitted,
            [WorkflowStatus::Draft, WorkflowStatus::Revised],
            Permissions::ARTICLE_SUBMIT
        );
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
}
