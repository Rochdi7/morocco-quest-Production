# Morocco Quest — SEO implementation report (13 Dec 2026)

Project: Morocco Quest only (repo `public_html`, English site). CodeSommet and Local Morocco Tours were handled by their own sessions; nothing in this repo touches them. Research behind every decision: `docs/seo/keyword-research-2026-12/`.

## 1. Starting point
- GSC 12 months (to 11 Dec): 1,104 clicks, 68,663 impressions, avg pos 11.3. Last 3 months: 114 clicks / 6,580 impr / pos 23.2 (previous 3 months 133 / 9,056 / 16.2).
- 61 % of all clicks came from one blog post (festivals 2025–2026), which collapsed once searchers moved to 2027.
- B2C commercial impressions are rising (Sahara/desert 139 → 552, tours/packages 619 → 1,542 over 3 months) but at positions ~30.
- DMC: "dmc marrakech" pos 17–19 (GSC), page rebuilt 1 Dec, re-evaluation under way.

## 2. Keyword strategy
Kept. Full KEEP / IMPROVE / MONITOR / REPLACE / MERGE / EXPAND verdicts in `EXISTING_KEYWORD_AUDIT.md`; map in `KEYWORD_TO_URL_MAPPING.csv`. Only one replacement (already decided 10 Dec, waiting on licence proof).

## 3. Issues found
| # | Issue | Evidence | Severity |
|---|---|---|---|
| 1 | 13 renamed product URLs return **404** although Google still shows them | GSC 12 m: ~1,320 impressions on these URLs; probe 13 Dec (`evidence/site/legacy-url-status-2026-12-13.txt`) | High |
| 2 | Five consumer blog posts (festivals, eclipse, safety, best time, multi-day guide) end with the **corporate MICE link block** | live HTML 13 Dec; cause: a bare "events" and B2B category names in the topic regex | High (mixes B2B/B2C intent on the most-visited page) |
| 3 | Multi-day hub has only cards (~330 words) while ranking 17–49 for "multi-day tours in morocco" and "… itineraries" | GSC | Medium |
| 4 | City-tours hub thin (~375 words) at pos 34 for "city tours in morocco" (318 impr) | GSC | Medium |
| 5 | Every activity category page carries **hidden text** (visually-hidden caption + paragraph about desert camps and camel rides) and a keyword-stuffed subtitle | template | Medium (hidden-text pattern) |
| 6 | 6 comment tests fail (419) on a clean HEAD too | test run | Pre-existing, not touched |

