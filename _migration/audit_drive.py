import json, os, re, ssl, urllib.request, urllib.parse, collections

HERE = os.path.dirname(os.path.abspath(__file__))
links = json.load(open(os.path.join(HERE, "links.json"), encoding="utf-8"))
embeds = json.load(open(os.path.join(HERE, "embeds.json"), encoding="utf-8"))

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE
UA = ("Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 "
      "(KHTML, like Gecko) Chrome/120.0 Safari/537.36")


def probe(url):
    try:
        req = urllib.request.Request(url, headers={"User-Agent": UA})
        r = urllib.request.urlopen(req, timeout=25, context=ctx)
        body = r.read(400000).decode("utf-8", "ignore")
        final = r.geturl()
        title = re.search(r"<title>(.*?)</title>", body, re.S)
        title = title.group(1).strip() if title else ""
        if "accounts.google.com" in final:
            return "LOGIN_REQUIRED", title
        if "Request access" in body or "Minta akses" in body:
            return "ACCESS_REQUEST", title
        return "PUBLIC", title
    except Exception as e:
        return "ERROR:" + type(e).__name__, ""


report = []
for l in links:
    h = l["href"]
    if "google.com" not in h:
        continue
    # normalise to canonical view url
    m = re.search(r"/folders/([\w-]+)", h)
    if m:
        url = "https://drive.google.com/drive/folders/" + m.group(1)
        kind = "folder"
    else:
        m = re.search(r"/d/([\w-]+)", h)
        if m:
            url = "https://drive.google.com/file/d/" + m.group(1) + "/view"
            kind = "file"
        else:
            continue
    status, title = probe(url)
    report.append({"kind": kind, "id": re.search(r"/d(?:rive/folders)?/([\w-]+)", url).group(1),
                   "url": url, "status": status, "title": title,
                   "labels": l["labels"], "sources": l["sources"]})

json.dump(report, open(os.path.join(HERE, "drive_audit.json"), "w", encoding="utf-8"),
          ensure_ascii=False, indent=2)

by = collections.Counter(r["status"] for r in report)
print("DRIVE AUDIT:", dict(by), "total", len(report))
print()
for r in report:
    print(f'{r["status"]:<16} {r["kind"]:<6} {r["id"]}  {(r["labels"] or [""])[0][:60]}')
