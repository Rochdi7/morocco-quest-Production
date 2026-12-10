# Deploy runbook — `c7eb4cc` (sitemap lastmod for DMC pages)

**Status:** prepared 10 Dec 2026, **not deployed**. Run only after explicit approval.

## What changes
| Item | Detail |
|---|---|
| Code | `app/Http/Controllers/SitemapController.php`: `/dmc-marrakech` and `/fr/dmc-marrakech` get `<lastmod>` = newest mtime of `resources/content/dmc-marrakech/{en|fr}.php` and `resources/views/dmc-marrakech.blade.php`. Missing file → no lastmod (same as today). |
| Test | `tests/Feature/DmcMarrakechPageTest.php` (+1 test). Suite: 72 passed. |
| Live pages | **None.** No HTML, title, meta, canonical, hreflang, URL or redirect changes. Only 2 `<lastmod>` lines in `/sitemap.xml`. |
| Local render | `…/dmc-marrakech lastmod=2026-12-01T14:41:08+00:00`, `…/fr/dmc-marrakech lastmod=2026-12-01T14:41:08+00:00` |

## What reaches production
`origin/main` = `b595220`. Between it and `c7eb4cc` there is one more commit, `84d0cda` (1 Dec, "docs: reorganise"): docs + **comment-only** path updates in `DmcController.php`, `resources/content/dmc-marrakech/en.php`, `resources/views/dmc-marrakech.blade.php`, `tests/…`, `scripts/security/check-exposure.sh`, `skills/SKILLS.md`. No behaviour change. `a0fb5ac` (docs, 10 Dec) is **not** deployed.

| Option | How | Effect on lastmod |
|---|---|---|
| **A (recommended)** | Fast-forward `main` to `c7eb4cc` (`84d0cda` + `c7eb4cc`) | The pull rewrites `en.php` and the Blade view (comment edits), so both DMC URLs show **the deploy date** once. Harmless: Google treats lastmod as a hint; the next real copy edit sets it correctly. |
| B | Cherry-pick `c7eb4cc` alone onto `main` (new hash) | lastmod = the current server mtime of those files (expected 1 Dec). `84d0cda` would bump it later when deployed. |

## 1. Pre-checks (server, read-only)
```bash
cd /home2/hxnglwte/public_html/website_ad320cd7
git log -1 --oneline            # expect b595220 (or 84d0cda) — stop if anything else
git status --short              # expect empty — stop if not
stat -c '%y %n' resources/content/dmc-marrakech/en.php resources/content/dmc-marrakech/fr.php resources/views/dmc-marrakech.blade.php
curl -s https://morocco-quest.com/sitemap.xml | grep -c '<loc>'   # note the count (84 on 10 Dec)
```

## 2. Deploy (Option A)
```bash
# local
git push origin c7eb4cc:main    # fast-forward only; refuse if Git says non-fast-forward
# server
git pull --ff-only origin main
```
No `cache:clear` needed (the sitemap is not in Laravel's page cache; DMC pages are unchanged). If PHP OPcache does not revalidate files on this host, reset it the usual way.

**Edge cache:** the live sitemap is served with `Cache-Control: max-age=604800` and `X-nginx-cache` → purge the NGINX cache in cPanel (or `/sitemap.xml` only), otherwise the old file can be served for up to 7 days.

## 3. Smoke test
```bash
curl -sI https://morocco-quest.com/sitemap.xml | head -1                       # 200
curl -s  https://morocco-quest.com/sitemap.xml | grep -A1 'dmc-marrakech</loc>' # 2 × <lastmod>
curl -s  https://morocco-quest.com/sitemap.xml | grep -c '<loc>'               # same count as pre-check
curl -s  https://morocco-quest.com/sitemap.xml | xmllint --noout -             # valid XML
curl -sI https://morocco-quest.com/dmc-marrakech | head -1                      # 200 (unchanged)
```
Then resubmit `sitemap.xml` in Search Console (needs T-08 or Mounir).

## 4. Rollback
```bash
# local
git revert --no-edit c7eb4cc && git push origin main
# server
git pull --ff-only origin main
# purge NGINX cache for /sitemap.xml
```
Effect: the 2 DMC URLs lose their `<lastmod>` again. No page is affected.
