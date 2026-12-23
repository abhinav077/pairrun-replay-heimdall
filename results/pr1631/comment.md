<!-- pairrun -->
## pairrun · ❔ 1 inconclusive · ✅ 24 passed

| | Flow · step | Metric | Base | PR | Change | Verdict |
|---|---|---|---|---|---|---|
| ❔ | items | TTFB | 123 ms | 125 ms | +3% (+4 ms) (−4% … +12%) | Inconclusive |

<details><summary>24 passed · smallest change this run could catch</summary>

| | Flow · step | Metric | Change | Could catch |
|---|---|---|---|---|
| ✅ | home | LCP | −2% (−4 ms) (−10% … +9%) | 17.6% |
| ✅ | home | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | home | FCP | −2% (−4 ms) (−10% … +9%) | 17.6% |
| ✅ | home | TTFB | +4% (+8 ms) (−3% … +13%) | 14.0% |
| ✅ | home | Main-thread CPU | −1% (−1 ms) (−4% … +2%) | 5.0% |
| ✅ | home | Server CPU | ±0% (±0 ms) (−2% … +2%) | 10.0% |
| ✅ | home | Requests in all | 9, unchanged (every run) | any change in every run |
| ✅ | home | Queries in all | 473, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | items | LCP | −1% (−2 ms) (−10% … +7%) | 12.3% |
| ✅ | items | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | items | FCP | −1% (−2 ms) (−10% … +7%) | 12.3% |
| ✅ | items | Main-thread CPU | −2% (−1 ms) (−4% … +1%) | 8.1% |
| ✅ | items | Server CPU | +3% (+1 ms) (−1% … +8%) | 10.0% |
| ✅ | items | Requests in all | 8, unchanged (every run) | any change in every run |
| ✅ | items | Queries in all | 110, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | item | LCP | −3% (−6 ms) (−11% … +5%) | 12.1% |
| ✅ | item | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | item | FCP | −3% (−6 ms) (−11% … +5%) | 12.1% |
| ✅ | item | TTFB | −5% (−6 ms) (−15% … +7%) | 16.9% |
| ✅ | item | Main-thread CPU | +1% (+1 ms) (−1% … +3%) | 5.0% |
| ✅ | item | Server CPU | −4% (−2 ms) (−7% … −2%) | 10.0% |
| ✅ | item | Requests in all | 10, unchanged (every run) | any change in every run |
| ✅ | item | Queries in all | 50, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | home | Memory growth | ±0.0 MB/loop (±0.0 … ±0.0); base ±0.0 MB/loop, PR ±0.0 MB/loop | 0.5 MB/loop |
</details>

<details><summary>How this was measured</summary>

20 pairs (checked at 20: every blocking metric decided), alternating (base, PR, PR, base…) on one machine (GitHub-hosted, 4 vCPUs, AMD EPYC 9V45 96-Core Processor), one warm-up per side thrown away, fresh browser context every run. Browser: chromium 161.0.8219.4.
All flows ran: there's no flow coverage for this merge base yet (the warm workflow on the default branch records it).
Base: `5dbcbd014841ce228a9225ad92e727f943a94186` at merge base `5dbcbd0`; PR: `ed227710fa8c543778ab34904af523ccf48851b6` at `ed22771`. Started with plain commands; the side not being measured was paused.
Server spans: SQLite queries from OpenTelemetry (the app's own OpenTelemetry).
Paired Wilcoxon + Hodges-Lehmann with a bootstrap interval; Holm-corrected for LCP and CLS, Benjamini-Hochberg for the rest.
Requests and errors are exact counts per flow step (each step waits until the network is quiet). A finding is reported only if it shows in every PR run and in no base run; a new error, in at least half of the PR runs and no base run.
Memory: "home" looped 6 times in one page (back to its start page through the app's own links), 5 runs per side; after each loop, garbage collection, then the JS heap. Growth per loop is the slope over loops 2–6; it warns when the PR grows more than base, significantly and by at least 0.5 MB per loop, and never blocks.
The diagnostic runs also recorded CPU profiles (a sample every 250 µs, browser and Node server). A function counts as slower when both PR runs spent more time in it than both base runs, by at least 5 ms and 20%; it explains a CPU result but never decides one. Those runs record coverage too, which keeps V8 from optimizing, so a function's times there are larger than in the timed runs: compare base's with the PR's.
Database queries are counted per flow step from the server spans above (and from Postgres's statement log for a Postgres database); a query's shape is its text with the values stripped. The time after a count (`24× · 14 ms`) is how long those queries kept the page waiting: each query's own time plus the wait until the next one, up to 10 ms.
A query is slower when its time per execution is at least 50% longer over the pairs (the interval's lower end) and costs at least 2 ms more per run; that warns, and blocks when Postgres's plan for it has a new full scan.
Took 4 min 22 s · raw samples: `result.json in the pairrun-results artifact`
</details>
