"""Read-only inventory of live sitemap URLs: title, meta description, H1, canonical, robots. 2026-12-13."""
import sys, re, time, csv, html, urllib.request
sys.stdout.reconfigure(encoding="utf-8")
UA = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36"
def get(u):
    req = urllib.request.Request(u, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=40) as r:
        return r.status, r.read().decode("utf-8", "replace")
st, sm = get("https://morocco-quest.com/sitemap.xml")
open("sitemap-2026-12-13.xml", "w", encoding="utf-8").write(sm)
urls = re.findall(r"<loc>([^<]+)</loc>", sm)
def f(p, s):
    m = re.search(p, s, re.I | re.S); return html.unescape(re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", m.group(1)))).strip() if m else ""
rows = []
for u in urls:
    try:
        st, s = get(u)
    except Exception as e:
        rows.append([u, str(e)[:40], "", "", "", "", "", 0]); continue
    words = len(re.sub(r"<[^>]+>", " ", re.sub(r"(?is)<(script|style)[^>]*>.*?</\1>", " ", s)).split())
    rows.append([u, st, f(r"<title[^>]*>(.*?)</title>", s), f(r'<meta\s+name="description"\s+content="([^"]*)"', s),
                 f(r"<h1[^>]*>(.*?)</h1>", s), f(r'<link\s+rel="canonical"\s+href="([^"]*)"', s), f(r'<meta\s+name="robots"\s+content="([^"]*)"', s), words])
    time.sleep(0.7)
with open("site-inventory-2026-12-13.csv", "w", newline="", encoding="utf-8") as fh:
    w = csv.writer(fh); w.writerow(["url", "status", "title", "meta_description", "h1", "canonical", "robots", "approx_words"]); w.writerows(rows)
print(len(urls), "urls")
