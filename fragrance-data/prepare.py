"""Check raw records and write Saudi-dialect training examples.

python prepare.py data/raw.jsonl data/train.jsonl

The wording comes from templates and is a first draft: have a Saudi speaker
review it. Nothing is invented: only fields present in a record are used.
"""
import json, sys
from collections import Counter
from pathlib import Path

from notes import canonical, clean, key

LAYERS = ("الافتتاحية", "القلب", "القاعدة")
ASKS = (
    "أبي عطر فيه {a} و{b}",
    "ودي بعطر يفتح بـ{a} ويثبت على {b}، وش تقترح؟",
    "سوّ لي عطر على ذوقي، أحب {a} و{b}",
)


def problems(r):
    out = []
    if not clean(r.get("الاسم")):
        out.append("بدون اسم")
    layers = r.get("المكونات", {})
    out += [f"ناقص {x}" for x in LAYERS if not layers.get(x)]
    out += [f"مكون غير معتمد: {n}" for ns in layers.values() for n in ns if canonical(n) != n]
    return out


def examples(r):
    top, mid, base = (r["المكونات"][x] for x in LAYERS)
    answer = (
        "أبشر، هذي تركيبة تناسب طلبك:\n"
        f"الافتتاحية: {'، '.join(top)}\n"
        f"القلب: {'، '.join(mid)}\n"
        f"القاعدة: {'، '.join(base)}\n"
        f"أول ما ترشه يطلع لك {top[0]}، وبعدها يبان {mid[0]}، ويثبت على {base[0]}."
    )
    for ask in ASKS:
        yield {"messages": [
            {"role": "user", "content": ask.format(a=top[0], b=base[0])},
            {"role": "assistant", "content": answer},
        ], "المصدر": r["المصدر"]}


def main(src, dst):
    seen, why, good, total = set(), Counter(), 0, 0
    with Path(dst).open("w", encoding="utf-8") as f:
        for line in Path(src).read_text(encoding="utf-8").splitlines():
            if not line:
                continue
            total += 1
            r = json.loads(line)
            bad = problems(r)
            ident = (key(r.get("الماركة", "")), key(r.get("الاسم", "")))
            if not bad and ident in seen:
                bad = ["مكرر"]
            why.update(bad)
            if bad:
                continue
            seen.add(ident)
            good += 1
            for e in examples(r):
                f.write(json.dumps(e, ensure_ascii=False) + "\n")
    print(f"{good} of {total} records are usable, {good * len(ASKS)} training examples")
    for reason, n in why.most_common():
        print(f"  {n} × {reason}")


if __name__ == "__main__":
    if len(sys.argv) != 3:
        sys.exit(__doc__)
    main(*sys.argv[1:])
