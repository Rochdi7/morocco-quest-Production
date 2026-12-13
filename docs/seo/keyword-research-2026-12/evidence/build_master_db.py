"""Build MASTER_KEYWORD_DATABASE.csv from every existing keyword source + 2026-12-13 Semrush batches + GSC.
Sources are read, never modified. Run: python -I evidence/build_master_db.py (from the report folder)."""
import csv, json, re, sys, io
sys.stdout.reconfigure(encoding="utf-8")
ROOT = "../../.."
rows = []
def add(kw, db, vol, kd, cpc, intent, source, date, note=""):
    kw = (kw or "").strip().lower()
    if not kw or kw == "keyword": return
    rows.append(dict(keyword=kw, db=db, volume=vol, kd=kd, cpc=cpc, intent=intent, source=source, source_date=date, note=note))

# 1. Sept 2026 Semrush US export (mounir keywords.xlsx)
try:
    import openpyxl
    wb = openpyxl.load_workbook(r"C:/Users/ASUS/Downloads/mounir keywords.xlsx", read_only=True)
    for ws in wb:
        for r in ws.iter_rows(values_only=True):
            if len(r) > 4 and isinstance(r[1], str) and r[1].strip():
                add(r[1], "us", r[3] if r[3] is not None else "", r[4] if r[4] is not None else "", "", r[2] or "", "Semrush US export (mounir keywords.xlsx)", "2026-09-30")
except Exception as e:
    print("xlsx skipped:", e)
# 2. Nov 2026 DMC semantic research
for r in csv.DictReader(open(f"{ROOT}/docs/_archive/2026-11/dmc-marrakech-benchmarking/04-keyword-semantic-research.csv", encoding="utf-8")):
    add(r["keyword"], "us", r["search_volume_us_monthly"], r["kd_us"], r["cpc_usd"], r["intent"], "Nov DMC research 04-keyword-semantic-research.csv", "2026-11-24", r["notes"])
# 3. Dec 10 Semrush re-check
for r in csv.DictReader(open(f"{ROOT}/docs/_archive/2026-12/semrush-keywords-2026-12-10.csv", encoding="utf-8")):
    add(r["keyword"], r["db"], r["volume"], r["kd"], r["cpc"], r["intent_code"], "Semrush re-check semrush-keywords-2026-12-10.csv", "2026-12-10", r["trend_note"])
# 4. Dec 13 batches
for f, db in [("01-phrase_these-us-2026-12-13.csv", "us"), ("02-phrase_these-uk-2026-12-13.csv", "uk"), ("03-phrase_these-ca-2026-12-13.csv", "ca"), ("04-phrase_these-au-2026-12-13.csv", "au")]:
    lines = [l for l in open(f"evidence/semrush/{f}", encoding="utf-8") if not l.startswith("#")]
    for r in csv.DictReader(io.StringIO("".join(lines)), delimiter=";"):
        add(r["Keyword"], db, r["Search Volume"], r["Keyword Difficulty Index"], r["CPC"], r["Intent"], f"Semrush phrase_these {db} (this research)", "2026-12-13")

# GSC 12 months, query level (all countries)
g = json.load(open("evidence/gsc/gsc-2026-12-13.json", encoding="utf-8"))
gsc = {r["keys"][0].lower(): r for r in g["12m"]["query"]}
B2B = re.compile(r"\b(dmc|destination management|mice|incentive|corporate|team building|congress|pco|conference|convention|event|ground handl|incoming|inbound|receptive|b2b|travel agents?|meetings?)\b")
def cluster(k):
    for name, p in [("dmc", r"dmc|destination management"), ("mice-events", r"mice|incentive|corporate|team building|congress|pco|conference|convention|event|meetings?"),
                    ("b2b-trade", r"ground handl|incoming|inbound|receptive|b2b|travel agents?"), ("festivals-events", r"festival|moussem|gnaoua|gnawa"),
                    ("eclipse-2027", r"eclipse"), ("desert-sahara", r"desert|sahara|merzouga|agafay|zagora|erg chebbi|camel"),
                    ("luxury", r"luxury|exclusive"), ("day-trips-excursions", r"day trip|day tour|excursion|from marrakech|from fes|from fez|from rabat"),
                    ("city-tours", r"city tour|medina tour|walking tour|guided tour"), ("food-wellness", r"food|cooking|culinary|hammam|spa|wine|roslane"),
                    ("balloon-outdoor", r"balloon|hike|hiking|trek|atlas|imlil|ourika|ouzoud"), ("travel-info", r"safe|visa|wear|best time|itinerary|guide|tips|how many|things to do|what to do|blog"),
                    ("packages-tours", r"tour|package|holiday|vacation|trip|travel|agency|operator|compan|honeymoon")]:
        if re.search(p, k): return name
    return "other"
out = []
for r in rows:
    k = r["keyword"]
    gr = gsc.get(k)
    r.update(audience="B2B" if B2B.search(k) else "B2C", cluster=cluster(k),
             gsc_12m_clicks=gr["clicks"] if gr else "", gsc_12m_impressions=gr["impressions"] if gr else "",
             gsc_12m_avg_position=round(gr["position"], 1) if gr else "")
    out.append(r)
cols = ["keyword", "audience", "cluster", "db", "volume", "kd", "cpc", "intent", "source", "source_date", "gsc_12m_clicks", "gsc_12m_impressions", "gsc_12m_avg_position", "note"]
out.sort(key=lambda r: (r["audience"], r["cluster"], r["keyword"], r["db"], r["source_date"]))
with open("MASTER_KEYWORD_DATABASE.csv", "w", newline="", encoding="utf-8") as fh:
    w = csv.DictWriter(fh, fieldnames=cols, extrasaction="ignore"); w.writeheader(); w.writerows(out)
print(len(out), "rows;", len({r["keyword"] for r in out}), "unique keywords")
