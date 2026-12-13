"""Read-only technical crawl of morocco-quest.com (live). 2026-12-13.

BFS from the homepage plus every sitemap URL. For each internal HTML page:
status, redirect target, canonical, robots, hreflang, title, description,
H1 count, JSON-LD validity, internal links, crawl depth, inlinks.
Redirects are NOT followed automatically, so chains are visible.

Usage: python -I tech_crawl.py <out_dir>
"""
import sys, re, time, json, csv, html, urllib.request, urllib.error, urllib.parse
from collections import deque, defaultdict

sys.stdout.reconfigure(encoding="utf-8")
OUT = sys.argv[1] if len(sys.argv) > 1 else "."
BASE = "https://morocco-quest.com"
UA = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36"
SKIP_EXT = re.compile(r"\.(jpg|jpeg|png|webp|gif|svg|pdf|css|js|ico|xml|txt|mp4|woff2?)$", re.I)
MAX = 400


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


opener = urllib.request.build_opener(NoRedirect)


def fetch(u):
    req = urllib.request.Request(u, headers={"User-Agent": UA, "Accept": "text/html"})
    for attempt in range(2):
        try:
            r = opener.open(req, timeout=40)
            return r.status, dict(r.headers), r.read().decode("utf-8", "replace")
        except urllib.error.HTTPError as e:
            return e.code, dict(e.headers), (e.read().decode("utf-8", "replace") if e.code < 300 or e.code >= 400 else "")
        except Exception as e:
            if attempt:
                return 0, {}, str(e)
            time.sleep(3)


def norm(href, page):
    href = html.unescape(href.strip())
    if not href or href.startswith(("#", "mailto:", "tel:", "javascript:", "whatsapp:")):
        return None
    u = urllib.parse.urljoin(page, href)
    p = urllib.parse.urlsplit(u)
    if p.netloc not in ("morocco-quest.com", "www.morocco-quest.com"):
        return None
    path = p.path or "/"
    if SKIP_EXT.search(path) or path.startswith(("/storage/", "/assets/", "/admin", "/livewire", "/track/")):
        return None
    return urllib.parse.urlunsplit(("https", p.netloc, path, p.query, ""))


def first(p, s):
    m = re.search(p, s, re.I | re.S)
    return html.unescape(re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", m.group(1)))).strip() if m else ""


st, _, sm = fetch(BASE + "/sitemap.xml")
sitemap = set(re.findall(r"<loc>([^<]+)</loc>", sm))
depth = {BASE + "/": 0}
q = deque([BASE + "/"])
for u in sorted(sitemap):
    if u not in depth:
        depth[u] = 99  # reached only via sitemap until a link is found
        q.append(u)
rows, links_out, inlinks = {}, {}, defaultdict(set)
queued = set(q)  # dedupe the queue (a duplicate-filled queue hid page-2 URLs in the first run)
seen = set()
while q and len(seen) < MAX:
    u = q.popleft()
    if u in seen:
        continue
    seen.add(u)
    code, hdr, body = fetch(u)
    loc = hdr.get("Location") or hdr.get("location") or ""
    row = {"url": u, "status": code, "location": loc, "in_sitemap": u in sitemap}
    if code == 200 and "text/html" in (hdr.get("Content-Type") or hdr.get("content-type") or ""):
        row["title"] = first(r"<title[^>]*>(.*?)</title>", body)
        row["description"] = first(r'<meta\s+name="description"\s+content="([^"]*)"', body)
        row["canonical"] = first(r'<link\s+rel="canonical"\s+href="([^"]*)"', body)
        row["robots"] = first(r'<meta\s+name="robots"\s+content="([^"]*)"', body)
        row["h1_count"] = len(re.findall(r"<h1[\s>]", body, re.I))
        row["hreflang"] = ";".join(re.findall(r'hreflang="([^"]+)"', body[: body.find("</head>")] if "</head>" in body else body))
        row["html_lang"] = first(r"<html[^>]*\slang=\"([^\"]+)\"", body)
        ld_ok, ld_bad, types = 0, 0, []
        for blk in re.findall(r'<script[^>]+application/ld\+json[^>]*>(.*?)</script>', body, re.S | re.I):
            try:
                d = json.loads(blk)
                ld_ok += 1
                for it in (d if isinstance(d, list) else d.get("@graph", [d])):
                    if isinstance(it, dict):
                        types.append(str(it.get("@type")))
            except Exception:
                ld_bad += 1
        row["jsonld_ok"], row["jsonld_bad"], row["jsonld_types"] = ld_ok, ld_bad, "|".join(types)
        outs = set()
        main = re.sub(r"(?is)<(script|style|noscript)[^>]*>.*?</\1>", " ", body)
        for h in re.findall(r'<a\s[^>]*href="([^"]+)"', main, re.I):
            n = norm(h, u)
            if n and n != u:
                outs.add(n)
        links_out[u] = outs
        for n in outs:
            inlinks[n].add(u)
            nd = depth.get(u, 99) + 1
            if n not in depth or depth[n] > nd:
                depth[n] = nd
            if n not in seen and n not in queued and len(queued) < MAX:
                queued.add(n)
                q.append(n)
    rows[u] = row
    time.sleep(0.6)

cols = ["url", "status", "location", "in_sitemap", "depth", "inlinks", "title", "description", "canonical", "robots",
        "h1_count", "html_lang", "hreflang", "jsonld_ok", "jsonld_bad", "jsonld_types"]
with open(f"{OUT}/tech-crawl-2026-12-13.csv", "w", newline="", encoding="utf-8") as fh:
    w = csv.DictWriter(fh, cols, extrasaction="ignore")
    w.writeheader()
    for u, r in sorted(rows.items()):
        r["depth"] = depth.get(u, 99)
        r["inlinks"] = len(inlinks.get(u, ()))
        w.writerow(r)
broken = [(src, dst, rows[dst]["status"], rows[dst].get("location", "")) for dst in rows for src in inlinks.get(dst, ())
          if rows[dst]["status"] != 200]
with open(f"{OUT}/tech-crawl-non200-links-2026-12-13.csv", "w", newline="", encoding="utf-8") as fh:
    w = csv.writer(fh)
    w.writerow(["source", "target", "status", "location"])
    w.writerows(sorted(broken))
print("crawled", len(rows), "sitemap", len(sitemap), "non-200 link edges", len(broken))
