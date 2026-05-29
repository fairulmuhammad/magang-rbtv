Appendix: Schema Inventory

List all database tables created by migrations. Replace with exact list from your environment.

- users
- roles
- permissions
- user_role (pivot)
- role_permission (pivot)
- articles
- categories
- tags
- article_category (pivot)
- article_tag (pivot)
- audit_logs

Verify the count (e.g., 18 tables) by listing migration files or running:
```bash
php artisan migrate:status
```
