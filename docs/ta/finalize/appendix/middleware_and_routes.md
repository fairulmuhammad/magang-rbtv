Appendix: Middleware and Route Examples

1) Actual middleware: `app/Http/Middleware/RoleMiddleware.php` (excerpt)

```php
public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!Auth::check()) {
        return redirect('/admin/login');
    }

    $user = Auth::user();

    foreach ($roles as $role) {
        if ($user->role === $role) {
            return $next($request);
        }
    }

    abort(403, 'Access denied. Required role: '.implode(' or ', $roles));
}
```

2) Example route usage (use `RoleMiddleware` in routes or controller constructor):

```php
Route::middleware(['auth','role:admin,editor'])->group(function () {
    Route::get('/admin/articles', [Admin\ArticleController::class, 'index']);
});
```

Replace or extend with permission-based middleware where needed (see `app/Support/Permissions.php` and `RolePermissionSeeder`).
