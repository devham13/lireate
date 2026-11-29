#!/usr/bin/env python3
"""Summarize one LIREATE sitemap crawl CSV for SEO sprint artifacts."""
from __future__ import print_function

import argparse
import csv
import json
import sys
from collections import Counter
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

import lireate_seo_audit_issues as audit  # noqa: E402


def read_csv(path):
    with open(str(path), newline='', encoding='utf-8-sig') as fh:
        return list(csv.DictReader(fh))


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--csv', type=Path, required=True)
    ap.add_argument('--out-json', type=Path, required=True)
    ap.add_argument('--out-md', type=Path, required=True)
    args = ap.parse_args()
    rows = read_csv(args.csv)
    issue_counts = Counter()
    status_counts = Counter()
    redirects = 0
    for r in rows:
        status_counts[r.get('status', '')] += 1
        if r.get('status', '') not in ('200', 200, ''):
            continue
        prob = audit.issues_for_row(r)
        for i in prob.split(';'):
            if i:
                issue_counts[i] += 1
        final = (r.get('final_url') or '').strip()
        req = (r.get('requested_url') or '').strip()
        if final and req and final.rstrip('/') != req.rstrip('/'):
            redirects += 1
    summary = {
        'url_count': len(rows),
        'status_counts': dict(status_counts),
        'issue_counts': dict(sorted(issue_counts.items())),
        'canonical_or_redirect_mismatch': redirects,
        'top_issues': issue_counts.most_common(15),
    }
    args.out_json.parent.mkdir(parents=True, exist_ok=True)
    args.out_json.write_text(
        json.dumps(summary, ensure_ascii=False, indent=2) + '\n',
        encoding='utf-8',
    )
    lines = [
        '# Crawl summary',
        '',
        '- URLs: **{0}**'.format(len(rows)),
        '- Redirect/canonical mismatch (final≠requested): **{0}**'.format(redirects),
        '',
        '## HTTP status',
        '',
    ]
    for k, v in sorted(status_counts.items(), key=lambda x: (-int(x[1] or 0), str(x[0]))):
        lines.append('- {0}: {1}'.format(k, v))
    lines.extend(['', '## Issue counts (derived)', ''])
    for k, v in issue_counts.most_common():
        lines.append('- {0}: {1}'.format(k, v))
    args.out_md.write_text('\n'.join(lines) + '\n', encoding='utf-8')
    print('summary_ok', args.out_json)
    return 0


if __name__ == '__main__':
    raise SystemExit(main())