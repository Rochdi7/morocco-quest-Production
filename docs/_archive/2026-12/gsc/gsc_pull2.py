import sys, json, datetime as dt
sys.path.insert(0, r"C:/Users/ASUS/.claude/skills/seo/scripts")
import warnings; warnings.filterwarnings("ignore")
from gsc_query import _build_gsc_service
PROP="https://morocco-quest.com/"; svc=_build_gsc_service()
def q(a,b,dims,f=None,limit=1000):
    body={"startDate":a,"endDate":b,"dimensions":dims,"rowLimit":limit,"dataState":"final"}
    if f: body["dimensionFilterGroups"]=[{"filters":f}]
    return svc.searchanalytics().query(siteUrl=PROP,body=body).execute().get("rows",[])
out={}
for k,(a,b) in {"now":("2026-11-11","2026-12-08"),"prev":("2026-10-14","2026-11-10")}.items():
    out["brand_"+k]=q(a,b,["query","page","country"],[{"dimension":"query","operator":"contains","expression":"quest"}])
    out["dmcq_"+k]=q(a,b,["query","page","country"],[{"dimension":"query","operator":"contains","expression":"dmc"}])
    out["home_country_"+k]=q(a,b,["country"],[{"dimension":"page","operator":"equals","expression":"https://morocco-quest.com/"}])
out["dmc_weekly"]=q("2026-09-10","2026-12-08",["date","query"],[{"dimension":"query","operator":"equals","expression":"dmc marrakech"}])
out["dmc_page_weekly"]=q("2026-09-10","2026-12-08",["date","page"],[{"dimension":"query","operator":"equals","expression":"dmc marrakech"}])
json.dump(out,open("gsc2.json","w",encoding="utf-8"),indent=1,ensure_ascii=False); print("ok")
