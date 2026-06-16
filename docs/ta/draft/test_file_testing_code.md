# Kabar Jogja — Prompts untuk Generate Kode & Skenario Testing Aktual
# Tujuan: Menghasilkan kode yang BISA DIJALANKAN, bukan hanya dokumentasi
# Urutan: T-01 → T-02 → T-03 → T-04 → T-05 → T-06 → T-07

---

## T-01 — Setup & Konfigurasi Environment Testing

Using the GitHub MCP, scan my Kabar Jogja repository and perform the following setup tasks before any test code is written:

STEP 1 — VERIFY TESTING DEPENDENCIES:
Check composer.json for the presence of:
- pestphp/pest and pestphp/pest-plugin-laravel (preferred)
- phpunit/phpunit (fallback if PEST not present)
- fakerphp/faker (for factories)
Determine which testing framework to use for ALL subsequent prompts and state your decision clearly.

STEP 2 — AUDIT EXISTING TEST INFRASTRUCTURE:
- Read tests/TestCase.php — note any custom base class setup.
- Read tests/Feature/ and tests/Unit/ — list all existing test files to avoid duplication.
- Read phpunit.xml or pest.config.php — extract database connection used for testing (sqlite in-memory or mysql).
- List all existing database factories in database/factories/.

STEP 3 — GENERATE MISSING FACTORIES:
For every Eloquent model that does NOT have a corresponding factory, generate the complete factory class code. Each factory must:
- Define all fillable attributes with realistic Faker data.
- Include at least one named state that reflects each possible status value.
- Example for ArticleFactory: states for 'draft', 'submitted', 'revision', 'approved', 'published', 'archived'.

STEP 4 — GENERATE TEST HELPER TRAIT:
Create a reusable PHP trait file at tests/Traits/ActsAsRole.php that provides helper methods:
- asGuest(): acts as unauthenticated visitor
- asPenulis(): creates and authenticates a User with 'penulis' role
- asEditor(): creates and authenticates a User with 'editor' role  
- asAdmin(): creates and authenticates a User with 'admin' role
These helpers will be used across ALL feature and unit test files.

STEP 5 — OUTPUT CHECKLIST:
After generating all the above, produce a checklist:
[ ] PEST / PHPUnit confirmed
[ ] TestCase.php reviewed
[ ] All factories present
[ ] ActsAsRole trait created
[ ] Ready to run: php artisan test

Output all generated code as complete, copy-pasteable PHP files with correct namespaces and use statements.

---

## T-02 — Unit Test Code (Model, Validation, Scope)

Using the GitHub MCP, read the following files from Kabar Jogja: all files in app/Models/, all files in app/Http/Requests/, and database/factories/. Then generate complete, runnable unit test files.

GENERATE FILE: tests/Unit/Models/ArticleTest.php

Include these test methods using PEST syntax (or PHPUnit if PEST not installed):

TEST 1 — Fillable attributes:
Assert that the Article model's $fillable array contains exactly these fields: 'title', 'slug', 'content', 'image', 'status', 'category_id', 'user_id', 'published_at', 'revision_notes'. Adjust field names based on what you actually find in the model.

TEST 2 — Status enum validation:
Use the Article model's status field. Assert that only these values are valid enum states: 'draft', 'submitted', 'revision', 'approved', 'published', 'archived'. Test by attempting to create articles with each status via the factory and asserting no exception is thrown.

TEST 3 — Published scope:
Create 3 articles with status 'published' and 2 with status 'draft' using the factory. Call Article::published()->get() (or whatever the scope method is named in the actual model). Assert the result count equals 3 and all returned records have status 'published'.

TEST 4 — BelongsTo relationships:
Assert that calling $article->user returns a User instance. Assert that calling $article->category returns a Category instance.

TEST 5 — BelongsToMany tag relationship:
Create an article and attach 3 tags to it via the article_tag pivot. Assert $article->tags->count() equals 3.

GENERATE FILE: tests/Unit/Models/UserTest.php

TEST 1 — HasMany articles relationship:
Create a user, then create 3 articles owned by that user via factory. Assert $user->articles->count() equals 3.

TEST 2 — Role assignment:
Assign the 'penulis' role to a user using the RBAC package present in the codebase. Assert $user->hasRole('penulis') returns true.

GENERATE FILE: tests/Unit/Requests/ArticleRequestTest.php

Read the actual validation rules from the FormRequest class for article creation/update. Then write tests that:
- Assert title field fails validation when empty.
- Assert title field fails validation when exceeding max length (use the actual max value from the rules).
- Assert content field fails validation when empty.
- Assert category_id field fails validation when the ID does not exist in the categories table.
- Assert image field passes validation when null (nullable rule).
- Assert image field fails validation when a non-image file mime type is submitted.

