Appendix: Representative Migration Files

List of migration files that create core tables (source: `database/migrations`):

- `0001_01_01_000000_create_users_table.php`
- `2025_10_02_132351_create_categories_table.php`
- `2025_10_02_132403_create_articles_table.php`
- `2025_10_02_132419_create_tags_table.php`
- `2025_10_02_132448_create_article_tag_table.php`
- `2026_04_04_000110_create_permissions_table.php`
- `2026_04_04_000100_create_roles_table.php`
- `2026_04_04_000130_create_user_role_table.php`
- `2026_04_04_000120_create_role_permission_table.php`
- `2026_04_04_000150_create_audit_logs_table.php`
- (additional migrations exist for indexes, columns, and auxiliary tables; total migration files: 38)

Example snippet (actual) from `2025_10_02_132403_create_articles_table.php`:

```php
Schema::create('articles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->string('slug')->unique();
    $table->longText('content');
    $table->string('featured_image_url')->nullable();
    $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->timestamps();
});
```

Example snippet (actual) from `2026_04_04_000150_create_audit_logs_table.php`:

```php
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('action');
    $table->string('target_type')->nullable();
    $table->unsignedBigInteger('target_id')->nullable();
    $table->json('old_values')->nullable();
    $table->json('new_values')->nullable();
    $table->string('ip_address', 45)->nullable();
    $table->text('user_agent')->nullable();
    $table->timestamp('created_at')->useCurrent();

    $table->index(['target_type', 'target_id']);
    $table->index('action');
});
```

To verify the full list of migrations and the exact table count, run:
```bash
php artisan migrate:status
```

