# Chapter 4 — Testing & Evaluation

4.1 Overview

This chapter documents the correctness verification and performance evaluation performed on the RBTV CMS implementation. Correctness was verified via automated unit and feature tests executed inside the project container (Pest). Performance was measured using a reproducible k6 smoke test; raw and processed artifacts are included in the appendix.

4.2 Correctness: Automated Tests

- Test framework and environment:
  - Framework: Pest PHP (runs PHPUnit-style tests).
  - Environment: tests executed inside the `magang-server-app` Docker container to ensure dependency parity.

- Commands used (reproducible):

```bash
# inside running container
docker exec -i magang-server-app ./vendor/bin/pest --colors=never | tee docs/ta/finalize/appendix/pest-console.txt
docker exec -i magang-server-app ./vendor/bin/pest --log-junit docs/ta/finalize/appendix/pest-report.xml
```

- Results summary:
  - Total tests (run): 141
  - Assertions: 296
  - Outcome: 141 passed, 0 failed (see `docs/ta/finalize/appendix/pest-report.xml` and `docs/ta/finalize/appendix/pest-console.txt`).

- Which functionality is covered (representative mapping):
  - `app/Policies/ArticlePolicy.php`: policy logic unit tests — validates allowed transitions and role checks.
  - `app/Services/ArticleWorkflowService.php`: workflow transition tests — checks state updates, timestamps and audit log creation.
  - `database/seeders/RolePermissionSeeder.php` & `app/Support/Permissions.php`: seeder tests ensure roles and permissions are created and synchronized.
  - `app/Models/User.php` helpers: tests for `hasPermission()` and role checks used by policies.

- Test → Requirement mapping: see `docs/ta/finalize/appendix/test_requirement_mapping.md` for a table that links test cases to thesis requirements and acceptance criteria.

4.3 Reproducibility and Artifacts

- Key artifacts included under `docs/ta/finalize/appendix/`:
  - `pest-console.txt` — raw console output from the test run
  - `pest-report.xml` — JUnit XML produced via `--log-junit`
  - `appendix/snippets/` — source snippets used to justify claims in Chapter 3

4.4 Performance: k6 Smoke Benchmark

- Benchmark script and command (reproducible):

```bash
docker run --rm -u $(id -u):$(id -g) -e BASE_URL="http://100.89.251.20:8087" \
  -v "$PWD":/srv -w /srv loadimpact/k6 run docs/ta/finalize/appendix/k6/script.js \
  --out json=docs/ta/finalize/appendix/k6/results.json
```

- Script configuration: 5 VUs, 30s duration (see `docs/ta/finalize/appendix/k6/script.js`).

- Raw artifacts:
  - `docs/ta/finalize/appendix/k6/results.json` — raw k6 event stream (metrics points)
  - `docs/ta/finalize/appendix/perf_benchmarks.md` — high-level summary and reproduction commands
  - `docs/ta/finalize/appendix/k6/latency_hist.png` — histogram of request durations
  - `docs/ta/finalize/appendix/k6/time_series.png` — requests/durations over time

- Observed outcomes (summary):
  - Total iterations: 28
  - Total requests: 28
  - Checks (`status is 200`): 100% passed
  - Request failures (`http_req_failed`): 0%
  - Observed `http_req_duration`: many requests measured multiple seconds (examples: ~3.5s up to ~10s). See the raw `results.json` for per-request values.

4.5 Interpretation

- Correctness: the automated test suite passing (141/141) demonstrates that the policy and workflow logic behave as expected under the test scenarios included. This satisfies the functional acceptance criteria described in Chapter 1 for workflow transitions and RBAC enforcement.

- Performance: the smoke benchmark shows the service is reachable and functionally responding but exhibits high latency under the tested conditions. Because the script only targets a single endpoint with low request volume, the latency indicates server-side latency for that endpoint rather than a failure to handle load. Possible causes include:
  - Expensive database queries (missing indexes, N+1 queries).
  - Blocking external calls during request handling (third-party APIs, network I/O).
  - Heavy server-side rendering or unoptimized I/O.

4.6 Recommendations (actionable)

1. Instrumentation and profiling
   - Enable slow query logging in the database and capture HTTP request traces (APM) while re-running the k6 test.
   - Example quick steps (MySQL): enable `slow_query_log` and set `long_query_time` to 0.5s, then reproduce the k6 run to collect slow queries.

2. Narrow profiling
   - Run targeted tests hitting specific endpoints (e.g., article detail, home page, API list) to isolate which endpoints show the largest latencies.

3. Increase benchmark fidelity
   - Run k6 with larger duration and VU ramp to obtain stable percentile estimates (p50/p90/p95/p99). Example: `vus: 20, duration: '2m'`.

4. Verify caching and DB optimizations
   - Confirm important queries use indexes, implement caching for list endpoints, and remove synchronous external calls from request path.

4.7 Mapping to Thesis Claims

- Claim: The implemented workflow enforces RBAC and maintains traceable audit logs — supported by test suite (`pest-report.xml`) and code snippets (`appendix/snippets/ArticleWorkflowService.php`, `ArticlePolicy.php`).
- Claim: The system is operationally usable but requires performance tuning — supported by k6 artifacts and identified high latency observations (`appendix/k6/results.json`, histogram/time-series images).

4.8 Limitations

- The smoke benchmark is intentionally small and may not reflect production concurrency. Root-cause performance analysis requires server-side telemetry which is outside the scope of the current tests but is recommended as the next step.

4.9 Conclusion

The verification phase confirms functional correctness for the covered features and identifies an operational performance concern that warrants further profiling. The appendices include all artifacts necessary to reproduce these evaluations and to support the thesis claims.

---

Files referenced in this chapter:

- [docs/ta/finalize/appendix/pest-report.xml](docs/ta/finalize/appendix/pest-report.xml)
- [docs/ta/finalize/appendix/pest-console.txt](docs/ta/finalize/appendix/pest-console.txt)
- [docs/ta/finalize/appendix/k6/results.json](docs/ta/finalize/appendix/k6/results.json)
- [docs/ta/finalize/appendix/perf_benchmarks.md](docs/ta/finalize/appendix/perf_benchmarks.md)
- [docs/ta/finalize/appendix/k6/latency_hist.png](docs/ta/finalize/appendix/k6/latency_hist.png)
- [docs/ta/finalize/appendix/k6/time_series.png](docs/ta/finalize/appendix/k6/time_series.png)
