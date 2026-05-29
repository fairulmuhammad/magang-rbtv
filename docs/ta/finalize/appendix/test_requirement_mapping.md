Appendix: Test ↔ Requirement Mapping

Use this table to map automated tests to requirements and implementation files. Fill the table with actual test file paths and results.

| Test ID | Test file & method | Validates (Bab 3 requirement) | Implementation file(s) | Result | Notes |
|---|---|---|---|---|---|
| UT-USR-001 | tests/Unit/UserTest.php::it_identifies_admin | Req #1 (Auth) | app/Models/User.php | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |
| UT-POL-002 | tests/Unit/ArticlePolicyUnitTest.php | Req #? (Article policies) | app/Policies/ArticlePolicy.php | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |
| UT-CUST-RBAC | tests/Unit/CustomRBACUnitTest.php | Req #2 (RBAC logic) | app/Models/Role.php, app/Models/Permission.php | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |
| FT-ART-WORKFLOW | tests/Feature/ArticleWorkflowFeatureTest.php | Req #3 (Workflow transitions) | app/Services/ArticleWorkflowService.php, app/Models/Article.php | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |
| FT-CUST-RBAC | tests/Feature/CustomRBACFeatureTest.php | Req #2 (RBAC enforcement) | app/Http/Middleware/RoleMiddleware.php | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |
| BB-UI | tests/Feature/BlackboxUITest.php | Req #4 (UI black-box scenarios) | resources/views/, routes/web.php | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |
| SEC-TEST | tests/Feature/SecurityTest.php | Req #? (Security edge cases) | app/Http/Middleware/, app/Policies/ | PASS | See `docs/ta/finalize/appendix/pest-console.txt` |

Summary of last run:

- Console output: `docs/ta/finalize/appendix/pest-console.txt`
- JUnit XML report: `docs/ta/finalize/appendix/pest-report.xml`

How to reproduce the test logs (run in project root):
```bash
docker exec -i magang-server-app ./vendor/bin/pest --colors=never | tee docs/ta/finalize/appendix/pest-console.txt
docker exec -i magang-server-app ./vendor/bin/pest --report junit > docs/ta/finalize/appendix/pest-report.xml
```

After running, update or extend this mapping table if additional tests are added.
