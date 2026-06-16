# Prioritized Assessment and Implementation Plan

## Scope

This document summarizes the current condition of the web app and groups the most important improvements by priority.

The focus is on:
- Security and exposure risk
- Performance and load time
- Production readiness
- Authorization and access control

## Current Assessment

### P0 - Critical

#### 1. Production is still in a dev-like state
- The app still defaults to `APP_DEBUG=true` in local environment files and container config.
- The container starts with `php artisan serve`, which is fine for development but not a production runtime.
- Default credentials are still used in several container variables.

Why this matters:
- Debug mode can expose stack traces, configuration details, and internal errors.
- The dev server is slower and less resilient under load.
- Default secrets increase the chance of accidental exposure or weak deployments.

#### 2. Public admin/support services are exposed too broadly
- MySQL is exposed on a host port.
- Redis is exposed on a host port.
- phpMyAdmin is exposed on a host port.

Why this matters:
- These services are useful in development, but they expand the attack surface in production or shared environments.
- phpMyAdmin is especially risky if it is reachable outside a trusted local network.

### P1 - High

#### 3. Public endpoints can be abused without strong throttling
- Search suggestions are public.
- Analytics endpoints are public.
- These endpoints are useful, but they can be spammed or used to generate unnecessary load.

Why this matters:
- Repeated requests can increase database traffic.
- Public endpoints without rate limiting are easy to automate.

#### 4. Authorization is present, but not fully segmented
- The app has role checks for admin, editor, and writer.
- Filament access is allowed for authenticated users with a role.
- The backend is functional, but role boundaries can be tightened further at resource and action level.

Why this matters:
- If access control is only checked at the panel entry point, users may still see more than they should.
- Fine-grained permissions reduce accidental edits and support safer collaboration.

#### 5. Search is still using slower query patterns
- Some search flows still rely on `LIKE '%query%'` patterns.
- Full-text indexing exists in the roadmap, but it is not consistently used everywhere yet.

Why this matters:
- Leading wildcard searches do not scale well.
- Search becomes one of the first performance bottlenecks as content grows.

### P2 - Medium

#### 6. Caching is partial, not systematic
- Cache/session configuration is still not fully optimized for production.
- Some homepage or content caching exists, but invalidation and coverage are incomplete.

Why this matters:
- The app may do repeated database work for pages that do not change every request.
- Performance gains are limited if cache policy is inconsistent.

#### 7. Observability is limited
- There is no clear production monitoring plan in the docs.
- Error visibility, performance tracking, and request tracing are not described as a complete setup.

Why this matters:
- Issues become harder to diagnose once the app is deployed.
- Performance regressions are easier to catch when metrics exist.

### P3 - Lower Priority

#### 8. SEO and asset delivery can still be improved
- Canonical tags, sitemap generation, and structured data are not described as complete.
- Asset caching and compression can be improved further.

Why this matters:
- These improvements help discoverability and perceived speed.
- They matter most after the security and runtime issues are handled.

## Implementation Plan

### Phase 1 - Lock Down Production

Goal: remove the most important security and deployment risks first.

Tasks:
- Set `APP_DEBUG=false` for any production-like deployment.
- Replace `php artisan serve` with the intended production runtime.
- Remove or restrict phpMyAdmin in non-local environments.
- Stop exposing MySQL and Redis to the host unless they are needed for trusted local development.
- Replace default passwords and weak fallback values.
- Verify file permissions and environment separation for dev, staging, and production.

Expected outcome:
- Lower exposure risk.
- Better runtime stability.
- Safer deployment defaults.

### Phase 2 - Protect Public Endpoints

Goal: reduce abuse risk and stabilize request load.

Tasks:
- Add rate limiting to search suggestion endpoints.
- Add rate limiting to analytics endpoints.
- Decide whether analytics should stay public or require a signed token / stricter request validation.
- Sanitize and validate all query inputs consistently.

Expected outcome:
- Less spam traffic.
- Lower database pressure.
- Safer public API behavior.

### Phase 3 - Tighten Authorization

Goal: make role access more precise inside the admin area.

Tasks:
- Audit each Filament resource for `view`, `create`, `update`, `delete`, and `publish` permissions.
- Move from panel-level access to resource-level and action-level checks where needed.
- Confirm writers can only edit their own content.
- Confirm editors cannot access user-management or system-level actions.
- Add policies where role checks are still embedded directly in UI logic.

Expected outcome:
- Clearer role boundaries.
- Lower chance of unauthorized edits.
- Easier future maintenance.

### Phase 4 - Improve Performance

Goal: reduce page load time and database load.

Tasks:
- Switch cache and session usage to Redis if the deployment supports it.
- Add cache invalidation for article, category, and homepage data.
- Replace remaining `LIKE '%query%'` search flows with full-text search.
- Cache shared navigation or homepage data where it does not need to be recalculated every request.
- Add response compression and HTTP cache headers for static assets and suitable pages.

Expected outcome:
- Faster page render time.
- Lower query count.
- Better scalability under traffic spikes.

### Phase 5 - Add Operational Visibility

Goal: make production issues easier to detect and diagnose.

Tasks:
- Define a logging policy for application errors and security-related events.
- Add basic health checks for app, database, and Redis.
- Add slow query visibility or query logging for critical paths.
- Track article views, endpoint usage, and admin activity where appropriate.

Expected outcome:
- Faster debugging.
- Better confidence during deployment.
- Easier performance tuning.

### Phase 6 - SEO and Delivery Polish

Goal: improve discoverability and final user-facing polish.

Tasks:
- Add sitemap generation.
- Add canonical metadata and structured data for articles.
- Review image sizing and lazy loading behavior.
- Continue improving asset bundling and caching headers.

Expected outcome:
- Better search visibility.
- Better perceived quality.
- Lower bandwidth use.

## Recommended Order

If you only want a short list of what to do next, do these first:
1. Turn off debug mode in production.
2. Stop using the dev server as the runtime for production.
3. Remove or lock down phpMyAdmin and open database ports.
4. Add throttling to public endpoints.
5. Tighten Filament permissions at the resource level.
6. Finish the Redis caching and full-text search work.

## Practical Priority List

### Immediate
- Production debug off
- Production runtime fix
- Remove exposed support tools
- Default credential cleanup

### Next
- Rate limiting
- Authorization hardening
- Search optimization

### After that
- Cache invalidation strategy
- HTTP caching and compression
- Observability and SEO improvements

## Notes

- The current app is not broken in concept; it is a workable news CMS.
- The biggest gap is that the deployment and security posture still look partly like a development environment.
- Once that is fixed, the next biggest wins are request throttling, authorization hardening, and cache/search optimization.