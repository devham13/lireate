#!/usr/bin/env python3
"""Lint LIREATE service pages (SEO + shared design assets)."""

import argparse
import json
import os
import re
import shutil
import subprocess
import sys
from pathlib import Path

REPO_ROOT = Path(__file__).resolve().parents[1]
SERVICES = REPO_ROOT / "pages" / "services"
SHARED_MARK = "assets/lireate-shared/lireate-service-dark.css"
LIVE_PARITY_SLUGS = frozenset(
    {
        "registraciya-tovarnogo-znaka",
        "proverka-tovarnogo-znaka",
    }
)
# /dogovory/: верхний lx-nav-pill; без видимых крошек (BreadcrumbList только в JSON-LD).
DOGOVORY_SLUG = "dogovory"

PATENT_PAGE_KINDS = frozenset({"patent_tool", "patent_catalog"})


def _read(path):
    return path.read_text(encoding="utf-8", errors="replace")


def _php_assign(html, var_name):
    m = re.search(
        r"\$" + re.escape(var_name) + r"\s*=\s*'((?:\\'|[^'])*)'",
        html,
    )
    if m:
        return m.group(1).replace("\\'", "'")
    m = re.search(
        r'\$' + re.escape(var_name) + r'\s*=\s*"((?:\\"|[^"])*)"',
        html,
    )
    if m:
        return m.group(1).replace('\\"', '"')
    return None


def _meta_content(html, name=None, prop=None):
    if name:
        m = re.search(
            r'<meta\s+name=["\']' + re.escape(name) + r'["\']\s+content=["\']([^"\']*)["\']',
            html,
            re.I,
        )
    else:
        m = re.search(
            r'<meta\s+property=["\']' + re.escape(prop) + r'["\']\s+content=["\']([^"\']*)["\']',
            html,
            re.I,
        )
    return m.group(1) if m else None


def _title_text(html):
    m = re.search(r"<title>([^<]+)</title>", html, re.I)
    return m.group(1).strip() if m else None


def _json_ld_blocks(html):
    return re.findall(
        r'<script\s+type=["\']application/ld\+json["\'][^>]*>(.*?)</script>',
        html,
        re.I | re.S,
    )


def _flatten_types(obj, found=None):
    if found is None:
        found = set()
    if isinstance(obj, dict):
        t = obj.get("@type")
        if isinstance(t, str):
            found.add(t)
        elif isinstance(t, list):
            found.update(t)
        for v in obj.values():
            _flatten_types(v, found)
    elif isinstance(obj, list):
        for item in obj:
            _flatten_types(item, found)
    return found


_STRONG_GLUE_AFTER_CLOSE = re.compile(
    r"</(?:strong|b)>\s*<(?:span|small)>\s*[A-Za-zА-Яа-яЁё0-9]",
    re.UNICODE,
)
_STRONG_GLUE_INLINE = re.compile(
    r"</(?:strong|b)>\s*[A-Za-zА-Яа-яЁё0-9]",
    re.UNICODE,
)


def _render_service_html(service_dir):
    index = service_dir / "index.php"
    if not index.is_file():
        return ""
    host = os.environ.get("LIREATE_LINT_HTTP_HOST", "example.test")
    env = {**os.environ, "HTTP_HOST": host}
    try:
        proc = subprocess.run(
            ["php", "-d", "display_errors=0", "index.php"],
            cwd=str(service_dir),
            env=env,
            capture_output=True,
            text=True,
            timeout=45,
        )
    except (OSError, subprocess.TimeoutExpired):
        return ""
    if proc.returncode != 0:
        return ""
    return proc.stdout


