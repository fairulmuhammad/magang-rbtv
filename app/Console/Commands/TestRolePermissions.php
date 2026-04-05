<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class TestRolePermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:permissions {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test role-based permissions for a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found.");

            return 1;
        }

        // Simulate login
        Auth::login($user);

        $this->info("Testing permissions for: {$user->name} ({$user->role})");
        $this->newLine();

        // Test gate permissions
        $this->info('Gate Permissions:');
        $this->testGate('access-admin-panel', 'Access Admin Panel');
        $this->testGate('manage-users', 'Manage Users');
        $this->testGate('manage-content', 'Manage Content');
        $this->testGate('publish-articles', 'Publish Articles');
        $this->testGate('feature-articles', 'Feature Articles');
        $this->testGate('manage-ads', 'Manage Ads');

        $this->newLine();

        // Test article policies
        $article = Article::first();
        if ($article) {
            $this->info("Article Policy Tests (Article ID: {$article->id}):");
            $this->testPolicy($user, 'viewAny', Article::class, 'View Articles List');
            $this->testPolicy($user, 'create', Article::class, 'Create Articles');
            $this->testPolicy($user, 'update', $article, 'Update Article');
            $this->testPolicy($user, 'delete', $article, 'Delete Article');
        }

        $this->newLine();

        // Test user policies
        $testUser = User::where('id', '!=', $user->id)->first();
        if ($testUser) {
            $this->info("User Policy Tests (User ID: {$testUser->id}):");
            $this->testPolicy($user, 'viewAny', User::class, 'View Users List');
            $this->testPolicy($user, 'create', User::class, 'Create Users');
            $this->testPolicy($user, 'update', $testUser, 'Update Other User');
            $this->testPolicy($user, 'delete', $testUser, 'Delete Other User');
        }

        Auth::logout();

        return 0;
    }

    private function testGate(string $gate, string $description)
    {
        $allowed = Auth::user()->can($gate);
        $status = $allowed ? '✅ ALLOWED' : '❌ DENIED';
        $this->line("  {$description}: {$status}");
    }

    private function testPolicy(User $user, string $ability, $model, string $description)
    {
        $allowed = $user->can($ability, $model);
        $status = $allowed ? '✅ ALLOWED' : '❌ DENIED';
        $this->line("  {$description}: {$status}");
    }
}
