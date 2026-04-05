# CI/CD Pipeline Documentation

## Overview
This repository uses **GitHub Actions** for continuous integration and deployment. The pipeline ensures code quality, security, and functionality before merging changes.

## Workflows

### 1. Tests (`.github/workflows/tests.yml`)
**Comprehensive test suite running on every push and pull request**

#### Jobs:

##### **Code Quality Checks** (`code-quality`)
- **Purpose**: Enforce coding standards and static analysis
- **Tools**:
  - **Laravel Pint**: Code style checker (PSR-12 + Laravel conventions)
  - **PHPStan/Larastan**: Static analysis (Level 5) - finds bugs without running code
- **Runs on**: PHP 8.4
- **Configuration**: 
  - `pint.json` - Code style rules
  - `phpstan.neon` - Static analysis rules

##### **Security Audit** (`security`)
- **Purpose**: Scan dependencies for known vulnerabilities
- **Checks**:
  - Composer packages (PHP dependencies)
  - NPM packages (JavaScript dependencies)
- **Runs in parallel** with code quality checks
- **Audit Level**: Moderate (continues on non-critical issues)

##### **Tests** (`tests`)
- **Purpose**: Run full test suite with coverage
- **Matrix**: PHP 8.2, 8.3, 8.4
- **Database**: SQLite (in-memory for speed)
- **Features**:
  - ✅ Composer dependency caching
  - ✅ NPM dependency caching
  - ✅ Frontend asset building (Vite)
  - ✅ Database migrations + seeding
  - ✅ Code coverage reporting (60% minimum)
  - ✅ Codecov integration (PHP 8.4 only)
- **Depends on**: Code quality checks must pass first

##### **Build Assets** (`build-assets`)
- **Purpose**: Verify frontend builds correctly
- **Checks**:
  - NPM dependencies install
  - Vite builds without errors
  - `public/build` directory created
- **Runs in parallel** with other jobs

---

## Configuration Files

### `pint.json`
Laravel Pint configuration for code style enforcement.

**Key Rules**:
- Laravel preset (PSR-12 + Laravel conventions)
- Alphabetically sorted imports
- Trailing commas in multiline arrays
- Proper spacing around operators
- Blank lines before control statements

**Usage**:
```bash
# Check code style
./vendor/bin/pint --test

# Fix code style automatically
./vendor/bin/pint
```

### `phpstan.neon`
PHPStan/Larastan configuration for static analysis.

**Settings**:
- **Level**: 5 (medium strictness)
- **Analyzed paths**: `app/`, `config/`, `database/`, `routes/`
- **Excluded**: `vendor/`, `storage/`, `bootstrap/cache/`, `node_modules/`
- **Special rules**: Ignores Filament generated code issues

**Usage**:
```bash
# Run static analysis
./vendor/bin/phpstan analyse --memory-limit=2G

# Generate baseline (ignore existing issues)
./vendor/bin/phpstan analyse --generate-baseline
```

---

## Triggers

### Automatic Runs
- **Push** to branches: `main`, `master`, `server`, `develop`, `*.x`
- **Pull Requests** to any branch
- **Schedule**: Daily at midnight UTC

### Manual Triggers
You can manually trigger workflows from GitHub Actions tab.

---

## Caching Strategy

### Composer Cache
- **Key**: OS + PHP version + `composer.lock` hash
- **Path**: `~/.composer/cache`
- **Benefit**: Speeds up dependency installation by ~2-3 minutes

### NPM Cache
- **Key**: OS + `package-lock.json` hash
- **Path**: `~/.npm`
- **Benefit**: Speeds up `npm ci` by ~1-2 minutes

---

## Code Coverage

### Requirements
- **Minimum Coverage**: 60%
- **Tool**: PHPUnit with Xdebug
- **Reporting**: Codecov (only on PHP 8.4)

