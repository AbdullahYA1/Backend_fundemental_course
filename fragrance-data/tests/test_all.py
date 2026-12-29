import json, sys
from pathlib import Path

import pytest

sys.path.insert(0, str(Path(__file__).parents[1]))
import notes, prepare, scrape

PAGE = """<html><head><script type="application/ld+json">
{"@type":"Product","name":"عطر تجريبي","brand":{"name":"ماركة"},"description":"<p>وصف</p>"}
</script></head><body><nav>القاعدة: ليمون</nav>
<p>مقدمة العطر: الزعفران، حبهان</p><p>قلب العطر: وردة الطائف والبخور</p>
<p>قاعدة العطر: خشب العود، المسك، نوتة غريبة</p>
<p>هذا العطر مناسب لكل الأوقات والمناسبات الرسمية</p></body></html>"""


class Reply:
    def __init__(self, status=200, body="", headers=None):
        self.status_code, self.text, self.content = status, body, body.encode()
        self.headers = headers or {}


class Fake:
    def __init__(self, pages):
        self.pages, self.headers, self.asked = pages, {}, []

    def get(self, url, **_):
        self.asked.append(url)
        return self.pages.get(url, Reply(404))


def test_notes_list():
    assert len(notes.NAMES) == len(set(notes.NAMES)) >= 200
    assert notes.canonical("العُود") == "عود"
    assert notes.canonical("شيء غير معروف") is None


def test_parse_and_prepare(tmp_path):
    r = scrape.parse(PAGE, "https://x.test/1")
    assert r["المكونات"] == {"الافتتاحية": ["زعفران", "هيل"],
                             "القلب": ["ورد طائفي", "بخور"], "القاعدة": ["عود", "مسك"]}
    assert r["مكونات_تحتاج_مراجعة"] == ["نوتة غريبة"]
    assert (r["الاسم"], r["الماركة"], r["الوصف"]) == ("عطر تجريبي", "ماركة", "وصف")
    assert scrape.parse("<h1>من نحن</h1>", "https://x.test/2") is None
    src, dst = tmp_path / "a", tmp_path / "b"
    line = json.dumps(r, ensure_ascii=False)
    src.write_text(line + "\n" + line, encoding="utf-8")
    prepare.main(src, dst)
    assert len(dst.read_text(encoding="utf-8").splitlines()) == 3


def test_robots():
    r = scrape.Robots("User-agent: *\nDisallow: /*?\nDisallow: /p\nAllow: /p/ok$\nCrawl-delay: 9")
    assert not r.allowed("https://x.test/a?b=1")
    assert not r.allowed("https://x.test/p/1")
    assert r.allowed("https://x.test/p/ok") and r.allowed("https://x.test/a")
    assert r.delay == 9


def test_crawl_obeys_site():
    base = "https://x.test"
    fake = Fake({base + "/robots.txt": Reply(body="User-agent: *\nDisallow: /no"),
                 base + "/sitemap.xml": Reply(body="<urlset><url><loc>https://x.test/1</loc></url></urlset>"),
                 base + "/r": Reply(302, headers={"Location": "/no/1"}),
                 base + "/f": Reply(403)})
    s = scrape.Site(base, 0, fake)
    assert list(s.pages()) == [base + "/1"]
    assert s.get(base + "/no/1") is None and s.get(base + "/r") is None
    assert s.get("https://other.test/") is None
    assert base + "/no/1" not in fake.asked
    with pytest.raises(scrape.Refused):
        s.get(base + "/f")
    with pytest.raises(scrape.Refused):
        scrape.Site(base, 0, Fake({base + "/robots.txt": Reply(403)}))
    with pytest.raises(scrape.Refused):
        scrape.Site(base, 0, Fake({base + "/robots.txt": Reply(
            body="User-agent: *\nContent-Signal: search=yes,ai-train=no\nAllow: /")}))
