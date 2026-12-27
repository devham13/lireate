"""Mirror of data/lireate-seo-output-fixes.inc.php for CI without PHP CLI."""

from __future__ import print_function

import json
import os
import re

TEMPLATE_URL_FIX_RE = re.compile(r"url\(\s*([\"']?)template/", re.IGNORECASE)

ABS_SLUG_RES = (
    (re.compile(r'href=(["\'])https?://([^/"\'\s]+)/findtz\1', re.I), r'href=\1https://\2/findtz/\1'),
    (
        re.compile(r'href=(["\'])https?://([^/"\'\s]+)/registraciya_tovarnogo_znaka\1', re.I),
        r'href=\1https://\2/registraciya_tovarnogo_znaka/\1',
    ),
    (
        re.compile(r'href=(["\'])https?://([^/"\'\s]+)/reg-tz-main/?\1', re.I),
        r'href=\1https://\2/registraciya_tovarnogo_znaka/\1',
    ),
    (
        re.compile(r'href=(["\'])https?://([^/"\'\s]+)/politika_konfidencialnosti\1', re.I),
        r'href=\1https://\2/politika_konfidencialnosti/\1',
    ),
    (
        re.compile(r'href=(["\'])https?://([^/"\'\s]+)/private_data\1', re.I),
        r'href=\1https://\2/private_data/\1',
    ),
    (
        re.compile(
            r'href=(["\'])https?://([^/"\'\s]+)/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona\1',
            re.I,
        ),
        r'href=\1https://\2/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona/\1',
    ),
    (
        re.compile(
            r'href=(["\'])https?://([^/"\'\s]+)/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy\1',
            re.I,
        ),
        r'href=\1https://\2/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy/\1',
    ),
    (
        re.compile(
            r'href=(["\'])https?://([^/"\'\s]+)/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat\1',
            re.I,
        ),
        r'href=\1https://\2/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat/\1',
    ),
    (
        re.compile(r'href=(["\'])https?://([^/"\'\s]+)/news/\1', re.I),
        r'href=\1https://\2/news\1',
    ),
)

HREF_PAIRS = (
    ('href="/findtz"', 'href="/findtz/"'),
    ("href='/findtz'", "href='/findtz/'"),
    ('href="/news/"', 'href="/news"'),
    ("href='/news/'", "href='/news'"),
    ('href="/registraciya_tovarnogo_znaka"', 'href="/registraciya_tovarnogo_znaka/"'),
    ("href='/registraciya_tovarnogo_znaka'", "href='/registraciya_tovarnogo_znaka/'"),
    ('href="/reg-tz-main"', 'href="/registraciya_tovarnogo_znaka/"'),
    ("href='/reg-tz-main'", "href='/registraciya_tovarnogo_znaka/'"),
    ('href="/reg-tz-main/"', 'href="/registraciya_tovarnogo_znaka/"'),
    (
        'href="/isk_o_narushenii_tovarnogo_znaka_trebovaniya_i_dokazatelstva"',
        'href="/isk_o_narushenii_tovarnogo_znaka_trebovaniya_i_dokazatelstva/"',
    ),
    (
        'href="/kak_obzhalovat_reshenie_rospatenta_v_sude_po_intellektualnym_pravam"',
        'href="/kak_obzhalovat_reshenie_rospatenta_v_sude_po_intellektualnym_pravam/"',
    ),
    (
        'href="/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona"',
        'href="/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona/"',
    ),
    (
        'href="/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy"',
        'href="/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy/"',
    ),
    (
        'href="/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat"',
        'href="/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat/"',
    ),
    ('href="/politika_konfidencialnosti"', 'href="/politika_konfidencialnosti/"'),
    ("href='/politika_konfidencialnosti'", "href='/politika_konfidencialnosti/'"),
    ('href="/private_data"', 'href="/private_data/"'),
    ("href='/private_data'", "href='/private_data/'"),
)

LEAD_MAIL_DEFER_RE = re.compile(
    r'<script(\s+[^>]*)?\ssrc="(/registraciya_tovarnogo_znaka/assets/lireate-shared/lireate-lead-mail\.js)"(?![^>]*\sdefer)',
    re.I,
)
TEAM_LAZY_RE = re.compile(
    r'(<article class="team-card"[^>]*>[\s\S]*?<img)(\s)(?![^>]*\sloading=)',
    re.I,
)


