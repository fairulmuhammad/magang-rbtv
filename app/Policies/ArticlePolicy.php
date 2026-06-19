<?php

namespace App\Policies;

use App\Enums\WorkflowStatus;
use App\Models\Article;
use App\Models\User;
use App\Support\Permissions;
use App\Enums\Permissions as PermissionsEnum;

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
     * Determine whether the user can update the model.
     */
    /**public function update(User $user, Article $article): bool
    {
        // Role dengan akses update_any (Editor/Admin) selalu diizinkan
        if ($user->hasPermission(Permissions::ARTICLE_UPDATE_ANY)) {
            return true;
        }

        // Penulis (update_own) hanya boleh mengedit jika naskah milik sendiri 
        // DAN statusnya masih Draft atau sedang diminta revisi (RevisionRequested)
        return $user->hasPermission(Permissions::ARTICLE_UPDATE_OWN) 
            && $user->id === $article->user_id
            && in_array($article->workflow_status, [
                WorkflowStatus::Draft->value, 
                WorkflowStatus::RevisionRequested->value
            ], true);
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

    /**
     * Submit article from Draft to Submitted state.
     * Writer action: submits article for review.
     */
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

    /**
     * Start review: Submitted to Under Review.
     * Supervisor action: begins reviewing the submitted article.
     */
    public function startReview(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::UnderReview,
            [WorkflowStatus::Submitted, WorkflowStatus::Revised],
            Permissions::ARTICLE_REVIEW
        );
    }

    /**
     * Request revisions: Under Review to Revision Requested.
     * Supervisor action: asks writer to make changes.
     */
    public function requestRevisions(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::RevisionRequested,
            [WorkflowStatus::UnderReview],
            Permissions::ARTICLE_REVIEW
        );
    }

    /**
     * Approve by editor: Under Review to Approved by Editor.
     * Supervisor action: approves article to move to Redaktur.
     */
    public function approveByEditor(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::ApprovedByEditor,
            [WorkflowStatus::UnderReview],
            Permissions::ARTICLE_APPROVE
        );
    }

    /**
     * Submit revised: Revision Requested to Revised.
     * Writer action: resubmits after making revisions.
     */
    public function submitRevised(User $user, Article $article): bool
    {
        if ($article->user_id !== $user->id) {
            return false;
        }

        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Revised,
            [WorkflowStatus::RevisionRequested],
            Permissions::ARTICLE_SUBMIT
        );
    }

    /**
     * Send to Redaktur: Approved by Editor to Final Review.
     * Supervisor action: sends approved article to Redaktur for final decision.
     */
    public function sendToRedaktur(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::FinalReview,
            [WorkflowStatus::ApprovedByEditor],
            Permissions::ARTICLE_APPROVE
        );
    }

    /**
     * Publish: Final Review to Published.
     * Redaktur action: publishes the article.
     */
    public function publish(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Published,
            [WorkflowStatus::FinalReview],
            Permissions::ARTICLE_PUBLISH
        );
    }

    /**
     * Archive: from any state to Archived.
     * Redaktur action: archives the article.
     */
    public function archive(User $user, Article $article): bool
    {
        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Archived,
            [
                WorkflowStatus::Draft,
                WorkflowStatus::Submitted,
                WorkflowStatus::UnderReview,
                WorkflowStatus::RevisionRequested,
                WorkflowStatus::Revised,
                WorkflowStatus::ApprovedByEditor,
                WorkflowStatus::FinalReview,
                WorkflowStatus::Published,
            ],
            Permissions::ARTICLE_ARCHIVE
        );
    }

    /**
     * Return to Draft: move article back to Draft from FinalReview/UnderReview/ApprovedByEditor.
     * Used when an article is rejected and should return to author for full rewrite.
     */
    public function returnToDraft(User $user, Article $article): bool
    {
        // Allow either approve or archive permission holders to perform this action.
        $permission = $user->hasPermission(Permissions::ARTICLE_ARCHIVE)
            ? Permissions::ARTICLE_ARCHIVE
            : Permissions::ARTICLE_APPROVE;

        return $this->canTransition(
            $user,
            $article,
            WorkflowStatus::Draft,
            [WorkflowStatus::FinalReview, WorkflowStatus::UnderReview, WorkflowStatus::ApprovedByEditor],
            $permission
        );
    }

    /**
     * Review action (legacy, maps to startReview).
     * Kept for backward compatibility.
     */
    public function review(User $user, Article $article): bool
    {
        return $this->startReview($user, $article);
    }

    /**
     * Revisions action (legacy, maps to requestRevisions).
     * Kept for backward compatibility.
     */
    public function revisions(User $user, Article $article): bool
    {
        return $this->requestRevisions($user, $article);
    }

    /**
     * Approve action (legacy, maps to approveByEditor).
     * Kept for backward compatibility.
     */
    public function approve(User $user, Article $article): bool
    {
        return $this->approveByEditor($user, $article);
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
