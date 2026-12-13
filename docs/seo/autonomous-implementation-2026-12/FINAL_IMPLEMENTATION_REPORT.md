# Morocco Quest: final SEO implementation report (13 Dec 2026)

Project: Morocco Quest only (repo `public_html`, English site). Second pass after `IMPLEMENTATION_REPORT.md` (kept as written). Research reused from `../keyword-research-2026-12/` (not repeated). Companion files: DMC_MARRAKECH_FINAL_AUDIT.md, RELEASE_CHECKLIST.md, BACKLINK_PROGRESS.md, SEO_NEXT_90_DAYS.md, REMAINING_BLOCKERS.md, `evidence/`.

## 1. Existing work preserved
- Commits `17557f1` (redirects, blog links, hub tables) and `aff9cd4` (research) unchanged; re-checked (section 6).
- All earlier docs untouched; new files only. `/dmc-marrakech` and `/fr/dmc-marrakech` untouched (re-evaluation window, M0 20 Dec).
- Your uncommitted `home.blade.php`, `header.blade.php`, `header2.blade.php`, images: untouched and not committed. `home.blade.php` keeps its own hidden captions for that reason.
- No URL changed, no redirect added this round, no DB content edited.

## 2. New improvements (commit `37849b8`)
| Change | Pages | Evidence / reason |
|---|---|---|
| Removed 33 `visually-hidden` captions/paragraphs (sales copy never shown to visitors) | 20 templates: every blog post, every activity page, /experiences, /about, /faq, /contact, /tours, /destinations, legal pages, search, 404, 6 DMC service pages | Hidden-text pattern (Google spam policies); text often unrelated to the page (Imlil terrace on every activity, souk on every blog post) and some unverified claims on DMC pages |
| `/blog` pagination links | /blog (+ category/search listings that share the view) | Live crawl: /blog showed 6 posts and no link to page 2; 8 posts, incl. the festivals post (673 of 1,104 clicks in 12 months), were reachable only via the sitemap |
| BreadcrumbList + ItemList JSON-LD | tour type hubs (multi-day, one-day, …) | Only hubs without them (crawl) |
| Group size marked required | /destination-management-company B2B form | Server required it; form showed it optional → rejected enquiries |
| Correct image alt (T-25) | /destination-management-company | Boardroom described as a medina street |
| Safety answer → safety guide link | /faq | Plan item 14 (merge safety intent) |
| Food hub description: "food tours, culinary tours" | /activities/category/food-culinary-tours | GSC queries "morocco culinary tour(s)", "food and wine tours morocco" at pos 20–40 |
| Deleted unused `partials/dmc-guide.blade.php` (T-27) | — | dead code |

## 3. DMC Marrakech
No change to the hub, by decision (DMC_MARRAKECH_FINAL_AUDIT.md). The page meets B2B intent; the gap is proof and authority. Changes in the DMC cluster: hidden text removed on 6 service pages, explainer form + alt fixed. The planned "How to choose a DMC in Morocco" section was dropped: both DMC pages already carry a buyer's checklist.

## 4. B2B and B2C
- **B2B:** form fix (lost-lead risk), hidden unverified claims removed, journey checked: every DMC service page → `/dmc-marrakech` and its own enquiry form, `page_source` recorded per page in the Leads tab. Testimonials left for your decision (B-1).
- **B2C:** older blog posts reachable again; FAQ → safety guide; hub schema; food hub wording. Product pages already carry titles matching their queries (e.g. "6-Day Imperial Cities Tour of Morocco" for "6 day imperial cities tour morocco", pos 25): the gap there is authority and product facts (reviews, prices), not on-page. No prices, availability or guarantees invented.

## 5. Technical SEO (live crawl, `evidence/tech-crawl-2026-12-13.csv`)
84 / 84 sitemap URLs 200 · all self-canonical · no noindex in sitemap, no indexable page missing from it · 0 duplicate titles / descriptions · exactly 1 H1 per page · all JSON-LD parses · hreflang only on the EN/FR DMC pair (reciprocal + x-default), `lang="en"` on 83 pages, `fr` on the French DMC page · **0 internal links to non-200 URLs**. Found and fixed: blog orphaning, hidden text, missing hub schema. Not measured this round: Core Web Vitals (no CrUX/PSI run; last measured Aug–Sep, mobile ~86).

