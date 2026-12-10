# Ranking measurement — "dmc marrakech"

Repeatable procedure. Results go in [`docs/DMC_RANK_LOG.csv`](../DMC_RANK_LOG.csv), one row per date × method × market × query.

## Scope
| Item | Values |
|---|---|
| Queries | `dmc marrakech` (main); `marrakech dmc`, `morocco dmc`, `dmc morocco` (EN support); `dmc maroc`, `séminaire marrakech` (FR support) |
| Markets | US (en), UK (en), France (fr). Morocco (gl=ma, en + fr) recorded separately as historical context |
| Domains | morocco-quest.com — EN `/dmc-marrakech` and FR `/fr/dmc-marrakech` in separate columns; www.local-morocco-tours.com (position only) |
| Also record | Map pack shown? MQ in it? AI Overview shown? MQ cited? Which MQ URL ranks |

## Rules
- **No automated Google scraping and no CAPTCHA bypass.** The old Playwright scraper in `scripts/serp-audit/` must not be used for tracking.
- Local Morocco Tours: public ranking positions only. Never query its Search Console property.
- Do not change the DMC title, meta description, URL or copy because of a single measurement. Act on the median of 3.

## Methods (in order of preference)
1. **Semrush Position Tracking** (needs approval to create the project; uses the plan's tracked-keyword quota + ~100 API units per keyword per read). Project morocco-quest.com, one campaign with three targets (Google desktop US / UK / France), competitor `www.local-morocco-tours.com`. Read weekly in the web interface; `tracking_position_organic` + `tracking_landing_pages_organic` (EN vs FR URL) through the API monthly. Quota below.
2. **Google Search Console** (after T-08): Performance → Query *exactly* `dmc marrakech` → Countries (US, UK, France) → Pages tab. Record average position and impressions per page for the last 7 days. MQ only.
3. **Manual check by a person** (allowed: a human search, not a bot): signed-out private window, one query at a time, with `&gl=us&hl=en`, `&gl=gb&hl=en` or `&gl=fr&hl=fr` added to the Google URL, scroll pages 1–2, save a screenshot. If the person has a Google Ads account, the **Ad Preview and Diagnosis** tool gives the same result for a chosen country without personalisation. Note: `gl` is an approximation of the country.
4. **Semrush keyword snapshot** (`resource_organic`, filter keyword contains "dmc", per database): cheap, but the database updates irregularly; use it as a monthly cross-check, not for the 3 baseline runs.

## Semrush Position Tracking — quota (proposal, not created)
Quota rule: 1 tracked keyword = 1 keyword × 1 location × 1 device. Competitors (up to 20) use no keyword quota. One campaign per project; extra locations are added as targets.

| Setup | Keywords × markets | Quota |
|---|---|---|
| Minimum | `dmc marrakech` × US-en, UK-en, FR-fr (desktop) | **3** |
| **Recommended (smallest useful)** | minimum + `morocco dmc` × US, UK + `dmc maroc` × FR + `séminaire marrakech` × FR | **7** |
| Optional | + `dmc marrakech` × Morocco-en, Morocco-fr (the market of the Nov checks) | 9 |

Competitors (free): `www.local-morocco-tours.com`, `dmc-marrakech.com`, `dmcmarrakech.com`, `your-morocco-dmc.com`, `visitmoroccodmc.com`. EN vs FR URL comes from the landing-pages view (no extra quota).
API cost: `tracking_position_organic` = 100 units per tracked keyword per read → 7 keywords ≈ 700 units per read. **Read weekly in the Semrush web interface (no API units); pull through the API once a month for the log (≈ 700 units).**

## Baseline (3 measurements)
| # | Date | Method | Status |
|---|---|---|---|
| B1 | 2026-12-10 | Semrush snapshot US/UK/FR | **Recorded** — see log |
| B2 | 2026-12-17 | Position Tracking day 1 (if approved) or manual check + GSC | To do |
| B3 | 2026-12-24 | Same method as B2 | To do |

Earlier Google MA checks (24 Nov, 25 Nov, 1 Dec) are kept in the log as history; they are a different market and method, so don't compare them directly with B1–B3.

## Cadence after the baseline
Weekly (same weekday) until M3 (30 Apr 2027); monthly report line in `docs/YYYY-MM/SUMMARY.md`.
