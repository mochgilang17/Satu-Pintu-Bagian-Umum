import re, html, json, os, urllib.request, urllib.parse, collections, ssl, socket

HERE = os.path.dirname(os.path.abspath(__file__))
pages = json.load(open(os.path.join(HERE, "pages.json"), encoding="utf-8"))

links = collections.OrderedDict()
for url, p in pages.items():
    for l in p.get("links", []):
        h = l["href"]
        if h.startswith("/view/spbu-6504"):
            continue
        if h not in links:
            links[h] = {"href": h, "labels": [], "sources": []}
        if l["text"] and l["text"] not in links[h]["labels"]:
            links[h]["labels"].append(l["text"])
        if url not in links[h]["sources"]:
            links[h]["sources"].append(url)

print("unique external links:", len(links))

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

def check(h):
    try:
        req = urllib.request.Request(h, headers={
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
            "Accept": "*/*",
        }, method="GET")
        r = urllib.request.urlopen(req, timeout=20, context=ctx)
        return r.status
    except urllib.error.HTTPError as e:
        return e.code
    except Exception as e:
        return type(e).__name__

for h, meta in links.items():
    meta["status"] = check(h)
    print(f'  {meta["status"]}  {h[:110]}')

json.dump(list(links.values()), open(os.path.join(HERE, "links.json"), "w", encoding="utf-8"),
          ensure_ascii=False, indent=2)