USE: $this->app->make(ArticleRequest::class) pattern, or use validator directly.
USE: RefreshDatabase trait on all tests that touch the database.

Output each file as a complete, runnable PHP file with correct namespace (Tests\Unit\Models, Tests\Unit\Requests), all necessary use statements at the top, and no placeholder comments.

---

## T-03 — Feature Test Code (HTTP Workflows)

Using the GitHub MCP, read routes/web.php, all Controller files, and the Middleware stack from app/Http/Kernel.php (or bootstrap/app.php for Laravel 11). Generate complete, runnable feature test files.

GENERATE FILE: tests/Feature/Auth/AuthenticationTest.php

Write PEST or PHPUnit tests covering the full authentication flow:

test('guest is redirected to login when accessing dashboard'):
GET /admin or /dashboard without authentication.
Assert response status is 302. Assert redirect location contains '/login'.

test('user can login with valid credentials'):
Create a user via factory with a known password. POST to the login route with correct email and password.
Assert response redirects to the dashboard. Assert the user is authenticated in the session.

test('user cannot login with invalid password'):
POST to the login route with correct email but wrong password.
Assert response status is back to the login page (422 or redirect back).
Assert session contains validation errors for 'email' or 'password'.

test('authenticated user can logout'):
Act as an authenticated user. POST to the logout route.
Assert response is a redirect. Assert the user is no longer authenticated.

test('login form rejects empty fields'):
POST to the login route with empty email and empty password.
Assert session has errors for both 'email' and 'password' fields.

GENERATE FILE: tests/Feature/Article/ArticleWorkflowTest.php

Write tests covering the full article editorial lifecycle. Use the ActsAsRole trait from T-01.

test('penulis can create a draft article'):
Act as Penulis. POST to the article store route with valid article data (title, content, category_id, status='draft').
Assert response status is 201 or redirect (based on actual controller behavior).
Assert database has the article with status 'draft' and correct user_id.

test('penulis can submit draft for review'):
Act as Penulis. Create an article with status 'draft' owned by this user.
PATCH/PUT to the article update route with status='submitted'.
Assert database now shows status='submitted' for this article.

test('penulis cannot directly publish article'):
Act as Penulis. Attempt to PATCH/PUT article status to 'published'.
Assert response status is 403 Forbidden.
Assert database status remains unchanged.

test('editor can mark article as needing revision'):
Act as Editor. Find a 'submitted' article.
PATCH/PUT with status='revision' and revision_notes='Please fix the introduction.'.
Assert database shows status='revision' and revision_notes is saved.

test('editor can approve article'):
Act as Editor. Find a 'submitted' article.
PATCH/PUT with status='approved'.
Assert database shows status='approved'.

test('admin can publish approved article'):
Act as Admin. Find an 'approved' article.
PATCH/PUT with status='published'.
Assert database shows status='published'. Assert published_at is not null.

test('admin can archive approved article'):
Act as Admin. Find an 'approved' article.
PATCH/PUT with status='archived'.
Assert database shows status='archived'.

GENERATE FILE: tests/Feature/Auth/AuthorizationTest.php

Write RBAC enforcement tests:

test('guest cannot access any cms route'):
Without authentication, GET each of these route prefixes: /admin, /dashboard, /articles/create.
For each: Assert response status is 302 and redirect contains 'login'.

test('penulis cannot access editor routes'):
Act as Penulis. GET the editor moderation queue route (identify from route scan).
Assert response status is 403.

test('editor cannot access admin rbac routes'):
Act as Editor. GET the admin user-role management route (identify from route scan).
Assert response status is 403.

test('admin can access all cms routes'):
Act as Admin. GET dashboard, article list, moderation queue, and admin panel routes.
Assert all return 200 OK.

For all tests: USE RefreshDatabase, USE the ActsAsRole trait, USE assertDatabaseHas() and assertDatabaseMissing() where applicable.
Output complete PHP files. No pseudocode — every assertion must use real Laravel testing methods.

---

## T-04 — Black Box Test Scenarios with Actual cURL / HTTP Data

Using the GitHub MCP, read routes/web.php and all FormRequest validation classes. Generate a complete, executable black box testing script.

GENERATE FILE: tests/BlackBox/blackbox_scenarios.md

For each scenario, provide: the exact HTTP request (method, URL, headers, body), the expected HTTP response status, the expected response body or redirect location, and the pass/fail criterion.

Structure every scenario in this exact format:
---
ID: BB-XX
Feature: [feature name]
Scenario: [what is being tested]
---
REQUEST:
  Method: POST
  URL: http://localhost:8000/[route]
  Headers:
    Content-Type: application/x-www-form-urlencoded
    X-CSRF-TOKEN: [obtain from GET / first]
  Body:
    field1=value1&field2=value2

