"""GSC pull for keyword research 2026-12-13. Property morocco-quest.com ONLY (explicit)."""
import sys, json, datetime as dt
sys.path.insert(0, r"C:/Users/ASUS/.claude/skills/seo/scripts")
import warnings; warnings.filterwarnings("ignore")
from gsc_query import _build_gsc_service
PROP = "https://morocco-quest.com/"
OUT = sys.argv[1]
svc = _build_gsc_service()
def q(a, b, dims, f=None, limit=5000):
    body = {"startDate": str(a), "endDate": str(b), "dimensions": dims, "rowLimit": limit, "dataState": "final"}
    if f: body["dimensionFilterGroups"] = [{"filters": f}]
    return svc.searchanalytics().query(siteUrl=PROP, body=body).execute().get("rows", [])
days = q(dt.date.today() - dt.timedelta(days=10), dt.date.today(), ["date"])
last = dt.date.fromisoformat(max(r["keys"][0] for r in days))
P = {"3m": (last - dt.timedelta(days=89), last), "3m_prev": (last - dt.timedelta(days=179), last - dt.timedelta(days=90)),
     "12m": (last - dt.timedelta(days=364), last), "28d": (last - dt.timedelta(days=27), last)}
res = {"property": PROP, "pulled": str(dt.date.today()), "last_final_date": str(last), "periods": {k: [str(a), str(b)] for k, (a, b) in P.items()}}
for k, (a, b) in P.items():
    res[k] = {"total": q(a, b, []), "query": q(a, b, ["query"]), "page": q(a, b, ["page"]), "country": q(a, b, ["country"])}
a, b = P["12m"]
res["12m_query_page"] = q(a, b, ["query", "page"])
res["12m_query_country"] = q(a, b, ["query", "country"])
res["12m_page_country"] = q(a, b, ["page", "country"])
a, b = P["3m"]
res["3m_query_page"] = q(a, b, ["query", "page"])
json.dump(res, open(OUT, "w", encoding="utf-8"), indent=1, ensure_ascii=False)
print("ok", last, res["periods"], {k: len(res[k]["query"]) for k in P})
