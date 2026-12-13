# Existing keyword audit (13 Dec 2026)

**Inputs read (not summaries):** `docs/KEYWORD_MAP.md` (current map), `_archive/2026-09/seo-fix/KEYWORD_MAP.md` (Sept map, 211 Semrush US keywords — `mounir keywords.xlsx`), `_archive/2026-10/seo-audit-2026-10-14/KEYWORD-MAP.csv`, `_archive/2026-11/dmc-marrakech-benchmarking/04-keyword-semantic-research.csv`, `_archive/2026-12/semrush-keywords-2026-12-10.csv`, `_archive/2026-12/dmc-first-page-and-keyword-audit-2026-12-10.md`, `_archive/2026-12/gsc-diagnosis-2026-12-10.md`, `DMC_RANK_LOG.csv`, plus a fresh GSC pull (12 months to 11 Dec) and today's Semrush batches. All of them are kept unchanged; the merged dataset is `MASTER_KEYWORD_DATABASE.csv` (429 rows, 292 keywords, each with its source and date).

**Data labels:** *GSC* = real Google data. *Semrush* = estimate. *Manual* = live Google checks from Nov (historical, not current).

## Verdict per primary keyword

| Page | Primary keyword | Class | Evidence | Note |
|---|---|---|---|---|
| `/dmc-marrakech` | dmc marrakech | **KEEP** | Semrush 30 US / 20 UK / 10 CA, KD 7. GSC 12 m: 341 impr, 17 clicks, pos 19.4 — the site's best non-brand B2B query. Manual: #35 (Aug) → #14 (25 Nov) | Hold title/content until the M0 check (20 Dec); rebuilt 1 Dec |
| `/dmc-marrakech` | morocco dmc / dmc morocco (secondary) | **KEEP & EXPAND** (as secondary only) | GSC 12 m: dmc morocco 224 impr pos 41.6; morocco dmc 125 impr pos 30.6. Semrush: morocco dmc 260 US is a one-month spike (real ≈ 10–30); 30 UK / 20 CA / 20 AU | Already in title. Grows with authority, not with a new page |
| `/fr/dmc-marrakech` | dmc marrakech (FR) | **MONITOR** (no change) | GSC pos 16.0 in Morocco, 4 clicks / 28 d — best DMC result | Conflicts with "English only"; owner decision |
| `/destination-management-company` | what is a dmc | **KEEP & IMPROVE** | 480 US / KD 16; also #44 US for "morocco destination management company" (260) | Add a factual "how to choose a DMC in Morocco" checklist after M0 |
| `/meetings-conventions-management` | mice marrakech | **KEEP** | mice morocco 20 US | — |
| `/team-building-marrakech` | team building marrakech | **KEEP** | 40 US / 110 FR; #18 US (Sep) | — |
| PCO / events / sustainable / 360 pages | as mapped | **KEEP** (protect) | #1 / #5 / #3 in Sept manual checks | Don't touch |
| `/` | morocco tours | **KEEP** | 2,900 US / 1,900 UK / 1,600 AU / 1,000 CA; KD 17–38. Not in top 100 (Semrush US) | Long-term head term; homepage file has uncommitted user work |
| `/` | private morocco tours (secondary) | **KEEP** | 260 US / 90 UK / 70 CA / 70 AU | SERP = specialist operators (winnable type) |
| `/tours` | morocco travel packages | **KEEP** | 590 US / 390 UK (KD 16); GSC pos 7.8 (3 m) | Best-ranked hub; don't touch |
| `/tours/type/multi-day` | 5 day morocco tour → **multi-day tours in morocco** | **KEEP & IMPROVE** | GSC: "multi-day tours in morocco" 265 impr pos 16.8 (Semrush shows 0 — GSC proves demand) | Comparison table added 13 Dec |
| `/experiences` | things to do in morocco | **MONITOR** | 4,400 / KD 10, but product grid vs listicle SERP | Oct audit: move the intent to the "top 10" blog post |
| `…/category/day-trips` | day trips from marrakech | **KEEP & EXPAND** | 480 US / **1,000 UK**; marrakech excursions 880 UK | "excursions" added to description; table added |
| `…/category/city-tours` | casablanca city tour → **city tours in morocco** | **KEEP & IMPROVE** | GSC "city tours in morocco" 318 impr pos 34 | Table added; hidden text removed |
| `…/category/food-culinary-tours` | marrakech food tour | **EXPAND** | morocco food tour 210 US (KD 20) | Next round: add to description |
| `…/category/wellness-experiences` | hammam marrakech | **KEEP** | 480 / 26 | — |
| Balloon product | hot air balloon marrakech | **KEEP** | **2,400 UK** / 480 US | UK priority |
| Sahara 5-day product | sahara desert tours from marrakech | **KEEP & IMPROVE** | 170 / KD 15; GSC 373 impr pos 28 (3 m) | Old URL (244 impr) now 301s |
| `/about` | morocco travel agency | **KEEP** | 140 US / **KD 13** | Easiest commercial KD |
| `/about` | licensed tour operator morocco (secondary) | **REPLACE** → morocco tour companies (110 / 20) | Decided 10 Dec; waits on licence proof (T-24) | — |
| `/faq` | is morocco safe | **MERGE** into the safety blog post | Two pages answer one question | FAQ should link to the post |
| `/blog` | morocco travel guide | **KEEP** | 880 / 38 | — |
| Festivals post | (none recorded) | **EXPAND** → festivals in morocco / fes festival of world sacred music | 673 clicks in 12 m, now pos 32 | Refresh for 2027 |
| Eclipse post | (none recorded) | **EXPAND** → solar eclipse 2027 morocco / tours | 2,227 impr, pos 9.2 | Time-bound to Aug 2027 |
| `/dmc-marrakech` | incoming / receptive / ground-handler terms | **REPLACE as targets** (keep as wording) | 0 / no data in US, UK | Decided 10 Dec; still 0 today |

## Replacements proposed (evidence)

| Existing | Proposed | URL | Volume / KD | Intent | Ranking | Reason |
|---|---|---|---|---|---|---|
| licensed tour operator morocco | morocco tour companies | `/about` | 110 US / 20 | commercial | none | Existing term has no volume and the licence claim is unproven (T-24). Already decided 10 Dec. |
| incoming / receptive / ground handler morocco | — (wording only) | `/dmc-marrakech` | 0 US / 0 UK | B2B | none | No measurable demand; keep the words for relevance. |

No other replacement is justified: every other primary either ranks, has the best available volume/KD for the page's intent, or is too recent to judge.

## Merge / cannibalisation
| Pages | Query | Evidence | Action |
|---|---|---|---|
| `/faq` vs safety blog | is morocco safe | both target it | MERGE (FAQ links to post) |
| Two luxury-desert blog posts | luxury desert tours | 77 impr pos 47 vs 53 impr pos 24.7 | MONITOR; merge if both stay > 20 |
| `/tours/type/one-day` vs `/activities/category/day-trips` vs `/experiences` | day trips | 3 hubs for one intent (Oct audit, O-3) | Owner decision pending |
| `/dmc-marrakech` vs `/destination-management-company` | destination management company morocco | GSC: only the hub gets impressions (pos 51–57) | No conflict today; keep the explainer informational |
| EN vs FR DMC pages | dmc marrakech | hreflang + self-canonicals; Google picks FR for Morocco, EN elsewhere | No cannibalisation |

## Never change without new evidence
dmc marrakech (primary of `/dmc-marrakech`), the `/dmc-marrakech` URL, the PCO / events / sustainable pages, `/tours` title, product titles that already match their query (balloon, Sahara 5-day, imperial cities).