FAQ_SUMMARY_RE = re.compile(
    r'<details[^>]*class="[^"]*faq-item[^"]*"[^>]*>\s*<summary>([^<]+)',
    re.I,
)
FAQ_ANSWER_BLOCK_RE = re.compile(
    r'<details[^>]*class="[^"]*faq-item[^"]*"[^>]*>[\s\S]*?<div class="faq-answer">([\s\S]*?)</div>\s*</details>',
    re.I,
)
HOWTO_STEP_RE = re.compile(
    r'<button[^>]*class="[^"]*process-card[^"]*"[^>]*>[\s\S]*?<h3>([^<]+)</h3>\s*<p>([^<]+)</p>',
    re.I,
)
LINK_ARROW_RE = re.compile(
    r'(<article class="(?:service-card|case-card|blog-card)[^"]*"[^>]*>[\s\S]*?<h3>([^<]+)</h3>[\s\S]*?<a class="link-arrow")((?![^>]*\saria-label=)[^>]*>)',
    re.I,
)
BLOG_MORE_RE = re.compile(
    r'(<article class="lireate-home-blog-card"[^>]*>[\s\S]*?<h3 class="lireate-home-blog-card-title"[^>]*>[\s\S]*?>([^<]+)</a>[\s\S]*?<a class="lireate-home-blog-card-more")((?![^>]*\saria-label=)[^>]*>)',
    re.I,
)


def _strip_faq_summary_title(raw):
    return re.sub(r"\s*<span[^>]*>.*$", "", raw, flags=re.S).strip()


def _fix_home_enhancements(html):
    if "lireate-home-light-v4" not in html and "lh4-team-track" not in html:
        return html
    html = LEAD_MAIL_DEFER_RE.sub(r'<script defer\1 src="\2"', html, count=1)
    html = TEAM_LAZY_RE.sub(
        r'\1\2loading="lazy" decoding="async" width="350" height="525" ',
        html,
    )

    def _aria_link(m):
        title = _strip_faq_summary_title(m.group(2)).strip()
        return '{0} aria-label="Читать: {1}"{2}'.format(m.group(1), title, m.group(3))

    html = LINK_ARROW_RE.sub(_aria_link, html)
    html = BLOG_MORE_RE.sub(_aria_link, html)
    if 'id="nextProcess"' in html:
        html = re.sub(
            r'<button([^>]*id="nextProcess"(?![^>]*\saria-label=)[^>]*)>',
            r'<button\1 aria-label="Следующий этап">',
            html,
            count=1,
            flags=re.I,
        )

    if "FAQPage" not in html and 'id="faq"' in html:
        qs = FAQ_SUMMARY_RE.findall(html)
        ans = FAQ_ANSWER_BLOCK_RE.findall(html)
        entities = []
        for i, q_raw in enumerate(qs):
            q = _strip_faq_summary_title(q_raw)
            a_raw = ans[i] if i < len(ans) else ""
            a = re.sub(r"\s+", " ", re.sub(r"<[^>]+>", "", a_raw)).strip()
            if q and a:
                entities.append(
                    {
                        "@type": "Question",
                        "name": q,
                        "acceptedAnswer": {"@type": "Answer", "text": a},
                    }
                )
        steps = [
            {"@type": "HowToStep", "name": n.strip(), "text": t.strip()}
            for n, t in HOWTO_STEP_RE.findall(html)
        ]
        chunks = ""
        if entities:
            chunks += (
                '<script type="application/ld+json">'
                + json.dumps(
                    {
                        "@context": "https://schema.org",
                        "@type": "FAQPage",
                        "mainEntity": entities,
                    },
                    ensure_ascii=False,
                )
                + "</script>\n"
            )
        if steps:
            chunks += (
                '<script type="application/ld+json">'
                + json.dumps(
                    {
                        "@context": "https://schema.org",
                        "@type": "HowTo",
                        "name": "Как мы работаем: сопровождение по интеллектуальной собственности",
                        "description": "Этапы работы Лирейт от заявки до результата.",
                        "step": steps,
                    },
                    ensure_ascii=False,
                )
                + "</script>\n"
            )
        if chunks and "</body>" in html.lower():
            html = re.sub(r"</body>", chunks + "</body>", html, count=1, flags=re.I)
    return html


