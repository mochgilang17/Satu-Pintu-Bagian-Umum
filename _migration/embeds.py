import re, html, json, os

HERE = os.path.dirname(os.path.abspath(__file__))
pages = json.load(open(os.path.join(HERE, "pages.json"), encoding="utf-8"))
CACHE = os.path.join(HERE, "cache")

# map url -> cache file
def cache_file(url):
    key = re.sub(r"[^a-zA-Z0-9]+", "_", "https://sites.google.com" + url)[-150:]
    p = os.path.join(CACHE, key + ".html")
    return p if os.path.exists(p) else None

EMBED = re.compile(
    r'data-embed-doc-id="([^"]+)"[^>]*?data-embed-open-url="([^"]*)"[^>]*?'
    r'(?:data-embed-download-url="([^"]*)")?[^>]*>.*?aria-label="Drive, ([^"]*)"', re.S)

results = {}
for url, p in pages.items():
    cf = cache_file(url)
    if not cf:
        continue
    doc = open(cf, encoding="utf-8", errors="ignore").read()
    i = doc.find('role="main"')
    seg = doc[i:] if i > 0 else doc
    j = seg.find("Badan Pusat Statistik Kabupaten Nunukan</")
    if j > 0:
        seg = seg[:j]
    files = []
    for m in EMBED.finditer(seg):
        files.append({
            "drive_id": m.group(1),
            "open_url": html.unescape(m.group(2)),
            "download_url": html.unescape(m.group(3) or ""),
            "filename": html.unescape(m.group(4)),
        })
    # dedupe by drive_id
    seen = set()
    uniq = []
    for f in files:
        if f["drive_id"] in seen:
            continue
        seen.add(f["drive_id"])
        uniq.append(f)
    if uniq:
        results[url] = uniq
    print(f"{url}: {len(uniq)} embedded files")
    for f in uniq:
        print("    -", f["filename"], "|", f["drive_id"])

json.dump(results, open(os.path.join(HERE, "embeds.json"), "w", encoding="utf-8"),
          ensure_ascii=False, indent=2)
print("\npages with embeds:", len(results))
print("total files:", sum(len(v) for v in results.values()))
