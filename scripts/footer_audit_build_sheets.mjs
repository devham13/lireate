#!/usr/bin/env node
/**
 * Compose contact sheets from capture_footer_audit.mjs outputs (PIL).
 * Usage: node scripts/footer_audit_build_sheets.mjs <auditRoot>
 */
import { spawnSync } from 'child_process';
import path from 'path';
import { fileURLToPath } from 'url';

const root = process.argv[2];
if (!root) {
  console.error('Usage: node scripts/footer_audit_build_sheets.mjs <auditRoot>');
  process.exit(2);
}

const py = path.join(path.dirname(fileURLToPath(import.meta.url)), 'footer_audit_build_sheets.py');
const r = spawnSync('python3', [py, path.resolve(root)], { stdio: 'inherit' });
process.exit(r.status ?? 1);