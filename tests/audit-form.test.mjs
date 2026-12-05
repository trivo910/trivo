import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

test('audit form posts to its action attribute when the action property is shadowed', async () => {
    const script = readFileSync('resources/js/app.js', 'utf8');
    const code = script.slice(script.indexOf('let auditObjectUrl = null;'), script.indexOf("document.querySelectorAll('[data-home-enquiry]"));
    let submitHandler;
    let requestedUrl;
    class MockForm {
        action = undefined;
        querySelector(selector) { return selector === '[data-audit-errors]' ? errors : button; }
        querySelectorAll() { return []; }
        getAttribute(name) { return name === 'action' ? '/free-audit/generate' : null; }
        setAttribute() {}
        removeAttribute() {}
        addEventListener(name, fn) { if (name === 'submit') submitHandler = fn; }
    }
    const errors = { hidden: true, textContent: '' };
    const button = { disabled: false };
    const items = {
        '[data-audit-spinner]': {}, '#audit-dialog-title': {}, '#audit-dialog-description': {},
        '[data-audit-actions]': {}, '[data-audit-file]': { addEventListener() {}, focus() {} },
        '[data-audit-close]': { addEventListener() {} },
    };
    const dialog = { open: false, querySelector: (s) => items[s], addEventListener() {}, showModal() { this.open = true; }, close() { this.open = false; } };
    const form = new MockForm();
    const context = {
        HTMLFormElement: MockForm, FormData: class {}, URL, seoAuditPopup: null,
        window: { location: { href: 'http://localhost/', origin: 'http://localhost' } },
        document: { querySelectorAll: () => [form], querySelector: () => dialog },
        fetch: async (url) => { requestedUrl = url; return { ok: false, status: 429, headers: { get: () => '' } }; },
        setTimeout, console,
    };
    vm.runInNewContext(code, context);
    await submitHandler({ preventDefault() {} });
    assert.equal(requestedUrl, 'http://localhost/free-audit/generate');
    assert.match(errors.textContent, /Too many requests/);
});
