import json, os, collections

HERE = os.path.dirname(os.path.abspath(__file__))
d = json.load(open(os.path.join(HERE, "inventory.json"), encoding="utf-8"))

L = []
w = L.append

w("# LAMPIRAN A — DAFTAR INVENTARIS KONTEN")
w("")
w("Dokumen ini dihasilkan dari `_migration/inventory.json` (sumber tunggal data migrasi).")
w("Setiap baris dapat ditelusuri kembali ke halaman asal pada `source_url`.")
w("")
w("Legenda status tautan:")
w("")
w("- `PUBLIC` — tautan dapat dibuka tanpa login.")
w("- `UNVERIFIED` — tautan tidak dapat diverifikasi otomatis (server menolak koneksi robot); **bukan** berarti tautan rusak.")
w("")
w("Legenda akses:")
w("")
w("- `public` — boleh tampil untuk pengunjung portal.")
w("- `internal` — hanya untuk pegawai yang login (berisi data kepegawaian/internal).")
w("")

cats = d["categories"]
subs = collections.defaultdict(list)
for s in d["subcategories"]:
    subs[s["category"]].append(s)

by_cat = collections.defaultdict(list)
for c in d["contents"]:
    by_cat[c["category"]].append(c)

w("## Ringkasan")
w("")
w("| # | Kategori | Subkategori | Konten |")
w("|---|----------|-------------|--------|")
for c in cats:
    w("| %d | %s | %d | %d |" % (c["sort_order"], c["name"], len(subs[c["slug"]]), len(by_cat[c["slug"]])))
w("| | **TOTAL** | **%d** | **%d** |" % (len(d["subcategories"]), len(d["contents"])))
w("")

for c in cats:
    w("---")
    w("")
    w("## %d. %s" % (c["sort_order"], c["name"]))
    w("")
    w("`%s` · ikon `%s`" % (c["slug"], c["icon"]))
    w("")
    w("> %s" % c["description"])
    w("")
    if subs[c["slug"]]:
        w("### Subkategori")
        w("")
        w("| Urut | Nama | Slug | Deskripsi |")
        w("|------|------|------|-----------|")
        for s in sorted(subs[c["slug"]], key=lambda x: x["sort_order"]):
            w("| %d | %s | `%s` | %s |" % (s["sort_order"], s["name"], s["slug"], s["description"]))
        w("")
    w("### Konten")
    w("")
    w("| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |")
    w("|---|-------|-------------|-------|-------|---------------|--------|")
    n = 0
    for ct in by_cat[c["slug"]]:
        n += 1
        sub = ct.get("subcategory") or "—"
        w("| %d | %s | %s | %s | %s | %s | `%s` |" % (
            n, ct["title"], sub, ct["content_type"], ct.get("access_level", "public"),
            ct.get("link_status", "—"), ct.get("source_url", "—")))
    w("")
    w("<details>")
    w("<summary>URL lengkap kategori ini</summary>")
    w("")
    for ct in by_cat[c["slug"]]:
        url = ct.get("external_url")
        if url:
            w("- **%s** — %s" % (ct["title"], url))
        else:
            w("- **%s** — (konten teks, tidak ada URL)" % ct["title"])
    w("")
    w("</details>")
    w("")

w("---")
w("")
w("## Temuan & Catatan Migrasi")
w("")
for i in d["issues"]:
    w("- %s" % i)
w("")

out = os.path.join(os.path.dirname(HERE), "docs", "LAMPIRAN-A-INVENTARIS.md")
os.makedirs(os.path.dirname(out), exist_ok=True)
open(out, "w", encoding="utf-8").write("\n".join(L))
print("written", out, len(L), "lines")