EXPECTED RESPONSE:
  Status: [HTTP status code]
  Redirect: [URL if redirect]
  Body contains: [key string to assert in response]

PASS CRITERION: [one sentence stating what confirms this test passed]
---

GENERATE SCENARIOS FOR ALL OF THE FOLLOWING:

Authentication (BB-01 to BB-06):
- Login with valid admin credentials
- Login with valid penulis credentials
- Login with wrong password
- Login with unregistered email
- Login with empty fields
- Logout from authenticated session

Article CRUD by Penulis (BB-07 to BB-12):
- Create article with all valid fields (status: draft)
- Create article with missing required title
- Create article with missing content
- Create article with invalid category_id (non-existent)
- Update own draft article
- Delete own draft article

Editorial Workflow (BB-13 to BB-18):
- Penulis submits draft for review
- Editor approves submitted article
- Editor sends article back for revision with notes
- Admin publishes approved article
- Admin archives approved article
- Verify published article appears on public homepage

Access Control (BB-19 to BB-24):
- Guest attempts to access /dashboard
- Penulis attempts to access editor moderation panel
- Penulis attempts to directly publish an article (status=published)
- Editor attempts to access admin RBAC panel
- CSRF: POST to login form without _token field
- Access article that does not exist (404 check)

Search & Public (BB-25 to BB-27):
- Search with valid keyword that returns results
- Search with keyword that returns no results
- Search with empty query string

ALSO GENERATE FILE: tests/BlackBox/run_blackbox.sh

A bash script using curl that automates the non-authenticated and GET-based tests above. For POST requests requiring CSRF, include instructions in comments. The script should print PASS or FAIL for each test based on the HTTP response code.

---

## T-05 — White Box: Cyclomatic Complexity & Path Coverage

Using the GitHub MCP, read the two most complex controller methods in Kabar Jogja — likely the article status transition method and the RBAC permission check method. Then generate the following:

GENERATE FILE: tests/WhiteBox/whitebox_analysis.md

For EACH of the two methods:

SECTION 1 — ACTUAL SOURCE CODE:
Paste the complete method code as read from the repository. Do not paraphrase — use the exact code.

SECTION 2 — ANNOTATED FLOW GRAPH:
Re-paste the method code with each line numbered. Then produce the control flow node list:
Node N (line X): [type: action/decision/return] — [description]
Edges: Node N → Node M (condition if decision node)

SECTION 3 — COMPLEXITY CALCULATION:
Count E (edges) and N (nodes) from the graph above.
Apply: V(G) = E - N + 2
Show arithmetic. State final value.
Classify: V(G) 1-4 = simple, 5-7 = moderate, 8-10 = complex, >10 = high risk.

SECTION 4 — INDEPENDENT PATHS:
List exactly V(G) independent paths, one per line.
Each path: Node sequence from start to end → Describes which branch conditions are triggered.

SECTION 5 — TEST CASE PER PATH:
For each independent path, generate a corresponding PHPUnit/PEST test method that:
- Sets up the exact precondition (database state, user role, input data) that forces execution down THAT specific path.
- Makes the HTTP request or directly calls the method.
- Asserts the specific outcome that path produces.

GENERATE FILE: tests/WhiteBox/WhiteBoxTest.php

Combine all test methods from SECTION 5 of both methods into one runnable test file.
Number test methods: WB_M1_P1, WB_M1_P2... (M1 = Method 1, P1 = Path 1).
Include all necessary use statements, RefreshDatabase, and the ActsAsRole trait.

---

## T-06 — Security Test Code (Automated & Manual)

Using the GitHub MCP, read app/Http/Middleware/, config/auth.php, and all route files. Generate security test code covering the OWASP categories.

GENERATE FILE: tests/Security/SecurityTest.php

Write automated security tests using PEST or PHPUnit:

test('sql injection in search returns no error and empty result'):
GET /search?q=' OR '1'='1 (URL-encoded).
Assert response status is 200. Assert response does NOT contain any SQL error string ('SQLSTATE', 'syntax error', 'mysql_error').
Assert response does NOT dump the articles table contents.

test('sql injection in login email field returns validation error'):
POST to login route with email: "' OR '1'='1 --" and any password.
Assert response status is 422 or redirect back. Assert user is NOT authenticated after this request.

test('xss script tag in search is escaped in output'):
GET /search?q=<script>alert(1)</script> (URL-encoded: %3Cscript%3Ealert%281%29%3C%2Fscript%3E).
Assert response status is 200. Assert response body does NOT contain the literal string '<script>alert(1)</script>' (unescaped). Assert response body DOES contain '&lt;script&gt;' (escaped form).

