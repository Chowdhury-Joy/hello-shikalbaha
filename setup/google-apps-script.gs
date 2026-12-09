/**
 * Hello Shikalbaha: receives the website's forms and writes them to this Google Sheet.
 * Setup steps: see setup/FORMS-SETUP.md. Paste this whole file into Extensions -> Apps Script.
 *
 * Tabs (created automatically on first use):
 *   Alert sign-ups : Time | Phone | Page
 *   Stories        : Time | Form | Name | Contact | Message | Page
 */

var TABS = {
  alert: { name: 'Alert sign-ups', headers: ['Time', 'Phone', 'Page'] },
  story: { name: 'Stories', headers: ['Time', 'Form', 'Name', 'Contact', 'Message', 'Page'] }
};
var MAX_LEN = 5000; // longest value kept from any field

function doPost(e) {
  var p = (e && e.parameter) || {};
  // Honeypot: real visitors never see or fill this field. Pretend success so bots move on.
  if (p.website) return reply_({ ok: true });

  var form = String(p.form || '');
  var lock = LockService.getScriptLock();
  try {
    lock.waitLock(20000);
    if (form === 'alert-signup') return saveAlert_(p);
    if (form === 'story-quick' || form === 'story') return saveStory_(p, form);
    return reply_({ ok: false, error: 'unknown-form' });
  } catch (err) {
    return reply_({ ok: false, error: 'server' });
  } finally {
    try { lock.releaseLock(); } catch (ignore) {}
  }
}

// Lets you open the web app URL in a browser to check it is deployed.
function doGet() {
  return reply_({ ok: true, service: 'hello-shikalbaha-forms' });
}

function saveAlert_(p) {
  var phone = clean_(p.phone);
  if (!/^01[3-9]\d{8}$/.test(phone)) return reply_({ ok: false, error: 'invalid-phone' });
  var sheet = tab_(TABS.alert);
  var last = sheet.getLastRow();
  if (last > 1) {
    var phones = sheet.getRange(2, 2, last - 1, 1).getDisplayValues();
    for (var i = 0; i < phones.length; i++) {
      if (phones[i][0] === phone) return reply_({ ok: true, duplicate: true });
    }
  }
  sheet.appendRow(asText_([now_(), phone, clean_(p.page)]));
  return reply_({ ok: true });
}

function saveStory_(p, form) {
  var contact = clean_(p.contact);
  if (!contact) return reply_({ ok: false, error: 'missing-contact' });
  if (form === 'story' && (!clean_(p.name) || !clean_(p.message))) {
    return reply_({ ok: false, error: 'missing-fields' });
  }
  tab_(TABS.story).appendRow(asText_([
    now_(), form === 'story' ? 'Contact page' : 'Home page (quick)',
    clean_(p.name), contact, clean_(p.message), clean_(p.page)
  ]));
  return reply_({ ok: true });
}

function tab_(def) {
  var ss = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = ss.getSheetByName(def.name);
  if (!sheet) {
    sheet = ss.insertSheet(def.name);
    sheet.appendRow(def.headers);
    sheet.setFrozenRows(1);
    sheet.getRange(1, 1, 1, def.headers.length).setFontWeight('bold');
  }
  return sheet;
}

function clean_(v) {
  return String(v == null ? '' : v).trim().slice(0, MAX_LEN);
}

// A leading apostrophe stores the value as plain text: phone numbers keep their
// leading 0, and text starting with = + - @ can never run as a formula.
function asText_(row) {
  return row.map(function (v) { return v === '' ? '' : "'" + v; });
}

function now_() {
  return Utilities.formatDate(new Date(), 'Asia/Dhaka', 'yyyy-MM-dd HH:mm');
}

function reply_(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}
