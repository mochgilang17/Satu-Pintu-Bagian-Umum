import re, html, json, os, urllib.parse, collections
from crawl import fetch, main_content, main_links, norm_gdrive, BASE, ROOT

HERE = os.path.dirname(os.path.abspath(__file__))
PAGE_RE = re.compile(r'href="(/view/spbu-6504/[^"#?]*)"')

start = ROOT + "/home"
queue = collections.deque([start])
seen = set()
pages = {}

while queue:
    url = queue.popleft()
    if url in seen:
        continue
    seen.add(url)
    try:
        doc = fetch(BASE + url)
    except Exception as e:
        print("FAIL", url, e)
        pages[url] = {"error": str(e)}
        continue
    title = re.search(r"<title>(.*?)</title>", doc, re.S)
    title = html.unescape(title.group(1)).strip() if title else ""
    blocks = main_content(doc)
    links = main_links(doc)
    pages[url] = {
        "url": url,
        "title": title,
        "blocks": blocks,
        "links": [{"href": norm_gdrive(l["href"]), "text": l["text"]} for l in links],
    }
    print("OK", url, len(blocks), "blocks", len(links), "links")
    for m in PAGE_RE.finditer(doc):
        u = html.unescape(m.group(1)).rstrip("/")
        if u not in seen:
            queue.append(u)

json.dump(pages, open(os.path.join(HERE, "pages.json"), "w", encoding="utf-8"),
          ensure_ascii=False, indent=2)
print("\nTOTAL PAGES:", len(pages))
