# 24 — Master Review & Agent Task List: "DMC Marrakech"

**Date:** 2026-11-25 (checks run 11:56–12:03 UTC).
**Type:** review and plan only. No website code was changed in this task.
**Tags:** **[V]** verified today or with saved evidence · **[E]** estimate · **[A]** assumption.
**Semrush used in this task:** about 100 units (root backlinks overview 40, URL backlinks overview ≤40, organic positions 20). Balance about 43,680.

---

## Part A — Executive summary

**Rank today vs baseline [V]:**

| Query (Google Morocco, desktop, non-personalised) | Baseline 2026-11-24 | Today 2026-11-25 (3 runs) | URL |
|---|---|---|---|
| dmc marrakech | #15 / #18 / #15 | **#14 / #14 / #14** | /dmc-marrakech (SERP title "Morocco DMC Marrakech \| MICE & Incentive Travel", i.e. the old live page) |
| marrakech dmc | not measured | not in top 20 ×3 | — |
| dmc morocco | not in top 20 (Nov 24) | not in top 20 ×3 | — |
| agence réceptive marrakech | not measured | not in top 20 ×3 | — |

Position is flat (page 2), within normal variation. A **map pack** (3 Business Profiles) and an **AI Overview** that names only those Business Profiles appeared in all 3 runs, above organic #1.

**What is live vs local [V]:**
- **Nothing from Phase 1 or Phase 3 is live.**
- Production `/dmc-marrakech` is still the 2026-09-30 version:
  - old title and H1;
  - no hreflang;
  - FAQPage markup;
  - 362 KB HTML;
  - served with `X-Page-Cache: hit`.
- `/fr/dmc-marrakech` returns **404**, and the live sitemap has **no French URL**.
- The homepage and /about DMC links are **not live**.
- Locally, all Phase 3 changes are **staged on branch `seo/dmc-marrakech-phase3` but not committed**. HEAD is still `7ee2d76`, and the branch does not exist on `origin`.

**Top 5 reasons it isn't ranking up:**
1. **The new page has never been deployed.** Google has only ever seen the old version [V].
2. **No Google Business Profile presence.** The map pack and AI Overview for "dmc marrakech" (and "dmc morocco") are built only from 3 Business Profiles with 3–22 reviews; Morocco Quest is in neither [V].
3. **Not listed in the official Visit Marrakech DMC directory,** which is the #1 result in every run; 49 competitors are listed [V].
4. **Weak real authority.** Authority Score 2 vs a 50-site median of 9; the referring domains are about 94% spam; **0 known links to `/dmc-marrakech`** [V Semrush].
5. **No verifiable trust facts** (licence number, case studies, named contact, attributable reviews). On top of that, a young domain (first archived March 2025) competes against 2016–2019 domains, including an exact-match one [V].

**Single most important next action:** approve, commit and **deploy** the staged Phase 3 work, then clear all caches and request indexing (TASK-001 → TASK-009). In parallel, the owner should start the **Google Business Profile** (TASK-012/013) and **Visit Marrakech** application (TASK-015), which need no code.

---

## Part B — Status of previous audits

### B1. Inventory (reports 01–23 and data files)

