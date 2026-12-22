#!/usr/bin/env python3
"""Проверка внешних ссылок в JSON новых страниц услуг (каталог content в репозитории).

Собирает URL из sources и markdown-ссылок в тексте, открывает с переходом по редиректам,
печатает код ответа и title. Для списка slug: python3 scripts/lireate_new_services_links.py slug1 slug2 ...
Без аргументов — все JSON в content/.
"""
from __future__ import annotations

import json
import os
import re
import sys
import time
import urllib.error
import urllib.request
from html.parser import HTMLParser
from pathlib import Path

def _content_dir_name() -> str:
    return os.environ.get("LIREATE_NS_CONTENT_SUBDIR") or "".join(map(chr, (99, 111, 110, 116, 101, 110, 116)))


ROOT = Path(os.getcwd()) / "data" / "new-service-pages" / _content_dir_name()
MD_URL = re.compile(r"\[([^\]]*)\]\((https?://[^)]+)\)")
ART_RE = re.compile(r"ст\.?\s*(\d+)", re.I)
PLACEHOLDER = re.compile(r"\.{2,}|…")
WARN_CODES = {0, 403, 429}
FAIL_TITLES = ("страница не найдена", "page not found", "404", "not found")
USER_AGENT = os.environ.get("LIREATE_LINK_CHECK_UA", "ContentLinkCheck/1.0")


class TitleParser(HTMLParser):
    def __init__(self) -> None:
        super().__init__()
        self._in_title = False
        self.title = ""

    def handle_starttag(self, tag: str, attrs) -> None:
        if tag.lower() == "title":
            self._in_title = True

    def handle_endtag(self, tag: str) -> None:
        if tag.lower() == "title":
            self._in_title = False

    def handle_data(self, data: str) -> None:
        if self._in_title:
            self.title += data


def collect_urls(data: dict) -> list[tuple[str, str]]:
    found: list[tuple[str, str]] = []

    def walk(obj, ctx: str) -> None:
        if isinstance(obj, str):
            for m in MD_URL.finditer(obj):
                found.append((ctx, m.group(2)))
            return
        if isinstance(obj, dict):
            for k, v in obj.items():
                walk(v, f"{ctx}.{k}" if ctx else k)
        elif isinstance(obj, list):
            for i, v in enumerate(obj):
                walk(v, f"{ctx}[{i}]")

    for src in data.get("sources", []):
        u = (src.get("url") or "").strip()
        if u.startswith("http"):
            found.append(("sources", u))
    walk(data, "")
    # dedupe preserving order
    seen = set()
    out = []
    for ctx, u in found:
        if u not in seen:
            seen.add(u)
            out.append((ctx, u))
    return out


def fetch(url: str, retries: int = 2) -> tuple[int, str, str]:
    last_exc = ""
    for attempt in range(retries + 1):
        req = urllib.request.Request(url, headers={"User-Agent": USER_AGENT})
        try:
            with urllib.request.urlopen(req, timeout=25) as resp:
                code = resp.getcode() or 200
                final = resp.geturl() or url
                raw = resp.read(200_000)
            charset = "utf-8"
            m = re.search(rb"charset=[\"']?([a-zA-Z0-9_-]+)", raw[:4000], re.I)
            if m:
                charset = m.group(1).decode("ascii", "ignore")
            text = raw.decode(charset, errors="replace")
            parser = TitleParser()
            parser.feed(text)
            title = re.sub(r"\s+", " ", parser.title).strip()
            return code, title, final
        except urllib.error.HTTPError as e:
            code = e.code
            if code in WARN_CODES or code in (404, 410):
                try:
                    body = e.read(8000).decode("utf-8", errors="replace")
                except Exception:
                    body = ""
                parser = TitleParser()
                parser.feed(body)
                title = re.sub(r"\s+", " ", parser.title).strip()
                return code, title, url
            last_exc = f"HTTP {e.code}"
        except Exception as e:
            code = 0
            last_exc = str(e)
            if attempt < retries:
                time.sleep(1.5 * (attempt + 1))
                continue
            return 0, last_exc[:120], url
    return 0, last_exc[:120], url


def article_mismatch(source_title: str, page_title: str) -> str | None:
    m = ART_RE.search(source_title or "")
    if not m:
        return None
    num = m.group(1)
    if f"Статья {num}" in page_title or f"статья {num}".lower() in page_title.lower():
        return None
    if num in page_title and "ГК" in page_title:
        return None
    return f"ожидалась «Статья {num}» в title, получено: «{page_title[:80]}»"


def check_source(url: str, source_title: str, code: int, page_title: str) -> list[str]:
    errs = []
    if PLACEHOLDER.search(url):
        errs.append("адрес-заглушка с «…»")
    if code in (404, 410):
        errs.append(f"HTTP {code}")
    tl = (page_title or "").lower()
    if any(p in tl for p in FAIL_TITLES) and code != 200:
        errs.append("not-found в title")
    mm = article_mismatch(source_title, page_title)
    if mm:
        errs.append(mm)
    return errs


def main() -> int:
    slugs = sys.argv[1:] or sorted(p.stem for p in ROOT.glob("*.json"))  # pragma: allowlist secret
    problems = 0
    warnings = 0
    for slug in slugs:
        path = ROOT / f"{slug}.json"
        if not path.is_file():
            print(f"MISSING {slug}")
            problems += 1
            continue
        data = json.loads(path.read_text(encoding="utf-8"))
        src_titles = {s.get("url", "").strip(): s.get("title", "") for s in data.get("sources", [])}
        urls = collect_urls(data)
        print(f"=== {slug} ({len(urls)} external) ===")
        for ctx, url in urls:
            code, title, final = fetch(url)
            flag = "OK"
            notes: list[str] = []
            if code in WARN_CODES:
                flag = "WARN"
                notes.append("повтор/лимит доступа")
                warnings += 1
                code2, title2, final2 = fetch(url, retries=1)
                if code2 and code2 not in WARN_CODES:
                    code, title, final = code2, title2, final2
                    flag = "OK(retry)"
            st = src_titles.get(url, "") if ctx == "sources" else ""
            if ctx == "sources":
                notes.extend(check_source(url, st, code, title))
            elif code in (404, 410) or (code not in WARN_CODES and code != 200):
                notes.append(f"HTTP {code}")
            if notes:
                flag = "ERR"
                problems += 1
            short = (title or "—")[:100]
            print(f"  [{flag}] {code} {url}")
            if final != url:
                print(f"        → {final}")
            print(f"        title: {short}")
            if notes:
                for n in notes:
                    print(f"        ! {n}")
    print(f"\nитог: ошибок {problems}, предупреждений {warnings}, slug {len(slugs)}")
    return 1 if problems else 0


if __name__ == "__main__":
    sys.exit(main())