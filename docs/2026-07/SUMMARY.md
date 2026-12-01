# July 2026 — Sprints B/C, audits, DMC pages

**Dates:** 8 July and 20 July 2026 · No client report this month (June report covers to 7 July).

## Done
- **Sprint B — admin SEO fields:** `seo_title` + `meta_description` added to tours, activities and blogs in the Filament admin. Empty fields fall back to auto-generated values.
- **Sprint C — schema:** BreadcrumbList on every page; TouristTrip / TouristAttraction / BlogPosting on detail pages; FAQPage on /faq and home.
- **Controllers:** listing pages switched from `TouristTrip` to `CollectionPage`; filtered URLs (`?category=`, `?place=`…) no longer indexable.
- **Safe clean-up branch** from the production audit (test route, robots.txt, OG fallback image).
- **20 July — static pages pass:** content and keyword check of 12 static + 8 DMC pages, Google Maps / NAP coordinates fixed, generic activity-type descriptions fixed.
- **20 July — DMC audit:** H1/title aligned on 7 DMC pages, 7 missing DMC pages added to the sitemap. No keyword change needed.

## Measurements
| Audit | Score |
|---|---|
| Code-level SEO audit (8 July) | 91/100 |
| Production scorecard (8 July) | 63/100 — 5 systemic bugs + content gaps |
| Content audit | 8 tours, 23 activities, 15 blogs, 8 places; 0 custom SEO fields filled; 2 near-duplicate activities |

## Left open
- Fill the admin SEO fields for the top tours (owner).
- More tours (budget / group / seasonal), hide or fill `/trips`.

## Originals
[`_archive/2026-07/`](../_archive/2026-07/): 16 reports (sprint changelogs, production audit, controllers audit, content audit, scorecards, static-pages and DMC keyword audits).
