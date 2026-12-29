# Arabic fragrance dataset

```bash
pip install -r requirements.txt
python scrape.py https://www.example.com --limit 200
python prepare.py data/raw.jsonl data/train.jsonl
```

- `notes_ar.txt`: approved Arabic note names and their other spellings.
- `scrape.py`: collects pages from a site's sitemap. It obeys robots.txt and stops if refused.
- `prepare.py`: drops incomplete or duplicate records and drafts Saudi-dialect examples.

robots.txt is not a licence. Read each site's terms and confirm the right to
train on its text and photos. Records start as `غير مؤكد` (unconfirmed).
`data/` is not committed.
