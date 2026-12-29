"""Polite scraper for Arabic fragrance pages.

python scrape.py https://www.example.com --limit 200

Finds pages through the site's sitemap, obeys robots.txt (including ai-train=no), sends one request at
a time, and stops when the site refuses. Pages without Arabic notes are skipped.
"""
import argparse, gzip, hashlib, json, re, sys, time
from pathlib import Path
from urllib.parse import urljoin, urlsplit

import requests
from bs4 import BeautifulSoup
from lxml import etree

from notes import canonical, clean

AGENT = "fragrance-dataset-bot"
LAYERS = {
    "الافتتاحية": r"(?:ال)?مقدمة(?: العطر)?|(?:ال)?[إا]فتتاحية(?: العطر)?|(?:النوتات|المكونات|نوتات) (?:العليا|العلوية|الافتتاحية)|قمة العطر",
    "القلب": r"قلب العطر|القلب|(?:النوتات|المكونات|نوتات) (?:الوسطى|القلبية|القلب)|وسط العطر",
    "القاعدة": r"(?:ال)?قاعدة(?: العطر)?|(?:النوتات|المكونات|نوتات) (?:الأساسية|القاعدية|السفلى|القاعدة)",
}
LABEL = re.compile("|".join(f"(?P<g{i}>{p})" for i, p in enumerate(LAYERS.values())))
ARABIC = re.compile(r"[\u0621-\u064a]")


class Refused(Exception):
    """The site does not want this crawl."""


class Robots:
    """Longest-match robots.txt rules, including * and $."""

    def __init__(self, text):
        groups, agents, rules, self.sitemaps = {}, [], None, []
        delays = {}
        for line in text.splitlines():
            field, sep, value = line.split("#")[0].partition(":")
            field, value = field.strip().lower(), value.strip()
            if not sep:
                continue
            if field == "sitemap":
                self.sitemaps.append(value)
            elif field == "user-agent":
                if rules is not None:
                    agents, rules = [], None
                agents.append(value.lower())
                groups.setdefault(value.lower(), [])
            elif field in ("allow", "disallow", "crawl-delay"):
                rules = True
                for a in agents:
                    if field == "crawl-delay":
                        try:
                            delays[a] = float(value)
                        except ValueError:
                            pass
                    elif value:
                        groups[a].append((value, field == "allow"))
        mine = next((a for a in groups if a != "*" and a and a in AGENT), "*")
        self.rules, self.delay = groups.get(mine, []), delays.get(mine, 0)

    def allowed(self, url):
        p = urlsplit(url)
        path = (p.path or "/") + (f"?{p.query}" if p.query else "")
        best = (-1, True)
        for rule, ok in self.rules:
            end = rule.endswith("$")
            rx = ".*".join(map(re.escape, rule.rstrip("$").split("*"))) + ("$" if end else "")
            if re.match(rx, path):
                best = max(best, (len(rule), ok))
        return best[1]


class Site:
    def __init__(self, base, delay=3.0, session=None):
        p = urlsplit(base)
        self.root, self.host = f"{p.scheme}://{p.netloc}", p.netloc
        self.http = session or requests.Session()
        self.http.headers["User-Agent"] = AGENT
        self.delay, self.last = delay, 0.0
        r = self._get(self.root + "/robots.txt")
        if r.status_code in (404, 410):
            self.robots = Robots("")
        elif r.status_code == 200:
            self.robots = Robots(r.text)
        else:
            raise Refused(f"robots.txt answered {r.status_code}")
        if re.search(r"^\s*content-signal:.*ai-train\s*=\s*no", r.text if r.status_code == 200 else "", re.I | re.M):
            raise Refused("robots.txt says ai-train=no")
        self.delay = max(delay, self.robots.delay)

    def _get(self, url):
        for _ in range(5):
            time.sleep(max(0, self.last + self.delay - time.monotonic()))
            try:
                r = self.http.get(url, timeout=30, allow_redirects=False)
            finally:
                self.last = time.monotonic()
            if r.status_code not in (301, 302, 303, 307, 308):
                return r
            url = urljoin(url, r.headers.get("Location", ""))
            if urlsplit(url).netloc != self.host:
                raise Refused(f"redirects to another host: {url}")
            if hasattr(self, "robots") and not self.robots.allowed(url):
                raise PermissionError(url)
        raise requests.TooManyRedirects(url)

    def get(self, url):
        """Response, or None when the page is off limits or missing."""
        if urlsplit(url).netloc != self.host or not self.robots.allowed(url):
            return None
        try:
            r = self._get(url)
        except PermissionError:
            return None
        if r.status_code in (401, 403, 429, 503):
            raise Refused(f"{r.status_code} at {url}")
        return r if r.status_code == 200 else None

    def pages(self):
        queue, seen = list(self.robots.sitemaps) or [self.root + "/sitemap.xml"], set()
        while queue:
            url = queue.pop(0)
            if url in seen:
                continue
            seen.add(url)
            r = self.get(url)
            if r is None:
                print(f"sitemap skipped: {url}", file=sys.stderr)
                continue
            body = gzip.decompress(r.content) if r.content[:2] == b"\x1f\x8b" else r.content
            try:
                tree = etree.fromstring(body, etree.XMLParser(resolve_entities=False, no_network=True))
            except etree.XMLSyntaxError:
                print(f"sitemap is not XML: {url}", file=sys.stderr)
                continue
            locs = [x.strip() for x in tree.xpath("/*/*/*[local-name()='loc']/text()")]
            if etree.QName(tree).localname == "sitemapindex":
                queue += locs
            else:
                yield from locs