## 4. Changes made (commit `17557f1`, branch `seo/mq-implementation-2026-12`)
| File | Change | Why / keywords |
|---|---|---|
| `database/migrations/2026_12_13_000001_add_legacy_product_slug_redirects.php` | Inserts 13 old → new paths into the existing `slug_redirects` table (the site's own 301 mechanism). Skips rows that exist; attaches each row to the live product so later renames re-point it; `down()` removes only these rows | Recover signals of the old Sahara, Casablanca, Essaouira, Chefchaouen, Tangier, Agadir, Château Roslane, hammam, Rabat and Marrakech product URLs |
| `app/Support/BlogRelatedLinks.php` | Topic read from title + slug first; categories/tags only as a fallback and only for the desert topic. New **festival** topic (Fes city tour, 8-day cultural tour, imperial cities tour) and **eclipse** topic (5-day Tangier, Tangier city tour, Tangier day trip by train, Tangier destination). B2B posts still get the B2B block | festivals in morocco, fes festival of world sacred music, solar eclipse 2027 morocco → matching products |
| `resources/views/partials/tour-compare-table.blade.php` + `type-filter.blade.php` | Multi-day hub: "Compare our multi-day Morocco tours" table built from admin data (length, start city, price), links to each tour, FAQ and contact | multi-day tours in morocco, morocco multi-day tour itineraries |
| `resources/views/partials/activity-compare-table.blade.php` + `activities-by-category.blade.php` | City tours and day trips hubs: comparison table by starting city; subtitle = the category's own description; hidden caption/paragraph removed | city tours in morocco, day trips from marrakech, marrakech excursions |
| `app/Http/Controllers/ActivityController.php` | Day-trips description: "day trips and excursions from Marrakech, Fes and Rabat…" | marrakech excursions (880 UK / 140 US) |
| `tests/Feature/LegacyRedirectsAndBlogTopicsTest.php` | 26 tests: 13 redirects, migration rows, 9 topic cases, festival links, multi-day table, city-tours table + no hidden text | — |

Styles: the tables use small scoped styles pushed to the `styles` stack, because `table-striped`, `table-responsive`, `align-middle` and `fw-normal` are not in the purged Bootstrap build. No purge regeneration needed.

**Not changed on purpose:** `/dmc-marrakech` (inside the post-rebuild re-evaluation; M0 check 20 Dec), homepage and header (the user has uncommitted edits in `home.blade.php`, `header.blade.php`, `header2.blade.php` — left untouched and not committed), `/fr/dmc-marrakech` (live, earns the DMC clicks in Morocco; English-only rule → owner decision), titles of pages already ranking (`/tours`, products).

## 5. Tests
| Run | Result |
|---|---|
| `php artisan test --filter=LegacyRedirectsAndBlogTopicsTest` | **26 passed** (66 assertions) |
| Full suite `php artisan test` | **92 passed, 6 failed** — the 6 failures are `P0SecurityFixesTest` comment tests returning 419; **they fail identically on a clean checkout of HEAD** (verified in a temporary worktree), so they predate this work |
| `vendor/bin/pint --test` on new/changed PHP files | pass |
| Live checks before the change | 13 legacy URLs → 404; 5 consumer posts → MICE block (curl, 13 Dec) |

Not run: no front-end build exists for Blade/CSS changes here (assets are static); no visual browser check of the two tables (no dev server in this session) — check `/tours/type/multi-day`, `/activities/category/city-tours`, `/activities/category/day-trips` on mobile after deploy.

## 6. Git and deployment
- Branch `seo/mq-implementation-2026-12` from `8dcb620` (= `origin/main`) → fast-forward merge possible. Commits: `17557f1` (code) + the docs commit. Authored with the repo's configured identity, no co-author trailers.
- **Not deployed.** This session has no server access; the documented procedure runs on the server. Steps:
```bash
# local
git switch main && git merge --ff-only seo/mq-implementation-2026-12 && git push origin main
# server (~/public_html/website_ad320cd7)
git status --short              # stop if unexpected changes
git pull --ff-only origin main
php artisan migrate --force     # adds the 13 redirect rows
php artisan cache:clear && php artisan view:clear && php artisan optimize
# smoke test (13 × 301, 3 hubs 200)
for u in /tours/5-day-marrakech-sahara-desert-tour /activities/casablanca-city-tour-half-day-highlights /activities/day-trip-to-essaouira-from-marrakech; do curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" -A "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0" "https://morocco-quest.com$u"; done
```
- `cache:clear` deletes the wrongly tracked `storage/framework/cache/facade-*.php`; restore with `git checkout -- storage/framework/cache` if `git status` complains.
- **Rollback:** `php artisan migrate:rollback --step=1` (removes only the 13 rows), then `git revert 17557f1 && git push`, pull on the server, clear caches.

## 7. Remaining opportunities (owner input needed)
Festivals post refresh with verified 2027 dates · eclipse 2027 tour product · 3-day Marrakech → Merzouga product · Business Profile ownership and phone · DMC directory listings · proof facts (licence, case studies, named contact) · real reviews · links (outreach drafts on request; nothing sent).

## 8. Risks and limits
- Semrush volumes are estimates; GSC is the reference. Morocco demand is poorly measured by Semrush.
- The redirects assume each old slug is the same product as its new slug (matched by name and destination; verified one-to-one).
- The `/fr/dmc-marrakech` page contradicts the English-only brief; left as is to protect the DMC rankings.

## 9. Project summary
| Item | Status |
|---|---|
| Work completed | Research (10 files) + 5 code fixes, 26 new tests |
| Work not completed | Deploy (needs server), festivals refresh (needs verified dates), DMC on-page (after M0) |
| Semrush units | 1,490 (balance last seen 28,680, shared key) |
| Git status | committed on `seo/mq-implementation-2026-12`; user's own uncommitted files untouched |
| Production | unchanged |
