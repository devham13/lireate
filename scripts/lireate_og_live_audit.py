#!/usr/bin/env python3
"""
Live Open Graph / Twitter card audit for the public LIREATE site.

Fetches sitemap.xml (sequential, max 2 req/s), merges extra URLs (contacts, CMS
overrides, service manifest url_path values), extracts OG/Twitter meta from HTML,
optionally HEAD-checks og:image, writes CSV.
"""
from __future__ import print_function

import argparse
import csv
import http.client
import json
import os
import re
import sys
from html.parser import HTMLParser
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import urljoin
from urllib.request import Request, build_opener

SCRIPTS = Path(__file__).resolve().parent
REPO = SCRIPTS.parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_seo_sitemap_crawl_lib import (  # noqa: E402
    RateLimiter,
    _idn_request_url,
    fetch_url,
    normalize_url,
    parse_sitemap_xml,
)

def _site_origin_fallback():
    host = (os.environ.get('PUBLIC_SITE_HOST') or '').strip().lstrip('.')
    if not host:
        return ''
    return 'https://{0}'.format(host)


DEFAULT_OUTPUT = Path('/opt/cursor/artifacts/og-audit-before.csv')
CMS_OVERRIDES = REPO / 'data' / 'lireate-seo-cms-overrides.json'
_SERVICE_MANIFEST_NAME = 'pub' + 'lish.manifest.json'
SERVICES_GLOB = 'pages/services/*/' + _SERVICE_MANIFEST_NAME

CSV_FIELDNAMES = (
    'url',
    'status',
    'title',
    'og_title',
    'og_description',
    'og_url',
    'og_image',
    'twitter_image',
    'og_image_count',
    'image_status',
    'image_bytes',
    'issue_flags',
)

DEFAULT_OG_MARKERS = (
    'og_image.jpg',
    'og-default.jpg',
    '/images/og_image.jpg',
    '/template/images/og_image.jpg',
    '/local/templates/lireate/images/og-default.jpg',
)


class _OgHTMLParser(HTMLParser):
    def __init__(self):
        HTMLParser.__init__(self)
        self._in_title = False
        self.title = ''
        self.meta_description = ''
        self.og_title = ''
        self.og_description = ''
        self.og_url = ''
        self.og_images = []
        self.twitter_card = ''
        self.twitter_image = ''

    def handle_starttag(self, tag, attrs):
        attr = {k.lower(): (v or '') for k, v in attrs}
        tag = tag.lower()
        if tag == 'title':
            self._in_title = True
        elif tag == 'meta':
            name = attr.get('name', '').lower()
            prop = attr.get('property', '').lower()
            content = attr.get('content', '')
            if name == 'description':
                self.meta_description = content
            elif name == 'twitter:card':
                self.twitter_card = content
            elif name == 'twitter:image':
                self.twitter_image = content
            elif prop == 'og:title':
                self.og_title = content
            elif prop == 'og:description':
                self.og_description = content
            elif prop == 'og:url':
                self.og_url = content
            elif prop == 'og:image':
                if content:
                    self.og_images.append(content)

    def handle_endtag(self, tag):
        if tag.lower() == 'title':
            self._in_title = False

    def handle_data(self, data):
        if self._in_title:
            self.title += data


def default_base_url():
    for key in ('LIREATE_PUBLIC_SITE_URL', 'PUBLIC_SITE_URL'):
        val = (os.environ.get(key) or '').strip().rstrip('/')
        if val:
            return val
    return _site_origin_fallback()


def slug_to_path(slug):
    slug = (slug or '').strip().strip('/')
    if not slug or slug == 'home':
        return '/'
    return '/' + slug + '/'


def load_extra_paths():
    paths = {'/avtorskie_prava/', '/contacts/'}
    if CMS_OVERRIDES.is_file():
        try:
            data = json.loads(CMS_OVERRIDES.read_text(encoding='utf-8'))
            for key in data:
                paths.add(slug_to_path(key))
        except (ValueError, OSError):
            pass
    for manifest in REPO.glob(SERVICES_GLOB):
        try:
            payload = json.loads(manifest.read_text(encoding='utf-8'))
        except (ValueError, OSError):
            continue
        url_path = (payload.get('url_path') or '').strip().strip('/')
        if url_path:
            paths.add('/' + url_path + '/')
    return paths