## 6. Redirect validation (the 13 from `17557f1`)
All 13 targets are live 200 URLs in the sitemap; none is itself an old path (no chains, no loops); no internal link points to an old path; old paths are not in the sitemap; targets are self-canonical. Same product, renamed (verified one-to-one in the first pass). Live today the old paths still 404: they start redirecting after `migrate --force`.

## 7. Backlinks
Semrush top 30 referring domains: 2 genuine travel sites, 28 auto-generated SEO/scraper domains, zero trade/DMC links. Plan, targets and outreach drafts in BACKLINK_PROGRESS.md. Nothing sent.

## 8. Tests
| Run | Result |
|---|---|
| `php artisan test --filter=CommercialPagesReleaseTest` (new, 13 tests) | 13 passed |
| Full suite, local config cache bypassed (`APP_CONFIG_CACHE`/`APP_ROUTES_CACHE` → missing file) | **111 passed (502 assertions)** |
| Full suite with your local cache | 105 passed, 6 failed (419): caused by `bootstrap/cache/config.php` (env=local), not by code. Earlier "pre-existing failures" explained |
| Pint on the new test file | pass |
| Live pre-deploy baseline `evidence/post_deploy_check.py` | 29 checks fail / 14 pass on the current live site, as expected before deploy |

Not run: visual check of the tables and pagination in a browser; PageSpeed.

## 9. Git commits (branch `seo/mq-implementation-2026-12`)
`17557f1` code · `aff9cd4` research docs · `37849b8` code · docs commit with these reports. Authored as the repo's configured user, no co-author or tool attribution.

## 10. Push status
`main` fast-forwarded `8dcb620 → 0d29db5` and pushed (13 Dec), after a final full suite run on the branch tip (111 passed). No merge commit, no force-push.

## 11. Deployment status
**Deployed 13 Dec 2026** by the owner on the server (`~/public_html/website_ad320cd7`): `git pull --ff-only` 8dcb620 → 0d29db5, `migrate --force` ran only `2026_12_13_000001_add_legacy_product_slug_redirects` (DONE), `cache:clear`, `view:clear`, `optimize` all OK. Rollback point: `8dcb620`.
**No database backup was taken**: the mysqldump line was pasted with its `<placeholders>` and failed. The only DB change is 13 inserted rows (`migrate:rollback --step=1` removes them), but a backup should still be taken now (REMAINING_BLOCKERS B-0).

## 12. Live verification (13 Dec, after deploy)
- `evidence/post_deploy_check.py` → **43 passed, 0 failed** (`evidence/post-deploy-2026-12-13.txt`): 13 × 301 to the right product, 13 targets 200, no hidden copy on 8 pages, /blog → page 2, festivals post without the MICE block, multi-day table + ItemList/Breadcrumb, city-tours and day-trips tables, FAQ link, B2B form label, DMC H1 unchanged.
- Full re-crawl (`evidence/post/`): 122 URLs, all 200, 0 broken internal links, all self-canonical (or canonical to page 1), JSON-LD valid. Every sitemap page now within 3 clicks of the homepage; festivals post 2 → 9 internal links. (A first re-crawl showed blog posts as sitemap-only: crawler bug, a duplicate-filled queue; fixed in `tech_crawl.py` and re-run.)
- Seen in the crawl, not caused by this release: 41 blog category pages are indexable (33+ categories for ~17 posts, thin); duplicate titles `/category/morocco-travel` vs `/category/morocco-travel-1`; `/blog?page=1` linked by the paginator (canonical → /blog, harmless). Category clean-up = merge in Filament + 301 (owner data, see B-13).
- Still to do by eye: tables and pagination on a phone; one test enquiry from each DMC form (T-07).

## 13. Remaining owner decisions
REMAINING_BLOCKERS.md: deploy (B-0), testimonials (B-1), Business Profile (B-2), licence (B-3), proof (B-4), festival dates (B-5), eclipse tour (B-6), Merzouga product (B-7), French DMC page (B-8), `%20` URLs (B-9), GA4 (B-10), staff review (B-11).

## Semrush units this round
1,200 (`backlinks_refdomains`, 30 lines). Balance after: 26,540 (shared key). GSC reused from the morning pull (no new queries).
