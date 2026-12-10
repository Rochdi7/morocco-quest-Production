# DMC Marrakech first page + keyword audit — 10 Dec 2026

Internal working report. Short version: [`docs/2026-12/SUMMARY.md`](../../2026-12/SUMMARY.md).
Raw Semrush data: [`semrush-keywords-2026-12-10.csv`](semrush-keywords-2026-12-10.csv).

## Data sources and limits

| Source | Status |
|---|---|
| GSC API | **Not available.** The service account still sees only local-morocco-tours.com (T-08). Not queried. The only GSC data is the Insights screenshot (last 28 days). |
| Live Google SERP (Playwright, gl=ma / gl=fr, pws=0) | **Blocked by CAPTCHA** on all 5 queries on 10 Dec. No bypass. Captures deleted. |
| SE Ranking SERP API | Subscription **expired** 10 Nov 2026. |
| Semrush API | Used: about **1,100 units** (39,400 → 38,590 left as last reported). Calls: 3 × `phrase_these` (US 32 kw, FR 20, UK 13), `resource_organic` MQ (US, plus FR/UK/MA/CA with no data), `phrase_organic` top 10 for "dmc marrakech" and "morocco dmc" (US), 5 × `backlinks_overview`. Nothing re-queried that November already had, except volumes needed for this check. |
| Live site (curl) | Both DMC pages, home, /destination-management-company, /tag/morocco-dmc, robots.txt, sitemap.xml. |

## A. GSC traffic diagnosis (clicks −36 %, impressions +20 %)

> **Superseded** by real GSC data: [`gsc-diagnosis-2026-12-10.md`](gsc-diagnosis-2026-12-10.md).

From the screenshot: 27 clicks (previous ≈ 42), 2.32K impressions (previous ≈ 1.93K). CTR ≈ 1.2 % (previous ≈ 2.2 %). Homepage 7 clicks (previous ≈ 16), so the homepage explains about 9 of the ~15 lost clicks.

**What the data supports**
1. **New impressions come from low positions.** Semrush US shows MQ in Google's top 100 for only 11 keywords, positions 18–81 (DMC, team building, Morocco-safety blog). The rebuilt EN DMC page and the new FR page (live 1 Dec, both in the sitemap) start collecting impressions on B2B queries well below page 1. Impressions at positions 20+ get almost no clicks, so total impressions rise while CTR falls.
2. **The homepage has no non-brand rankings.** It is not in the top 100 for "morocco tours", "private morocco tours" or "morocco desert tours" (US). Its clicks are almost certainly brand / navigational, so they follow demand for the brand, not SEO changes.
3. **Very small numbers.** −15 clicks over 28 days is within normal week-to-week noise for a site this size; one or two brand searches more or less change the percentage a lot.
4. **Positive signal:** `/fr/dmc-marrakech` went from 0 to 6 clicks in its first weeks. It already brings more clicks than any page except the homepage.

**Not verifiable without GSC data (hypotheses):** seasonal drop in brand demand (Nov–Dec), AI Overview / map pack absorbing clicks on DMC queries (seen in every November SERP run), country mix change.

**To confirm, export from GSC (Performance → Compare):** Queries and Pages tabs for *last 28 days vs previous 28 days* and *last 3 months vs previous 3 months*, plus Countries. Or finish T-08 so the API can pull it.

## B. Keyword replacement report

