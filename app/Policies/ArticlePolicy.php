<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view articles list
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Article $article): bool
    {
        // All authenticated users can view individual articles
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // All authenticated users can create articles
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Article $article): bool
    {
        // Admins can edit any article
        if ($user->isAdmin()) {
            return true;
        }

        // Editors can edit any article
        if ($user->isEditor()) {
            return true;
        }

        // Writers can only edit their own articles
        if ($user->isWriter()) {
            return $user->id === $article->user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Article $article): bool
    {
        // Only admins can delete articles
        if ($user->isAdmin()) {
            return true;
        }

        // Editors can delete articles (with caution)
        if ($user->isEditor()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Article $article): bool
    {
        // Only admins can restore articles
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Article $article): bool
    {
        // Only admins can force delete articles
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can publish the article.
     */
    public function publish(User $user, Article $article): bool
    {
        // Admins and editors can publish articles
        return $user->isAdmin() || $user->isEditor();
    }

    /**
     * Determine whether the user can feature the article.
     */
    public function feature(User $user, Article $article): bool
    {
        // Admins and editors can feature articles
        return $user->isAdmin() || $user->isEditor();
    }

    /**
     * Determine whether the user can change article authorship.
     */
    public function changeAuthor(User $user, Article $article): bool
    {
        // Only admins can change article authorship
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can perform bulk actions.
     */
    public function bulkActions(User $user): bool
    {
        // Admins and editors can perform bulk actions
        return $user->isAdmin() || $user->isEditor();
    }
}
