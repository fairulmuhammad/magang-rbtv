<?php

namespace App\Policies;

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Support\Permissions;

class ArticlePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_VIEW_ANY)
            || $user->hasPermission(Permissions::ARTICLE_VIEW_OWN);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Article $article): bool
    {
        if ($user->hasPermission(Permissions::ARTICLE_VIEW_ANY)) {
            return true;
        }

        return $user->hasPermission(Permissions::ARTICLE_VIEW_OWN) && $article->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_CREATE);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Article $article): bool
    {
        if ($user->hasPermission(Permissions::ARTICLE_UPDATE_ANY)) {
            return true;
        }

        return $user->hasPermission(Permissions::ARTICLE_UPDATE_OWN) && $user->id === $article->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Article $article): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_ARCHIVE);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Article $article): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_ARCHIVE);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Article $article): bool
    {
        return $user->hasPermission(Permissions::ROLE_MANAGE);
    }

    public function submit(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Submitted,
            [WorkflowStatus::Draft, WorkflowStatus::Revisions],
            Permissions::ARTICLE_SUBMIT
        );
    }

    public function review(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Reviewed,
            [WorkflowStatus::Submitted],
            Permissions::ARTICLE_REVIEW
        );
    }

    public function approve(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Approved,
            [WorkflowStatus::Submitted, WorkflowStatus::Revisions],
            Permissions::ARTICLE_APPROVE
        );
    }

    public function revisions(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Revisions,
            [WorkflowStatus::Submitted, WorkflowStatus::Approved],
            Permissions::ARTICLE_REVIEW
        );
    }

    public function archive(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Archived,
            [
                WorkflowStatus::Draft,
                WorkflowStatus::Submitted,
                WorkflowStatus::Reviewed,
                WorkflowStatus::Revisions,
                WorkflowStatus::Approved,
                WorkflowStatus::Published,
            ],
            Permissions::ARTICLE_ARCHIVE
        );
    }

    /**
     * Determine whether the user can publish the article.
     */
    public function publish(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Published,
            [WorkflowStatus::Approved],
            Permissions::ARTICLE_PUBLISH
        );
    }

    /**
     * Determine whether the user can feature the article.
     */
    public function feature(User $user, Article $article): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_PUBLISH);
    }

    /**
     * Determine whether the user can change article authorship.
     */
    public function changeAuthor(User $user, Article $article): bool
    {
        return $user->hasPermission(Permissions::USER_MANAGE);
    }

    /**
     * Determine whether the user can perform bulk actions.
     */
    public function bulkActions(User $user): bool
    {
        return $user->hasPermission(Permissions::ARTICLE_PUBLISH)
            || $user->hasPermission(Permissions::ARTICLE_ARCHIVE);
    }

    /**
     * @param  array<int, WorkflowStatus>  $allowedFrom
     */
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