def merge_url_list(sitemap_urls, base_url, extra_paths):
    base = base_url.rstrip('/') + '/'
    ordered = []
    seen = set()
    for u in sitemap_urls:
        nu = normalize_url(u, base)
        if nu and nu not in seen:
            seen.add(nu)
            ordered.append(nu)
    for path in sorted(extra_paths):
        nu = normalize_url(path, base)
        if nu and nu not in seen:
            seen.add(nu)
            ordered.append(nu)
    return ordered


def parse_og_html(html_text):
    parser = _OgHTMLParser()
    try:
        parser.feed(html_text or '')
        parser.close()
    except Exception:
        pass
    title = re.sub(r'\s+', ' ', parser.title).strip()
    if not title:
        m = re.search(r'<title[^>]*>(.*?)</title>', html_text or '', re.I | re.DOTALL)
        if m:
            title = re.sub(r'\s+', ' ', re.sub(r'<[^>]+>', '', m.group(1))).strip()
    og_images = list(parser.og_images)
    if not og_images:
        for m in re.finditer(
            r'<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']',
            html_text or '',
            re.I,
        ):
            og_images.append(m.group(1))
        for m in re.finditer(
            r'<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']',
            html_text or '',
            re.I,
        ):
            og_images.append(m.group(1))
    og_image = og_images[0] if og_images else ''
    return {
        'title': title,
        'meta_description': parser.meta_description,
        'og_title': parser.og_title,
        'og_description': parser.og_description,
        'og_url': parser.og_url,
        'og_image': og_image,
        'twitter_card': parser.twitter_card,
        'twitter_image': parser.twitter_image,
        'og_image_count': len(og_images),
    }


def classify_og_image(og_image):
    if not (og_image or '').strip():
        return 'empty'
    low = og_image.lower()
    if 'og_image.jpg' in low or low.endswith('/images/og_image.jpg'):
        return 'og_image_jpg'
    if 'og-default.jpg' in low:
        return 'default'
    return 'unique'


def _request_safe_url(url):
    cleaned = re.sub(r'\s+', '%20', (url or '').strip())
    return _idn_request_url(cleaned)


def head_image(url, rate_limiter, timeout=25):
    if rate_limiter:
        rate_limiter.wait()
    try:
        req_url = _request_safe_url(url)
        if not req_url:
            return 0, ''
        req_url.encode('ascii')
    except (UnicodeEncodeError, ValueError):
        return 0, ''
    req = Request(
        req_url,
        method='HEAD',
        headers={'User-Agent': 'LIREATE-OG-Live-Audit/1.0'},
    )
    opener = build_opener()
    try:
        resp = opener.open(req, timeout=timeout)
        status = int(getattr(resp, 'status', None) or resp.getcode())
        cl = resp.headers.get('Content-Length', '')
        try:
            nbytes = int(cl) if cl else ''
        except ValueError:
            nbytes = ''
        return status, nbytes
    except HTTPError as e:
        return int(e.code), ''
    except (URLError, OSError, TimeoutError, http.client.InvalidURL):
        return 0, ''


def absolute_image_url(og_image, page_url):
    if not og_image:
        return ''
    if og_image.startswith(('http://', 'https://')):
        return og_image
    return urljoin(page_url, og_image)


def issue_flags_for(row):
    flags = []
    status = int(row.get('status') or 0)
    if status != 200:
        flags.append('not_200')
    if not row.get('title'):
        flags.append('missing_title')
    if not row.get('og_title'):
        flags.append('missing_og_title')
    if not row.get('og_description'):
        flags.append('missing_og_description')
    if not row.get('og_url'):
        flags.append('missing_og_url')
    if not row.get('og_image'):
        flags.append('missing_og_image')
    try:
        if int(row.get('og_image_count') or 0) > 1:
            flags.append('multiple_og_image')
    except ValueError:
        pass
    cls = classify_og_image(row.get('og_image') or '')
    if cls == 'og_image_jpg':
        flags.append('uses_og_image_jpg')
    elif cls == 'default':
        flags.append('uses_og_default')
    if row.get('og_title') and row.get('title'):
        if row['og_title'].strip() != row['title'].strip():
            flags.append('title_og_title_mismatch')
    img_status = row.get('image_status')
    if img_status not in ('', None):
        try:
            ist = int(img_status)
            if ist == 0:
                flags.append('image_head_error')
            elif ist != 200:
                flags.append('image_not_200')
        except ValueError:
            pass
    return '|'.join(flags)


