# Semrush API usage — 13 Dec 2026

**Integration:** `semrush-api` MCP server (user-level key, shared by every Claude Code session on this machine — Local Morocco Tours and CodeSommet sessions were spending from the same balance today). Reports used: `phrase_these` (10 units per returned line), `phrase_organic` (10 units per line). History reports (`display_date`) are not on this plan.

## Reused (0 units)
| Data | Source |
|---|---|
| 211 US keywords (Sept) | `C:/Users/ASUS/Downloads/mounir keywords.xlsx` (now preserved inside `MASTER_KEYWORD_DATABASE.csv`) |
| 18 DMC keywords (Nov) | `_archive/2026-11/dmc-marrakech-benchmarking/04-keyword-semantic-research.csv` |
| 65 keyword rows US/UK/FR, MQ rankings, page-1 SERPs for "dmc marrakech" and "morocco dmc", backlink overviews (10 Dec) | `_archive/2026-12/semrush-keywords-2026-12-10.csv` + audit report |
| Competitor domain data | Nov reports 02, 03, 07, 12–14 |

Not re-queried: anything already measured on 10 Dec (DMC terms US/UK/FR, private/luxury/desert tours US/UK, morocco travel agency, FR terms), MQ's own `resource_organic` (no change expected in 3 days), competitor domain reports.

## Calls made today
| # | Report | Database | Lines | Units | Balance after | Raw file |
|---|---|---|---:|---:|---:|---|
| 1 | phrase_these (75 keywords: missing B2B terms, festivals, eclipse, desert, destinations, packages) | us | 61 | 610 | 30,650 | `evidence/semrush/01-phrase_these-us-2026-12-13.csv` |
| 2 | phrase_these (25 core commercial) | uk | 25 | 250 | 29,910 | `…/02-phrase_these-uk-2026-12-13.csv` |
| 3 | phrase_these (22 core commercial + DMC) | ca | 22 | 220 | 29,690 | `…/03-phrase_these-ca-2026-12-13.csv` |
| 4 | phrase_these (21 core commercial + DMC) | au | 21 | 210 | 29,480 | `…/04-phrase_these-au-2026-12-13.csv` |
| 5 | phrase_organic "private morocco tours" top 10 | us | 10 | 100 | 28,780 | `…/05-phrase_organic-2026-12-13.csv` |
| 6 | phrase_organic "luxury morocco holidays" top 10 | uk | 10 | 100 | 28,680 | same file |
| 7 | phrase_organic "solar eclipse 2027 tours" | us | — | 0 (tool error, no data) | — | — |
| | **Total this project** | | | **1,490** | | |

The balance fell by more than 100 between calls 4 and 5 (29,480 → 28,780 after a 100-unit call): the other sessions sharing the key spent ~600 units in between. **Balance last seen: 28,680 units.** No credits were bought.

Keywords sent but absent from the response (no Semrush data, cost 0): e.g. morocco incoming tour operator, ground handling morocco, morocco ground handler, incentive trips morocco, corporate travel morocco, luxury dmc morocco, corporate retreat morocco/marrakech, marrakech destination management company, morocco tour operator for travel agents, morocco festivals 2027, fes festival of world sacred music 2027, gnawa museum marrakech, morocco honeymoon packages UK variants.

## Free sources used instead of Semrush
- **Google Search Console** (real data): 12-month / 3-month / 28-day pulls for `https://morocco-quest.com/` only, property passed explicitly → `evidence/gsc/gsc-2026-12-13.json` (script `gsc_pull_kw.py`).
- **Live crawl** of the 84 sitemap URLs and status probes of 52 legacy URLs (`evidence/site/`).

## Next time
Re-use `MASTER_KEYWORD_DATABASE.csv` first. Worth paying for later: the M0 baseline does not need Semrush (GSC + manual); a Semrush Position Tracking project (7 DMC keywords, proposed 10 Dec) would replace one-off SERP calls.
