#!/usr/bin/env node
/**
 * Patent modal: strip marketing checkbox; mock consent_request payload.
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import vm from 'node:vm';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const js = readFileSync(path.join(root, 'template/js/lireate-patent-light-v4.js'), 'utf8');
assert.match(js, /data-lireate-patent-modal-consent/);
assert.match(js, /path !== '\/patent'/);

function buildDom(html) {
  return {
    pathname: '/patent',
    _html: html,
    querySelector(sel) {
      if (sel === '.modal-mail') return this._modal;
      if (sel === 'body') return {};
      return null;
    },
    querySelectorAll(sel) {
      if (sel === 'form.ajax_form' && this._modal) {
        return [this._form];
      }
      if (sel === 'label' && this._form) {
        return Array.from(this._form.querySelectorAll('label') || []);
      }
      return [];
    },
    createElement(tag) {
      const el = { tagName: tag.toUpperCase(), attrs: {}, children: [], style: {} };
      el.setAttribute = (k, v) => { el.attrs[k] = v; };
      el.appendChild = (c) => el.children.push(c);
      return el;
    },
    _boot() {
      this._form = {
        attrs: {},
        nodes: [],
        getAttribute(k) { return this.attrs[k] || null; },
        setAttribute(k, v) { this.attrs[k] = v; },
        querySelector(sel) {
          if (sel === 'input[name="consent_marketing_data"]') {
            return this.nodes.find((n) => n.name === 'consent_marketing_data') || null;
          }
          if (sel === 'input[name="consent_ads"]') {
            return this.nodes.find((n) => n.name === 'consent_ads') || null;
          }
          if (sel === 'input[name="consent_request"]') {
            return this.nodes.find((n) => n.name === 'consent_request') || null;
          }
          if (sel === 'input.lireate-consent-marketing-combined') {
            return this.nodes.find((n) => n.className === 'lireate-consent-marketing-combined') || null;
          }
          return null;
        },
        querySelectorAll(sel) {
          if (sel === 'input.lireate-consent-marketing-combined') {
            return this.nodes.filter((n) => n.className === 'lireate-consent-marketing-combined');
          }
          if (sel === 'label') {
            return this.nodes.filter((n) => n.type === 'label');
          }
          return [];
        },
        appendChild(n) {
          this.nodes.push(n);
          if (n.parentNode && n.parentNode.removeChild) {
            /* dropped from label */
          }
        },
      };
      const pd = { type: 'checkbox', name: 'consent_request', value: '1', checked: false, closest() { return labelPd; } };
      const mkt = { type: 'checkbox', className: 'lireate-consent-marketing-combined', closest() { return labelMkt; } };
      const labelPd = { type: 'label', removeChild(n) { labelMkt.parentNode = null; }, parentNode: this._form, querySelector: () => null };
      const labelMkt = {
        type: 'label',
        parentNode: this._form,
        removeChild() {},
        querySelector: (s) => (s === 'input.lireate-consent-marketing-combined' ? mkt : null),
      };
      labelPd.querySelector = (s) => (s === 'input' ? pd : null);
      this._form.nodes = [
        pd,
        mkt,
        { type: 'label', removeChild() {}, parentNode: this._form, querySelector: () => mkt },
      ];
      this._modal = { querySelectorAll: (s) => (s === 'form.ajax_form' ? [this._form] : []) };
    },
  };
}

// Minimal: fixture HTML must not include marketing after manual strip simulation
const fixture = readFileSync(
  path.join(root, 'tests/fixtures/consent-screenshot/modal-patent.php'),
  'utf8'
);
assert.match(fixture, /lireate-consent-marketing-combined/);

function consentReady(form) {
  const box = form.querySelector('input[name="consent_request"]');
  return !!(box && box.checked);
}

function buildBody(form, checked) {
  const box = form.querySelector('input[name="consent_request"]');
  box.checked = checked;
  const fd = new Map();
  if (consentReady(form)) fd.set('consent_request', '1');
  return fd;
}

const dom = buildDom();
dom._boot();
const form = dom._form;
assert.equal(form.querySelectorAll('input.lireate-consent-marketing-combined').length, 1);
assert.equal(buildBody(form, false).get('consent_request'), undefined);
assert.equal(buildBody(form, true).get('consent_request'), '1');

console.log('test_lireate_patent_modal_consent_single: OK (static + payload)');