import re, html, json, os, sys, time, urllib.request

BASE = "https://sites.google.com"
ROOT = "/view/spbu-6504"
CACHE = os.path.join(os.path.dirname(os.path.abspath(__file__)), "cache")
os.makedirs(CACHE, exist_ok=True)


def fetch(url, force=False):
    key = re.sub(r"[^a-zA-Z0-9]+", "_", url)[-150:]
    path = os.path.join(CACHE, key + ".html")
    if os.path.exists(path) and not force:
        return open(path, encoding="utf-8", errors="ignore").read()
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
    data = urllib.request.urlopen(req, timeout=60).read().decode("utf-8", "ignore")
    open(path, "w", encoding="utf-8").write(data)
    time.sleep(0.3)
    return data


NAV_RE = re.compile(
    r'data-nav-level="(\d+)".*?href="(/view/spbu-6504[^"]*)"[^>]*>(.*?)</a>', re.S)


def nav_tree(page_html):
    """Extract nav items with level + url + title."""
    items = []
    for m in NAV_RE.finditer(page_html):
        lvl = int(m.group(1))
        url = html.unescape(m.group(2))
        title = html.unescape(re.sub(r"<[^>]+>", "", m.group(3))).strip()
        items.append({"level": lvl, "url": url, "title": title})
    return items


def main_content(page_html):
    """Return list of blocks from role=main with text and links."""
    i = page_html.find('role="main"')
    if i < 0:
        return []
    seg = page_html[i:]
    # cut at footer / end of main
    j = seg.find("Badan Pusat Statistik Kabupaten Nunukan</")
    if j > 0:
        seg = seg[:j]
    seg = re.sub(r"<script.*?</script>", "", seg, flags=re.S)
    seg = re.sub(r"<style.*?</style>", "", seg, flags=re.S)

    blocks = []
    # split by block-level tags to keep structure
    for chunk in re.split(r'(?=<(?:div|p|h1|h2|h3|h4|li|td|tr|a)\b)', seg):
        text = re.sub(r"<[^>]+>", " ", chunk)
        text = html.unescape(re.sub(r"\s+", " ", text)).strip()
        if not text:
            continue
        hrefs = [html.unescape(h) for h in re.findall(r'href="([^"]+)"', chunk)]
        hrefs = [h for h in hrefs if not h.startswith("#")]
        blocks.append({"text": text, "links": hrefs})
    return blocks


def main_links(page_html):
    i = page_html.find('role="main"')
    if i < 0:
        return []
    seg = page_html[i:]
    j = seg.find("Badan Pusat Statistik Kabupaten Nunukan</")
    if j > 0:
        seg = seg[:j]
    out = []
    for m in re.finditer(r'<a[^>]*href="([^"]+)"[^>]*>(.*?)</a>', seg, re.S):
        href = html.unescape(m.group(1))
        txt = html.unescape(re.sub(r"<[^>]+>", " ", m.group(2)))
        txt = re.sub(r"\s+", " ", txt).strip()
        if href.startswith("#"):
            continue
        out.append({"href": href, "text": txt})
    return out


def norm_gdrive(href):
    """Normalise google links (unwrap google.com/url?q=)."""
    m = re.search(r"google\.com/url\?q=([^&]+)", href)
    if m:
        import urllib.parse
        return urllib.parse.unquote(m.group(1))
    return href


if __name__ == "__main__":
    home = fetch(BASE + ROOT + "/home", force=True)
    tree = nav_tree(home)
    seen, uniq = set(), []
    for t in tree:
        k = (t["level"], t["url"])
        if k in seen:
            continue
        seen.add(k)
        uniq.append(t)
    json.dump(uniq, open(os.path.join(os.path.dirname(__file__), "nav.json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=2)
    print("nav items:", len(uniq))
    for t in uniq:
        print("  " * (t["level"] - 1) + f'[{t["level"]}] {t["title"]} -> {t["url"]}')
