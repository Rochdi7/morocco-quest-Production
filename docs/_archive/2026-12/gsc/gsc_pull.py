"""Pull GSC comparisons for morocco-quest.com only (property passed explicitly)."""
import sys, json, datetime as dt
sys.path.insert(0, r"C:/Users/ASUS/.claude/skills/seo/scripts")
import warnings; warnings.filterwarnings("ignore")
from gsc_query import _build_gsc_service

PROP = "https://morocco-quest.com/"
OUT = sys.argv[1]
svc = _build_gsc_service()

def q(start, end, dims, filters=None, limit=1000, stype="web"):
    body = {"startDate": str(start), "endDate": str(end), "dimensions": dims, "rowLimit": limit, "type": stype, "dataState": "final"}
    if filters: body["dimensionFilterGroups"] = [{"filters": filters}]
    return svc.searchanalytics().query(siteUrl=PROP, body=body).execute().get("rows", [])

# latest final date
days = q(dt.date.today() - dt.timedelta(days=10), dt.date.today(), ["date"])
last = dt.date.fromisoformat(max(r["keys"][0] for r in days)) if days else dt.date.today() - dt.timedelta(days=3)
P = {
    "28d": (last - dt.timedelta(days=27), last),
    "28d_prev": (last - dt.timedelta(days=55), last - dt.timedelta(days=28)),
    "3m": (last - dt.timedelta(days=89), last),
    "3m_prev": (last - dt.timedelta(days=179), last - dt.timedelta(days=90)),
}
res = {"property": PROP, "last_final_date": str(last), "periods": {k: [str(a), str(b)] for k, (a, b) in P.items()}}
for k, (a, b) in P.items():
    res[k] = {
        "total": q(a, b, []),
        "query": q(a, b, ["query"]),
        "page": q(a, b, ["page"]),
        "country": q(a, b, ["country"]),
        "device": q(a, b, ["device"]),
        "searchAppearance": [],
    }
    for st in ("image", "discover"):
        try: res[k][f"type_{st}"] = q(a, b, [], stype=st)
        except Exception as e: res[k][f"type_{st}"] = str(e)
# DMC detail: query x page x country for anything containing "dmc" or the DMC pages
a, b = P["3m"]
res["dmc_query_page_country"] = q(a, b, ["query", "page", "country"], [{"dimension": "query", "operator": "contains", "expression": "dmc"}])
res["dmc_pages_queries_3m"] = q(a, b, ["page", "query"], [{"dimension": "page", "operator": "contains", "expression": "dmc-marrakech"}])
res["dmc_pages_daily"] = q(last - dt.timedelta(days=60), last, ["date", "page"], [{"dimension": "page", "operator": "contains", "expression": "dmc-marrakech"}])
res["brand_3m"] = q(a, b, ["query", "page"], [{"dimension": "query", "operator": "contains", "expression": "quest"}])
res["daily_180"] = q(last - dt.timedelta(days=179), last, ["date"])
json.dump(res, open(OUT, "w", encoding="utf-8"), indent=1, ensure_ascii=False)
print("ok", last, {k: v for k, v in res["periods"].items()})