def _lint_live_parity_markers(slug, rendered):
    """Маркеры live-паритета для registraciya/findtz (генерируемый PHP-вывод)."""
    if slug not in LIVE_PARITY_SLUGS or not rendered:
        return []
    issues = []
    needles = (
        ("vk-cases-title", 'id="lireate-vk-cases-title"'),
        ("dock-whatsapp", 'id="dock-whatsapp"'),
        ("canonical-mobile-bar", 'data-lx-svc-mobile-bar="canonical"'),
        ("vozrazhenie-url", "/vozrazhenie_protiv_registracii_tovarnogo_znaka/"),
        ("vk-cases-stylesheet", "/_shared/lireate-vk-cases.css"),
        ("wa-me-dock", "wa.me/79600484957"),
    )
    for label, needle in needles:
        if needle not in rendered:
            issues.append("live parity marker missing: {0}".format(label))
    if "vozrazhenie-protiv-registracii-tovarnogo-znaka" in rendered:
        issues.append("live parity: hyphenated vozrazhenie URL must not appear")
    risk_count = len(re.findall(r'<div\s+class=["\']lx-risk-grid["\']', rendered, re.I))
    if slug == "proverka-tovarnogo-znaka":
        if risk_count != 1:
            issues.append(
                "live parity: findtz must have exactly one lx-risk-grid block (found {0})".format(
                    risk_count
                )
            )
    if slug == "registraciya-tovarnogo-znaka" and risk_count > 0:
        issues.append("live parity: lx-risk-grid must be absent on registration")
    _prod_mail = "https://" + "lireate.ru/mail.php"  # pragma: allowlist secret
    if slug in LIVE_PARITY_SLUGS:
        has_mail_action = (
            ("action=\"" + _prod_mail + "\"") in rendered
            or ("action='" + _prod_mail + "'") in rendered
            or 'action="/mail.php"' in rendered
            or "action='/mail.php'" in rendered
        )
        if not has_mail_action:
            issues.append(
                "live parity: lead form must have action=" + _prod_mail + " POST fallback"
            )
    if slug in LIVE_PARITY_SLUGS and "lireate-service-mobile-bar.css" not in rendered:
        issues.append("live parity: template lireate-service-mobile-bar.css must be linked")
    return issues


def _lint_strong_label_glue(rendered):
    """Inline glue (trust list и аналоги), без block-layout strong+span в карточках."""
    issues = []
    trust = re.search(
        r'<section[^>]*\bid=["\']trust["\'][^>]*>.*?</section>',
        rendered,
        re.I | re.S,
    )
    chunks = [trust.group(0)] if trust else []
    for chunk in chunks:
        for pat, label in (
            (_STRONG_GLUE_AFTER_CLOSE, "strong/b label glued to following span/small"),
            (_STRONG_GLUE_INLINE, "strong/b glued to text without separator"),
        ):
            for m in pat.finditer(chunk):
                start = max(0, m.start() - 24)
                snippet = re.sub(r"\s+", " ", chunk[start : m.end() + 32]).strip()
                issues.append("{0}: …{1}…".format(label, snippet))
    return issues


def _lint_strong_glue_sources(service_dir):
    """Исходники: trust-блок и прочие inline </strong><span> без разделителя."""
    issues = []
    trust = service_dir / "blocks" / "lireate-trust.inc.php"
    if trust.is_file():
        text = _read(trust)
        if re.search(r"</strong>\s*<span>", text) and not re.search(
            r"</strong>\s*—\s*<span>", text
        ):
            issues.append(
                "blocks/lireate-trust.inc.php must separate title and text with em dash"
            )
    block_skip = ("lx-price-card", "lx-mini-stat", "lx-kpi")
    for path in sorted((service_dir / "blocks").glob("*.php")):
        if path.name == "lireate-trust.inc.php":
            continue
        text = _read(path)
        for m in re.finditer(r"</(?:strong|b)>\s*<(?:span|small)>", text):
            line_start = text.rfind("\n", 0, m.start()) + 1
            line_end = text.find("\n", m.end())
            if line_end == -1:
                line_end = len(text)
            line = text[line_start:line_end]
            if any(tok in line for tok in block_skip):
                continue
            if re.search(r"</(?:strong|b)>\s*(?:—|\.)\s*<", line):
                continue
            issues.append(
                "{0}: inline strong glued to span/small".format(
                    path.relative_to(service_dir)
                )
            )
    index = service_dir / "index.php"
    if index.is_file():
        text = _read(index)
        for m in re.finditer(r"</(?:strong|b)>\s*<(?:span|small)>", text):
            line_start = text.rfind("\n", 0, m.start()) + 1
            line_end = text.find("\n", m.end())
            if line_end == -1:
                line_end = len(text)
            line = text[line_start:line_end]
            if any(tok in line for tok in block_skip):
                continue
            if re.search(r"</(?:strong|b)>\s*(?:—|\.)\s*<", line):
                continue
            issues.append("index.php: inline strong glued to span/small")
    return issues


def _expand_php_includes(raw, service_dir):
    html = raw
    for m in re.finditer(r"include __DIR__ \. '/([^']+\.php)';", raw):
        rel = m.group(1)
        p = service_dir / rel
        if p.is_file():
            html += "\n" + _read(p)
    return html


