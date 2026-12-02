/**
 * Лендинг: mail.php разбор (пустой 200), цели tz_* / zayavka — только мок, без POST на прод.
 * node scripts/test_registraciya_landing_submit.mjs
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';
import vm from 'node:vm';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const mailJs = readFileSync(path.join(root, 'pages/services/_shared/lireate-lead-mail.js'), 'utf8');

function MockFormData() {
  this._m = new Map();
}
MockFormData.prototype.append = MockFormData.prototype.set = function (k, v) {
  this._m.set(k, String(v));
};
MockFormData.prototype.delete = function (k) {
  this._m.delete(k);
};
MockFormData.prototype.get = function (k) {
  return this._m.has(k) ? this._m.get(k) : null;
};

const mailCtx = { window: { lireateMailSpamGuard: 'x' }, FormData: MockFormData };
vm.runInNewContext(mailJs, mailCtx);
const mailApi = mailCtx.window.lireateLeadMail;

assert.equal(mailApi.parseMailPhpResponse('', 200).ok, true);

const landingHidden = [
  { name: 'mail_token', value: '503066424d5f7b5ad2097703ef3404d2' },
  { name: 'mail', value: 'mailorder' },
  { name: 'form-type', value: 'order' },
  { name: 'tomail', value: 't' },
  { name: 'consent_form', value: 'tz-landing-registraciya' },
];
const landingFdMock = {
  querySelector: (sel) => {
    if (sel === 'input[name="mail_token"]') return { value: '503066424d5f7b5ad2097703ef3404d2' };
    if (sel === 'input[name="fuck_spamers"]') return { value: 'x' };
    const m = /^input\[type="hidden"\]\[name="([^"]+)"\]$/.exec(sel);
    if (m) {
      const hit = landingHidden.find((h) => h.name === m[1]);
      return hit ? { value: hit.value } : null;
    }
    return null;
  },
  querySelectorAll: (sel) => (sel === 'input[type="hidden"]' ? landingHidden : []),
};

const fdNoName = mailApi.buildMailLeadBody(landingFdMock, '79600484957', '');
assert.equal(fdNoName.get('tel'), '79600484957');
assert.equal(fdNoName.get('consent_request'), null);
assert.equal(fdNoName.get('name'), null);

const landingFdConsent = {
  querySelector: (sel) => {
    if (sel === 'input[name="consent_request"]') {
      return { type: 'checkbox', checked: true, value: '1' };
    }
    if (sel === 'input[name="consent_marketing_data"]') {
      return { disabled: true, value: '' };
    }
    if (sel === 'input[name="consent_ads"]') {
      return { disabled: true, value: '' };
    }
    return landingFdMock.querySelector(sel);
  },
  querySelectorAll: landingFdMock.querySelectorAll.bind(landingFdMock),
};
const fdWithConsent = mailApi.buildMailLeadBody(landingFdConsent, '79600484957', 'Иван');
assert.equal(fdWithConsent.get('consent_request'), '1');
assert.equal(fdWithConsent.get('name'), 'Иван');

const vNoConsent = mailApi.validateMailLeadForm(landingFdMock);
assert.equal(vNoConsent.ok, true);

const landingJs = readFileSync(
  path.join(root, 'pages/services/registraciya-tovarnogo-znaka/assets/registraciya-landing.js'),
  'utf8'
);
const formHtml = readFileSync(
  path.join(root, 'pages/services/registraciya-tovarnogo-znaka/blocks/lireate-contact-form.inc.php'),
  'utf8'
);
assert.match(landingJs, /submitMailLead/);
assert.match(landingJs, /reach\('tz_form_success'\)/);
assert.match(landingJs, /reach\('zayavka'\)/);
assert.match(landingJs, /reach\('tz_form_error'/);
assert.match(landingJs, /mapTzFormErrorReason/);
assert.match(landingJs, /server_rejected/);
assert.match(landingJs, /validation_phone/);
assert.match(landingJs, /validation_consent/);
assert.match(landingJs, /reason: mapTzFormErrorReason/);
assert.doesNotMatch(landingJs, /reason: \(result && result\.message\)/);
assert.match(landingJs, /tz_review_open/);
assert.match(landingJs, /if \(!sent\)/);
assert.match(landingJs, /initHeroChannelMenu/);
assert.doesNotMatch(landingJs, /t\.me.*submit|telegram.*submit/i);

assert.match(formHtml, /lireate_lead_consent_fields_path/);
assert.match(formHtml, /data-lireate-consent-managed="1"/);
assert.doesNotMatch(formHtml, /lireate-consent-marketing-combined/);
assert.doesNotMatch(formHtml, /lireate-consent-marketing-combined/);
assert.match(formHtml, /lx-landing-messengers/);
assert.match(formHtml, /data-lx-tz-placement="contact"/);
assert.doesNotMatch(formHtml, /lx-form-alt/);
assert.doesNotMatch(formHtml, /class="lx-contact-side"/);

console.log('test_registraciya_landing_submit: OK');
