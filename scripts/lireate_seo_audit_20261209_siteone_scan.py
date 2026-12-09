#!/usr/bin/env python3
"""SiteOne-style checks over public sitemap (stdlib)."""
from __future__ import print_function

import argparse
import json
import os
import re
import sys
import time
import xml.etree.ElementTree as ET
from collections import defaultdict
from html.parser import HTMLParser
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urljoin, urlparse
from urllib.request import Request, urlopen

UA = "LIREATE-SEO-SiteOne-Scan/20261209"
TITLE_MIN, TITLE_MAX = 30, 60
DESC_MIN, DESC_MAX = 120, 160
HEAVY_BYTES = 2_500_000
SITEMAP_NS = {"sm": "http://www.sitemaps.org/schemas/sitemap/0.9"}


def fetch_text(url, timeout=20):
    req = Request(url, headers={"User-Agent": UA})
    with urlopen(req, timeout=timeout) as resp:
        data = resp.read()
        clen = resp.headers.get("Content-Length")
    try:
        text = data.decode("utf-8", errors="replace")
    except Exception:
        text = data.decode("latin-1", errors="replace")
    return text, len(data), clen


def load_sitemap_urls(sitemap_url):
    xml_text, _, _ = fetch_text(sitemap_url)
    xml_tree = ET.fromstring(xml_text)
    urls = []
    for loc in xml_tree.findall(".//sm:loc", SITEMAP_NS):
        if loc.text:
            urls.append(loc.text.strip())
    if not urls:
        for loc in xml_tree.findall(".//{*}loc"):
            if loc.text:
                urls.append(loc.text.strip())
    return urls


class PageParser(HTMLParser):
    def __init__(self):
        HTMLParser.__init__(self)
        self._in_title = False
        self._in_h = False
        self._h_level = 0
        self._h_buf = []
        self.title = ""
        self.meta_desc = ""
        self.headings = []
        self.ids = []
        self.aria_labels_on = set()
        self.forms = []
        self._cur_form = None
        self._label_for = set()
        self._in_label = False
        self._label_for_attr = ""
        self.controls = []
        self.buttons = []
        self.links = []
        self.phones_plain = []

    def handle_starttag(self, tag, attrs):
        attr = {k.lower(): (v or "") for k, v in attrs}
        tag = tag.lower()
        if tag == "title":
            self._in_title = True
        elif tag in ("h1", "h2", "h3", "h4", "h5", "h6"):
            self._in_h = True
            self._h_level = int(tag[1])
            self._h_buf = []
        elif tag == "meta" and attr.get("name", "").lower() == "description":
            self.meta_desc = attr.get("content", "")
        elif tag == "form":
            self._cur_form = {"inputs": [], "has_visible_label": False}
            self.forms.append(self._cur_form)
        elif tag == "label" and self._cur_form is not None:
            self._in_label = True
            self._label_for_attr = attr.get("for", "")
        elif tag == "input" and self._cur_form is not None:
            typ = attr.get("type", "text").lower()
            if typ in ("hidden", "submit", "button", "image"):
                return
            name = attr.get("name", "")
            cid = attr.get("id", "")
            aria = attr.get("aria-label", "") or attr.get("title", "")
            labelled = attr.get("aria-labelledby", "")
            self._cur_form["inputs"].append(
                {"name": name, "id": cid, "aria": aria, "labelledby": labelled}
            )
        elif tag == "textarea" and self._cur_form is not None:
            self._cur_form["inputs"].append(
                {
                    "name": attr.get("name", ""),
                    "id": attr.get("id", ""),
                    "aria": attr.get("aria-label", ""),
                    "labelledby": attr.get("aria-labelledby", ""),
                }
            )
        elif tag == "select" and self._cur_form is not None:
            self._cur_form["inputs"].append(
                {
                    "name": attr.get("name", ""),
                    "id": attr.get("id", ""),
                    "aria": attr.get("aria-label", ""),
                    "labelledby": attr.get("aria-labelledby", ""),
                }
            )
        elif tag == "button":
            self.buttons.append(
                {
                    "type": attr.get("type", "submit"),
                    "text": "",
                    "aria": attr.get("aria-label", ""),
                    "title": attr.get("title", ""),
                }
            )
        elif tag == "a":
            href = attr.get("href", "")
            self.links.append(
                {
                    "href": href,
                    "aria": attr.get("aria-label", ""),
                    "title": attr.get("title", ""),
                    "text": "",
                }
            )
        elem_id = attr.get("id", "")
        if elem_id:
            self.ids.append(elem_id)
        aria = attr.get("aria-label", "")
        if aria:
            self.aria_labels_on.add(aria.strip().lower())

    def handle_endtag(self, tag):
        tag = tag.lower()
        if tag == "title":
            self._in_title = False
        elif tag in ("h1", "h2", "h3", "h4", "h5", "h6") and self._in_h:
            text = re.sub(r"\s+", " ", "".join(self._h_buf)).strip()
            if text:
                self.headings.append((self._h_level, text))
            self._in_h = False
        elif tag == "label" and self._in_label and self._cur_form is not None:
            if self._label_for_attr:
                self._label_for.add(self._label_for_attr)
            self._cur_form["has_visible_label"] = True
            self._in_label = False
        elif tag == "form":
            self._cur_form = None

    def handle_data(self, data):
        if self._in_title:
            self.title += data
        if self._in_h:
            self._h_buf.append(data)
        if self.buttons:
            self.buttons[-1]["text"] += data
        if self.links:
            self.links[-1]["text"] += data
        phone_re = re.compile(r"\+7\s*\(\d{3}\)\s*\d{3}[-\s]?\d{2}[-\s]?\d{2}")
        if phone_re.search(data) and "tel:" not in data.lower():
            self.phones_plain.append(data.strip())


