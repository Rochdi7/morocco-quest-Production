# Prioritised SEO action plan — mid-Dec 2026 to mid-Mar 2027

Fits the existing DMC milestones (M0 20 Dec, M1 15 Jan, M2 28 Feb, M3 30 Apr) and `docs/OPEN_TASKS.md` (T-numbers). English site only; nothing here adds language versions.

## Done on 13 Dec (code, branch `seo/mq-implementation-2026-12`, not deployed)
- 13 renamed product URLs that returned 404 now 301 to the live product (~1,320 GSC impressions/12 m).
- Blog cross-links follow the post topic: festivals / eclipse / safety / best-time / multi-day guide no longer show the corporate MICE block; festival and eclipse posts link to Fes and Tangier products.
- Multi-day hub: comparison table (length, start city, price). City-tours and day-trips hubs: comparison table; per-category subtitle; hidden "camel rides" text removed from all category pages. Day-trips description mentions excursions.
Details: `docs/seo/autonomous-implementation-2026-12/IMPLEMENTATION_REPORT.md`.

## Month 1 (to mid-Jan) — B2B / DMC
| # | Action | Who | Measure |
|---|---|---|---|
| 1 | Deploy the branch (pull, `php artisan migrate --force`, `cache:clear`, `view:clear`) and smoke-test the 13 redirects | owner (server access) | 13 × 301 |
| 2 | M0: 3-run SERP check "dmc marrakech" (MA-en, FR) + GSC export, log in `DMC_RANK_LOG.csv` | CodeSommet | baseline recorded |
| 3 | Business Profile: claim, fix phone, link to `/dmc-marrakech` (T-12/13/14); remove the staff review (T-44) | Mounir | profile verified |
| 4 | Visit Marrakech MICE directory, Tripadvisor DMC description, 1dmcworld (T-15, T-42) | Mounir / CodeSommet | ≥ 3 listings |

## Month 1 — B2C
| # | Action | Who | Measure |
|---|---|---|---|
| 5 | **Refresh the festivals post for 2026–2027** with verified 2027 dates (Fes Sacred Music, Gnaoua, Tan-Tan, Imilchil, Almond Blossom…), new title/H1 with "2027", links to Fes/cultural tours | content editor (dates must be checked at the source) | GSC clicks back > 30/month by Mar |
| 6 | Re-request indexing of the 13 redirect targets in GSC | CodeSommet | — |
| 7 | Food hub: add "morocco food tour" (210 US) to title/description | CodeSommet | — |

## Month 2 (to mid-Feb)
| # | Action | Who |
|---|---|---|
| 8 | After M0: "How to choose a DMC in Morocco" checklist on `/destination-management-company` → link to hub | CodeSommet |
| 9 | Proof facts into the DMC page slots: licence, 2 case studies, named contact (T-11, T-16, T-19) | Mounir |
| 10 | Eclipse 2027: decide on a dated private eclipse tour (north Morocco / Tangier). If yes: product page + link from the eclipse post | Mounir (product) → CodeSommet |
| 11 | 3-day Marrakech → Merzouga product (marrakech to merzouga 140 US / 210 UK) | Mounir (product) |
| 12 | Reviews: ask past clients for Google / Tripadvisor reviews (real only) | Mounir |

## Month 3 (to mid-Mar)
| # | Action | Who |
|---|---|---|
| 13 | 8–10 relevant links: partner venues/riads, Château Roslane, Palais Amani, Hammam de la Rose, DMC networks, trade press (T-28…T-35) — outreach drafts by CodeSommet, sending only with owner approval | both |
| 14 | `/faq` → link the safety answer to the safety blog post (merge intent) | CodeSommet |
| 15 | Decide on the 2 luxury-desert blog posts (merge if both still split "luxury desert tours") | CodeSommet |
| 16 | Luxury tours hub only if the owner wants it (morocco luxury tours 390 US, KD 26) | owner decision |

## Not doing (and why)
- No new DMC page for "Morocco DMC" — would split one intent.
- No title change on `/dmc-marrakech`, `/tours`, `/` before evidence (positions still settling; homepage has uncommitted user work).
- No UK "morocco holidays" targeting — package-holiday SERP, MQ sells ground services.
- No new language versions.

## KPIs to watch (GSC, monthly)
Non-brand clicks; "dmc marrakech" position (EN + FR); impressions for day trips / Sahara / multi-day clusters (were 552 and 1,542 in the last 3 months, avg pos ~30); festivals post clicks; enquiries from DMC and product forms (Leads tab).