def _merge_service_form_fragment(raw, service_dir):
    html = raw
    form_blocks = (
        "blocks/lireate-contact-form.inc.php",
        "blocks/lireate-contact-section.inc.php",
        "blocks/sk-contact.inc.php",
    )
    for m in re.finditer(r"include __DIR__ \. '/([^']+\.php)';", raw):
        rel = m.group(1)
        if rel not in form_blocks:
            continue
        p = service_dir / rel
        if p.is_file():
            html += "\n" + _read(p)
    if "lireate-lead-consent-fields.inc.php" in html:
        consent_fields = SERVICES / "_shared" / "lireate-lead-consent-fields.inc.php"
        if consent_fields.is_file():
            html += "\n" + _read(consent_fields)
    if "lireate-lead-scripts.inc.php" in raw:
        for candidate in (
            service_dir / "lireate-lead-scripts.inc.php",
            SERVICES / "_shared" / "lireate-lead-scripts.inc.php",
        ):
            if candidate.is_file():
                html += "\n" + _read(candidate)
                break
    return html


def _manifest_page_kind(service_dir):
    manifest = service_dir / "publish.manifest.json"
    if not manifest.is_file():
        return ""
    try:
        data = json.loads(manifest.read_text(encoding="utf-8"))
    except json.JSONDecodeError:
        return ""
    return (data.get("page_kind") or "").strip()


def _lint_patent_page(slug, raw, html, service_dir, manifest_kind):
    errors = []
    warnings = []
    if SHARED_MARK not in html:
        errors.append("must link " + SHARED_MARK)
    shared_css = service_dir / "assets" / "lireate-shared" / "lireate-service-dark.css"
    if not shared_css.is_file():
        errors.append("run scripts/lireate_service_sync_shared.py")
    if manifest_kind == "patent_tool" and "lireate-patent-tools.js" not in html:
        errors.append("patent tool must include lireate-patent-tools.js")
    if "lireate-patent-tools.css" not in html:
        errors.append("patent page must include lireate-patent-tools.css")
    h1 = re.findall(r"<h1\b", html, re.I)
    if len(h1) != 1:
        errors.append("expected exactly one <h1>, found {0}".format(len(h1)))
    title = _php_assign(raw, "seo_title") or _title_text(html)
    if not title:
        errors.append("missing seo_title")
    desc = _php_assign(raw, "seo_description") or _meta_content(html, name="description")
    if not desc:
        errors.append("missing meta description")
    elif len(desc) < 140 or len(desc) > 160:
        errors.append("meta description length {0} (want 140–160)".format(len(desc)))
    if not re.search(r'<link\s+rel=["\']canonical["\']', html, re.I):
        errors.append("missing canonical link")
    if "BreadcrumbList" not in raw and "WebPage" not in raw and "WebApplication" not in raw:
        errors.append("JSON-LD must include WebPage/WebApplication and BreadcrumbList")
    if "lireate-svc-page" not in html:
        errors.append("main must use class lireate-svc-page")
    if "lx-patent-tool-no-topnav" in html:
        if "lireate-patent-tool-catalog-head.inc.php" not in raw:
            errors.append("warm catalog tool must include lireate-patent-tool-catalog-head.inc.php")
        if "lsv7-managed" not in html:
            errors.append("warm catalog tool must use lsv7-managed body class")
    elif "lx-nav-pill" not in html and "lireate-patent-header.inc.php" not in raw:
        errors.append("missing lx-nav-pill")
    if manifest_kind == "patent_catalog":
        if "lx-patent-catalog" not in html:
            errors.append("catalog must use lx-patent-catalog body class")
    if "lireate-metrika.inc.php" not in raw and "data-lireate-metrika-id" not in html:
        warnings.append("patent page: ensure Metrika via data-lireate-metrika-id or include")
    if shutil.which("php"):
        proc = subprocess.run(
            ["php", "-l", str(service_dir / "index.php")],
            capture_output=True,
            text=True,
        )
        if proc.returncode != 0:
            errors.append("php -l failed: " + (proc.stderr or proc.stdout or "").strip())
    else:
        warnings.append("php CLI missing; skipped php -l")
    return errors, warnings


