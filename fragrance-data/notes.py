"""Arabic normalisation and the canonical notes list."""
import re
from pathlib import Path

MARKS = re.compile(r"[\u0610-\u061a\u064b-\u065f\u0670\u0640\u200c-\u200f]")


def clean(text):
    """Remove diacritics, tatweel and extra spaces; keep the spelling."""
    return re.sub(r"\s+", " ", MARKS.sub("", text or "")).strip()


def key(text):
    """Loose form used only for comparison, never stored."""
    t = clean(text).translate(str.maketrans("أإآىة", "ااايه"))
    t = re.sub(r"[^\w\s]", " ", t)
    words = [w[2:] if w.startswith("ال") and len(w) > 4 else w for w in t.split()]
    return " ".join(words)


def load(path=Path(__file__).with_name("notes_ar.txt")):
    names, lookup = [], {}
    for line in path.read_text(encoding="utf-8").splitlines():
        if not line or line[0] in "#[":
            continue
        name, _, aliases = line.partition("|")
        names.append(name)
        for form in [name, *filter(None, aliases.split(","))]:
            k = key(form)
            if lookup.get(k, name) != name:
                raise ValueError(f"{form!r} maps to both {lookup[k]!r} and {name!r}")
            lookup[k] = name
    return names, lookup


NAMES, LOOKUP = load()


def canonical(text):
    """Approved spelling, or None when the note is not in the list."""
    return LOOKUP.get(key(text))