### Setup Codecov
1. Create account at [codecov.io](https://codecov.io)
2. Add repository
3. Copy token
4. Add to GitHub repository secrets: `CODECOV_TOKEN`

---

## Local Development

### Run Tests Locally
```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage --min=60

# Run specific test
php artisan test --filter=ExampleTest
```

### Check Code Style
```bash
# Check only
./vendor/bin/pint --test

# Fix automatically
./vendor/bin/pint

# Check specific file
./vendor/bin/pint app/Models/Article.php
```

### Run Static Analysis
```bash
# Analyze all code
./vendor/bin/phpstan analyse

# Analyze with memory limit
./vendor/bin/phpstan analyse --memory-limit=2G

# Analyze specific path
./vendor/bin/phpstan analyse app/Models
```

### Security Audit
```bash
# Check Composer packages
composer audit

# Check NPM packages
npm audit

# Fix NPM vulnerabilities
npm audit fix
```

---

## Troubleshooting

### Common Issues

#### 1. **Pint Fails**
```bash
# Error: Code style violations
./vendor/bin/pint --test
```
**Fix**: Run `./vendor/bin/pint` to auto-fix, then commit changes.

#### 2. **PHPStan Fails**
```bash
# Error: Static analysis errors
./vendor/bin/phpstan analyse
```
**Fix Options**:
- Fix the actual code issues
- Add to `ignoreErrors` in `phpstan.neon` (if false positive)
- Generate baseline: `./vendor/bin/phpstan analyse --generate-baseline`

#### 3. **Tests Fail Locally**
```bash
# Clear caches first
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Run migrations
php artisan migrate:fresh --seed

# Run tests
php artisan test
```

#### 4. **Coverage Too Low**
```bash
# See which files lack coverage
php artisan test --coverage

# Write more tests for uncovered code
```

---

## Best Practices

### Before Committing
```bash
# 1. Run code style fix
./vendor/bin/pint

# 2. Run static analysis
./vendor/bin/phpstan analyse

# 3. Run tests
php artisan test

# 4. Security check
composer audit && npm audit

# 5. If all pass, commit and push
git add .
git commit -m "Your commit message"
git push
```

### Writing Tests
- Aim for **70%+ coverage**
- Test critical business logic
- Test edge cases and error handling
- Use feature tests for user flows
- Use unit tests for isolated logic

### Maintaining Code Quality
- Follow PSR-12 coding standards
- Use type hints and return types
- Write PHPDoc blocks for complex methods
- Keep methods small and focused
- Avoid code duplication

---

## CI/CD Performance

### Current Metrics
- **Code Quality**: ~2-3 minutes
- **Security Audit**: ~1-2 minutes
- **Tests (per PHP version)**: ~4-6 minutes
- **Build Assets**: ~2-3 minutes
- **Total**: ~8-12 minutes (parallel execution)

### Optimization Tips
- ✅ Caching enabled (Composer + NPM)
- ✅ Parallel job execution
- ✅ SQLite for fast tests
- ✅ Optimized autoloader
- ✅ Minimal test database

---

## Future Enhancements

### Potential Additions
- [ ] **Deployment workflow** (deploy to staging/production)
- [ ] **Docker image building** (build and push to registry)
- [ ] **Performance testing** (Lighthouse CI, load testing)
- [ ] **Visual regression testing** (Percy, Chromatic)
- [ ] **Dependency updates** (Dependabot configuration)
- [ ] **Browser testing** (Laravel Dusk with headless Chrome)
- [ ] **API testing** (Postman/Newman integration)

### Consider Adding
- **Slack/Discord notifications** on failures
- **Automatic PR labeling** based on changed files
- **Changelog generation** on releases
- **Semantic versioning** automation

---

## Support

### Resources
- **GitHub Actions Docs**: https://docs.github.com/actions
- **Laravel Testing**: https://laravel.com/docs/testing
- **PHPStan**: https://phpstan.org/
- **Laravel Pint**: https://laravel.com/docs/pint

### Getting Help
1. Check workflow logs in GitHub Actions tab
2. Run commands locally to reproduce issues
3. Review this documentation
4. Check Laravel/Filament documentation

---

**Last Updated**: December 1, 2025
**Maintained By**: Development Team
