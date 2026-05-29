**Perf Benchmarks**
- **Target**: http://100.89.251.20:8087/
- **Script**: `docs/ta/finalize/appendix/k6/script.js`
- **Command**:

```bash
docker run --rm -u $(id -u):$(id -g) -e BASE_URL="http://100.89.251.20:8087" -v "$PWD":/srv -w /srv loadimpact/k6 run docs/ta/finalize/appendix/k6/script.js --out json=docs/ta/finalize/appendix/k6/results.json
```

- **Configuration**: 5 VUs, 30s duration (default script options).
- **Raw results file**: `docs/ta/finalize/appendix/k6/results.json`

- **Summary (high level)**:
  - **Total iterations**: 28
  - **Total requests**: 28
  - **Checks passed**: 100% (`status is 200`)
  - **Request failures**: 0% (`http_req_failed` = 0)
  - **Observed latency**: high — many requests measured multiple seconds of `http_req_duration` and `http_req_waiting` (see raw JSON for per-request timings).

- **Notes & recommendations**:
  - The target responded successfully but with large response times (several seconds). Investigate server-side bottlenecks (DB queries, external API calls, heavy rendering) for slow endpoints.
  - For repeatable profiling, run k6 from the application network (or from a colocated machine) and increase sample size (longer duration, more iterations) before deriving SLA conclusions.
  - I can generate simple charts from `results.json` (latency distribution, request timeline) if you want figures for the thesis appendix.

**End of benchmark summary**
Appendix: Performance Benchmarking (templates)

This appendix contains sample benchmark scripts and commands to measure response times for public and admin pages using `k6`.

1) Sample k6 script for public page (`docs/ta/finalize/appendix/scripts/public_test.js`):

```javascript
import http from 'k6/http';
import { sleep } from 'k6';

export let options = {
  vus: 50,
  duration: '30s',
};

export default function () {
  http.get('https://your-test-host.example/article/sample-slug');
  sleep(1);
}
```

2) Sample k6 script for admin page (`docs/ta/finalize/appendix/scripts/admin_test.js`):

```javascript
import http from 'k6/http';
import { sleep } from 'k6';

export let options = {
  vus: 20,
  duration: '30s',
};

export default function () {
  http.get('https://your-test-host.example/admin/dashboard');
  sleep(1);
}
```

Commands to run (install k6 first):
```bash
k6 run docs/ta/finalize/appendix/scripts/public_test.js --out json=docs/ta/finalize/appendix/perf_results/public_k6.json
k6 run docs/ta/finalize/appendix/scripts/admin_test.js --out json=docs/ta/finalize/appendix/perf_results/admin_k6.json
```

Include machine specs, Octane/FrankenPHP configuration, and exact URLs used. Paste JSON outputs into `perf_results/` and summarize p50/p95/p99 latencies in this file.
