<!-- pairrun -->
## pairrun · ❔ 1 inconclusive · ✅ 24 passed

| | Flow · step | Metric | Base | PR | Change | Verdict |
|---|---|---|---|---|---|---|
| ❔ | home | Main-thread CPU | 61 ms | 63 ms | +2% (+1 ms) (±0% … +7%) | Inconclusive |

ℹ️ 1 pair left out: the CPU speed check just before it was more than 20% off this run's usual speed, so the machine was busy with something else.

<details><summary>24 passed · smallest change this run could catch</summary>

| | Flow · step | Metric | Change | Could catch |
|---|---|---|---|---|
| ✅ | home | LCP | +2% (+4 ms) (−5% … +6%) | 8.6% |
| ✅ | home | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | home | FCP | +2% (+4 ms) (−5% … +6%) | 10.0% |
| ✅ | home | TTFB | ±0% (±0 ms) (−4% … +4%) | 10.0% |
| ✅ | home | Server CPU | ±0% (±0 ms) (−2% … +2%) | 10.0% |
| ✅ | home | Requests in all | 9, unchanged (every run) | any change in every run |
| ✅ | home | Queries in all | 473, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | items | LCP | ±0% (±0 ms) (−6% … +8%) | 11.1% |
| ✅ | items | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | items | FCP | ±0% (±0 ms) (−6% … +8%) | 11.1% |
| ✅ | items | TTFB | −5% (−6 ms) (−11% … +3%) | 10.0% |
| ✅ | items | Main-thread CPU | −2% (−1 ms) (−5% … +1%) | 5.0% |
| ✅ | items | Server CPU | −1% (±0 ms) (−4% … +3%) | 10.0% |
| ✅ | items | Requests in all | 8, unchanged (every run) | any change in every run |
| ✅ | items | Queries in all | 110, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | item | LCP | +2% (+4 ms) (−3% … +8%) | 8.2% |
| ✅ | item | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | item | FCP | +2% (+4 ms) (−3% … +8%) | 10.0% |
| ✅ | item | TTFB | +3% (+3 ms) (−3% … +9%) | 10.0% |
| ✅ | item | Main-thread CPU | ±0% (±0 ms) (−2% … +3%) | 5.0% |
| ✅ | item | Server CPU | −1% (±0 ms) (−4% … +3%) | 10.0% |
| ✅ | item | Requests in all | 10, unchanged (every run) | any change in every run |
| ✅ | item | Queries in all | 50, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | home | Memory growth | ±0.0 MB/loop (±0.0 … ±0.0); base ±0.0 MB/loop, PR ±0.0 MB/loop | 0.5 MB/loop |
</details>

<details><summary>How this was measured</summary>

30 pairs (checked at 20 and 30: every blocking metric decided), alternating (base, PR, PR, base…) on one machine (GitHub-hosted, 4 vCPUs, AMD EPYC 9V45 96-Core Processor), one warm-up per side thrown away, fresh browser context every run. Browser: chromium 161.0.8219.4.
All flows ran: there's no flow coverage for this merge base yet (the warm workflow on the default branch records it).
Base: `ca8e9022d9c370e8ec0e8fee7fbe31179a04b2a8` at merge base `ca8e902`; PR: `d50a5ba8e147c2340d96d7abde5bd21ce251a229` at `d50a5ba`. Started with plain commands; the side not being measured was paused.
Server spans: SQLite queries from OpenTelemetry (the app's own OpenTelemetry).
Paired Wilcoxon + Hodges-Lehmann with a bootstrap interval; Holm-corrected for LCP and CLS, Benjamini-Hochberg for the rest.
Requests and errors are exact counts per flow step (each step waits until the network is quiet). A finding is reported only if it shows in every PR run and in no base run; a new error, in at least half of the PR runs and no base run.
Memory: "home" looped 6 times in one page (back to its start page through the app's own links), 5 runs per side; after each loop, garbage collection, then the JS heap. Growth per loop is the slope over loops 2–6; it warns when the PR grows more than base, significantly and by at least 0.5 MB per loop, and never blocks.
The diagnostic runs also recorded CPU profiles (a sample every 250 µs, browser and Node server). A function counts as slower when both PR runs spent more time in it than both base runs, by at least 5 ms and 20%; it explains a CPU result but never decides one. Those runs record coverage too, which keeps V8 from optimizing, so a function's times there are larger than in the timed runs: compare base's with the PR's.
Database queries are counted per flow step from the server spans above (and from Postgres's statement log for a Postgres database); a query's shape is its text with the values stripped. The time after a count (`24× · 14 ms`) is how long those queries kept the page waiting: each query's own time plus the wait until the next one, up to 10 ms.
A query is slower when its time per execution is at least 50% longer over the pairs (the interval's lower end) and costs at least 2 ms more per run; that warns, and blocks when Postgres's plan for it has a new full scan.
Took 5 min 46 s · raw samples: `result.json in the pairrun-results artifact`
</details>
