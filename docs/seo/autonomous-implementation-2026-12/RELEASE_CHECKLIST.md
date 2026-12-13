# Release checklist: Morocco Quest SEO, December 2026

Release = branch `seo/mq-implementation-2026-12`, 3 commits on top of `8dcb620` (= `origin/main`, = production as of 13 Dec):

| Commit | Content | Needs |
|---|---|---|
| `17557f1` | 13 legacy product 301s (migration), topic-correct blog links, hub comparison tables, hidden text on activity category pages | `php artisan migrate --force` |
| `aff9cd4` | Docs: keyword research Dec 2026 | nothing (docs are skipped by the server's sparse checkout) |
| `37849b8` | Hidden text removed from 20 templates, /blog pagination, hub schema, B2B form + FAQ fixes, T-25, T-27 | nothing extra |
| (this docs commit) | Final reports, crawl and post-deploy check | nothing |

## Pre-flight (all done 13 Dec unless marked)
- [x] Production branch confirmed: the server pulls `main`. `prod-sync` and `morocco-quest-production-folder` on origin are unrelated old histories (157 commits behind main): **never merge them**.
- [x] `main` = `origin/main` = `8dcb620`; the release branch fast-forwards it (no merge commit, no force-push).
- [x] No production-only commits on origin that this release would overwrite (`git rev-list origin/main..` checked).
- [x] Full test suite: **111 / 111 passed** (see "Tests" below for how).
- [x] Live pre-deploy baseline recorded: `evidence/pre-deploy-baseline-2026-12-13.txt` (all new checks fail before deploy, as expected; all 13 redirect targets 200).
- [x] Your uncommitted local files (`home.blade.php`, `header.blade.php`, `header2.blade.php`, `assets/img/pikala*.png`, `wide.jpeg`) are **not** in any commit.
- [ ] **Backup on the server** (step 2 below), done by you.

## Deploy (you: this session has no server access)
```bash
# 1. local, publish the release
git switch main
git merge --ff-only seo/mq-implementation-2026-12
git push origin main

# 2. server: ~/public_html/website_ad320cd7, back up first
cd ~/public_html/website_ad320cd7
git rev-parse --short HEAD                     # note it (expect 8dcb620); this is the rollback point
git status --short                             # STOP if anything other than storage/ uploads shows as modified
MYSQL_PWD='<db password>' mysqldump --no-tablespaces -u <db user> <db name> | gzip > ~/backup-2026-12-XX.sql.gz
ls -lh ~/backup-2026-12-XX.sql.gz              # must not be ~20 bytes

# 3. server: deploy
git pull --ff-only origin main
php artisan migrate --force                    # adds 13 rows to slug_redirects, nothing else
php artisan cache:clear && php artisan view:clear && php artisan optimize
git status --short                             # if storage/framework/cache/facade-*.php shows deleted: git checkout -- storage/framework/cache
curl -s -o /dev/null -w "%{http_code}\n" https://morocco-quest.com/   # warm the homepage cache
```
The mysqldump syntax is the one that worked on 29 Sep (typing the password interactively failed then).

## Verify live (I can run this from here as soon as you say it's deployed)
```bash
python -I docs/seo/autonomous-implementation-2026-12/evidence/post_deploy_check.py
```
Expected: `0 failed` (13 × 301 to the right target, 13 targets 200, no hidden copy on 8 pages, /blog page-2 link, festivals post without the MICE block, multi-day table + ItemList/Breadcrumb, city-tours and day-trips tables, FAQ link, B2B form label, DMC H1 intact).

Manual (needs eyes, 5 min on a phone):
- [ ] `/tours/type/multi-day`, `/activities/category/city-tours`, `/activities/category/day-trips`: the comparison tables scroll sideways on mobile, no overflow of the page.
- [ ] `/blog`: pagination row shows under the posts, page 2 opens.
- [ ] Send one test enquiry from `/destination-management-company` and one from `/dmc-marrakech` (T-07); check it arrives in the Leads tab and by email.
- [ ] GSC: URL Inspection → "Request indexing" for `/blog`, `/tours/type/multi-day`, and 3–4 of the redirect targets.

## Rollback
| Problem | Action |
|---|---|
| Site error (500) after pull | `grep "production.ERROR" storage/logs/laravel.log \| tail -5` first, then `git reset --hard <noted HEAD>` **only** if no uploads are tracked-modified (see git status), else `git revert` locally and pull; then `php artisan optimize:clear` |
| Only the redirects are wrong | `php artisan migrate:rollback --step=1` (deletes exactly the 13 rows it added) |
| One template change is unwanted | locally `git revert 37849b8` (or `17557f1`), push, pull on the server, `cache:clear` + `view:clear` |
| Data problem | restore `~/backup-2026-12-XX.sql.gz` |

Never `git clean` on the server: uploaded images in `storage/app/public/images` are untracked.

## Tests
- `php artisan test` locally gives 105 passed / 6 failed **only because of a stale local config cache** (`bootstrap/cache/config.php`, 12 Dec, env=local). With that cache the tests run as env "local" (CSRF on, 419 on the 6 comment POST tests) **and against `database/database.sqlite`**, which `RefreshDatabase` wipes. The local DB was already empty (0 tours/blogs since October), so nothing was lost.
- Bypassing the cache: `APP_CONFIG_CACHE=<non-existent file> APP_ROUTES_CACHE=<non-existent file> php artisan test` gives **111 passed (502 assertions)**.
- Fix for good (your machine, harmless): `php artisan config:clear && php artisan route:clear` before running tests. I did not delete your cache files.