def _strip_blog_legacy_policy_footer(html):
    if not html or "lx-site-footer" not in html:
        return html
    is_article = (
        "lireate-legacy-article-lu" in html
        or "lireate-blog-body" in html
        or 'id="articleBox"' in html
    )
    if not is_article:
        return html
    pos = 0
    length = len(html)
    while pos < length:
        start = html.lower().find("<footer", pos)
        if start < 0:
            break
        gt = html.find(">", start)
        if gt < 0:
            break
        open_tag = html[start : gt + 1]
        if "lx-site-footer" in open_tag.lower():
            pos = gt + 1
            continue
        end = html.lower().find("</footer>", gt)
        if end < 0:
            break
        end += 9
        block = html[start:end]
        legacy = (
            "topLine" in block
            and "paddingSection" in block
            and ("private_data" in block or "politika_konfidencialnosti" in block)
        )
        if legacy:
            html = html[:start] + html[end:]
            length = len(html)
            continue
        pos = end
    return html


HOME_BIZ_META_TAG = (
    '<meta name="business-profile-verification" content="oZqxMHDfoR-Sht6vXI_hBCicBfcISCc8Xk5Lxu97i24">'
)


def _home_business_profile_is_request(html):
    uri = os.environ.get("REQUEST_URI", "/")
    path = uri.split("?", 1)[0] or "/"
    if path == "/":
        return True
    if path.lower() == "/index.php":
        return "lireate-home-light-v4" in html or "lh4-team-track" in html
    return False


def _home_business_profile_verification(html):
    if not html or 'name="business-profile-verification"' in html.lower():
        return html
    if not _home_business_profile_is_request(html):
        return html
    match = re.search(r"<head\b[^>]*>", html, re.I)
    if not match:
        return html
    pos = match.end()
    return html[:pos] + "\n" + HOME_BIZ_META_TAG + html[pos:]


def _og_title_description_from_document(html):
    uri = os.environ.get("REQUEST_URI", "/")
    slug = (uri.split("?", 1)[0].strip("/").split("/") or [""])[0]
    if slug not in ("uslugi", "contacts", "avtor"):
        return html
    tm = re.search(r"<title>([^<]*)</title>", html, re.I)
    dm = re.search(r'<meta\s+name="description"\s+content="([^"]*)"', html, re.I)
    if not tm or not dm:
        return html
    title_raw = tm.group(1).strip()
    desc_raw = dm.group(1).strip()
    if title_raw:
        if re.search(r'<meta\s+property="og:title"', html, re.I):
            html = re.sub(
                r'<meta\s+property="og:title"\s+content="[^"]*"',
                '<meta property="og:title" content="' + title_raw + '"',
                html,
                count=1,
                flags=re.I,
            )
        elif re.search(r'<meta\s+property="og:type"[^>]*>', html, re.I):
            html = re.sub(
                r'(<meta\s+property="og:type"[^>]*>)',
                r'\1\n<meta property="og:title" content="' + title_raw + '" />\n',
                html,
                count=1,
                flags=re.I,
            )
    if desc_raw:
        if re.search(r'<meta\s+property="og:description"', html, re.I):
            html = re.sub(
                r'<meta\s+property="og:description"\s+content="[^"]*"',
                '<meta property="og:description" content="' + desc_raw + '"',
                html,
                count=1,
                flags=re.I,
            )
        elif re.search(r'<meta\s+property="og:title"[^>]*>', html, re.I):
            html = re.sub(
                r'(<meta\s+property="og:title"[^>]*>)',
                r'\1\n<meta property="og:description" content="' + desc_raw + '" />\n',
                html,
                count=1,
                flags=re.I,
            )
    return html


def _trim_blog_article_footer_tail(html):
    if not html or "lireate-legacy-article-lu" not in html or "lx-site-footer" not in html:
        return html
    if "lireate-blog-article-footer-tail" in html:
        return html
    style = (
        '<style id="lireate-blog-article-footer-tail">'
        "body.cms-default.lireate-legacy-article-lu{padding-bottom:0!important;}"
        "body.cms-default.lireate-legacy-article-lu:has(#articleBox .lireate-blog-page) #articleBox,"
        "body.cms-default.lireate-legacy-article-lu #articleBox:has(footer.lx-site-footer){"
        "padding-bottom:0!important;padding-top:28px!important;}"
        "</style>"
    )
    return re.sub(r"</body>", style + "</body>", html, count=1, flags=re.I)


def apply_output_fixes(html):
    if not html:
        return html
    if "template/" in html:
        html = TEMPLATE_URL_FIX_RE.sub(r"url(\1/template/", html)
    for old, new in HREF_PAIRS:
        html = html.replace(old, new)
    for pattern, repl in ABS_SLUG_RES:
        html = pattern.sub(repl, html)
    html = _home_business_profile_verification(html)
    html = _fix_home_enhancements(html)
    html = _strip_blog_legacy_policy_footer(html)
    html = _trim_blog_article_footer_tail(html)
    html = _og_title_description_from_document(html)
    return html