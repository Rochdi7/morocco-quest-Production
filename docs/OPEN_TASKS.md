# Open tasks

**Last checked:** 2026-12-13 (live crawl + GSC + Semrush; release prepared in `seo/autonomous-implementation-2026-12/`). Plan and milestones: `_archive/2026-12/dmc-first-page-and-keyword-audit-2026-12-10.md`. Replaces the task lists in the archived reports (main source: `_archive/2026-11/dmc-marrakech-benchmarking/24-master-review-and-agent-tasks.md`, task numbers T-xx below).
Update this file when a task changes; don't start a new list.

## 1. Code — CodeSommet (no owner input needed)
| # | Task | Status on 1 Dec |
|---|---|---|
| T-25 | Fix wrong image alt: `/destination-management-company` shows a boardroom described as "Marrakech medina street" (`destination-management-company.blade.php:140`) | **Fixed 13 Dec** (`37849b8`, not deployed) |
| T-27 | Delete unused `resources/views/partials/dmc-guide.blade.php` | **Done 13 Dec** (`37849b8`) |
| — | Category URLs with spaces (`/tours/type/Art%20Tours`, Classical, Garden) → slugs + 301 + sitemap | Not done (3 in sitemap) |
| — | Remove demo products from `TourSeeder.php` / `ActivitySeeder.php` (they 404 live) | Not done |
| T-38 | French header / footer on `/fr/dmc-marrakech` (optional) | Not done |
| T-40 | Sitemap `lastmod` for both DMC pages | **Committed `c7eb4cc` (10 Dec)**; runbook `_archive/2026-12/deploy-c7eb4cc-runbook.md` — deploy needs approval |
| T-41 | 301 `/tag/morocco-dmc` → `/dmc-marrakech` | **Closed 10 Dec — not needed.** GSC URL Inspection: "Excluded by 'noindex' tag" (crawled 1 Dec), no impressions after 1 Dec |
| T-43 | Add the Business Profile Maps URL to the site's `sameAs`; align site address / phone once Mounir confirms the right ones | Proposed — needs approval (live schema change) |
| T-36 | Site-wide LCP: render-blocking CSS + preloader overlay | Not done |
| — | Font Awesome Pro subset (1–1.4 MB per inner page) | Not done |

## 2. Needs Mounir (owner)
| # | Task | Status |
|---|---|---|
| T-08 | Search Console access for the CodeSommet service account | **Done 10 Dec** (user added it, Full). Diagnosis: `_archive/2026-12/gsc-diagnosis-2026-12-10.md` |
| T-12/13/14 | Business Profile "Morocco Quest DMC": already exists, 3.7★ (3 reviews), managed by an account that is not CodeSommet's. Find / request ownership, fix phone (+49 179 1690714 on the profile vs +212 654 069 718 on the site), align address, point website link to `/dmc-marrakech`, reviews | Not done — in the checklist sent to Mounir (`2026-12/CHECKLIST_MOUNIR_DMC_2026-12.pdf`). GSC shows the homepage at pos 1–3 for "dmc marrakech" in some weeks = profile already in the map pack sometimes |
| T-44 | Remove the 5★ review left on the Business Profile by the CodeSommet / rochdi account (Google does not allow reviews from people working for the business) | User — needs decision |
| T-15 | Apply to the Visit Marrakech MICE DMC directory | Not done |
| T-11 → T-18 | Licence number + legal entity → add to facts bar and schema | Waiting |
| T-16 → T-17 | 2–3 real case studies → publish EN + FR (slot ready) | Waiting |
| T-19 | Named B2B contact (name, role, photo) | Waiting |
| T-20 / T-26 | Original event photos; confirm licences of 21 reused images | Waiting |
| T-21 / T-22 | Attributable testimonials; memberships (`memberOf`) | Waiting |
| T-23 | Confirm FAQ wording (payment terms, non-solicitation) and guides' consent | Waiting |
| T-24 | Decide on unproven claims, then clean up: "licensed local agency" (home), awards block (/about), anonymous testimonials on 7 DMC pages | Waiting for decision — top owner question, `seo/autonomous-implementation-2026-12/REMAINING_BLOCKERS.md` B-1 |

## 3. Product and price decisions (from the November benchmarks)
| Decision | Status |
|---|---|
| Add a 3-day Marrakech → Merzouga tour (sold by 32 of 50 sites) | Not done |
| Re-price day trips (e.g. Agadir $119, Essaouira $170, Volubilis $208, hammam $188) | Unchanged |
| Moderate raise for Sahara 5-day ($786) and Royal Cities 6-day ($900) | Unchanged |
| Reviews, booking with date, cancellation policy on product pages | Not done |
| Move "A Day in the High Atlas" and "Château Roslane" to Day Trips; merge or differentiate the 2 Atlas Gardens products | Not verified / not done |

## 4. After deploy / monitoring
| # | Task | Status |
|---|---|---|
| T-07 | One real quote request from EN and FR DMC pages | Not confirmed |
| T-09 | Request indexing of both DMC pages, resubmit sitemap | **Done:** sitemap resubmitted 2 Dec (84 URLs, 0 errors); both DMC pages "Submitted and indexed", crawled 29 Nov |
| T-37 | PageSpeed + Rich Results test on production | Not done |
| T-39 | Ranking baseline B1–B3 for "dmc marrakech" (US/UK/FR, MQ EN+FR, Local Morocco Tours) — procedure `skills/dmc-rank-tracking.md`, log `DMC_RANK_LOG.csv` | B1 recorded 10 Dec (Semrush + GSC: FR page pos 16.0 / EN 27.0 in Morocco); B2 17 Dec, B3 24 Dec. Automated Google scraping retired (CAPTCHA). Semrush Position Tracking project: needs approval |
| T-42 | Add DMC services to the Tripadvisor listing; list on 1dmcworld and other DMC directories (4/10 page-1 results are listings) | Not started |
| T-28 … T-35 | Links: partner agencies, venues, Tripadvisor listing, Cvent, DMC directories, 2 blog posts, trade press | Not started |