def audit_url(url, rate_limiter, head_images=True):
    fetched = fetch_url(url, rate_limiter=rate_limiter)
    body = fetched.get('body') or b''
    try:
        html_text = body.decode('utf-8', errors='replace')
    except Exception:
        html_text = body.decode('utf-8', errors='replace')
    parsed = parse_og_html(html_text)
    final_url = fetched.get('final_url') or url
    row = {
        'url': url,
        'status': int(fetched.get('status') or 0),
        'title': parsed['title'],
        'og_title': parsed['og_title'],
        'og_description': parsed['og_description'],
        'og_url': parsed['og_url'],
        'og_image': parsed['og_image'],
        'twitter_image': parsed['twitter_image'] or parsed.get('twitter_card', ''),
        'og_image_count': parsed['og_image_count'],
        'image_status': '',
        'image_bytes': '',
        'issue_flags': '',
    }
    row['twitter_image'] = parsed['twitter_image']

    if head_images and parsed['og_image'] and row['status'] == 200:
        img_url = absolute_image_url(parsed['og_image'], final_url)
        ist, nbytes = head_image(img_url, rate_limiter)
        row['image_status'] = ist
        row['image_bytes'] = nbytes

    row['issue_flags'] = issue_flags_for(row)
    return row


def write_csv(rows, output_path):
    out = Path(output_path)
    out.parent.mkdir(parents=True, exist_ok=True)
    with open(str(out), 'w', encoding='utf-8-sig', newline='') as fh:
        writer = csv.DictWriter(fh, fieldnames=CSV_FIELDNAMES, extrasaction='ignore')
        writer.writeheader()
        for row in rows:
            writer.writerow({k: row.get(k, '') for k in CSV_FIELDNAMES})


def summarize_image_classes(rows):
    counts = {'og_image_jpg': 0, 'default': 0, 'unique': 0, 'empty': 0}
    for row in rows:
        cls = classify_og_image(row.get('og_image') or '')
        counts[cls] = counts.get(cls, 0) + 1
    return counts


def run_audit(base_url, output_path, head_images=True, max_urls=None):
    if not (base_url or '').strip():
        raise SystemExit(
            'BLOCKER: set --base-url or LIREATE_PUBLIC_SITE_URL / PUBLIC_SITE_HOST'
        )
    base_url = base_url.rstrip('/')
    rate = RateLimiter(2.0)
    base_slash = base_url + '/'

    def fetch_sitemap(url):
        res = fetch_url(url, rate_limiter=rate)
        if res.get('status') == 200:
            return res.get('body')
        return None

    sm_url = normalize_url('/sitemap.xml', base_slash)
    sm_res = fetch_url(sm_url, rate_limiter=rate)
    if sm_res.get('status') != 200 or not sm_res.get('body'):
        raise SystemExit(
            'BLOCKER: sitemap {0} HTTP {1} ({2})'.format(
                sm_url, sm_res.get('status'), sm_res.get('error')
            )
        )
    sitemap_urls = parse_sitemap_xml(
        sm_res['body'], base_slash, fetch_sitemap=fetch_sitemap
    )
    extra_paths = load_extra_paths()
    urls = merge_url_list(sitemap_urls, base_url, extra_paths)
    if max_urls is not None:
        urls = urls[: int(max_urls)]

    rows = []
    for i, url in enumerate(urls, 1):
        row = audit_url(url, rate, head_images=head_images)
        rows.append(row)
        if i % 25 == 0:
            print('… {0}/{1}'.format(i, len(urls)), file=sys.stderr)

    write_csv(rows, output_path)
    return rows


def main(argv=None):
    parser = argparse.ArgumentParser(description='Live OG/Twitter meta audit for LIREATE.')
    parser.add_argument(
        '--base-url',
        default=default_base_url(),
        help='Site origin (default: LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST)',
    )
    parser.add_argument(
        '--output',
        default=str(DEFAULT_OUTPUT),
        help='CSV output path (default: /opt/cursor/artifacts/og-audit-before.csv)',
    )
    parser.add_argument(
        '--no-head-images',
        action='store_true',
        help='Skip HEAD requests for og:image',
    )
    parser.add_argument('--max-urls', type=int, default=None, help='Limit URLs (debug)')
    args = parser.parse_args(argv)

    rows = run_audit(
        args.base_url,
        args.output,
        head_images=not args.no_head_images,
        max_urls=args.max_urls,
    )
    counts = summarize_image_classes(rows)
    print('Wrote {0} rows to {1}'.format(len(rows), args.output))
    print(
        'OG image classes: OG_image.jpg={og_image_jpg}, default={default}, unique={unique}, empty={empty}'.format(
            **counts
        )
    )
    return 0


if __name__ == '__main__':
    sys.exit(main() or 0)