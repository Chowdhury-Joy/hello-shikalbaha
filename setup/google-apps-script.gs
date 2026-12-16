/**
 * Hello Shikalbaha: receives the website's forms and writes them to this Google Sheet.
 * Setup steps: see setup/FORMS-SETUP.md. Paste this whole file into Extensions -> Apps Script.
 *
 * Tabs (created automatically on first use):
 *   Alert sign-ups : Time | Phone | Page
 *   Stories        : Time | Form | Name | Contact | Message | Page
 *   Problems       : ID | Time | Name | Contact | Place | Problem | Status | Page
 *
 * Problem photos live in a Drive folder named FOLDER_NAME. The "before" photo is saved
 * as P-0001-before.jpg. When a problem is fixed, the admin drops the "after" photo into
 * the same folder named P-0001-after.jpg: the website then shows before/after.
 */

var TABS = {
  alert: { name: 'Alert sign-ups', headers: ['Time', 'Phone', 'Page'] },
  story: { name: 'Stories', headers: ['Time', 'Form', 'Name', 'Contact', 'Message', 'Page'] },
  problem: { name: 'Problems', headers: ['ID', 'Time', 'Name', 'Contact', 'Place', 'Problem', 'Status', 'Page'] }
};
var FOLDER_NAME = 'Hello Shikalbaha problems';
var MAX_IMAGE = 4000000; // longest photo kept (base64 characters)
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
    if (form === 'problem') return saveProblem_(p);
    return reply_({ ok: false, error: 'unknown-form' });
  } catch (err) {
    return reply_({ ok: false, error: 'server' });
  } finally {
    try { lock.releaseLock(); } catch (ignore) {}
  }
}

// Lets you open the web app URL in a browser to check it is deployed.
// ?action=problems returns the fixed problems (those with an "after" photo) for the website.
function doGet(e) {
  if (e && e.parameter && e.parameter.action === 'problems') return listProblems_();
  return reply_({ ok: true, service: 'hello-shikalbaha-forms' });
}

function folder_() {
  var it = DriveApp.getFoldersByName(FOLDER_NAME);
  return it.hasNext() ? it.next() : DriveApp.createFolder(FOLDER_NAME);
}

function saveProblem_(p) {
  var place = clean_(p.place), msg = clean_(p.message), contact = clean_(p.contact);
  if (!msg || !contact) return reply_({ ok: false, error: 'missing-fields' });
  var img = String(p.image || '');
  var m = img.match(/^data:image\/jpeg;base64,([A-Za-z0-9+\/=]+)$/);
  if (!m || img.length > MAX_IMAGE) return reply_({ ok: false, error: 'bad-image' });
  var sheet = tab_(TABS.problem);
  var id = 'P-' + ('0000' + sheet.getLastRow()).slice(-4); // header row makes the first one 0001
  var blob = Utilities.newBlob(Utilities.base64Decode(m[1]), 'image/jpeg', id + '-before.jpg');
  var file = folder_().createFile(blob);
  file.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
  sheet.appendRow(asText_([id, now_(), clean_(p.name), contact, place, msg, 'new', clean_(p.page)]));
  return reply_({ ok: true, id: id });
}

function fileId_(folder, name) {
  var it = folder.getFilesByName(name);
  if (!it.hasNext()) return '';
  var f = it.next();
  if (f.getSharingAccess() !== DriveApp.Access.ANYONE_WITH_LINK) {
    f.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
  }
  return f.getId();
}

function listProblems_() {
  var sheet = tab_(TABS.problem), last = sheet.getLastRow(), out = [];
  if (last > 1) {
    var folder = folder_();
    var rows = sheet.getRange(2, 1, last - 1, 8).getDisplayValues();
    for (var i = rows.length - 1; i >= 0; i--) {
      var r = rows[i], id = r[0].replace(/^'/, '');
      if (String(r[6]).toLowerCase() === 'hide') continue; // admin can hide a row
      var after = fileId_(folder, id + '-after.jpg');
      if (!after) continue;
      var before = fileId_(folder, id + '-before.jpg');
      if (!before) continue;
      out.push({ id: id, place: r[4], problem: r[5], before: before, after: after });
      if (out.length >= 30) break;
    }
  }
  return reply_({ ok: true, items: out });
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