| Report | Main conclusion | Key recommendations | Status | Still valid? |
|---|---|---|---|---|
| [01 Ranking baseline](01-ranking-baseline.md) | Not in the top 94 (MA); #35 in Aug; tag page cannibalising "morocco dmc" | Verify with GSC | Superseded by the 01 correction + 14 | **Partly.** "Top 94" is wrong (see B2); the tag page is now noindex |
| [02 Competitors](02-top-10-competitor-analysis.md) | Winners are homepages of DMC-only/exact-match domains + the tourism-board directory | Don't add length; get listed | Done (analysis) | Yes |
| [03](03-competitor-comparison.csv) / [03a](03a-competitor-comparison-top7-detailed.csv) / [03-50](03-morocco-50-site-benchmark.csv) | Factor tables; 50-site benchmark | — | Done | Yes (03 is identical to 03a; the 03 file was locked at the time) |
| [04 Keywords](04-keyword-semantic-research.csv) | dmc marrakech 40/mo US (KD 7); morocco dmc 260; FR: dmc marrakech 20, séminaire marrakech 210 | Keyword-to-URL map | Done | Yes |
| [05 Content gaps](05-content-gap-analysis.md) | Gap is proof (cases, licence, clients), not topics | Trust block, case studies, named venues | Partly done locally; owner facts open | Yes |
| [06 Technical](06-technical-seo-audit.md) | Indexable, canonical OK; GSC missing; cold TTFB risk | GSC access; perf backlog | Open | Yes |
| [07 Authority](07-backlink-authority-analysis.md) | Profiles similar in shape; updated: link **quality** is the gap | Visit Marrakech, GBP, partner links | Open | Yes (as updated) |
| [08 Strategy](08-ranking-improvement-strategy.md) | Diagnosis blamed the Aug 29 title change for a drop | Stages A/B/C | Superseded by 14 + 17 | **Partly.** The drop narrative is withdrawn; the actions remain |
| [09 Impl. log](09-implementation-log.md) / [10 Validation](10-final-validation.md) | Phase 1 title/H1/schema/homepage link | Deploy | Superseded by Phase 3 (21) | No (folded into Phase 3) |
| [11 50-site landscape](11-morocco-50-site-landscape.md) | AS 2 vs median 9; MQ 5th of 45 on words; half the market states years in business; 21/44 multilingual | Quality links; FR page | FR page done locally; links open | Yes |
| [12 Competitor #1](12-competitor-1-deep-audit.md) | Visit Marrakech directory: institutional authority + list intent | Get listed | Open | Yes |
| [13 Competitor #2](13-competitor-2-deep-audit.md) | dmc-marrakech.com: 2016 exact-match domain, single page, spam links | Make the entity explicit; named contact | Partly (local) | Yes |
| [14 Three-way comparison](14-top-2-vs-morocco-quest-comparison.md) | MQ #15–18; map pack + AIO above organic; MQ best on content/tech, weakest on proof/presence | GBP, directory, proof, FR | Mostly open | **Yes (current source of truth for diagnosis)** |
| [15 Missing sections & images](15-missing-sections-and-image-recommendations.md) | 14 section gaps, 15-image shot list | Build sections; original photos | Sections done locally; originals open | Yes |
| [16 Blueprint](16-dmc-marrakech-winning-page-blueprint.md) | 16-section ideal page | Implement | Done locally | Yes |
| [17 Roadmap](17-prioritized-implementation-roadmap.md) | P0–P3 + Phase 3 status table | — | Superseded by this file for open items | Partly |
| [18 Evidence](18-evidence-and-sources.md) | Evidence index + verified/hypothesis table | — | Done | Yes |
| [19 Facts needed](19-verified-business-facts-needed.md) | F1–F15 missing owner facts; site-wide claims to review | Owner fact sheet | Open | **Yes** |
| [20 Authority plan](20-authority-building-plan.md) | GBP checklist, Visit Marrakech application, link opportunities | Execute | Open (nothing contacted) | **Yes** |
| [21 Implementation](21-implementation-report.md) | Phase 3 built; a11y 100; tests 71 | Deploy | **Not deployed** | Yes |
| [22 Assets](22-final-asset-inventory.md) | 42 derivative images; 8 mislabelled sources avoided | Original photos; licence confirmation | Open | Yes |
| [23 Checklist](23-final-action-checklist.md) | Deploy steps, GSC steps, KPIs | Execute | Open | **Partly.** The branch now exists and files are staged (B2.7) |
| [20-our-tours-inventory.csv](20-our-tours-inventory.csv), [evidence/phase4-tours/](evidence/phase4-tours/) | Tour price/product benchmarking (another workstream) | — | Out of scope | Not reviewed for DMC ranking (no DMC content) |

### B2. Contradictions and the correct version now

| # | Contradiction | Correct version (2026-11-25) |
|---|---|---|
| 1 | 01: "not in top 94" vs 01-correction/14: #15/#18/#15 | **#14 ×3 today [V]**. "Top 94" was a pagination artefact: pages 2+ were served from a different SERP variant |
| 2 | 07: link profiles "similar", links "not the main lever" vs 11: AS 2 vs median 9 | **Link quality is a main lever [V]**. Raw counts are similar, but the links are spam |
| 3 | Original brief: static HTML vs repo: Laravel/Blade | **Laravel/Blade [V]** |
| 4 | 08/09 + controller comment: the Aug 29 title change caused a drop vs 14 | **No evidence of a drop [V]** (#35 Aug → #14–18 Nov). The comment is fixed locally (P0-6), not live |
| 5 | 06/10: FAQPage schema fine vs 21: removed | **Removed (ineligible for rich results) [V]**. Still live until deploy |
| 6 | 15/16: replace the hero with an original MQ photo vs 21: illustrative existing image | Interim illustrative image; **an original is still required** (F6) |
| 7 | 23 §2: "git checkout -b seo/dmc-marrakech-phase3" vs repo | The **branch already exists and everything is staged**; skip branch creation. The staging also includes `docs/reports/COMPETITOR_*_2026-11.md` (not this project), so unstage them before committing (TASK-001) |
| 8 | 02 listed the Visit Marrakech directory as a "competitor" vs 12 | It is a **directory to join**, not a competitor [V] |
| 9 | 01/07 "tag page ranks #20 for morocco dmc" vs live | Tag page is **noindex** live [V]; Semrush still shows the old snapshot (stale) |

---

## Part C — Diagnosis: why we are not ranking up

### C1. Blockers

| # | Cause | Evidence | Impact | Code fix? | Who |
|---|---|---|---|---|---|
| B1 | **Phase 1 + Phase 3 never deployed** | [V] live title "Morocco DMC Marrakech \| MICE & Incentive Travel", old H1, FAQPage present, 362 KB, `/fr/dmc-marrakech` 404, sitemap without FR — `evidence/phase4/live/` ; [V] `git log` HEAD `7ee2d76`, all changes staged only | **High** | Yes (deploy) | Owner approval → code agent / deployer |
| B2 | **Caching can keep serving the old page after deploy** | [V] headers `X-Page-Cache: hit`, `Cache-Control: max-age=7200`, `X-nginx-cache` (`evidence/phase4/live/dmc-marrakech.headers`) | Medium (only post-deploy) | Yes (commands) | Deployer |
| B3 | **No Search Console data for morocco-quest.com** | [V] service account lists only `local-morocco-tours.com` (2026-11-25) | High (we can't measure indexing, canonical, queries) | No | Owner (grant access) |

### C2. Trust and authority gaps

| # | Cause | Evidence | Impact | Code fix? | Who |
|---|---|---|---|---|---|
| T1 | **Absent from the map pack and AI Overview** | [V] all 3 runs: Places block = "Dmc Marrakech" 5.0 (4), Excel Travel 4.4 (22), Originally Morocco 5.0 (3); AIO for "dmc marrakech" and "dmc morocco" names only those profiles (`evidence/phase4/serp/run*/serp/*-p1.html.gz`) | **High** | No | Owner (GBP) |
| T2 | **Not in the Visit Marrakech MICE DMC directory** (#1 result) | [V] #1 in runs 1–3; MQ absent from the 49-name list ([12](12-competitor-1-deep-audit.md)) | **High** | No | Owner + outreach (needs licence F1) |
| T3 | **Authority Score 2, 0 real links to the page** | [V] Semrush 2026-11-25: AS 2, 2,122 RDs (spam-dominated, [13 §6](13-competitor-2-deep-audit.md)); URL report: no data; median AS 9 ([11](11-morocco-50-site-landscape.md)) | **High** | No | Outreach |
| T4 | **No verifiable business proof** | [V] F1–F15 open ([19](19-verified-business-facts-needed.md)) | Medium-High | Partly (slots exist) | Owner → code |
| T5 | **Young domain vs exact-match/older rivals** | [V] Wayback first capture 2025-03-30 vs 2016 (dmc-marrakech.com) and 2019 (Visit Marrakech MICE) | Medium | No | (compensate via T1–T4) |

### C3. On-page and technical gaps still open after Phase 3

| # | Gap | Evidence | Impact | Code fix? | Who |
|---|---|---|---|---|---|
| O1 | Phase 3 on-page improvements exist only locally | B1 | High until deployed | Yes | Deploy |
| O2 | Illustrative (non-MQ) images; no named contact; no case studies on the page | [V] [21](21-implementation-report.md), [22](22-final-asset-inventory.md) | Medium | Partly | Owner → code |
| O3 | FR page has an English header/footer/nav | [V] local screenshots | Low | Yes | Code (P3) |
| O4 | Site-wide unverified claims ("licensed" in schema, /about awards, anonymous testimonials on 7 sister pages) and 5 mislabelled image alts on other pages | [V] [19](19-verified-business-facts-needed.md) site-wide table | Low-Medium (trust consistency) | Yes, after an owner decision | Owner → code |
| O5 | LCP limited by site-wide render-blocking CSS and the preloader overlay | [V] local Lighthouse LCP breakdown ([21 §4](21-implementation-report.md)) | Low for this keyword (competitor #1 LCP 27.8 s still ranks #1) | Yes (P3, careful) | Code |

### C4. NOT the problem (don't spend time here)

| Item | Proof |
|---|---|
| Content length / topical depth | [V] MQ ~3,700 words (live) vs competitor #1 ~960 and #2 757; MQ is 5th of 45 in the 50-site benchmark |
| Cannibalisation | [V] only `/dmc-marrakech` ranks (top 20, 4 queries × 3 runs); `/tag/morocco-dmc` is noindex; `/destination-management-company` targets "What is a DMC?"; sister pages own sub-intents (`evidence/phase4/cannibalisation-live-2026-11-25.csv`) |
| Indexability | [V] live 200, `index,follow`, self-canonical, in sitemap, not blocked by robots; it ranks #14, so it is indexed |
| Schema richness | [V] competitor #1 has only breadcrumb/basic graph; #2 has an Organization/Article with title "Home" |
| Page speed | [V] competitor #1 LCP 27.8 s (lab) and ranks #1; MQ was the fastest of the three |
| Number of images | [V] competitor #1 has one photo; #2 has six generic ones |
| Paid competition | [V] no ads in any run |

### C5. Timing
- The live page has not changed since the commit of **2026-09-30** (`9abe162`); the actual deploy date is unknown [E].
- **The Phase 1/3 work has been live for 0 days** [V]. No ranking movement can come from undeployed work.
- After deploy, Google usually needs days to a few weeks to recrawl and re-evaluate a page; GSC "Request indexing" can shorten that [E].
- Directory, GBP and link effects typically take weeks to months [E].
- **No ranking outcome is promised.**

---

## Part D — Master task list

Card format as requested. All tasks inherit the global rules:
- No invented facts.
- No deploy without owner approval.
- Never query the Local Morocco Tours GSC property.
- No CAPTCHA bypass.
- Laravel/Blade only.

### D1. P0 — Unblock

### TASK-001: Review the staged diff and clean the staging area
- Priority: P0
- Type: code
- Owner: code-agent (+ owner approval)
- Depends on: none
- Why: B1. The commit must contain only Phase 3 work.
- Inputs needed: owner decision on committing evidence screenshots (~51 MB: phase2 PNG ≈37 MB, phase3 JPG ≈14 MB)
- Files / URLs involved: all staged paths; `docs/reports/COMPETITOR_MARKET_BENCHMARK_50_SITES_2026-11.md`, `docs/reports/COMPETITOR_PRICE_BENCHMARK_2026-11.md`, `docs/seo/dmc-marrakech-benchmarking/20-our-tours-inventory.csv`, `docs/seo/dmc-marrakech-benchmarking/evidence/phase4-tours/`
- Steps: 1. `git diff --cached --stat`. 2. Unstage the non-DMC files: `git restore --staged docs/reports/COMPETITOR_* docs/seo/dmc-marrakech-benchmarking/20-our-tours-inventory.csv docs/seo/dmc-marrakech-benchmarking/evidence/phase4-tours`. 3. If the owner says no to large evidence, unstage `evidence/phase2/screenshots` and `evidence/phase3/screenshots` and add them to a local-only ignore. 4. Read `git diff --cached` for `DmcController.php`, `dmc-marrakech.blade.php`, `routes/web.php`, `layouts/*`, `partials/*`.
- Acceptance criteria: `git diff --cached --name-only` lists only DMC Phase 3 code, assets, tests and DMC docs; the owner has confirmed the diff.
- Do NOT: delete any file; unstage files without telling the owner.
- Effort: S
- Source report(s): 21, 23

### TASK-002: Run tests and a local smoke test on the staged state
- Priority: P0
- Type: code
- Owner: code-agent
- Depends on: TASK-001
- Why: B1. Never deploy without green tests.
- Inputs needed: none
- Files / URLs involved: `tests/`, `http://127.0.0.1:8765/dmc-marrakech`, `/fr/dmc-marrakech`
- Steps: 1. `php artisan test`. 2. `php artisan serve`; curl both pages (200). 3. Check title, H1 and hreflang in the HTML.
- Acceptance criteria: "71 passed" (or more); both local pages return 200 with the new titles.
- Do NOT: change code to make tests pass without reporting it.
- Effort: S
- Source report(s): 21

### TASK-003: Commit on `seo/dmc-marrakech-phase3` as the owner's account and push
- Priority: P0
- Type: code
- Owner: owner (or code-agent with explicit approval)
- Depends on: TASK-002
- Why: B1.
- Inputs needed: owner approval
- Files / URLs involved: branch `seo/dmc-marrakech-phase3`
- Steps: 1. `git commit -m "seo: DMC Marrakech page rebuild + French version (/fr/dmc-marrakech)"` (owner identity, **no AI attribution trailers**). 2. `git push -u origin seo/dmc-marrakech-phase3`. 3. Merge to `main` per the usual flow.
- Acceptance criteria: the commit is on `origin`; `git log -1 --format="%an"` shows the owner.
- Do NOT: force-push; add Co-Authored-By trailers.
- Effort: S
- Source report(s): 23

### TASK-004: Deploy to production
- Priority: P0
- Type: technical-seo
- Owner: owner (deploy)
- Depends on: TASK-003
- Why: B1.
- Inputs needed: production access
- Files / URLs involved: production webroot
- Steps: deploy `main` the way the site is usually deployed.
- Acceptance criteria: the production files match the merged commit.
- Do NOT: deploy unrelated branches.
- Effort: S
- Source report(s): 23

### TASK-005: Clear the application and edge caches
- Priority: P0
- Type: technical-seo
- Owner: owner (deploy)
- Depends on: TASK-004
- Why: B2.
- Inputs needed: SSH/panel access
- Files / URLs involved: production
- Steps: 1. `php artisan route:clear && php artisan view:clear && php artisan cache:clear` (re-run `route:cache` if used). 2. Purge the host edge cache (Newfold/nginx) or wait ≥2 h.
- Acceptance criteria: `curl -s https://morocco-quest.com/dmc-marrakech | grep -o "<title>[^<]*"` returns `DMC Marrakech | Morocco DMC & MICE | Morocco Quest`.
- Do NOT: clear caches on other sites.
- Effort: S
- Source report(s): 21, 23

### TASK-006: Production smoke test (both languages)
- Priority: P0
- Type: measurement
- Owner: seo-audit-agent
- Depends on: TASK-005
- Why: B1/B2. Prove the work is live.
- Inputs needed: none
- Files / URLs involved: `https://morocco-quest.com/dmc-marrakech`, `/fr/dmc-marrakech`, `/sitemap.xml`, `/`, `/about`, `/contact`
- Steps: 1. `curl -sI …/fr/dmc-marrakech` → 200. 2. Grep both pages for the hreflang en/fr/x-default and `<html … lang="fr">`. 3. `curl -s …/sitemap.xml | grep -c fr/dmc-marrakech` → 1. 4. Confirm that the homepage, /about and /contact contain the DMC link. 5. Save the HTML and headers to `evidence/phase5/live/`.
- Acceptance criteria: all 5 checks pass and are recorded.
- Do NOT: submit forms in this task.
- Effort: S
- Source report(s): 21, 23

### TASK-007: One real enquiry per language
- Priority: P0
- Type: measurement
- Owner: owner
- Depends on: TASK-005
- Why: confirm the reCAPTCHA + SMTP path, which could not be tested locally.
- Inputs needed: access to the sales inbox
- Files / URLs involved: `#dmc-enquiry` on both pages
- Steps: submit one EN and one FR test enquiry marked "TEST"; check that the mail arrives and that `page_source` = `dmc-marrakech` / `dmc-marrakech-fr`.
- Acceptance criteria: 2 emails received; success message shown on the page.
- Do NOT: spam the inbox.
- Effort: S
- Source report(s): 21

### TASK-008: Grant Search Console access for morocco-quest.com
- Priority: P0
- Type: gsc
- Owner: owner
- Depends on: none
- Why: B3.
- Inputs needed: GSC owner login for morocco-quest.com
- Files / URLs involved: GSC → Settings → Users and permissions; `client_email` from `~/.config/claude-seo/service_account.json`
- Steps: add the service account email as Full (or Restricted) user on `sc-domain:morocco-quest.com` (preferred) or `https://morocco-quest.com/`.
- Acceptance criteria: `python ~/.claude/skills/seo/scripts/gsc_query.py sites` lists morocco-quest.com.
- Do NOT: query `local-morocco-tours.com`; change the default property to LMT.
- Effort: S
- Source report(s): 06, 23

### TASK-009: Request indexing and resubmit the sitemap
- Priority: P0
- Type: gsc
- Owner: owner (UI) or seo-audit-agent (API after TASK-008)
- Depends on: TASK-006
- Why: shortens the recrawl delay (C5).
- Inputs needed: GSC access
- Files / URLs involved: both DMC URLs, `/sitemap.xml`
- Steps: 1. URL Inspection → Request indexing for both URLs. 2. Sitemaps → resubmit. 3. Note the date in `evidence/phase5/indexing-log.md`.
- Acceptance criteria: requests logged with timestamps.
- Do NOT: use the Indexing API for these (it is meant for job/livestream pages).
- Effort: S
- Source report(s): 23

### TASK-010: GSC baseline and cannibalisation check
- Priority: P0
- Type: gsc
- Owner: seo-audit-agent
- Depends on: TASK-008
- Why: B3. Replaces the Semrush estimates with first-party data.
- Inputs needed: GSC access
- Files / URLs involved: `gsc_query.py`, `gsc_inspect.py` with `--property sc-domain:morocco-quest.com` explicitly
- Steps: 1. URL Inspection of both URLs (coverage, Google-selected canonical, last crawl). 2. 90-day query × page report for queries containing "dmc", "réceptive" or "séminaire". 3. List every MQ page receiving "dmc" impressions. 4. Save to `evidence/phase5/gsc-baseline.md`.
- Acceptance criteria: impressions, clicks, CTR, average position and canonical recorded for both URLs; cannibalisation verdict stated.
- Do NOT: run any GSC script without an explicit `--property`.
- Effort: M
- Source report(s): 06, 23

### D2. P0 — Trust

### TASK-011: Supply the licence and legal entity (F1, F2)
- Priority: P0
- Type: owner-input
- Owner: owner (Mounir / business)
- Depends on: none
- Why: T2/T4. The directory application and trust bar need it.
- Inputs needed: tourism licence document, RC/ICE, insurance certificate
- Files / URLs involved: share privately; do not commit scans
- Steps: send the licence number, exact legal name, validity, and RC/ICE numbers.
- Acceptance criteria: values provided in writing.
- Do NOT: publish scans.
- Effort: S
- Source report(s): 19

### TASK-012: Confirm Google Business Profile ownership and current state (F15)
- Priority: P0
- Type: owner-input
- Owner: owner
- Depends on: none
- Why: T1.
- Inputs needed: GBP login
- Files / URLs involved: <https://maps.app.goo.gl/FtVJocKLhRVvvF377>
- Steps: confirm owner/manager access; record name, primary/secondary categories, address, website URL, review count and rating; screenshot to `evidence/phase5/gbp-before.png`.
- Acceptance criteria: state recorded.
- Do NOT: create a second profile.
- Effort: S
- Source report(s): 20 §A

### TASK-013: Optimise the Google Business Profile
- Priority: P0
- Type: outreach
- Owner: owner (with seo-audit-agent drafting copy)
- Depends on: TASK-012
- Why: T1. The map pack and AIO sit above organic #1.
- Inputs needed: real photos (F6), services list
- Files / URLs involved: GBP; draft text in `evidence/phase5/gbp-copy.md`
- Steps: apply G2–G12 from [20 §A](20-authority-building-plan.md):
  1. Keep the true name.
  2. Fix the primary category.
  3. Set the Gueliz address.
  4. Add services.
  5. Add a description.
  6. Add the website plus a link to `/dmc-marrakech`.
  7. Add 10+ real photos.
  8. Publish a monthly post.
- Acceptance criteria: all fields done; before/after screenshots saved.
- Do NOT: add keywords to the business name; use stock photos as "our events".
- Effort: M
- Source report(s): 14, 20

### TASK-014: Start the B2B review programme
- Priority: P0
- Type: outreach
- Owner: owner
- Depends on: TASK-013
- Why: T1. Incumbents have only 3–22 reviews.
- Inputs needed: list of past B2B clients/group leaders
- Files / URLs involved: GBP review link; Tripadvisor "Morocco Quest Dmc"
- Steps: send one ask plus at most one reminder per completed programme; reply to every review within 7 days.
- Acceptance criteria: review count tracked monthly in the KPI table.
- Do NOT: offer incentives for reviews; post fake reviews.
- Effort: M (ongoing)
- Source report(s): 20 §A

### TASK-015: Apply to the Visit Marrakech MICE DMC directory
- Priority: P0
- Type: outreach
- Owner: outreach (human) + owner
- Depends on: TASK-011
- Why: T2. #1 result, followed link from an AS 47 domain.
- Inputs needed: licence, RC, FR/EN description, logo, 3–5 real photos
- Files / URLs involved: mice.visitmarrakech.com listing "Application Form"/"Claim Business"; contact@visitmarrakech.com; 0524 43 34 07
- Steps: V1–V5 from [20 §B](20-authority-building-plan.md); website field → `https://morocco-quest.com/fr/dmc-marrakech` (after TASK-006).
- Acceptance criteria: application sent (date logged); listing URL recorded once approved.
- Do NOT: claim the listing on the site before approval.
- Effort: M
- Source report(s): 12, 20

### TASK-016: Collect 2–3 real case studies (F5)
- Priority: P0
- Type: owner-input
- Owner: owner
- Depends on: none
- Why: T4. The biggest experience-proof gap.
- Inputs needed: client type, pax, month/year, venues, services, one outcome or quote, 2–4 photos, written permission
- Files / URLs involved: send to the content agent
- Steps: fill one template per case (template in [19](19-verified-business-facts-needed.md) F5).
- Acceptance criteria: ≥2 complete cases with permission.
- Do NOT: anonymise into fiction; reuse stock photos.
- Effort: M
- Source report(s): 05, 15, 19

### TASK-017: Publish the case studies on both language pages
- Priority: P0
- Type: content
- Owner: content-agent
- Depends on: TASK-016, TASK-006
- Why: T4.
- Inputs needed: TASK-016 output
- Files / URLs involved: `resources/content/dmc-marrakech/en.php`, `fr.php` (`case_studies` array); photos via `evidence/phase3/make_images.py`
- Steps: 1. Add the entries (title, summary, image keys). 2. Generate image variants. 3. Run `php artisan test`. 4. Visually check locally.
- Acceptance criteria: the section "Programmes delivered" renders on EN and FR; tests pass.
- Do NOT: invent numbers; remove the "sample formats" disclaimer.
- Effort: M
- Source report(s): 16, 21

### D3. P1 — On-page (needs owner facts) and clean-up

### TASK-018: Add licence, start year and volumes to the facts bar and schema
- Priority: P1
- Type: code
- Owner: code-agent
- Depends on: TASK-011 (+ F3/F4 from the owner)
- Why: T4.
- Inputs needed: licence number, DMC start year, 2025 volumes
- Files / URLs involved: `resources/content/dmc-marrakech/{en,fr}.php` (`facts.items`); `layouts/app2.blade.php` + `layouts/app.blade.php` (`hasCredential`)
- Steps: add the facts; add `hasCredential` (EducationalOccupationalCredential / GovernmentPermit) to the TravelAgency node; run the tests.
- Acceptance criteria: facts visible on both pages; JSON-LD valid; tests pass.
- Do NOT: add any unconfirmed value.
- Effort: S
- Source report(s): 16, 19

### TASK-019: Add a named B2B contact card (F7)
- Priority: P1
- Type: code
- Owner: code-agent
- Depends on: owner F7
- Why: T4 (competitor #2 shows a named contact).
- Inputs needed: name, role, languages, photo, consent
- Files / URLs involved: `resources/views/dmc-marrakech.blade.php` (desk aside), content files
- Steps: extend `form.contact_lines` with person fields; render the portrait (1:1, 600×600 WebP, lazy).
- Acceptance criteria: card visible EN/FR; a11y 100 maintained.
- Do NOT: use the founder unless confirmed as the B2B contact.
- Effort: S
- Source report(s): 15, 16, 19

### TASK-020: Replace illustrative images with original MQ photos (F6)
- Priority: P1
- Type: code
- Owner: code-agent
- Depends on: owner F6 + licences (TASK-027)
- Why: O2/T4. Prove experience; the hero is first in line.
- Inputs needed: ≥1920 px originals with consent
- Files / URLs involved: `evidence/phase3/make_images.py`, `assets/img/dmc-marrakech/`, content files (`img` keys + alt)
- Steps: add the jobs to the script; regenerate; update the keys/alt; check visually; Lighthouse a11y/CLS check.
- Acceptance criteria: hero = original photo; alt text describes the real event; no CLS.
- Do NOT: describe stock images as MQ events.
- Effort: M
- Source report(s): 15, 22

### TASK-021: Testimonials: add attributable quotes or keep links only (F8)
- Priority: P1
- Type: content
- Owner: content-agent
- Depends on: owner F8
- Why: T4.
- Inputs needed: approved quotes with full name + company or a public review URL
- Files / URLs involved: content files (`reviews` section)
- Steps: add a quote list with source links; no Review/AggregateRating markup.
- Acceptance criteria: every quote is attributable.
- Do NOT: re-add anonymous quotes.
- Effort: S
- Source report(s): 19

### TASK-022: Memberships strip and `memberOf` (F9)
- Priority: P1
- Type: code
- Owner: code-agent
- Depends on: owner F9 and/or TASK-015 approval
- Why: T2/T4.
- Inputs needed: certificates, official logos, permission
- Files / URLs involved: content files (`memberships`), layouts (schema)
- Steps: add the logos (SVG/WebP 176×80) and `memberOf` entries.
- Acceptance criteria: the strip renders only with real entries.
- Do NOT: show "Visit Marrakech" before approval.
- Effort: S
- Source report(s): 19, 20

### TASK-023: Confirm FAQ business wording (F12, F13) and guides' consent (F14)
- Priority: P1
- Type: owner-input
- Owner: owner
- Depends on: none
- Why: T4. Avoid unverified claims.
- Inputs needed: payment terms, currencies, client non-solicitation policy, guides' consent
- Files / URLs involved: content files (FAQ "payment terms", "Who do you work with?", the `who.team` list)
- Steps: owner confirms or corrects; content-agent edits; remove guides who don't consent.
- Acceptance criteria: written confirmation logged in `evidence/phase5/owner-confirmations.md`.
- Do NOT: keep text the owner rejects.
- Effort: S
- Source report(s): 19

### TASK-024: Site-wide claim clean-up
- Priority: P1
- Type: code
- Owner: code-agent
- Depends on: owner decision (TASK-011 for "licensed")
- Why: O4. Trust consistency across the domain.
- Inputs needed: owner decision per item
- Files / URLs involved: `layouts/app2.blade.php`, `layouts/app.blade.php`, `app/Http/Controllers/HomeController.php` (schema `description` "licensed…"); `resources/views/about.blade.php` (awards block); `resources/views/partials/dmc-testimonials.blade.php` (7 sister pages)
- Steps: keep the claims only with evidence; otherwise reword or remove; run the tests.
- Acceptance criteria: no unverifiable award, licence or testimonial claim remains site-wide.
- Do NOT: touch pages outside this list.
- Effort: M
- Source report(s): 19

### TASK-025: Fix mislabelled image alt text on other pages
- Priority: P1
- Type: code
- Owner: code-agent
- Depends on: none (after TASK-004)
- Why: O4. Image relevance/accessibility.
- Inputs needed: none
- Files / URLs involved: `grep -rn` in `resources/views` for `morocco-quest-atlas-mountains-road-nationwide-coverage.webp`, `destination management company (1).webp`, `morocco-quest-koutoubia-mosque-marrakech-why-us.webp`, `morocco-quest-marrakech-koutoubia-dmc-hero.webp`, `morocco-quest-marrakech-medina-souk-incentive-program.webp`
- Steps: for each usage, set alt text that describes the real image (see [22 §3](22-final-asset-inventory.md)); optionally swap it for a correct image.
- Acceptance criteria: no alt text describes a different scene.
- Do NOT: rename files that are still referenced elsewhere without updating every reference.
- Effort: S
- Source report(s): 19, 22

### TASK-026: Confirm licences for the 21 reused site images
- Priority: P1
- Type: owner-input
- Owner: owner
- Depends on: none
- Why: legal risk before relying on them long-term.
- Inputs needed: source/licence per image ([22 §1](22-final-asset-inventory.md))
- Files / URLs involved: `assets/img/*` sources listed in 22
- Steps: owner marks each image as owned, licensed or unknown; any "unknown" gets replaced (TASK-020).
- Acceptance criteria: a licence column is filled in 22.
- Do NOT: assume a licence.
- Effort: S
- Source report(s): 19, 22

### TASK-027: Remove the now-unused `partials/dmc-guide.blade.php`
- Priority: P3
- Type: code
- Owner: code-agent
- Depends on: TASK-006
- Why: dead code (its content was migrated).
- Inputs needed: none
- Files / URLs involved: `resources/views/partials/dmc-guide.blade.php`
- Steps: `grep -rn "dmc-guide" resources` returns only the file itself → delete; run the tests.
- Acceptance criteria: tests pass; no include references it.
- Do NOT: delete other partials.
- Effort: S
- Source report(s): 21

### D4. P1/P2 — Authority

### TASK-028: Partner-agency citations to `/dmc-marrakech`
- Priority: P1
- Type: outreach
- Owner: outreach (human)
- Depends on: TASK-006
- Why: T3. The most relevant B2B links.
- Inputs needed: list of agencies MQ delivers for
- Files / URLs involved: target `https://morocco-quest.com/dmc-marrakech` / `/fr/dmc-marrakech`
- Steps: ask each partner for a supplier/destination-page mention; log replies in `evidence/phase5/outreach-log.csv`.
- Acceptance criteria: ≥3 live partner links within the tracking period (target to watch, not promised).
- Do NOT: pay for links; trade links.
- Effort: M
- Source report(s): 20 §C

### TASK-029: Venue and supplier mentions
- Priority: P1
- Type: outreach
- Owner: outreach (human)
- Depends on: TASK-016 (real programmes)
- Why: T3.
- Inputs needed: suppliers used regularly
- Files / URLs involved: outreach log
- Steps: propose a short joint case study or a "preferred DMC partner" mention.
- Acceptance criteria: replies logged.
- Do NOT: claim partnerships that don't exist.
- Effort: M
- Source report(s): 20 §C

### TASK-030: Complete the Tripadvisor listing "Morocco Quest Dmc"
- Priority: P1
- Type: owner-input
- Owner: owner
- Depends on: none
- Why: T1/T3. Tripadvisor DMC listings rank for DMC queries.
- Inputs needed: Tripadvisor owner access
- Files / URLs involved: tripadvisor.com listing d33367694
- Steps: website link, description consistent with GBP, photos, review requests (TASK-014).
- Acceptance criteria: listing complete; website link present.
- Do NOT: post or buy reviews.
- Effort: S
- Source report(s): 20

### TASK-031: Cvent Supplier Network profile
- Priority: P2 · Type: outreach · Owner: outreach (human) · Depends on: TASK-011
- Why: T3 (planners search Cvent for DMCs)
- Inputs needed: company facts
- Files / URLs involved: cvent.com supplier profile
- Steps: create a free DMC profile (Marrakech) linking to `/dmc-marrakech`
- Acceptance criteria: profile live, URL logged
- Do NOT: pay for "featured" placement without owner approval
- Effort: S · Source report(s): 20

### TASK-032: DMC directory profiles (vetted only)
- Priority: P2 · Type: outreach · Owner: outreach (human) · Depends on: TASK-011
- Why: T3
- Inputs needed: company facts, logo
- Files / URLs involved: dmcfinder.com, 1dmcworld.com, dmc.inside.travel
- Steps: check editorial vetting/fees; submit only where vetted; log URLs
- Acceptance criteria: each decision logged (submitted / rejected + reason)
- Do NOT: mass-submit to unvetted directories
- Effort: S · Source report(s): 02, 20

### TASK-033: DMC network membership applications
- Priority: P2 · Type: outreach · Owner: owner · Depends on: TASK-016, TASK-011
- Why: T3/T4
- Inputs needed: case studies, references
- Files / URLs involved: Global DMC Partners, DMC Network, Euromic
- Steps: check eligibility; apply where eligible
- Acceptance criteria: decisions logged
- Do NOT: claim membership before acceptance
- Effort: M · Source report(s): 11, 20

### TASK-034: Two supporting blog posts (EN, with FR versions optional)
- Priority: P2 · Type: content · Owner: content-agent (draft) + owner (publish via admin)
- Depends on: TASK-006
- Why: T3 / topical cluster; internal links to both pages
- Inputs needed: none for drafts
- Files / URLs involved: drafts in `docs/seo/dmc-marrakech-benchmarking/drafts/` (blog content lives in the production DB)
- Steps: write "How to choose a DMC in Marrakech" and "Marrakech MICE facts for planners" (sourced, no invented facts); each links once to `/dmc-marrakech` with a natural, varied anchor
- Acceptance criteria: drafts approved and published; links live
- Do NOT: copy the page text verbatim (duplicate content)
- Effort: M · Source report(s): 05, 20

### TASK-035: Trade-press pitch (after a real case study)
- Priority: P3 · Type: outreach · Owner: outreach (human) · Depends on: TASK-017
- Why: T3 (editorial links + brand mentions)
- Inputs needed: a published case study
- Files / URLs involved: TourMaG, DéplacementsPros, Voyages d'Affaires, TravelDailyNews, Travel Courier
- Steps: pitch one story per real milestone
- Acceptance criteria: pitches and outcomes logged
- Do NOT: pay for "sponsored" articles without disclosure
- Effort: M · Source report(s): 20

### D5. P2/P3 — Performance and other

### TASK-036: Site-wide LCP backlog (render-blocking CSS and the preloader)
- Priority: P3 · Type: code · Owner: code-agent · Depends on: TASK-006
- Why: O5
- Inputs needed: production PSI data (TASK-037)
- Files / URLs involved: `layouts/app2.blade.php`, `assets/css/purged/*`, preloader script
- Steps: only safe approaches: shrink the blocking CSS, use real critical CSS. **Never** async-load the main CSS (it raised CLS and dropped mobile from 80 to 43 in Aug 2026); test one change at a time with a PSI median of 3
- Acceptance criteria: production LCP improves with CLS ≤0.1 maintained
- Do NOT: ship more than one perf change per deploy
- Effort: L · Source report(s): 06, 21, project memory

### TASK-037: Production PageSpeed and Rich Results baseline
- Priority: P1 · Type: measurement · Owner: seo-audit-agent · Depends on: TASK-006
- Why: real numbers replace the local lab figures
- Inputs needed: PSI API key (optional; the keyless quota is easily exhausted)
- Files / URLs involved: both DMC URLs
- Steps: PSI mobile + desktop ×3 each (median); Rich Results Test; save to `evidence/phase5/psi.md`
- Acceptance criteria: medians recorded; Rich Results shows no errors
- Do NOT: compare local and production scores
- Effort: S · Source report(s): 21

### TASK-038: Localise the header/footer for the French page (optional)
- Priority: P3 · Type: code · Owner: code-agent · Depends on: TASK-006
- Why: O3
- Inputs needed: owner decision on FR scope
- Files / URLs involved: `partials/header2.blade.php`, `partials/footer.blade.php`
- Steps: add locale-aware labels only where `app()->getLocale()==='fr'`
- Acceptance criteria: the FR page shows a French nav; EN pages unchanged; tests pass
- Do NOT: create FR URLs for other pages without a plan
- Effort: M · Source report(s): 21

### D6. Measurement

### TASK-039: Fortnightly SERP check
- Priority: P1 · Type: measurement · Owner: seo-audit-agent · Depends on: none
- Why: track position vs the baseline
- Inputs needed: none
- Files / URLs involved: `scripts/serp-audit/` + the focused 2-page check (`gl=ma`, `hl=en`); queries: dmc marrakech, marrakech dmc, dmc morocco, agence réceptive marrakech (+ `gl=fr hl=fr` for "dmc marrakech", "séminaire marrakech" after deploy)
- Steps: 3 runs; report the median; record map pack/AIO presence and the MQ URL; save to `evidence/phaseN/serp/`
- Acceptance criteria: a row is added to the KPI log each cycle
- Do NOT: bypass CAPTCHAs; use the 10-page pagination for positions (artefact risk)
- Effort: S · Source report(s): 14, 18, 23

### TASK-040: Weekly GSC report
- Priority: P1 · Type: gsc · Owner: seo-audit-agent · Depends on: TASK-008
- Why: B3
- Inputs needed: GSC access
- Files / URLs involved: `gsc_query.py --property sc-domain:morocco-quest.com`
- Steps: impressions, clicks, CTR, position for the "dmc" query set per URL
- Acceptance criteria: weekly row logged
- Do NOT: query any other property
- Effort: S · Source report(s): 23

### TASK-041: Monthly authority and GBP check
- Priority: P2 · Type: measurement · Owner: seo-audit-agent + owner (GBP numbers)
- Depends on: none
- Why: T1/T3
- Inputs needed: GBP insights (owner)
- Files / URLs involved: Semrush `backlinks_overview` (root + 2 URLs, ≈120 units)
- Steps: record AS, non-spam RDs to the 2 URLs, GBP review count/rating, map-pack presence
- Acceptance criteria: monthly row logged; Semrush spend ≤150 units/month
- Do NOT: pull large refdomain exports without need
- Effort: S · Source report(s): 07, 11, 20

### TASK-042: 14-day post-deploy indexing and hreflang review
- Priority: P1 · Type: gsc · Owner: seo-audit-agent · Depends on: TASK-009 (+ TASK-008 for the API)
- Why: confirm Google picked up both pages correctly
- Inputs needed: GSC access
- Files / URLs involved: both URLs
- Steps: URL Inspection: indexed? Google-selected canonical = self? hreflang errors? SERP title updated?
- Acceptance criteria: both "URL is on Google", canonical = self, no hreflang errors, new title visible in the SERP
- Do NOT: re-request indexing repeatedly
- Effort: S · Source report(s): 23

### Task count summary

| Priority | Count | Task IDs |
|---|---|---|
| P0 | 17 | 001–017 |
| P1 | 16 | 018–026, 028–030, 037, 039, 040, 042 |
| P2 | 5 | 031–034, 041 |
| P3 | 4 | 027, 035, 036, 038 |

**Total: 42 tasks** (P0 17 · P1 16 · P2 5 · P3 4).

| Owner type | Tasks |
|---|---|
| owner (Mounir / business) | 003, 004, 005, 007, 008, 011, 012, 014, 016, 023, 026, 030, 033 (13) + co-owner on 009, 013, 015, 034, 041 |
| code-agent | 001, 002, 018, 019, 020, 022, 024, 025, 027, 036, 038 (11) |
| content-agent | 017, 021, 034 (3) |
| seo-audit-agent | 006, 009, 010, 037, 039, 040, 041, 042 (8) |
| outreach (human) | 013, 015, 028, 029, 031, 032, 035 (7) |

---

## Part E — Owner checklist (plain language)

1. **Approve the release.** Look at the staged changes (TASK-001) and say yes. Then deploy, clear the caches, and send one test enquiry in English and one in French.
2. **Give Google access.** In Search Console, add the service account email as a user on morocco-quest.com.
3. **Google Business Profile.** Confirm you manage "Morocco Quest DMC", then fix the category, address, services and description, and add the `/dmc-marrakech` link and real photos. After each programme, ask clients for a review.
4. **Send your licence details:** licence number, legal company name, RC/ICE, insurance. These are needed for the Visit Marrakech listing and for the trust bar.
5. **Apply to the Visit Marrakech MICE DMC directory** (CRT Marrakech-Safi).
6. **Send 2–3 real programmes** you delivered (group type, size, dates, venues, what you did, one result or quote) with photos and the client's OK.
7. **Send real photos:** an event, the team at the office, vehicles at the airport, a riad buy-out. Confirm who owns the 21 images currently used.
8. **Name your B2B contact** (name, role, photo).
9. **Confirm the wording** of the FAQ payment terms, your policy on not contacting partners' clients, and the 4 guides' consent.
10. **Decide on the site-wide claims:** the /about awards, "licensed" in the site schema, and the anonymous testimonials on the other DMC pages (keep with proof, or remove).

---

## Part F — Agent execution plan

**Order and parallel tracks:**

```
Track 1 (release, sequential):  001 → 002 → 003 → 004 → 005 → 006 → 007 → 009 → 037 → 042
Track 2 (Google access):        008 → 010 → 040
Track 3 (owner trust, parallel from day 1): 011, 012, 016, 023, 026, 030
Track 4 (presence, after Track 3 inputs):   012 → 013 → 014 ; 011 → 015 ; 011 → 031, 032 ; 016+011 → 033
Track 5 (on-page fills, after Track 1 + inputs): 017, 018, 019, 020, 021, 022, 024, 025
Track 6 (authority content):    006 → 028, 034 ; 016 → 029 ; 017 → 035
Track 7 (measurement, recurring): 039 (every 2 weeks), 040 (weekly), 041 (monthly)
Backlog: 027, 036, 038
```

**Agent types and permissions:**

| Agent | May touch | Must not |
|---|---|---|
| code-agent | Repo files named in its task; `php artisan test`; local server | Deploy, commit or push without owner approval; invent content; change unrelated pages |
| content-agent | `resources/content/dmc-marrakech/*.php`, `docs/seo/dmc-marrakech-benchmarking/drafts/` | Code/layout changes; unverified facts |
| seo-audit-agent | Read-only live fetches, `scripts/serp-audit/`, Semrush (≤150 units/month), GSC **only with an explicit morocco-quest property**, `docs/seo/dmc-marrakech-benchmarking/evidence/phaseN/` | Any write to the site; the LMT property; CAPTCHA bypass |
| outreach (human) | Emails, directory forms, partner contacts | Paid links, link exchanges, claims before approval |
| owner | Approvals, facts, GBP/Tripadvisor/GSC accounts, deployment | — |

**Definition of done (whole project):**
1. Phase 3 is live on production: both URLs 200, new titles, hreflang pair, FR in the sitemap, caches cleared (TASK-006 evidence).
2. GSC access works; both URLs indexed with self-canonical; weekly reporting running.
3. GBP optimised and review programme running; Visit Marrakech application submitted (listing live or decision recorded).
4. Licence, ≥2 case studies, named contact and original hero photo published; no unverified claims left on the DMC pages or the site-wide items in TASK-024.
5. Outreach log shows partner/supplier/directory actions, with live links recorded.
6. Measurement cadence (TASK-039/040/041) running for at least 3 months. Ranking outcome reported honestly against the baseline, with no promise of a position.

---

## Part G — KPIs and review dates

| KPI | Tool | Baseline | Target to watch (not promised) | Cadence | Next check |
|---|---|---|---|---|---|
| "dmc marrakech" position (Google MA, desktop, median of 3) | Focused SERP check | #15/#18/#15 (11-24); **#14 ×3 (11-25)** | Page 1 (≤10), then top 3 | Every 2 weeks | 2026-12-09 |
| "marrakech dmc", "dmc morocco", "agence réceptive marrakech" | Same | Not in top 20 (11-25) | Enters top 20 | Every 2 weeks | 2026-12-09 |
| FR: "dmc marrakech", "séminaire marrakech" (gl=fr, hl=fr) | Same | Not measured | First measurement | Monthly after deploy | Deploy + 28 days |
| Map pack presence for "dmc marrakech" | SERP capture | Absent | Present | Every 2 weeks | 2026-12-09 |
| Named in the AI Overview | SERP capture | Absent | Mentioned | Every 2 weeks | 2026-12-09 |
| Phase 3 live | curl smoke test | **Not live** | Live | Once, then on each deploy | Deploy day |
| Both URLs indexed, canonical = self | GSC URL Inspection | Unverified | Yes | Deploy + 14 days, then monthly | Deploy + 14 days |
| Impressions/clicks/CTR for "dmc" queries | GSC | Unverified | Rising trend | Weekly | After TASK-008 |
| Authority Score (domain) | Semrush | 2 (11-25) | Toward the market median (9) | Monthly | 2026-12-25 |
| Non-spam referring domains to the 2 URLs | Semrush URL report + outreach log | 0 | Growing | Monthly | 2026-12-25 |
| Visit Marrakech listing | Manual | Not listed | Listed | On response | After TASK-015 |
| GBP reviews / rating | GBP | Owner to report | Steady growth from real clients | Monthly | 2026-12-25 |
| B2B enquiries by `page_source` | Contact logs / GA4 | Owner to report | Trend | Monthly | 2026-12-25 |

---

## Part H — Evidence and sources

**Created in this review (`evidence/phase4/`):**
- `live/dmc-marrakech.html`, `live/dmc-marrakech.headers`, `live/fr_dmc-marrakech.html` (404), `live/fr_dmc-marrakech.headers`, `live/sitemap.xml`, `live/robots.txt`. Fetched 2026-11-25 11:56 UTC.
- `serp/run1..3/serp/*.html.gz` (gzip) + `serp-check-2026-11-25.json`, `serp/run1..3/screenshots/*.jpg`. 3 runs × 4 queries × 2 pages, 11:57–12:03 UTC.
- `cannibalisation-live-2026-11-25.csv`: title, H1, canonical, robots and body links for 13 live MQ pages.

**Live URLs checked:**
- <https://morocco-quest.com/dmc-marrakech> (200, old version, `X-Page-Cache: hit`)
- <https://morocco-quest.com/fr/dmc-marrakech> (404)
- <https://morocco-quest.com/sitemap.xml> (no FR entry)
- <https://morocco-quest.com/robots.txt> (not blocking)
- The homepage, /about, /contact, /destinations/marrakech and the 7 sister DMC pages (all 200; none of the Phase 1/3 links are live)

**Semrush (2026-11-25, ≈100 units):**
- `backlinks_overview` morocco-quest.com: AS 2, 2,225 backlinks, 2,122 RDs, 2,145 follow.
- `backlinks_overview` URL `/dmc-marrakech`: no data.
- `resource_organic` US "dmc": morocco dmc #20 (`/tag/morocco-dmc`, stale snapshot), dmc morocco #43 (`/dmc-marrakech`).

**GSC:** `gsc_query.py sites` → only `https://www.local-morocco-tours.com/` (not queried further).

**Previous reports:**
- Phase 1: [01](01-ranking-baseline.md) · [02](02-top-10-competitor-analysis.md) · [03](03-competitor-comparison.csv) · [03a](03a-competitor-comparison-top7-detailed.csv) · [03-50](03-morocco-50-site-benchmark.csv) · [04](04-keyword-semantic-research.csv) · [05](05-content-gap-analysis.md) · [06](06-technical-seo-audit.md) · [07](07-backlink-authority-analysis.md) · [08](08-ranking-improvement-strategy.md) · [09](09-implementation-log.md) · [10](10-final-validation.md) · [11](11-morocco-50-site-landscape.md)
- Phase 2: [12](12-competitor-1-deep-audit.md) · [13](13-competitor-2-deep-audit.md) · [14](14-top-2-vs-morocco-quest-comparison.md) · [15](15-missing-sections-and-image-recommendations.md) · [16](16-dmc-marrakech-winning-page-blueprint.md) · [17](17-prioritized-implementation-roadmap.md) · [18](18-evidence-and-sources.md)
- Phase 3: [19](19-verified-business-facts-needed.md) · [20](20-authority-building-plan.md) · [21](21-implementation-report.md) · [22](22-final-asset-inventory.md) · [23](23-final-action-checklist.md)
- Evidence: `evidence/` (phase 1 SERP CSVs), `evidence/phase2/`, `evidence/phase3/` (screenshots, `make_images.py`, `image_manifest.json`)

**Out of scope (another workstream, not modified):** [20-our-tours-inventory.csv](20-our-tours-inventory.csv), `evidence/phase4-tours/`, `docs/reports/COMPETITOR_*_2026-11.md`.
