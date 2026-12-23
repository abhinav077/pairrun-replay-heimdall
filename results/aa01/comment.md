<!-- pairrun -->
## pairrun · ✅ 22 passed

ℹ️ TTFB in "item" fell with run order on base only (τ −0.52), not on PR: likely base's own behaviour, such as something that grows with each run.

<details><summary>22 passed · smallest change this run could catch</summary>

| | Flow · step | Metric | Change | Could catch |
|---|---|---|---|---|
| ✅ | home | LCP | −2% (−4 ms) (−6% … +2%) | 7.1% |
| ✅ | home | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | home | FCP | −2% (−4 ms) (−6% … +2%) | 10.0% |
| ✅ | home | TTFB | +1% (+1 ms) (±0% … +2%) | 10.0% |
| ✅ | home | Main-thread CPU | −1% (−1 ms) (−4% … +1%) | 5.0% |
| ✅ | home | Server CPU | ±0% (±0 ms) (−1% … +1%) | 10.0% |
| ✅ | home | Requests in all | 9, unchanged (every run) | any change in every run |
| ✅ | items | LCP | ±0% (±0 ms) (−6% … +7%) | 9.9% |
| ✅ | items | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | items | FCP | ±0% (±0 ms) (−6% … +7%) | 10.0% |
| ✅ | items | TTFB | ±0% (±0 ms) (−3% … +4%) | 10.0% |
| ✅ | items | Main-thread CPU | −2% (−1 ms) (−4% … ±0%) | 5.0% |
| ✅ | items | Server CPU | +1% (±0 ms) (−1% … +3%) | 10.0% |
| ✅ | items | Requests in all | 8, unchanged (every run) | any change in every run |
| ✅ | item | LCP | −2% (−4 ms) (−11% … +4%) | 12.5% |
| ✅ | item | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | item | FCP | −2% (−4 ms) (−11% … +4%) | 12.5% |
| ✅ | item | TTFB | ±0% (±0 ms) (−4% … +3%) | 11.9% |
| ✅ | item | Main-thread CPU | −1% (±0 ms) (−2% … +1%) | 5.0% |
| ✅ | item | Server CPU | +1% (±0 ms) (−1% … +4%) | 10.0% |
| ✅ | item | Requests in all | 10, unchanged (every run) | any change in every run |
| ✅ | home | Memory growth | ±0.0 MB/loop (±0.0 … ±0.0); base ±0.0 MB/loop, PR ±0.0 MB/loop | 0.5 MB/loop |
</details>

<details><summary>How this was measured</summary>

20 pairs (checked at 20: every blocking metric decided), alternating (base, PR, PR, base…) on one machine (GitHub-hosted, 4 vCPUs, Intel(R) Xeon(R) 6975P-C), one warm-up per side thrown away, fresh browser context every run. Browser: chromium 161.0.8219.4.
Base: `ea7d7932921320a29758114bfc0c95d656395ee3` at merge base `ea7d793`; PR: `ea7d7932921320a29758114bfc0c95d656395ee3` at `ea7d793`. Started with plain commands; the side not being measured was paused.
Paired Wilcoxon + Hodges-Lehmann with a bootstrap interval; Holm-corrected for LCP and CLS, Benjamini-Hochberg for the rest.
Requests and errors are exact counts per flow step (each step waits until the network is quiet). A finding is reported only if it shows in every PR run and in no base run; a new error, in at least half of the PR runs and no base run.
Memory: "home" looped 6 times in one page (back to its start page through the app's own links), 5 runs per side; after each loop, garbage collection, then the JS heap. Growth per loop is the slope over loops 2–6; it warns when the PR grows more than base, significantly and by at least 0.5 MB per loop, and never blocks.
The diagnostic runs also recorded CPU profiles (a sample every 250 µs, browser and Node server). A function counts as slower when both PR runs spent more time in it than both base runs, by at least 5 ms and 20%; it explains a CPU result but never decides one. Those runs record coverage too, which keeps V8 from optimizing, so a function's times there are larger than in the timed runs: compare base's with the PR's.
Took 4 min 1 s · raw samples: `result.json in the pairrun-results artifact`
</details>
