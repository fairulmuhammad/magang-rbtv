<?php

namespace App\Providers;

use App\Models\Ad;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Policies\AdPolicy;
use App\Policies\ArticlePolicy;
use App\Policies\CategoryPolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use App\Support\Permissions;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
        User::class => UserPolicy::class,
        Category::class => CategoryPolicy::class,
        Tag::class => TagPolicy::class,
        Ad::class => AdPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define additional gates for role-based access
        Gate::define('access-admin-panel', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('editor');
        });

        Gate::define('manage-users', function (User $user) {
            return $user->hasPermission(Permissions::USER_MANAGE);
        });

        Gate::define('manage-content', function (User $user) {
            return $user->hasPermission(Permissions::ARTICLE_UPDATE_ANY)
                || $user->hasPermission(Permissions::ARTICLE_UPDATE_OWN);
        });

        Gate::define('publish-articles', function (User $user) {
            return $user->hasPermission(Permissions::ARTICLE_PUBLISH);
        });

        Gate::define('feature-articles', function (User $user) {
            return $user->hasPermission(Permissions::ARTICLE_PUBLISH);
        });

        Gate::define('manage-ads', function (User $user) {
            return $user->hasPermission(Permissions::AD_MANAGE);
        });
    }
}
