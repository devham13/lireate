"""Mirror of data/lireate-seo-output-fixes.inc.php for CI without PHP CLI."""

from __future__ import print_function

import re

TEMPLATE_URL_FIX_RE = re.compile(r"url\(\s*([\"']?)template/", re.IGNORECASE)

FINDTZ_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/findtz\1',
    re.IGNORECASE,
)
REGTZ_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/registraciya_tovarnogo_znaka\1',
    re.IGNORECASE,
)
REGTZ_MAIN_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/reg-tz-main/?\1',
    re.IGNORECASE,
)
POLITIKA_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/politika_konfidencialnosti\1',
    re.IGNORECASE,
)
PRIVATE_DATA_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/private_data\1',
    re.IGNORECASE,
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


def apply_output_fixes(html):
    if not html:
        return html
    if "template/" in html:
        html = TEMPLATE_URL_FIX_RE.sub(r"url(\1/template/", html)
    for old, new in HREF_PAIRS:
        html = html.replace(old, new)
    html = FINDTZ_ABS_RE.sub(r'href=\1https://\2/findtz/\1', html)
    html = REGTZ_ABS_RE.sub(r'href=\1https://\2/registraciya_tovarnogo_znaka/\1', html)
    html = REGTZ_MAIN_ABS_RE.sub(r'href=\1https://\2/registraciya_tovarnogo_znaka/\1', html)
    html = POLITIKA_ABS_RE.sub(r'href=\1https://\2/politika_konfidencialnosti/\1', html)
    html = PRIVATE_DATA_ABS_RE.sub(r'href=\1https://\2/private_data/\1', html)
    return html