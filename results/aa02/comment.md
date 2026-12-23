<!-- pairrun -->
## pairrun · ❔ 2 inconclusive · ✅ 23 passed

| | Flow · step | Metric | Base | PR | Change | Verdict |
|---|---|---|---|---|---|---|
| ❔ | items | LCP | 132 ms | 136 ms | +2% (+3 ms) (−3% … +16%) | Inconclusive |
| ❔ | items | FCP | 132 ms | 136 ms | +2% (+3 ms) (−3% … +16%) | Inconclusive |

ℹ️ TTFB in "home" fell with run order on PR only (τ −0.56), not on base: likely PR's own behaviour, such as something that grows with each run.

ℹ️ Stopped at 20 pairs: items · LCP was too noisy today to reach a verdict, even with 40 pairs.

<details><summary>23 passed · smallest change this run could catch</summary>

| | Flow · step | Metric | Change | Could catch |
|---|---|---|---|---|
| ✅ | home | LCP | −1% (−2 ms) (−7% … +4%) | 8.0% |
| ✅ | home | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | home | FCP | −1% (−2 ms) (−7% … +4%) | 10.0% |
| ✅ | home | TTFB | +1% (+1 ms) (±0% … +1%) | 10.0% |
| ✅ | home | Main-thread CPU | ±0% (±0 ms) (−3% … +3%) | 5.0% |
| ✅ | home | Server CPU | +1% (+1 ms) (±0% … +2%) | 10.0% |
| ✅ | home | Requests in all | 9, unchanged (every run) | any change in every run |
| ✅ | home | Queries in all | 475, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | items | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | items | TTFB | +3% (+3 ms) (+1% … +6%) | 10.0% |
| ✅ | items | Main-thread CPU | −1% (−1 ms) (−3% … +2%) | 5.0% |
| ✅ | items | Server CPU | +2% (+1 ms) (±0% … +4%) | 10.0% |
| ✅ | items | Requests in all | 8, unchanged (every run) | any change in every run |
| ✅ | items | Queries in all | 112, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | item | LCP | ±0% (±0 ms) (−8% … +9%) | 11.3% |
| ✅ | item | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | item | FCP | ±0% (±0 ms) (−8% … +9%) | 11.3% |
| ✅ | item | TTFB | −1% (−1 ms) (−4% … +1%) | 10.0% |
| ✅ | item | Main-thread CPU | −1% (−1 ms) (−3% … +1%) | 5.0% |
| ✅ | item | Server CPU | −1% (−1 ms) (−3% … ±0%) | 10.0% |
| ✅ | item | Requests in all | 10, unchanged (every run) | any change in every run |
| ✅ | item | Queries in all | 52, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | home | Memory growth | ±0.0 MB/loop (±0.0 … ±0.0); base ±0.0 MB/loop, PR ±0.0 MB/loop | 0.5 MB/loop |
</details>

<details><summary>How this was measured</summary>

20 pairs (checked at 20: too noisy today, more pairs wouldn't decide), alternating (base, PR, PR, base…) on one machine (GitHub-hosted, 4 vCPUs, Intel(R) Xeon(R) 6975P-C), one warm-up per side thrown away, fresh browser context every run. Browser: chromium 161.0.8219.4.
Base: `83fde70c01db6f7d64619230518ac7b490a77b54` at merge base `83fde70`; PR: `83fde70c01db6f7d64619230518ac7b490a77b54` at `83fde70`. Started with plain commands; the side not being measured was paused.
Server spans: SQLite queries from OpenTelemetry (the app's own OpenTelemetry).
Paired Wilcoxon + Hodges-Lehmann with a bootstrap interval; Holm-corrected for LCP and CLS, Benjamini-Hochberg for the rest.
Requests and errors are exact counts per flow step (each step waits until the network is quiet). A finding is reported only if it shows in every PR run and in no base run; a new error, in at least half of the PR runs and no base run.
Memory: "home" looped 6 times in one page (back to its start page through the app's own links), 5 runs per side; after each loop, garbage collection, then the JS heap. Growth per loop is the slope over loops 2–6; it warns when the PR grows more than base, significantly and by at least 0.5 MB per loop, and never blocks.
The diagnostic runs also recorded CPU profiles (a sample every 250 µs, browser and Node server). A function counts as slower when both PR runs spent more time in it than both base runs, by at least 5 ms and 20%; it explains a CPU result but never decides one. Those runs record coverage too, which keeps V8 from optimizing, so a function's times there are larger than in the timed runs: compare base's with the PR's.
Database queries are counted per flow step from the server spans above (and from Postgres's statement log for a Postgres database); a query's shape is its text with the values stripped. The time after a count (`24× · 14 ms`) is how long those queries kept the page waiting: each query's own time plus the wait until the next one, up to 10 ms.
A query is slower when its time per execution is at least 50% longer over the pairs (the interval's lower end) and costs at least 2 ms more per run; that warns, and blocks when Postgres's plan for it has a new full scan.
Took 4 min 2 s · raw samples: `result.json in the pairrun-results artifact`
</details>
