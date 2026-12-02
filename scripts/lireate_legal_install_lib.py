"""Legal policy/consent page install (CMS apsw: politika_konfidencialnosti, private_data)."""

import json
import os
import re
import shutil
import subprocess
import tempfile
from datetime import datetime, timezone
from pathlib import Path

import lireate_cms_main_body_class as cms_body

INSTALL_MARKER = "lireate-legal-install:v1"
CMS_INCLUDE = "/template/page/legal/lireate-legal-cms.inc.php"
SHARED_DOCROOT_REL = Path("pages/legal/_shared")
TEMPLATE_REL = Path("template/page/legal")
MAIN_REL = Path("template/main.php")
APSW_ELSEIF = "} elseif ($temp['apsw']){?>"
APSW_IF = "<?php if($temp['apsw']){?>"
FORBIDDEN_TOUCH = {".htaccess"}


def unified_diff(original, planned, label):
    import difflib

    return "".join(
        difflib.unified_diff(
            original.splitlines(keepends=True),
            planned.splitlines(keepends=True),
            fromfile=label + " (before)",
            tofile=label + " (after)",
        )
    )


def resolve_php_bin():
    explicit = os.environ.get("PHP_BIN", "").strip()
    for cand in (explicit, "php", "php7.4", "php8.3", "php5.6"):
        if not cand:
            continue
        if shutil.which(cand):
            return cand
    return "php"


def run_subprocess(args, timeout=30):
    kwargs = dict(stdout=subprocess.PIPE, stderr=subprocess.PIPE, timeout=timeout)
    try:
        return subprocess.run(args, **kwargs, text=True)
    except TypeError:
        return subprocess.run(args, **kwargs, universal_newlines=True)


def lint_php_content(php_bin, content, label="patched.php"):
    php_bin = resolve_php_bin() if not php_bin else php_bin
    tmp = tempfile.NamedTemporaryFile("w", suffix=".php", delete=False, encoding="utf-8")
    try:
        tmp.write(content)
        tmp.close()
        proc = run_subprocess([php_bin, "-l", tmp.name])
        if proc.returncode != 0:
            msg = (proc.stderr or proc.stdout or "").strip()
            return "{0}: {1}".format(label, msg)
        return None
    finally:
        try:
            os.unlink(tmp.name)
        except OSError:
            pass


def validate_planned_php(php_bin, original, planned, label):
    if planned == original:
        return None
    return lint_php_content(php_bin, planned, label)


def copy_plan(office_repo):
    repo = Path(office_repo).resolve()
    shared = repo / "pages" / "legal" / "_shared"
    pairs = []
    if not shared.is_dir():
        return pairs
    for path in sorted(shared.iterdir()):
        if path.is_file() and path.suffix in (".php", ".css", ".js"):
            pairs.append((path, TEMPLATE_REL / path.name))
            pairs.append((path, SHARED_DOCROOT_REL / path.name))
    metrika = repo / "pages" / "services" / "_shared" / "lireate-metrika-goals.js"
    if metrika.is_file():
        pairs.append((metrika, TEMPLATE_REL / "lireate-metrika-goals.js"))
    return pairs


def find_main_template(docroot):
    path = Path(docroot) / MAIN_REL
    if path.is_file():
        return path
    return None


def legal_content_hook_elseif():
    return (
        "} elseif (in_array($temp['page'], array('politika_konfidencialnosti','private_data'), true)){ ?>\n"
        "\t\t\t\t\t<section id=\"lireate-legal\">\n"
        "<?php /* %s */ ?>\n"
        "<?php require $_SERVER['DOCUMENT_ROOT'] . '%s'; ?>\n"
        "\t\t\t\t\t</section>\n"
        "\t\t\t\t<?php } elseif ($temp['apsw']){?>"
    ) % (INSTALL_MARKER, CMS_INCLUDE)


def legal_content_hook_if():
    return (
        "<?php if(in_array($temp['page'], array('politika_konfidencialnosti','private_data'), true)){ ?>\n"
        "\t\t\t\t\t<section id=\"lireate-legal\">\n"
        "<?php /* %s */ ?>\n"
        "<?php require $_SERVER['DOCUMENT_ROOT'] . '%s'; ?>\n"
        "\t\t\t\t\t</section>\n"
        "\t\t\t\t<?php } elseif ($temp['apsw']){?>"
    ) % (INSTALL_MARKER, CMS_INCLUDE)


