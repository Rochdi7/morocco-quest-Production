# DMC Marrakech: final audit (13 Dec 2026)

Builds on `../keyword-research-2026-12/DMC_MARRAKECH_STRATEGY_AUDIT.md` (same day) and the November benchmarking (`docs/_archive/2026-11/dmc-marrakech-benchmarking/`). Nothing here replaces them.

## Verdict
**Keep the strategy. Do not rewrite `/dmc-marrakech`.** The page already answers what a travel agency or tour operator needs; what it lacks is proof and authority, which only the owner can supply. The one on-page lever (title) is deliberately held until the M0 measurement (20 Dec).

## Evidence (real GSC, property morocco-quest.com, to 11 Dec)
| Query | 3 months: impr / clicks / pos | 28 days: impr / pos | Ranking page |
|---|---|---|---|
| dmc marrakech | 197 / 5 / 17.4 | 86 / 18.5 | `/dmc-marrakech` (pos 22), `/fr/dmc-marrakech` (16), homepage (4: Business Profile in map pack) |
| dmc morocco | 141 / 0 / 50.1 | 87 / 59.4 | `/dmc-marrakech` |
| morocco dmc | 86 / 2 / 29.8 | 40 / 35.0 | `/dmc-marrakech` |
| destination management company marrakech | 71 / 0 / 57.3 | 61 / 63.2 | `/dmc-marrakech` (58), `/destination-management-company` (74) |
| destination management company morocco | 38 / 0 / 55.5 | 33 / 58.9 | `/destination-management-company` (45), `/dmc-marrakech` (66) |
| best dmc in morocco | 22 / 0 / 52.7 | 10 / 59.0 | `/dmc-marrakech` |

Page level, 3 months: `/dmc-marrakech` 888 impressions, 16 clicks, pos 27.1, the site's most-shown page. `/fr/dmc-marrakech` 110 / 6 / 25.1.

Reading: "dmc marrakech" holds page 2. The broader "dmc morocco" / "destination management company …" terms are shown on pages 5–7: these are authority-limited head terms where page 1 is held by exact-match DMC domains and listings.

## Does the page satisfy B2B intent? (checked against the live page)
| Need of an agency / tour operator | On the page? |
|---|---|
| Who it is for | Yes: H1 + lead name travel agents, tour operators, incentive houses, MICE planners |
| Partnership model | Yes: white-label, confidential net rates, single point of contact |
| Destinations and services | Yes: 8 service tiles + services guide, Morocco-wide coverage block (8 regions), sample programmes |
| How to request a proposal | Yes: net-rate B2B form (company, pax, dates, programme type, brief), WhatsApp B2B desk, 24 h reply |
| How to contact | Yes: address, phone, email, WhatsApp |
| Buyer's checklist | Yes: "How to Choose a DMC in Marrakech" (8 points) |
| Proof | **No**: no licence number, no case studies (`case_studies` slot empty), no named B2B contact, no memberships (`memberships` slot empty). Only links to Tripadvisor and Google reviews |

So the planned "How to choose a DMC in Morocco" section for `/destination-management-company` is **not needed**: that page already has "How to Evaluate a DMC Before You Sign", and the hub has its own checklist. Adding a third would repeat content. Action closed.

## Technical state (live crawl 13 Dec)
200, self-canonical, in sitemap with real lastmod, one H1, hreflang en/fr/x-default reciprocal on both DMC pages, valid JSON-LD (TravelAgency, WebPage, Service, BreadcrumbList), form posts to `contact.submit` with `page_source=dmc-marrakech`, CSRF refreshed on cached pages. Linked from `/destination-management-company` (breadcrumb "Morocco DMC"), the 6 DMC service pages and the B2B blog posts.

## Changed this round (DMC cluster)
| Page | Change | Why |
|---|---|---|
| `/destination-management-company` + 5 DMC service pages | Removed hidden `visually-hidden` captions | Hidden text; several also made unverifiable claims ("own vetted fleet", "standing agreements", "300-delegate congress") |
| `/destination-management-company` | Correct alt on the boardroom image (T-25) | Alt described a medina street |
| `/destination-management-company` | Group size marked required in the B2B form | The server rejected the form without it while the form showed it as optional: a lost-lead risk |
| `partials/dmc-guide.blade.php` | Deleted (T-27) | Unused |
| `/dmc-marrakech` | **Nothing** | Inside Google's re-evaluation after the 1 Dec rebuild; M0 on 20 Dec |

## Not changed on purpose, and when to revisit
| Item | Decision | Trigger to revisit |
|---|---|---|
| Title `DMC Marrakech \| Morocco DMC & MICE \| Morocco Quest` | Keep | After M0 + M1 (15 Jan): if the EN page is still > 20 for "dmc marrakech", test "DMC Marrakech & Morocco \| Destination Management Company" (adds the DMC-company phrase, pos 57–66 today) |
| Separate "Morocco DMC" page | No | Only if GSC shows "dmc morocco" impressions > "dmc marrakech" for 2 consecutive months |
| `/fr/dmc-marrakech` | Kept (owner decision) | It earns the Morocco DMC clicks (pos 16 vs EN 22). Removing it would cost those clicks |
| Anonymous testimonials on 7 DMC pages (`partials/dmc-testimonials.blade.php`) | **Not touched: owner decision T-24** | See REMAINING_BLOCKERS B-1 |

## What will actually move "dmc marrakech" to page 1
In order: (1) Business Profile ownership + correct phone + link to `/dmc-marrakech` (the homepage already reaches pos 1–4 through the map pack some weeks); (2) proof facts into the existing slots: licence, 2 case studies, named B2B contact; (3) 8–10 relevant links (BACKLINK_PROGRESS.md); (4) only then a title test.
