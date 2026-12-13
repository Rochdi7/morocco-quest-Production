"""Live post-deploy check for the Dec 2026 SEO release (morocco-quest.com). Read-only.

Run after deploying commits 17557f1 + 37849b8:  python -I post_deploy_check.py
Exit code 0 = all checks passed.
"""
import sys, re, json, time, urllib.request, urllib.error

sys.stdout.reconfigure(encoding="utf-8")
BASE = "https://morocco-quest.com"
UA = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36"

REDIRECTS = {
    "/activities/a-day-in-blue-chefchaouen-day-trip-from-fez": "/activities/chefchaouen-blue-city-day-trip-from-fez-private-luxury-experience",
    "/tours/5-day-marrakech-sahara-desert-tour": "/tours/5-day-marrakech-sahara-luxury-desert-discovery-adventure-tour",
    "/activities/casablanca-city-tour-half-day-highlights": "/activities/casablanca-half-day-city-tour-private-cultural-coastal-experience",
    "/activities/tangier-in-a-day-high-speed-escape-from-rabat": "/activities/tangier-day-trip-from-rabat-high-speed-luxury-experience-by-al-boraq",
    "/activities/day-trip-to-essaouira-from-marrakech": "/activities/essaouira-day-trip-from-marrakech-private-atlantic-coast-experience",
    "/tours/5-day-marrakech-essaouira-private-tour": "/tours/5-day-marrakech-essaouira-luxury-duo-private-morocco-tour",
    "/tours/5-day-marrakech-city-break": "/tours/5-day-marrakech-luxury-city-break-gardens-culture-relaxation",
    "/activities/tangier-city-tour-where-continents-meet-and-cultures-blend": "/activities/tangier-full-day-city-tour-private-cultural-journey-at-the-gateway-of-africa",
    "/activities/half-day-agadir-city-tour-coastal-culture-panoramic-views": "/activities/agadir-half-day-city-tour-private-coastal-cultural-experience",
    "/activities/a-taste-of-prestige-day-trip-to-chateau-roslane-from-fez": "/activities/chateau-roslane-day-trip-from-fez-private-prestige-wine-experience",
    "/activities/moroccan-wellness-ritual-1hour-hammam-1hour-massage": "/activities/moroccan-wellness-ritual-private-hammam-massage-experience-in-marrakech",
    "/tours/5-day-rabat-city-break-rich-history-local-flavors": "/tours/5-day-rabat-luxury-city-break-rich-history-local-flavors",
    "/tours/5-day-tangier-city-break-art-culture-coastal-charms": "/tours/5-day-tangier-luxury-city-break-art-culture-coastal-charms",
}


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


opener = urllib.request.build_opener(NoRedirect)


def get(path):
    req = urllib.request.Request(BASE + path, headers={"User-Agent": UA})
    try:
        r = opener.open(req, timeout=40)
        return r.status, r.headers.get("Location", ""), r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        return e.code, e.headers.get("Location", ""), ""


fails = []


def check(ok, label):
    print(("PASS " if ok else "FAIL ") + label)
    if not ok:
        fails.append(label)


for old, new in REDIRECTS.items():
    st, loc, _ = get(old)
    check(st == 301 and loc.rstrip("/") == BASE + new, f"301 {old} -> {loc or st}")
    st2, _, _ = get(new)
    check(st2 == 200, f"target 200 {new} ({st2})")
    time.sleep(0.6)

HIDDEN = re.compile(r'<(p|figcaption)\s+class="(image-caption\s+)?visually-hidden"')
for path in ["/about", "/faq", "/contact", "/destination-management-company", "/experiences", "/tours", "/destinations",
             "/blog/moroccos-must-see-festivals-and-moussems-in-2025-and-2026"]:
    st, _, html = get(path)
    check(st == 200 and not HIDDEN.search(html), f"no hidden copy {path} ({st})")
    time.sleep(0.6)

st, _, html = get("/blog")
check("?page=2" in html, "/blog links to ?page=2")
st, _, html = get("/blog/moroccos-must-see-festivals-and-moussems-in-2025-and-2026")
check("Planning a corporate programme" not in html, "festivals post has no MICE block")
st, _, html = get("/tours/type/multi-day")
types = [json.loads(j).get("@type") for j in re.findall(r'<script type="application/ld\+json">(.*?)</script>', html, re.S) if j.strip().startswith("{")]
check("Compare our multi-day Morocco tours" in html, "multi-day comparison table")
check("ItemList" in types and "BreadcrumbList" in types, f"multi-day schema {types}")
for path, needle in [("/activities/category/city-tours", "Compare our private city tours in Morocco"),
                     ("/activities/category/day-trips", "Day trips and excursions by departure city"),
                     ("/faq", "is-morocco-safe-for-american-travelers-in-2026"),
                     ("/destination-management-company", "Group Size (Pax) *"),
                     ("/dmc-marrakech", "DMC Marrakech: Destination Management Company")]:
    st, _, html = get(path)
    check(st == 200 and needle in html, f"{path} contains '{needle[:40]}'")
    time.sleep(0.6)

print(f"\n{len(fails)} failed")
sys.exit(1 if fails else 0)
