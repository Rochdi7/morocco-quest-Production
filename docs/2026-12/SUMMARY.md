# December 2026 — DMC page-1 plan, keyword audit, GSC diagnosis

**Goal:** "dmc marrakech" on Google page 1 (positions 1–10). Full report: [`_archive/2026-12/dmc-first-page-and-keyword-audit-2026-12-10.md`](../_archive/2026-12/dmc-first-page-and-keyword-audit-2026-12-10.md).

## 10 Dec — findings
- **GSC (screenshot only, API still blocked by T-08):** clicks 27 (−36 %), impressions 2.32K (+20 %), CTR ≈ 1.2 % (was ≈ 2.2 %). Homepage = ~9 of the ~15 lost clicks; it has no non-brand rankings, so that is brand demand. Extra impressions come from new low positions (DMC EN/FR rebuilt 1 Dec). `/fr/dmc-marrakech` went 0 → 6 clicks.
- **Ranking "dmc marrakech":** #14 (25 Nov) → not in top 20 (1 Dec, SERP reshuffle) → not measured 10 Dec (Google CAPTCHA; SE Ranking expired 10 Nov). Semrush US: not in top 100.
- **Page 1 today (Semrush US):** 3 exact-match DMC domains, 4 third-party listings (Tripadvisor, Global DMC Partners, Visit Marrakech MICE directory, Instagram), 3 DMC sites. Authority Score 4–9 vs MQ 2 → small gap.
- **The page is not the problem** (3,000+ words, correct schema/hreflang/canonical, both URLs indexable and in sitemap). The gaps are GBP, listings, proof facts and links.
- **Volumes revised:** morocco travel packages 1900 → 590; morocco dmc 260 is a one-month spike (real ≈ 10–30); morocco travel agency KD 28 → 13 (easiest commercial win, `/about`); séminaire maroc 90 FR / KD 4 / CPC €30.8 added to FR DMC mapping; team building marrakech 110 FR.

## Done locally (not deployed)
- Sitemap: `/dmc-marrakech` and `/fr/dmc-marrakech` now get a real `lastmod` (newest date of their content file / Blade view). Test added; 72 tests pass.
- Keyword decisions recorded in [KEYWORD_MAP.md](../KEYWORD_MAP.md); tasks in [OPEN_TASKS.md](../OPEN_TASKS.md).

## 10 Dec — follow-up (approved items)
- Sitemap `lastmod` committed: `c7eb4cc` (not deployed).
- T-41 reviewed → on hold; the tag page is orphaned, noindex, has no backlinks; Semrush last saw it 6 Nov. See `_archive/2026-12/t41-tag-morocco-dmc-redirect-review.md`.
- A Google Maps place "Morocco Quest DMC" already exists → claim it, don't create one.
- Checklist for Mounir (FR, ready to send): [CHECKLIST_MOUNIR_DMC_2026-12.pdf](CHECKLIST_MOUNIR_DMC_2026-12.pdf) / .docx (builder: `_archive/2026-12/checklist-build/`).
- Ranking procedure: [`skills/dmc-rank-tracking.md`](../skills/dmc-rank-tracking.md); log [`DMC_RANK_LOG.csv`](../DMC_RANK_LOG.csv). B1 = not in Semrush top 100 in US/UK/FR for MQ (EN + FR) or Local Morocco Tours.

## Semrush usage
This project: 1,120 units on 10 Dec (39,670 → 36,440 overall). The other 2,110 units were spent at the same time by two other Claude Code sessions sharing the user-level Semrush key (Local Morocco Tours projects: 10 + 2,100, 16:57–17:15 UTC). Failed / no-data calls cost 0. Data: [`_archive/2026-12/semrush-keywords-2026-12-10.csv`](../_archive/2026-12/semrush-keywords-2026-12-10.csv).

## Deploy prep
`c7eb4cc` runbook (diff, impact, smoke test, rollback): `_archive/2026-12/deploy-c7eb4cc-runbook.md`. Not deployed.

## Milestones
M0 baseline 20 Dec · M1 GBP + listings 15 Jan (top 20 ×3) · M2 proof + 8–10 links 28 Feb (top 15) · M3 30 Apr (top 10 in ≥ 2/3 runs).
