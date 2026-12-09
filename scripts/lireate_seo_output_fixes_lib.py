"""Mirror of data/lireate-seo-output-fixes.inc.php for CI without PHP CLI."""

from __future__ import print_function

import re

TEMPLATE_URL_FIX_RE = re.compile(r"url\(\s*([\"']?)template/", re.IGNORECASE)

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
)


def apply_output_fixes(html):
    if not html:
        return html
    if "template/" in html:
        html = TEMPLATE_URL_FIX_RE.sub(r"url(\1/template/", html)
    for old, new in HREF_PAIRS:
        html = html.replace(old, new)
    return html