| Page | Existing keyword | New keyword | Volume | KD | Decision |
|---|---|---|---:|---:|---|
| `/dmc-marrakech` | dmc marrakech | dmc marrakech | 30 US / 20 UK | 7 | **KEEP** primary (priority 1) |
| `/dmc-marrakech` | morocco dmc (260) | morocco dmc | 260 → real ≈ 10–30 | 0 | **KEEP** secondary; volume is a one-month spike in Semrush's trend, don't over-weight it |
| `/dmc-marrakech` | marrakech dmc, dmc morocco | same | 20 / 30 | 0 / 12 | KEEP |
| `/dmc-marrakech` | incoming / receptive / ground handler terms | — | 0 / no data | — | **REMOVE as targets**, keep as semantic wording only |
| `/fr/dmc-marrakech` | dmc marrakech (FR) | dmc marrakech | 20 FR | 0 | KEEP primary |
| `/fr/dmc-marrakech` | agence réceptive marrakech | — | 0 FR | — | **REMOVE as target** (keep in H1/copy as the trade term) |
| `/fr/dmc-marrakech` | — | **séminaire maroc** | 90 FR | 4 | **ADD** secondary (CPC €30.8 = strong commercial value). Already covered by copy ("séminaires … au Maroc") |
| `/fr/dmc-marrakech` | séminaire marrakech, dmc maroc, agence événementielle marrakech | same | 210 / 20 / 30 | 14 / 0 / 0 | KEEP |
| `/destination-management-company` | what is a dmc | what is a dmc | 480 | 16 | KEEP primary |
| `/destination-management-company` | — | **morocco destination management company** | 260 | 0 | **ADD** secondary — MQ already #44 (US) with this page; title + H1 already contain it |
| `/about` | morocco travel agency (170 / 28) | morocco travel agency | 140 | **13** | KEEP — now the easiest commercial win on the site (KD fell 28 → 13) |
| `/about` | licensed tour operator morocco | **morocco tour companies** | 110 | 20 | **REPLACE** secondary (licence claim unproven, T-24) |
| `/tours` | morocco travel packages (1900 / 18) | morocco travel packages | **590** | 28 | KEEP, volume corrected |
| `/tours` | morocco tour packages (720) | morocco tour packages | 590 | 27 | KEEP, volume corrected |
| `/` | morocco tours (2900 / 41) | morocco tours | 2900 | 38 | KEEP (long-term head term; not in top 100 today) |
| `/` | private morocco tours (320) | private morocco tours | 260 | 31 | KEEP |
| `/` | — | luxury morocco tours | 320 US / 110 UK | 26 / 22 | **ADD as gap** — no luxury hub page; do not add to homepage title. Decide later whether a luxury collection page is justified by products |
| `/team-building-marrakech` | team building marrakech (50 / 2) | team building marrakech | 40 US + **110 FR** | 0 / 14 | KEEP; FR demand is 3× US → FR section is the next FR opportunity after the DMC page |
| Marrakech → Sahara products | sahara desert tours from marrakech | + marrakech desert tour | 260 | 23 | ADD secondary on the Marrakech → Sahara products |
| FR B2C (no pages) | — | agence de voyage maroc / voyage maroc sur mesure | 390 / 170 | 36 / 31 | **Not now** — needs a French B2C site section; record as long-term |

## C. DMC Marrakech ranking report

### Current position
| Date | "dmc marrakech", Google MA desktop | Source |
|---|---|---|
| 26 Aug | #35 | Nov report 01 |
| 24 Nov | #15 / #18 / #15 | 3 live runs |
| 25 Nov | #14 / #14 / #14 | 3 live runs (old page) |
| 1 Dec | not in top 20 ×2 (whole SERP reshuffled) | 2 live runs |
| 10 Dec | **not measured** — CAPTCHA; Semrush US: not in top 100 | Semrush |

Trend: improving Aug → Nov, then volatile after the 1 Dec rebuild (new content + new FR URL + hreflang). Google typically re-evaluates for 2–6 weeks after a rebuild. Measure again in the planned mid/late-December 3-run check (T-39) before changing anything on the page.

**EN vs FR:** FR is the stronger performer right now (6 clicks in the screenshot vs EN only partly visible, ~2–5). Keep both: EN serves UK/US/international agencies (EN volume 30+20), FR serves France/Morocco/Belgium (FR 20 for the keyword, 210 + 90 for "séminaire"). hreflang is correct, canonicals self-reference, both 200, both in the sitemap → **no cannibalisation between them**. `/tag/morocco-dmc` is `noindex,follow` but Semrush still credits it with #20 for "morocco dmc" (stale or still indexed).