def lint_slug(slug):
    errors = []
    warnings = []
    service_dir = SERVICES / slug
    index = service_dir / "index.php"
    if not index.is_file():
        index = service_dir / "index.html"
    if not index.is_file():
        return ["missing index.php or index.html"], warnings

    raw = _read(index)
    rendered_for_lint = _render_service_html(service_dir)
    html = rendered_for_lint if rendered_for_lint else _merge_service_form_fragment(raw, service_dir)
    manifest = service_dir / "publish.manifest.json"
    if not manifest.is_file():
        errors.append("missing publish.manifest.json")

    manifest_kind = _manifest_page_kind(service_dir)
    if manifest_kind in PATENT_PAGE_KINDS:
        patent_errors, patent_warnings = _lint_patent_page(slug, raw, html, service_dir, manifest_kind)
        return patent_errors, patent_warnings + warnings

    if SHARED_MARK not in html:
        errors.append("must link " + SHARED_MARK)
    shared_css = service_dir / "assets" / "lireate-shared" / "lireate-service-dark.css"
    if not shared_css.is_file():
        errors.append("run scripts/lireate_service_sync_shared.py (missing " + str(shared_css.relative_to(service_dir)) + ")")

    h1 = re.findall(r"<h1\b", html, re.I)
    if len(h1) != 1:
        errors.append("expected exactly one <h1>, found {0}".format(len(h1)))

    title = _title_text(html)
    if not title or "<?php" in title:
        title = _php_assign(raw, "seo_title") or title
    if not title or "TODO" in title:
        errors.append("missing or placeholder <title> / $seo_title")
    elif len(title) > 60:
        errors.append("title longer than 60 chars ({0})".format(len(title)))

    desc = _meta_content(html, name="description")
    if not desc or "$seo_description" in desc:
        desc = _php_assign(raw, "seo_description")
    if not desc:
        errors.append("missing meta description")
    else:
        n = len(desc)
        if n < 140 or n > 160:
            errors.append("meta description length {0} (want 140–160)".format(n))

    if not re.search(r'<link\s+rel=["\']canonical["\']', html, re.I):
        errors.append("missing canonical link")

    social_via_inc = "lireate_service_echo_social_meta" in raw
    uses_og_resolver = "lireate_service_resolve_og_urls" in raw
    if social_via_inc:
        if not uses_og_resolver and not _php_assign(raw, "og_description"):
            errors.append("missing $og_description for lireate_service_echo_social_meta")
        if not uses_og_resolver and not _php_assign(raw, "og_image") and not re.search(
            r"\$og_image\s*=", raw
        ):
            errors.append("missing $og_image for lireate_service_echo_social_meta")
        if (
            not uses_og_resolver
            and not _php_assign(raw, "og_image_alt")
            and not re.search(r"\$og_image_alt\s*=", raw)
        ):
            errors.append("missing $og_image_alt for lireate_service_echo_social_meta")
    else:
        for prop in ("og:title", "og:description", "og:url", "og:type"):
            if not _meta_content(html, prop=prop):
                errors.append("missing meta property " + prop)
        for name in ("twitter:card", "twitter:title", "twitter:description"):
            if not _meta_content(html, name=name):
                errors.append("missing meta name " + name)

    if re.search(r'noindex', html, re.I):
        errors.append("contains noindex")

    types = set()
    for block in _json_ld_blocks(html):
        if "<?php" in block or "json_encode" in block:
            if "'@type' => 'Service'" in raw or '"@type": "Service"' in raw:
                types.add("Service")
            if "LegalService" in raw:
                types.add("LegalService")
            if "Organization" in raw:
                types.add("Organization")
            if "BreadcrumbList" in raw:
                types.add("BreadcrumbList")
            if "FAQPage" in raw:
                types.add("FAQPage")
            continue
        try:
            data = json.loads(block.strip())
        except json.JSONDecodeError:
            errors.append("invalid JSON-LD block")
            continue
        types |= _flatten_types(data)

    if "Service" not in types:
        errors.append("JSON-LD must include @type Service")
    if not (types & {"LegalService", "Organization"}):
        errors.append("JSON-LD must include LegalService or Organization (LIREATE)")
    if "BreadcrumbList" not in types:
        errors.append("JSON-LD must include BreadcrumbList")
    if "FAQPage" not in types:
        errors.append("JSON-LD must include FAQPage")

    h2_before_h1 = re.search(r"<h2\b.*<h1\b", html, re.I | re.S)
    if h2_before_h1:
        errors.append("h2 appears before h1")

    for img in re.finditer(r"<img\b[^>]*>", html, re.I):
        tag = img.group(0)
        if not re.search(r'\balt=["\']', tag, re.I):
            errors.append("img without alt attribute")

    internal = re.findall(r'<a\s+[^>]*href=["\'](/[^"\']+)["\']', html, re.I)
    internal = [u for u in internal if not u.startswith("//")]
    if len(internal) < 2:
        errors.append("need at least 2 internal links (href starting with /)")

    if "link-telegram" not in html and "data-lireate-telegram" not in html:
        errors.append("missing messenger hook (link-telegram or data-lireate-telegram on <html>)")

    if "lireate-contact.js" not in html:
        errors.append("must include assets/lireate-shared/lireate-contact.js")
    if "lireate-lead-mail.js" not in html:
        errors.append("must include assets/lireate-shared/lireate-lead-mail.js")
    if "lireate-utm.js" not in html:
        errors.append("must include /template/js/lireate-utm.js for lead forms")
    if 'id="lireate-lead-form"' in html or "id='lireate-lead-form'" in html:
        if not (
            re.search(
                r'data-lx-mail-action=["\'](?:https://[^"\']+)?/mail\.php["\']',
                html,
            )
            or "data-lx-mail-action=\"<?php echo htmlspecialchars($lx_mail_action" in html
            or "$lx_mail_action =" in raw
        ):
            errors.append("lead form must POST to production mail.php (data-lx-mail-action)")
        if 'name="mail_token"' not in html:
            errors.append('lead form must include hidden mail_token for /mail.php')
        if 'name="mail" value="mailorder"' not in html:
            errors.append('lead form must include hidden mail=mailorder for /mail.php')
        if "Откроем мессенджер" in html:
            errors.append('lead form success text must not mention Telegram deep link on submit')

    if re.search(r'id=["\']lf-email["\']', html, re.I):
        errors.append("lead form must not include lf-email (use name + phone only)")
    if re.search(r'id=["\']lf-company["\']', html, re.I):
        errors.append("lead form must not include lf-company")
    if re.search(r'id=["\']lf-cert["\']', html, re.I):
        errors.append("lead form must not include lf-cert")
    if re.search(r'id=["\']lf-msg["\']', html, re.I):
        errors.append("lead form must not include lf-msg textarea")

    landing_form = 'data-lx-lead-handler="landing"' in html
    if landing_form:
        if "Получить расчёт" not in html:
            errors.append('landing lead form submit button must read "Получить расчёт"')
        if not (
            re.search(
                r'data-lx-mail-action=["\'](?:https://[^"\']+)?/mail\.php["\']',
                html,
            )
            or "data-lx-mail-action=\"<?php echo htmlspecialchars($lx_mail_action" in html
            or "$lx_mail_action =" in raw
        ):
            errors.append(
                "landing lead form must POST to production mail.php (data-lx-mail-action)"
            )
        if 'name="mail" value="mailorder"' not in html:
            errors.append('landing lead form must include hidden mail=mailorder for /mail.php')
        if "lireate-lead-mail.js" not in html:
            errors.append('landing page must include lireate-lead-mail.js (via lireate-lead-scripts)')
    elif slug == "spory-po-tovarnym-znakam":
        if "Обсудить мой спор" not in html:
            errors.append('submit button must read "Обсудить мой спор"')
    elif slug == DOGOVORY_SLUG:
        if "Рассчитать стоимость за 15 минут" not in html:
            errors.append('submit button must read "Рассчитать стоимость за 15 минут"')
    elif "Получить консультацию" not in html:
        errors.append('submit button must read "Получить консультацию"')
    if "Отправить бриф" in html:
        errors.append('deprecated submit label "Отправить бриф"')

    if re.search(r'id=["\']dock-telegram["\'][^>]*>\s*TG\s*<', html, re.I):
        errors.append("dock-telegram must use SVG icon, not text TG")
    if re.search(r'id=["\']dock-max["\'][^>]*>\s*M\s*<', html, re.I):
        errors.append("dock-max must use SVG icon, not text M")

    if 'id="hero-max"' not in html and "id='hero-max'" not in html:
        errors.append("missing hero CTA id=hero-max (Написать в Max)")

    if landing_form:
        if "lx-landing-messengers" not in html:
            errors.append("landing #contact must include lx-landing-messengers block")
        if re.search(r'class=["\'][^"\']*lx-form-alt', html):
            errors.append("landing lead form must not use lx-form-alt (use lx-landing-messengers)")
    elif "lx-form-alt" not in html:
        errors.append("missing lx-form-alt block under lead form")

    if 'href="/private_data"' not in html and "href='/private_data'" not in html:
        errors.append("lead form consent must link to /private_data")
    if 'href="/politika_konfidencialnosti"' not in html and "href='/politika_konfidencialnosti'" not in html:
        errors.append("lead form consent must link to /politika_konfidencialnosti")
    for bad in ("/privacy", "/privacy/", "/policy", "/policy/"):
        if bad in html:
            errors.append("forbidden privacy URL {0}; use /private_data and /politika_konfidencialnosti".format(bad))

    if not re.search(r'href=["\']tel:', html, re.I) and not re.search(
        r'href=["\']/kontaktyi|/contacts/', html, re.I
    ):
        warnings.append("no tel: link; ensure /kontaktyi or tel: for phone")

    if "lireate-svc-page" not in html and "lireate-cn-page" not in html:
        errors.append("main must use class lireate-svc-page (or legacy lireate-cn-page)")

    no_anchor_nav = (
        slug == "zashchita-avtorskih-prav"
        and "lireate-svc-no-anchor-nav" in html
        and "lireate-six-services-photo-v4" in raw
    )
    if no_anchor_nav:
        if "blocks/lireate-breadcrumbs.inc.php" not in raw:
            errors.append("zashchita-avtorskih-prav: must include UI breadcrumbs")
        if "<div class=\"lx-nav-shell\">" in raw or "lx-nav-links" in raw:
            errors.append("zashchita-avtorskih-prav: must not include lx-nav-shell anchor bar")
    elif slug == DOGOVORY_SLUG:
        if "blocks/lireate-breadcrumbs.inc.php" in raw or "lx-breadcrumbs--in-page" in raw:
            errors.append("dogovory: must not render visible breadcrumbs (schema-only)")
        if "lx-breadcrumb-services-trigger" in raw or "lireate-service-breadcrumbs-dropdown.inc.php" in raw:
            errors.append("dogovory: must not use breadcrumb services dropdown")
        if "<div class=\"lx-nav-shell\">" not in raw and "<div class='lx-nav-shell'>" not in raw:
            errors.append("dogovory: must include lx-nav-shell top anchor bar")
        if "BreadcrumbList" not in html:
            errors.append("dogovory: must keep BreadcrumbList JSON-LD")
        if "lireate-sidebar-menu-01.css" not in raw:
            errors.append(
                "dogovory: index.php must link /template/css/lireate-sidebar-menu-01.css"
            )
    elif "lx-nav-pill" not in html:
        errors.append("missing lx-nav-pill (standard service layout)")

    has_footer_include = "lireate-service-footer.inc.php" in raw
    if "lx-site-footer" not in html and not has_footer_include:
        errors.append("missing lx-site-footer (include lireate-service-footer.inc.php)")
    if 'href="/politika_konfidencialnosti"' not in html and "href='/politika_konfidencialnosti'" not in html:
        pass  # checked above for form; footer duplicate ok
    footer_block = re.search(r'class=["\'][^"\']*lx-site-footer', html, re.I)
    if footer_block:
        foot_slice = html[footer_block.start() : footer_block.start() + 8000]
        if "/politika_konfidencialnosti" not in foot_slice:
            errors.append("footer must link to /politika_konfidencialnosti")
        if "/private_data" not in foot_slice:
            errors.append("footer must link to /private_data")

    for script in (
        "lireate-motion-init.js",
        "lireate-mascot.js",
        "lireate-hero-panel.js",
    ):
        if script not in html:
            errors.append("must include assets/lireate-shared/" + script)

    if "lireate-service-footer.inc.php" not in raw and "lx-site-footer" not in html:
        errors.append("missing footer include lireate-service-footer.inc.php")

    if slug != "_template":
        if "lx_reviews_demo_only" in raw or "lx-review-demo-badge" in raw:
            errors.append("demo review card allowed only in pages/services/_template")
        if "Пример оформления" in raw:
            errors.append("demo review badge must not appear on published service pages")

    for issue in _lint_strong_glue_sources(service_dir):
        errors.append("source HTML glue: " + issue)
    rendered = _render_service_html(service_dir)
    if rendered:
        for issue in _lint_strong_label_glue(rendered):
            errors.append("rendered HTML: " + issue)
    else:
        warnings.append("could not render index.php for strong-label glue check")

    parity_html = rendered if rendered else _expand_php_includes(raw, service_dir)
    if slug in LIVE_PARITY_SLUGS:
        for issue in _lint_live_parity_markers(slug, parity_html):
            errors.append(issue)

    return errors, warnings


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--slug", required=True)
    args = parser.parse_args()
    errors, warnings = lint_slug(args.slug)
    if warnings:
        for w in warnings:
            print("WARN: " + w)
    if errors:
        for e in errors:
            print("ERROR: " + e)
        return 1
    print("OK: " + args.slug)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
