# T-41 — Should `/tag/morocco-dmc` redirect to `/dmc-marrakech`? (10 Dec 2026)

**Update 10 Dec (GSC access granted): CLOSED — no redirect.** URL Inspection: "Excluded by 'noindex' tag", last crawl 1 Dec 2026, Google canonical = self; last impression 1 Dec, none after. Trigger step 2 applies.

**Original decision: not now.** Keep the noindex. Re-check with GSC URL Inspection once T-08 is done; implement the 301 only if Google still has the tag page indexed or shows it for DMC queries.

## Findings
| Check | Result | Source |
|---|---|---|
| HTTP status | 200 | curl, 10 Dec |
| Robots | `<meta name="robots" content="noindex,follow">`, no X-Robots-Tag header | live HTML / headers |
| Noindex since | 29 Sep 2026 (commit `038391d` "blog archives: noindex tags") | git log |
| Canonical | self (`/tag/morocco-dmc`) | live HTML |
| In sitemap | No | sitemap.xml, 10 Dec |
| Internal links | **0** from home, /blog, the tagged post and the DMC hub (post footers show tags as plain labels since Oct) | live HTML |
| Content | 1 tagged post ("Incentive Trips in Marrakech & Agafay"; that post, like every page, already links to `/dmc-marrakech` through the header) + sidebar; ~284 words | live HTML |
| Backlinks | None in Semrush (`backlinks_overview` URL = no data) | Semrush, 10 Dec |
| Rankings | "morocco dmc" #20 (US), traffic 0, **last seen by Semrush 6 Nov 2026** — 5 weeks after the noindex went live | Semrush `resource_organic` |
| Ranking history | Not available (Semrush history reports are not in this plan: 403) | — |
| Indexed now? | **Unknown** — needs GSC URL Inspection (blocked by T-08); no `site:` scraping | — |

## Assessment
- **Benefit of a 301: small.** No backlinks, no traffic, real volume of "morocco dmc" ≈ 10–30/month. The only gain would be moving whatever relevance Google still holds for this URL onto the hub, and removing the last second MQ URL for that query.
- **Risk: very low.** The page is orphaned, noindexed and has no unique content; nobody reaches it except from Google.
- **Cost:** the tag route is dynamic (`TagController@show`), so the redirect needs a special case or a SlugRedirector rule plus a test. The tag archive would no longer be reachable at that URL.
- The noindex already does the main job. Because the page has no links, Google recrawls it rarely, which explains why Semrush still saw it on 6 Nov.

## Trigger to implement (after T-08)
1. GSC → URL Inspection on `https://morocco-quest.com/tag/morocco-dmc`.
2. If "URL is not on Google" → close T-41, no change.
3. If still indexed or it has impressions for DMC queries in Performance → implement the 301 (one rule + test), deploy only with approval, then request indexing for `/dmc-marrakech`.