def find_notes(text):
    """Notes that follow each layer label; stops at the first non-note."""
    marks, layers, unknown = list(LABEL.finditer(text)), {}, []
    for i, m in enumerate(marks):
        layer = list(LAYERS)[int(m.lastgroup[1:])]
        if layer in layers:
            continue
        end = marks[i + 1].start() if i + 1 < len(marks) else m.end() + 300
        chunk = re.sub(r"^[\s:：\-–|]+", "", text[m.end():end])
        found, odd = [], []
        for part in re.split(r"[,،؛;\n|•/.]+|\s+[-–]\s+", chunk):
            part = clean(part).strip(" :-–()")
            if not part:
                continue
            name = canonical(part)
            if not name and part.startswith("و"):
                name = canonical(part[1:])
            pieces = [name] if name else [canonical(x) for x in re.split(r"\s+و\s*", part)]
            if all(pieces):
                found += [n for n in pieces if n not in found]
            elif len(part.split()) <= 3 and ARABIC.search(part):
                odd.append(part)
            else:
                break
        if found:
            layers[layer], unknown = found, unknown + odd
    return layers, unknown


def json_ld_product(soup):
    for tag in soup.find_all("script", type="application/ld+json"):
        try:
            stack = [json.loads(tag.string or "")]
        except ValueError:
            continue
        while stack:
            x = stack.pop()
            if isinstance(x, list):
                stack += x
            elif isinstance(x, dict):
                kind = x.get("@type")
                if "Product" in (kind if isinstance(kind, list) else [kind]):
                    return x
                stack += [v for v in x.values() if isinstance(v, (dict, list))]
    return {}


def parse(html, url):
    """Record holding only what the page states, or None if it has no notes."""
    soup = BeautifulSoup(html, "lxml")
    product = json_ld_product(soup)
    meta = lambda p: (soup.find("meta", property=p) or {}).get("content", "")
    heading = soup.h1.get_text(" ") if soup.h1 else ""
    for tag in soup(["script", "style", "noscript", "nav", "footer", "header"]):
        tag.decompose()
    layers, unknown = find_notes(soup.get_text("\n"))
    if len(layers) < 2:
        return None
    brand, image = product.get("brand"), product.get("image") or meta("og:image")
    if isinstance(brand, list):
        brand = brand[0] if brand else None
    if isinstance(image, list):
        image = image[0] if image else None
    text = lambda x: clean(BeautifulSoup(str(x or ""), "lxml").get_text(" "))
    return {
        "id": hashlib.sha256(url.encode()).hexdigest()[:12],
        "الاسم": text(product.get("name") or heading or meta("og:title")),
        "الماركة": text(brand.get("name") if isinstance(brand, dict) else brand),
        "المكونات": layers,
        "مكونات_تحتاج_مراجعة": unknown,
        "الوصف": text(product.get("description")),
        "رابط_الصورة": image.get("url", "") if isinstance(image, dict) else image or "",
        "المصدر": url,
        "حالة_الإذن": "غير مؤكد",
    }


def main():
    a = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    a.add_argument("site")
    a.add_argument("--limit", type=int, default=200, help="most pages to open")
    a.add_argument("--delay", type=float, default=3.0, help="seconds between requests")
    a.add_argument("--include", default="", help="only open URLs matching this regex")
    a.add_argument("--out", type=Path, default=Path("data/raw.jsonl"))
    o = a.parse_args()
    o.out.parent.mkdir(parents=True, exist_ok=True)
    done = set()
    if o.out.exists():
        done = {json.loads(x)["المصدر"] for x in o.out.read_text(encoding="utf-8").splitlines() if x}
    opened = saved = 0
    try:
        site = Site(o.site, o.delay)
        with o.out.open("a", encoding="utf-8") as f:
            for url in site.pages():
                if opened >= o.limit:
                    break
                if url in done or not re.search(o.include, url):
                    continue
                done.add(url)
                r = site.get(url)
                opened += 1
                rec = parse(r.content, url) if r is not None else None
                if rec:
                    f.write(json.dumps(rec, ensure_ascii=False) + "\n")
                    f.flush()
                    saved += 1
    except (Refused, requests.RequestException) as e:
        print(f"stopped: {e}", file=sys.stderr)
        return 1
    finally:
        print(f"opened {opened} pages, saved {saved} fragrances")
    return 0


if __name__ == "__main__":
    sys.exit(main())