### Who is on page 1 (Semrush US, "dmc marrakech")
| # | Result | Type | Authority Score / ref. domains |
|---|---|---|---|
| 1 | dmc-marrakech.com | exact-match domain | (Nov: spam-only links) |
| 2 | your-morocco-dmc.com | EMD-style DMC site | AS 6 / 2,208 |
| 3 | dmcmarrakech.com | exact-match domain | AS 7 / 2,384 |
| 4 | attendance.ma | Moroccan DMC | AS 4 / 1,100 |
| 5 | globaldmcpartners.com /destination/morocco/marrakech | DMC network page | — |
| 6 | tripadvisor.com — "View Morocco Travel company DMC Marrakech" | listing | — |
| 7 | visitmoroccodmc.com | DMC site | AS 9 / 2,640 |
| 8 | originallymorocco.com | DMC site | — |
| 9 | mice.visitmarrakech.com — DMC directory | official CRT directory | (Nov: AS 47) |
| 10 | instagram.com/traveldesigndmc | social profile | — |
| — | **morocco-quest.com** | — | **AS 2 / 2,204** |

"morocco dmc" page 1: 2 Tripadvisor listings, 2 Facebook pages, 1dmcworld.com directory, viewmorocco, visitmoroccodmc, dudmc, activ-travel, an old blog post.

**What they do better**
1. **Exact-match names / domains** — 3 of the top 3 carry "DMC Marrakech/Morocco" in the domain. MQ cannot copy that; it must win on relevance + authority + entity signals.
2. **Third-party listings rank themselves.** 4 of 10 results (DMC listings on Tripadvisor, a DMC network, the CRT directory, Instagram) are profiles of DMCs on other sites. MQ is in none of them for DMC.
3. **Google Business Profile.** Map pack + AI Overview (built from GBPs) appear above organic every November run. MQ has no DMC profile.
4. **Authority:** the gap is small (MQ AS 2 vs 4–9). MQ, your-morocco-dmc and dmcmarrakech all show ~2,200 referring domains with very low AS — the same low-quality link network. Ten to twenty real, relevant links would put MQ above most of page 1.
5. **Content is not the gap.** MQ's page has 3,091 words (EN) / 3,443 (FR), correct schema (TravelAgency, Service, BreadcrumbList), 15 sections; November ranked MQ 5th of 45 sites on depth.

### Weaknesses on MQ's side
- No GBP, no directory listings, no DMC-named Tripadvisor presence (T-12/13/14, T-15, T-30/31).
- No proof facts (licence, case studies, named B2B contact, memberships) — waiting on owner (T-11…T-24).
- FR page gets almost no internal links from other pages (only the language switch on the EN page); the site has no other French content.
- Sitemap gave the DMC pages no `lastmod` → **fixed locally today**.
- GSC access missing, so the plan cannot be steered by query-level data.

## D. Keyword mapping (important pages)

