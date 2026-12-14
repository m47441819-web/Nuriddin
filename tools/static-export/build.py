import json, re, shutil, sys, urllib.parse, urllib.request
from pathlib import Path
SRC = Path(r"D:/xam/htdocs/school-website")
OUT = Path(sys.argv[1])
BASE = "http://localhost/school-website/"
PREFIX = "/school-website/"

def out_name(path_q):
    p = urllib.parse.urlsplit(path_q)
    stem = p.path[:-4] if p.path.endswith(".php") else p.path
    qs = urllib.parse.parse_qsl(p.query)
    if stem == "news-detail" and qs:
        return f"news-detail--{dict(qs)['slug']}.html"
    qs = [(k, v) for k, v in qs if k in ("department", "category")]
    if qs:
        slug = re.sub(r"[^a-z0-9]+", "-", "-".join(v for _, v in qs).lower()).strip("-")
        return f"{stem}--{slug}.html"
    return f"{stem or 'index'}.html"

def internal(href):
    if not href.startswith(PREFIX): return None
    rest = href[len(PREFIX):]
    if rest == "" : rest = "index.php"
    path = urllib.parse.urlsplit(rest).path
    if not path.endswith(".php") or path.startswith(("admin/", "api/")): return None
    return rest

OUT.mkdir(parents=True, exist_ok=True)
for item in OUT.iterdir():  # .git (gh-pages) saqlanadi
    if item.name == ".git": continue
    shutil.rmtree(item) if item.is_dir() else item.unlink()
seen, queue = set(), ["index.php"]
while queue:
    page = queue.pop(0)
    if out_name(page) in seen: continue
    seen.add(out_name(page))
    html = urllib.request.urlopen(BASE + page).read().decode("utf-8")
    for h in re.findall(r'href="([^"]+)"', html):
        r = internal(h.replace("&amp;", "&"))
        if r and out_name(r) not in seen: queue.append(r)
    def rw(m):
        attr, val = m.group(1), m.group(2)
        raw = val.replace("&amp;", "&")
        r = internal(raw)
        if r: return f'{attr}="{out_name(r)}"'
        if raw.startswith(PREFIX + "admin/"): return f'{attr}="https://github.com/m47441819-web/Nuriddin"'
        if raw.startswith(PREFIX): return f'{attr}="{raw[len(PREFIX):]}"'
        return m.group(0)
    html = re.sub(r'(href|src|action)="([^"]*)"', rw, html)
    html = re.sub(r'baseUrl:\s*"[^"]*"', 'baseUrl: "."', html)
    html = html.replace('<script src="assets/js/main.js', '<script src="assets/js/static-shim.js"></script>\n  <script src="assets/js/main.js', 1)
    (OUT / out_name(page)).write_text(html, encoding="utf-8")
shutil.copytree(SRC / "assets", OUT / "assets")
shutil.copy(Path(__file__).with_name("shim.js"), OUT / "assets/js/static-shim.js")
shutil.copy(Path(__file__).with_name("data.json"), OUT / "assets/static-data.json")
if (SRC / "uploads").exists():
    shutil.copytree(SRC / "uploads", OUT / "uploads", ignore=shutil.ignore_patterns("*.php", ".htaccess"))
(OUT / ".nojekyll").write_text("")
print(len(seen), "pages:", sorted(seen))
