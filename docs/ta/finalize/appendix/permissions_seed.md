Appendix: Permissions and Seeder (actual)

Permission constants are defined in `app/Support/Permissions.php`. Full list (17 permissions):

- article.view_any
- article.view_own
- article.create
- article.update_any
- article.update_own
- article.submit
- article.review
- article.approve
- article.publish
- article.archive
- category.manage
- tag.manage
- ad.manage
- user.manage
- role.manage
- audit.view
- workflow.manage

Seeder behavior (`database/seeders/RolePermissionSeeder.php`):

- The seeder iterates `Permissions::all()` and ensures each permission is present in `permissions` table.
- Roles created: `admin` (Redaktur), `editor` (Supervisor), `writer` (Writer), `user` (User).
- Each role is synced with the appropriate permission IDs; `admin` receives all permissions.

To run the seeder locally:
```bash
php artisan db:seed --class=RolePermissionSeeder
```