| Page | Primary | Secondary |
|---|---|---|
| `/` | morocco tours (2900/38) | private morocco tours (260/31), morocco desert tours (390/31), morocco tailor made tours (20) |
| `/tours` | morocco travel packages (590/28) | morocco tour packages (590/27), morocco tours from marrakech (20) |
| `/tours/type/multi-day` | 5 day morocco tour (110/8) | 6/8/9 day morocco tour |
| `/tours/type/one-day` | morocco day tours | day trips from marrakech, marrakech private tours (110/23) |
| `/about` | morocco travel agency (140/13) | morocco tour companies (110/20), best morocco tour companies (260/33), morocco tour operator (40/36) |
| `/dmc-marrakech` | dmc marrakech (30/7) | marrakech dmc (20), dmc morocco (30/12), morocco dmc (spiky, ~10–30) |
| `/fr/dmc-marrakech` | dmc marrakech FR (20) | séminaire marrakech (210/14), séminaire maroc (90/4), dmc maroc (20), agence événementielle marrakech (30), incentive maroc (20) |
| `/destination-management-company` | what is a dmc (480/16) | morocco destination management company (260/0), destination management company (2900/19) |
| `/meetings-conventions-management` | mice marrakech | mice morocco (20) |
| `/team-building-marrakech` | team building marrakech (40 US / 110 FR) | incentive travel marrakech |
| Sahara products from Marrakech | sahara desert tours from marrakech (170/15) | marrakech desert tour (260/23) |
| Blog luxury Sahara post | luxury morocco desert tour (50/20, MQ #47) | luxury morocco tours (320/26) until a hub exists |

## E. Prioritised plan

### 1. Critical indexing / technical
| Task | Who | Status |
|---|---|---|
| Give GSC access to the service account (T-08) — or export the comparisons listed in §A | Owner | **Blocker** |
| Request indexing for both DMC URLs; resubmit sitemap (T-09) | Owner / CodeSommet | Not confirmed |
| Sitemap `lastmod` for both DMC pages (from content file dates) | CodeSommet | **Done locally 10 Dec**, test added, 72 tests pass; needs deploy approval |
| `/tag/morocco-dmc` (noindex, still credited by Semrush) → 301 to `/dmc-marrakech` | CodeSommet | **Proposed, needs approval.** Evidence: the tag page, not the hub, is the only MQ URL Semrush sees for "morocco dmc"; it is noindexed so its signals are wasted. Risk: low (tag page has 284 words, no unique content) |
| Category URLs with spaces → slugs + 301 (`Art%20Tours` etc. still in sitemap) | CodeSommet | Open |

### 2. DMC Marrakech page-1 roadmap
| Milestone | By | Actions | Success measure |
|---|---|---|---|
| M0 baseline | 20 Dec | 3-run SERP check (MA-en, FR-fr) from a non-blocked browser; GSC query/page export | Position recorded; GSC position for "dmc marrakech" per page |
| M1 entity + listings | 15 Jan | GBP "Morocco Quest" with DMC services/category (real business name only, no keyword stuffing); Visit Marrakech MICE directory application; DMC description + services on the Tripadvisor listing; 1dmcworld / other DMC directories; LinkedIn/Instagram B2B profile mentioning DMC Marrakech | ≥ 3 listings live; GBP verified; stable top 20 in 3/3 runs |
| M2 proof + links | 28 Feb | 2 case studies (EN+FR, slot ready); named B2B contact; 5+ GBP reviews; 8–10 relevant links (partner hotels/venues, DMC networks, trade press, Moroccan event partners); 2 supporting blog posts linking to the hub ("How to choose a DMC in Morocco", "Planning a seminar in Marrakech" FR) | Top 15 in 3/3 runs; GBP in map pack for at least one run; GSC impressions for the DMC query cluster rising |
| M3 page 1 | 30 Apr | Continue links (15–20 relevant ref. domains total), refresh facts bar with licence/memberships, internal links from FR team-building content | **Top 10** in ≥ 2/3 runs (MA-en or FR-fr) |

Realistic expectation: page 1 is achievable because page 1 is weak (AS 4–9, EMDs, directories). The search volume is small (~70–100/month across US/UK/FR + unmeasured Morocco), so page 1 means a handful of high-value B2B visits per month, plus visibility in the map pack/AI Overview if the GBP is in place. No ranking is guaranteed.

**Do not:** create another DMC page, change the URL, or rewrite the title again before the M0 check — the current title has been live only since 1 Dec.

### 3. High-value keyword replacements
`/about` secondary "licensed tour operator morocco" → "morocco tour companies" (when T-24 decision is made); add "séminaire maroc" to FR mapping (already in copy); add "morocco destination management company" to the explainer mapping (already in title/H1).

### 4. CTR / titles
Hold titles until GSC query data is available. Candidates once data exists: `/about` title toward "Morocco Travel Agency & Tour Company in Marrakech" (KD 13 / 20 targets); homepage description (remove "licensed" until proven, T-24).

### 5. Content and internal linking
Add links to `/fr/dmc-marrakech` from any future French content; add a FR team-building section/page only if the owner wants French B2B (110 FR searches); 2 DMC blog posts (M2).

### 6. Authority / backlinks
Target list (T-28…T-35): Visit Marrakech MICE directory, Tripadvisor DMC description, 1dmcworld, Global DMC Partners (membership, check cost), Cvent supplier listing, partner riads/venues/hotels (Agafay camps, gala venues), Moroccan event/AV suppliers, trade press. Ignore the existing ~2,200 low-quality referring domains (no disavow needed unless a manual action appears).

### 7. Long-term
Luxury Morocco tours hub (320 US / 110 UK, KD 22–26) if products justify it; French B2C section ("agence de voyage maroc" 390, "voyage maroc sur mesure" 170); 3-day Marrakech → Merzouga product (OPEN_TASKS §3); best-time / what-to-wear guides.