def heading_skips(headings):
    skips = []
    if not headings:
        return skips
    prev = headings[0][0]
    for lvl, _ in headings[1:]:
        if lvl > prev + 1:
            skips.append((prev, lvl))
        prev = max(prev, lvl)
    return skips


def unnamed_links(links):
    bad = []
    for l in links:
        text = re.sub(r"\s+", " ", l["text"]).strip()
        if not text and not l["aria"] and not l["title"]:
            href = l["href"]
            if href and not href.startswith("#") and href not in ("", "javascript:void(0)"):
                bad.append(href)
    return bad


def unnamed_buttons(buttons):
    bad = []
    for b in buttons:
        text = re.sub(r"\s+", " ", b["text"]).strip()
        if not text and not b["aria"] and not b["title"]:
            bad.append(b["type"])
    return bad


def forms_missing_labels(forms, label_for):
    missing = 0
    for form in forms:
        for inp in form["inputs"]:
            cid = inp["id"]
            if inp["aria"] or inp["labelledby"]:
                continue
            if cid and cid in label_for:
                continue
            if form["has_visible_label"] and not cid:
                continue
            missing += 1
    return missing


def duplicate_ids(ids):
    seen = {}
    dups = []
    for i in ids:
        seen[i] = seen.get(i, 0) + 1
    for k, v in seen.items():
        if v > 1:
            dups.append(k)
    return dups


def duplicate_aria(aria_set):
    # parser tracks only presence; recount via naive — skip
    return []


def analyze_url(url):
    try:
        html, size, _ = fetch_text(url)
    except (HTTPError, URLError, TimeoutError) as e:
        return {"url": url, "error": str(e)}
    p = PageParser()
    try:
        p.feed(html)
    except Exception as e:
        return {"url": url, "error": "parse:" + str(e)}
    h1s = [h for h in p.headings if h[0] == 1]
    title = re.sub(r"\s+", " ", p.title).strip()
    desc = re.sub(r"\s+", " ", p.meta_desc).strip()
    issues = {}
    if len(h1s) == 0:
        issues["no_h1"] = True
    if heading_skips(p.headings):
        issues["heading_skip"] = heading_skips(p.headings)
    fl = forms_missing_labels(p.forms, p._label_for)
    if fl:
        issues["form_fields_without_label"] = fl
    ul = unnamed_links(p.links)
    if ul:
        issues["unnamed_links"] = len(ul)
    ub = unnamed_buttons(p.buttons)
    if ub:
        issues["unnamed_buttons"] = len(ub)
    dups = duplicate_ids(p.ids)
    if dups:
        issues["duplicate_ids"] = dups[:8]
    if title and (len(title) < TITLE_MIN or len(title) > TITLE_MAX):
        issues["title_length"] = len(title)
    if desc and (len(desc) < DESC_MIN or len(desc) > DESC_MAX):
        issues["description_length"] = len(desc)
    if size >= HEAVY_BYTES:
        issues["heavy_page_bytes"] = size
    # phone in text without tel link — heuristic: page has +7 display but no href tel
    if "+7" in html and "href=\"tel:" not in html and "href='tel:" not in html:
        if re.search(r"\+7\s*\(\d{3}\)", html):
            issues["phone_not_clickable"] = True
    return {
        "url": url,
        "bytes": size,
        "h1_count": len(h1s),
        "title_len": len(title),
        "desc_len": len(desc),
        "issues": issues,
    }


def summarize(rows):
    buckets = defaultdict(list)
    for r in rows:
        if "error" in r:
            buckets["fetch_errors"].append(r["url"])
            continue
        for key in r.get("issues", {}):
            buckets[key].append(r["url"])
    return dict(buckets)


def main():
    parser = argparse.ArgumentParser()
    default_map = os.environ.get("LIREATE_SITEMAP_URL", "").strip()
    parser.add_argument("--sitemap", default=default_map)
    parser.add_argument("--limit", type=int, default=0)
    parser.add_argument("--delay", type=float, default=0.35)
    parser.add_argument(
        "--out",
        default=str(
            Path(__file__).resolve().parents[1]
            / "reports/seo-20261209/siteone-sitemap-scan.json"
        ),
    )
    args = parser.parse_args()
    if not args.sitemap:
        print("BLOCKER: set --sitemap or LIREATE_SITEMAP_URL", file=sys.stderr)
        return 2
    urls = load_sitemap_urls(args.sitemap)
    if args.limit:
        urls = urls[: args.limit]
    rows = []
    for i, url in enumerate(urls):
        if i and args.delay:
            time.sleep(args.delay)
        rows.append(analyze_url(url))
        if (i + 1) % 25 == 0:
            print("scanned", i + 1, "/", len(urls), file=sys.stderr, flush=True)
    out_path = Path(args.out)
    out_path.parent.mkdir(parents=True, exist_ok=True)
    payload = {
        "sitemap": args.sitemap,
        "url_count": len(urls),
        "scanned_at": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()),
        "summary": summarize(rows),
        "rows": rows,
    }
    out_path.write_text(json.dumps(payload, ensure_ascii=False, indent=2), encoding="utf-8")
    print("WROTE", out_path)
    s = payload["summary"]
    for k in sorted(s.keys()):
        print(k, len(s[k]))
    return 0


if __name__ == "__main__":
    sys.exit(main() or 0)