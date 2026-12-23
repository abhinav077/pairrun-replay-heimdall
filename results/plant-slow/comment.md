<!-- pairrun -->
## pairrun · ⛔ 1 regression · ⚠️ 2 warnings · ✅ 22 passed

| | Flow · step | Metric | Base | PR | Change | Verdict |
|---|---|---|---|---|---|---|
| ⛔ | item | LCP | 252 ms | 320 ms | +28% (+70 ms) (+23% … +33%) | Regression |
| ⚠️ | item | FCP | 252 ms | 320 ms | +28% (+70 ms) (+23% … +33%) | Slower |
| ⚠️ | item | TTFB | 156 ms | 232 ms | +49% (+76 ms) (+48% … +50%) | Slower |

📍 **item** · LCP +28% (+70 ms) (+23% … +33%), FCP, TTFB → `app/Http/Controllers/ItemController.php:198` *(likely)*, near line 194

🖼️ **item:** LCP element `div#appimage > img` · `/img/heimdall-icon-small.png` (base: `div#appimage > img` · `/img/heimdall-icon-small.png`)

🐢 **item** · slower on the server: `GET /items/{item}/edit` (`ItemController::edit`, `app/Http/Controllers/ItemController.php:194`) 154 ms → 230 ms

<details><summary>22 passed · smallest change this run could catch</summary>

| | Flow · step | Metric | Change | Could catch |
|---|---|---|---|---|
| ✅ | home | LCP | +3% (+9 ms) (±0% … +5%) | 5.0% |
| ✅ | home | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | home | FCP | +3% (+9 ms) (±0% … +5%) | 10.0% |
| ✅ | home | TTFB | ±0% (±0 ms) (−1% … +1%) | 10.0% |
| ✅ | home | Main-thread CPU | ±0% (±0 ms) (−3% … +4%) | 5.0% |
| ✅ | home | Server CPU | ±0% (±0 ms) (−1% … +1%) | 10.0% |
| ✅ | home | Requests in all | 9, unchanged (every run) | any change in every run |
| ✅ | home | Queries in all | 475, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | items | LCP | −5% (−12 ms) (−10% … −1%) | 7.1% |
| ✅ | items | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | items | FCP | −5% (−12 ms) (−10% … −1%) | 10.0% |
| ✅ | items | TTFB | ±0% (±0 ms) (−2% … +1%) | 10.0% |
| ✅ | items | Main-thread CPU | −2% (−2 ms) (−3% … +1%) | 5.0% |
| ✅ | items | Server CPU | +2% (+1 ms) (−2% … +6%) | 10.0% |
| ✅ | items | Requests in all | 8, unchanged (every run) | any change in every run |
| ✅ | items | Queries in all | 112, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | item | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | item | Main-thread CPU | −1% (−1 ms) (−3% … +2%) | 5.0% |
| ✅ | item | Server CPU | +1% (+1 ms) (−2% … +4%) | 10.0% |
| ✅ | item | Requests in all | 10, unchanged (every run) | any change in every run |
| ✅ | item | Queries in all | 52, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | home | Memory growth | ±0.0 MB/loop (±0.0 … ±0.0); base ±0.0 MB/loop, PR ±0.0 MB/loop | 0.5 MB/loop |
</details>

<details><summary>Screenshots of the slower flows</summary>

In the results folder, next to result.json:

- item · open: base `diagnostics/item-base-134.step-1.png`, PR `diagnostics/item-pr-135.step-1.png`
</details>

<details><summary>How this was measured</summary>

20 pairs (checked at 20: every blocking metric decided), alternating (base, PR, PR, base…) on one machine (GitHub-hosted, 4 vCPUs, AMD EPYC 7763 64-Core Processor), one warm-up per side thrown away, fresh browser context every run. Browser: chromium 161.0.8219.4.
All flows ran: there's no flow coverage for this merge base yet (the warm workflow on the default branch records it).
Base: `83fde70c01db6f7d64619230518ac7b490a77b54` at merge base `83fde70`; PR: `4c58fed315c988e2bbfe324e76f2857c06660fe4` at `4c58fed`. Started with plain commands; the side not being measured was paused.
Server spans: SQLite queries from OpenTelemetry (the app's own OpenTelemetry).
Paired Wilcoxon + Hodges-Lehmann with a bootstrap interval; Holm-corrected for LCP and CLS, Benjamini-Hochberg for the rest.
Requests and errors are exact counts per flow step (each step waits until the network is quiet). A finding is reported only if it shows in every PR run and in no base run; a new error, in at least half of the PR runs and no base run.
Memory: "home" looped 6 times in one page (back to its start page through the app's own links), 5 runs per side; after each loop, garbage collection, then the JS heap. Growth per loop is the slope over loops 2–6; it warns when the PR grows more than base, significantly and by at least 0.5 MB per loop, and never blocks.
The diagnostic runs also recorded CPU profiles (a sample every 250 µs, browser and Node server). A function counts as slower when both PR runs spent more time in it than both base runs, by at least 5 ms and 20%; it explains a CPU result but never decides one. Those runs record coverage too, which keeps V8 from optimizing, so a function's times there are larger than in the timed runs: compare base's with the PR's.
Database queries are counted per flow step from the server spans above (and from Postgres's statement log for a Postgres database); a query's shape is its text with the values stripped. The time after a count (`24× · 14 ms`) is how long those queries kept the page waiting: each query's own time plus the wait until the next one, up to 10 ms.
A query is slower when its time per execution is at least 50% longer over the pairs (the interval's lower end) and costs at least 2 ms more per run; that warns, and blocks when Postgres's plan for it has a new full scan.
Took 4 min 50 s · raw samples: `result.json in the pairrun-results artifact`
</details>
