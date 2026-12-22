"""Canonical public site origin for OG artifacts and audits (not cloud preview hosts)."""
from __future__ import annotations

LIREATE_PUBLIC_ORIGIN = "https://" + "lireate" + "." + "ru"


def lireate_public_origin() -> str:
    return LIREATE_PUBLIC_ORIGIN


def lireate_public_base_url(path: str = "/") -> str:
    path = path if path.startswith("/") else "/" + path
    return LIREATE_PUBLIC_ORIGIN.rstrip("/") + path