def patch_legal_content_hook(text):
    if INSTALL_MARKER in text:
        return text, False
    if APSW_ELSEIF in text:
        hook = legal_content_hook_elseif()
        planned = text.replace(APSW_ELSEIF, hook, 1)
        return planned, planned != text
    if APSW_IF in text:
        hook = legal_content_hook_if()
        planned = text.replace(APSW_IF, hook, 1)
        return planned, planned != text
    return text, False


def plan_main_content(text):
    text, _ = patch_legal_content_hook(text)
    text, _ = cms_body.patch_legal_body_conditional(text)
    return text


def legal_patch_status(original, planned):
    if INSTALL_MARKER in original and planned == original:
        return "no changes needed (legal hook already present)"
    if planned == original:
        return "no changes needed (apsw hook not found in template/main.php)"
    return "would patch"


def apply_copies(office_repo, docroot, pairs):
    created = []
    docroot = Path(docroot)
    for src, rel in pairs:
        if rel.parts == ("data", "db.php") or rel == Path(".htaccess"):
            raise SystemExit("BLOCKER: forbidden destination {0}".format(rel))
        dst = docroot / rel
        existed = dst.is_file()
        dst.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(str(src), str(dst))
        if not existed:
            created.append(rel)
    return created


def validate_legal_patch_planned(docroot, main_path, php_bin=None):
    if main_path is None:
        return
    if php_bin is None:
        php_bin = resolve_php_bin()
    original = main_path.read_text(encoding="utf-8", errors="replace")
    planned = plan_main_content(original)
    if planned == original:
        return
    lint_err = validate_planned_php(
        php_bin, original, planned, str(main_path.relative_to(docroot))
    )
    if lint_err:
        raise SystemExit("BLOCKER: php -l failed for template/main.php\n{0}".format(lint_err))


def apply_main_patch(docroot, main_path, php_bin=None, skip_lint=False):
    rel = main_path.relative_to(docroot)
    original = main_path.read_text(encoding="utf-8", errors="replace")
    planned = plan_main_content(original)
    status = legal_patch_status(original, planned)
    if planned == original:
        return False, ["legal: {0}".format(status)], []
    if not skip_lint:
        lint_err = validate_planned_php(php_bin, original, planned, str(rel))
        if lint_err:
            raise SystemExit("BLOCKER: php -l failed after planned patch\n{0}".format(lint_err))
    main_path.write_text(planned, encoding="utf-8")
    notes = ["legal: patched template/main.php → lireate-legal-cms.inc.php"]
    if cms_body.LEGAL_BODY_COND not in original and cms_body.LEGAL_BODY_COND in planned:
        notes.append("body class conditional for politika_konfidencialnosti + private_data")
    return True, notes, []


def apply_legal_install(office_repo, docroot, php_bin=None):
    if php_bin is None:
        php_bin = resolve_php_bin()
    docroot = Path(docroot)
    pairs = copy_plan(office_repo)
    main_path = find_main_template(docroot)
    validate_legal_patch_planned(docroot, main_path, php_bin=php_bin)
    created = apply_copies(office_repo, docroot, pairs)
    notes = ["legal: copied {0} asset files".format(len(pairs))]
    if main_path is not None:
        _changed, patch_notes, _ = apply_main_patch(docroot, main_path, php_bin=php_bin)
        notes.extend(patch_notes)
    return created, notes, main_path


def make_backup_id():
    return datetime.now(timezone.utc).strftime("%Y%m%dT%H%M%SZ")


def write_created_manifest(backup_dir, created_rels):
    backup_dir = Path(backup_dir)
    backup_dir.mkdir(parents=True, exist_ok=True)
    payload = [str(rel) for rel in created_rels]
    (backup_dir / "created.json").write_text(
        json.dumps(payload, ensure_ascii=False, indent=2) + "\n", encoding="utf-8"
    )


def backup_files(backup_dir, docroot, rel_paths):
    backup_dir = Path(backup_dir)
    docroot = Path(docroot)
    backup_dir.mkdir(parents=True, exist_ok=True)
    lines = []
    for rel in rel_paths:
        rel = Path(rel)
        src = docroot / rel
        if not src.is_file():
            continue
        dest = backup_dir / rel
        dest.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(str(src), str(dest))
        lines.append(str(rel).replace("\\", "/"))
    (backup_dir / "manifest.txt").write_text("\n".join(lines) + "\n", encoding="utf-8")