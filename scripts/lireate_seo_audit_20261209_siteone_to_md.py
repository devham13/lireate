#!/usr/bin/env python3
"""Merge siteone-sitemap-scan.json into SEO_AUDIT_RECOMMENDATIONS appendix."""
from __future__ import print_function

import json
from pathlib import Path
from urllib.parse import urlparse

REPO = Path(__file__).resolve().parents[1]
SCAN = REPO / "reports/seo-20261209/siteone-sitemap-scan.json"
OUT = REPO / "reports/seo-20261209/siteone-url-lists.ru.md"

LIMIT = 12


def path_only(url):
    p = urlparse(url)
    return p.path if p.path else "/"


def main():
    data = json.loads(SCAN.read_text(encoding="utf-8"))
    summary = data.get("summary", {})
    lines = [
        "# SiteOne-совместимый краул sitemap (" + str(data.get("url_count", 0)) + " URL)",
        "",
        "Источник: `scripts/lireate_seo_audit_20261209_siteone_scan.py`, " + data.get("scanned_at", "") + ".",
        "",
    ]
    order = [
        ("heading_skip", "Пропуск уровня заголовков"),
        ("form_fields_without_label", "Поля форм без label/aria"),
        ("unnamed_links", "Ссылки без текста/aria"),
        ("unnamed_buttons", "Кнопки без имени"),
        ("duplicate_ids", "Дубли id"),
        ("no_h1", "Нет H1"),
        ("title_length", "Длина title вне 30–60"),
        ("description_length", "Длина description вне 120–160"),
        ("heavy_page_bytes", "Страница >2,5 МБ"),
        ("phone_not_clickable", "Телефон без tel:"),
        ("fetch_errors", "Ошибка загрузки"),
    ]
    for key, title in order:
        urls = summary.get(key, [])
        lines.append("## " + title + " (" + str(len(urls)) + ")")
        lines.append("")
        if not urls:
            lines.append("—")
        else:
            for u in urls[:LIMIT]:
                lines.append("- " + path_only(u))
            if len(urls) > LIMIT:
                lines.append("- … ещё " + str(len(urls) - LIMIT) + " URL в JSON")
        lines.append("")
    OUT.write_text("\n".join(lines), encoding="utf-8")
    print("WROTE", OUT)


if __name__ == "__main__":
    main()