test('post request without csrf token returns 419'):
Make a POST request to the login route WITHOUT including _token in the body.
Disable the WithoutMiddleware trait if used — CSRF must be active.
Assert response status is 419.

test('brute force: 6 rapid login attempts triggers throttle'):
POST to login route 6 times in sequence with wrong credentials.
Assert that by the 6th attempt, the response status is 429 Too Many Requests.
(Requires Laravel throttle middleware on login route — confirm from Kernel.php first.)

test('penulis cannot escalate to editor route'):
Act as Penulis. GET the moderation route reserved for Editor role.
Assert response status is 403. Assert response does NOT contain editor-only UI elements.

test('unauthenticated access to cms returns redirect not 200'):
Without authentication, GET /dashboard (or equivalent CMS entry route).
Assert response status is 302. Assert redirect URL contains 'login'.

test('app debug is false in test environment config'):
Read the value of config('app.debug'). In the testing environment it should be false.
Assert config('app.debug') === false.

test('passwords are stored as bcrypt hash not plaintext'):
Create a user with password 'secret123' via factory.
Read the password field directly from the database using DB::table('users')->where(...)->value('password').
Assert the stored value is NOT equal to 'secret123'.
Assert the stored value starts with '$2y$' (bcrypt identifier).

GENERATE FILE: tests/Security/security_manual_checklist.md

For security tests that cannot be fully automated (MFA bypass attempts, header injection, directory traversal), produce a manual testing checklist:
Each item: Test ID | Attack Type | Step-by-step Instructions | Tool Required | Expected Result | Actual Result (leave blank) | Status (leave blank)

Include manual tests for:
- Directory traversal: access /../../.env via URL
- HTTP security headers: check for X-Frame-Options, X-Content-Type-Options, Referrer-Policy presence in response headers (use curl -I)
- Session cookie flags: verify HttpOnly and Secure flags on the session cookie
- Exposed .env file: GET /.env should return 404 not 200
- Exposed /storage/logs: GET /storage/logs/laravel.log should return 404 not the log file

---

## T-07 — Performance Benchmark Script

Using the GitHub MCP, identify the 5 most-accessed public routes in Kabar Jogja (homepage, article detail, category listing, search, and any RSS or sitemap route). Then generate the following:

GENERATE FILE: tests/Performance/performance_benchmark.php

A standalone PHP script (no Laravel bootstrap required) that uses PHP's built-in curl_multi to perform concurrent HTTP requests and measure response times. The script must:

1. DEFINE TEST TARGETS:
$targets = [
  ['name' => 'Homepage', 'url' => 'http://localhost:8000/'],
  ['name' => 'Article Detail', 'url' => 'http://localhost:8000/articles/[use-actual-slug-from-seeder]'],
  ['name' => 'Category Listing', 'url' => 'http://localhost:8000/category/[use-actual-slug]'],
  ['name' => 'Search Results', 'url' => 'http://localhost:8000/search?q=jogja'],
];
(Replace placeholder slugs with actual values found in database seeders.)

2. SIMULATE THREE LOAD LEVELS:
$concurrency_levels = [1, 10, 50];
For each level, fire that many simultaneous requests to EACH target using curl_multi_exec.

3. MEASURE AND RECORD:
For each request: total_time, connect_time, http_code.
For each target × concurrency combination: min time, max time, average time, error count (non-200 responses).

4. OUTPUT FORMAT:
Print a formatted table to the terminal:
Target           | Concurrent | Avg (ms) | Min (ms) | Max (ms) | Errors | Status
Homepage         | 1          | 145      | 132      | 178      | 0      | PASS
Homepage         | 10         | 312      | 280      | 445      | 0      | PASS
...
Status is PASS if avg < 2000ms and errors = 0. FAIL otherwise.

5. THRESHOLD CHECK:
After the table, print a summary:
- Total tests run
- Tests passed / failed
- Slowest endpoint with its avg time
- Overall verdict: WITHIN ACCEPTABLE PERFORMANCE BUDGET or EXCEEDS PERFORMANCE BUDGET

GENERATE FILE: tests/Performance/laravel_telescope_queries.md

Instructions for using Laravel Telescope to identify slow queries:
1. How to enable Telescope if not already installed (composer require laravel/telescope).
2. How to access the Telescope queries panel.
3. A table template to fill in: Query # | SQL Statement | Execution Time (ms) | Called From | Optimization Action
4. Common slow query patterns in a Laravel news app and their fixes:
   - N+1 on article listing: fix with eager loading (with('category', 'tags', 'user'))
   - Missing index on articles.status: fix with Schema::table index migration
   - Missing index on articles.published_at: fix with index migration
5. How to run php artisan telescope:prune to keep logs clean.