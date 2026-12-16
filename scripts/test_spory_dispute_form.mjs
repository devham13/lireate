/**
 * Мок-тест формы споров (без POST на прод).
 */
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import vm from "node:vm";

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const slug = "spory-po-tovarnym-znakam";
const mailJs = readFileSync(path.join(root, "pages/services/_shared/lireate-lead-mail.js"), "utf8");
const sandbox = { window: {}, FormData: MockFormData };
vm.runInNewContext(mailJs + "\n;this.lireateLeadMail = window.lireateLeadMail;", sandbox);
const api = sandbox.window.lireateLeadMail;

function MockFormData() {
  this._m = new Map();
}
MockFormData.prototype.append = MockFormData.prototype.set = function (k, v) {
  this._m.set(k, String(v));
};

const block = readFileSync(
  path.join(root, "pages/services", slug, "blocks/lireate-contact-section.inc.php"),
  "utf8"
);
assert.match(block, /data-lx-lead-handler="spory-dispute"/);
assert.match(block, /Обсудить мой спор/);
assert.match(block, /id="lf-desc"/);

const result = await api.submitMailLead(
  {
    querySelectorAll: () => [],
    getAttribute: (n) => (n === "data-lx-mail-action" ? "/mail.php" : ""),
  },
  { phoneDigits: "79600484957", mock: true }
);
assert.equal(result.ok, true);
console.log("test_spory_dispute_form: OK");