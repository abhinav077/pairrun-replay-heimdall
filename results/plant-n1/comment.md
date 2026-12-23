<!-- pairrun -->
## pairrun · ⛔ 1 regression · ⚠️ 1 warning · ❔ 5 inconclusive · ✅ 19 passed

| | Flow · step | Metric | Base | PR | Change | Verdict |
|---|---|---|---|---|---|---|
| ⛔ | items · open | Database | 0× | 40× · 6 ms | `select count(*) as "aggregate" from "items" inner join "item_tag" on "items"."id" = "item_tag"."tag_id" where "item_t … ull and ("user_id" = ? or "user_id" = ?)` · during `GET /items` | N+1 queries (SQLite) |
| ⚠️ | items | Server CPU | 62 ms | 68 ms | +10% (+6 ms) (+6% … +13%) | Slower |
| ❔ | items | LCP | 184 ms | 196 ms | +4% (+8 ms) (−5% … +19%) | Inconclusive |
| ❔ | items | FCP | 184 ms | 196 ms | +4% (+8 ms) (−5% … +19%) | Inconclusive |
| ❔ | item | LCP | 196 ms | 200 ms | +4% (+9 ms) (±0% … +11%) | Inconclusive |
| ❔ | item | FCP | 196 ms | 200 ms | +4% (+9 ms) (±0% … +11%) | Inconclusive |
| ❔ | item | TTFB | 128 ms | 132 ms | +4% (+5 ms) (−1% … +11%) | Inconclusive |

📍 **items · open** · N+1 queries (SQLite) `select count(*) as "aggregate" from "items" inner join "item_tag" on "items"."id" = "item_tag"."tag_id" where "item_tag"."item_id" = ? and "pinned" = ? and "it…` → `app/Http/Controllers/ItemController.php:171` *(in your diff)*

ℹ️ 1 pair left out: the CPU speed check just before it was more than 20% off this run's usual speed, so the machine was busy with something else.

<details><summary>19 passed · smallest change this run could catch</summary>

| | Flow · step | Metric | Change | Could catch |
|---|---|---|---|---|
| ✅ | home | LCP | +1% (+3 ms) (−6% … +7%) | 10.4% |
| ✅ | home | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | home | FCP | +1% (+3 ms) (−6% … +7%) | 10.4% |
| ✅ | home | TTFB | −3% (−5 ms) (−6% … +1%) | 10.2% |
| ✅ | home | Main-thread CPU | ±0% (±0 ms) (−4% … +4%) | 5.1% |
| ✅ | home | Server CPU | ±0% (±0 ms) (−2% … +2%) | 10.0% |
| ✅ | home | Requests in all | 9, unchanged (every run) | any change in every run |
| ✅ | home | Queries in all | 475, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | items | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | items | TTFB | +5% (+6 ms) (−4% … +15%) | 16.0% |
| ✅ | items | Main-thread CPU | −3% (−2 ms) (−6% … ±0%) | 7.3% |
| ✅ | items | Requests in all | 8, unchanged (every run) | any change in every run |
| ✅ | items | Queries in all | 112 → 152 (see the table above) | +5 queries or +20% in a step, in every run |
| ✅ | item | CLS | ±0.000 (±0.000 … ±0.000) | 0.020 |
| ✅ | item | Main-thread CPU | +1% (+1 ms) (−2% … +4%) | 5.0% |
| ✅ | item | Server CPU | ±0% (±0 ms) (−4% … +4%) | 10.0% |
| ✅ | item | Requests in all | 10, unchanged (every run) | any change in every run |
| ✅ | item | Queries in all | 52, unchanged (every run) | +5 queries or +20% in a step, in every run |
| ✅ | home | Memory growth | ±0.0 MB/loop (±0.0 … ±0.0); base ±0.0 MB/loop, PR ±0.0 MB/loop | 0.5 MB/loop |
</details>

<details><summary>Screenshots of the slower flows</summary>

In the results folder, next to result.json:

- items · open: base `diagnostics/items-base-130.step-1.png`, PR `diagnostics/items-pr-131.step-1.png`
</details>

<details><summary>How this was measured</summary>

20 pairs (checked at 20: a blocking regression found, so more pairs could only add detail), alternating (base, PR, PR, base…) on one machine (GitHub-hosted, 4 vCPUs, AMD EPYC 9V45 96-Core Processor), one warm-up per side thrown away, fresh browser context every run. Browser: chromium 161.0.8219.4.
All flows ran: there's no flow coverage for this merge base yet (the warm workflow on the default branch records it).
Base: `83fde70c01db6f7d64619230518ac7b490a77b54` at merge base `83fde70`; PR: `f009d8a72a76cbc0d66e261dee6ecb6edd03e633` at `f009d8a`. Started with plain commands; the side not being measured was paused.
Server spans: SQLite queries from OpenTelemetry (the app's own OpenTelemetry).
Paired Wilcoxon + Hodges-Lehmann with a bootstrap interval; Holm-corrected for LCP and CLS, Benjamini-Hochberg for the rest.
Requests and errors are exact counts per flow step (each step waits until the network is quiet). A finding is reported only if it shows in every PR run and in no base run; a new error, in at least half of the PR runs and no base run.
Memory: "home" looped 6 times in one page (back to its start page through the app's own links), 5 runs per side; after each loop, garbage collection, then the JS heap. Growth per loop is the slope over loops 2–6; it warns when the PR grows more than base, significantly and by at least 0.5 MB per loop, and never blocks.
The diagnostic runs also recorded CPU profiles (a sample every 250 µs, browser and Node server). A function counts as slower when both PR runs spent more time in it than both base runs, by at least 5 ms and 20%; it explains a CPU result but never decides one. Those runs record coverage too, which keeps V8 from optimizing, so a function's times there are larger than in the timed runs: compare base's with the PR's.
Database queries are counted per flow step from the server spans above (and from Postgres's statement log for a Postgres database); a query's shape is its text with the values stripped. The time after a count (`24× · 14 ms`) is how long those queries kept the page waiting: each query's own time plus the wait until the next one, up to 10 ms.
A query is slower when its time per execution is at least 50% longer over the pairs (the interval's lower end) and costs at least 2 ms more per run; that warns, and blocks when Postgres's plan for it has a new full scan.
Took 4 min 30 s · raw samples: `result.json in the pairrun-results artifact`
</details>
