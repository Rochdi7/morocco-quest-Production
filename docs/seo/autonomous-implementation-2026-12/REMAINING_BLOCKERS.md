# Remaining blockers: Morocco Quest (13 Dec 2026)

Only items that need you or Mounir. Everything else that could be done from the code was done (FINAL_IMPLEMENTATION_REPORT.md).

| # | Blocker | Why it blocks | What I need | Default if no answer |
|---|---|---|---|---|
| **B-0** | **Database backup after the 13 Dec deploy** | Deploy done and verified (43/43 checks); the mysqldump line failed (placeholders), so no backup exists | Run on the server with the real DB user / name / password (see below) | No restore point |
| **B-1** | **Anonymous 5-star testimonials on 7 DMC pages** ("Sophie M., Incentive Travel Director, Paris", "James T.", "Dr. Elena R.", "Michael B."; `partials/dmc-testimonials.blade.php`) | If they are not real client quotes, they are fake reviews (Google spam policy, consumer law). Open since Oct (T-24). The DMC hub itself says "We publish no anonymous quotes on this page" | Are these 4 quotes from real clients who agreed? **Yes** → give full name + company (or keep initials with written permission). **No / unsure** → I replace the block with the Tripadvisor / Google review links (same as on `/dmc-marrakech`) | Left as is |
| B-2 | Google Business Profile | Owned by another account; phone +49 179 1690714 vs +212 654 069 718 on the site | Mounir recovers ownership, fixes phone, sets website → `/dmc-marrakech` (T-12/13/14). Do **not** create a second profile | — |
| B-3 | Licence number and legal entity | Needed for the DMC facts bar, schema, directories (L-3) and the "licensed" wording on the homepage | Licence (ODV / agency) number + company name as registered | "Licensed" wording stays unproven (T-24) |
| B-4 | Case studies, named B2B contact, memberships | The only missing B2B-intent elements on `/dmc-marrakech` (slots exist, empty) | 2 real programmes (type, size, month, region; client name only with permission), one named contact with role | Slots stay hidden |
| B-5 | Festivals post 2027 refresh | 61% of 12-month clicks; collapsed to pos 32 when searches moved to 2027 | Verified 2027 dates for the festivals in the post (or permission to research them from official sources and have Mounir confirm) | Post keeps decaying |
| B-6 | Eclipse 2027 tour (2 Aug 2027) | Eclipse post at pos ~9–14; nothing to sell | Yes/no on a dated north-Morocco eclipse programme, price | Post links to Tangier tours (done) |
| B-7 | 3-day Marrakech → Merzouga product | "marrakech to merzouga" demand; sold by 32 of 50 competitors | Yes/no, itinerary, price | — |
| B-8 | `/fr/dmc-marrakech` vs English-only | Contradicts the English-only rule but earns the Morocco DMC clicks (pos 16) | Keep (my recommendation) or remove | Kept |
| B-9 | `%20` tour-type URLs (`/tours/type/Garden%20Tours`, Art, City, 54–117 impressions each) | Changing them = URL migration with 301s; "city tours in morocco" is split between `/tours/type/City%20Tours` and `/activities/category/city-tours` | OK to 301 the three `%20` URLs to slug URLs (or to merge City Tours into the activities hub) | Left as is |
| B-10 | GA4 measurement ID | G-QXBGN7DKMB returned 404 in Sept/Oct; enquiries can't be tied to pages | Confirm the correct GA4 property in GTM | Leads tab only |
| B-11 | Review from the CodeSommet account on the Business Profile (T-44) | Against Google policy (reviews from people working for the business) | You remove it | — |
| B-13 | Blog categories: 41 indexable category pages for ~17 posts; `morocco-travel` and `morocco-travel-1` duplicate | Thin / duplicate archive pages | OK to merge categories in Filament (I list which into which) and 301 the removed ones, or noindex category archives | Left as is |
| B-12 | Prices on request / re-pricing (Nov benchmarks) | Business decision | — | Unchanged |

Local development note (not a blocker): run `php artisan config:clear && php artisan route:clear` once on your machine; the cached config makes tests use `database/database.sqlite` and env "local" (see RELEASE_CHECKLIST "Tests").

Backup command for B-0 (replace the three values; keep the quotes around the password):
```bash
MYSQL_PWD='REAL_PASSWORD' mysqldump --no-tablespaces -u REAL_DB_USER REAL_DB_NAME | gzip > ~/backup-2026-12-13.sql.gz && ls -lh ~/backup-2026-12-13.sql.gz
```
The DB user and name are in the server `.env` (`grep ^DB_ .env`).
