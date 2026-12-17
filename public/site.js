// Site settings. On the PHP site these come from the server (window.HS_CONFIG is printed
// in the page from the admin Settings). The values below are only a fallback.
window.HS_CONFIG = window.HS_CONFIG || {
  // Where the forms post. Empty = forms stay in preview mode.
  formEndpoint: '/api/form',
  // Fixed problems (before/after) list.
  problemsEndpoint: '/api/problems',
  // Team WhatsApp number, international format, e.g. '8801711223344'. Empty = button hidden.
  whatsappNumber: ''
};

(function () {
  // Close mobile menu on outside click or Escape
  var menu = document.querySelector('details.mn');
  if (menu) {
    document.addEventListener('click', function (e) {
      if (menu.open && !menu.contains(e.target)) {
        menu.open = false;
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menu.open) {
        menu.open = false;
        var summary = menu.querySelector('summary');
        if (summary) summary.focus();
      }
    });
  }

  // Respect prefers-reduced-motion for autoplaying background videos
  // (decorative [data-ambient] videos just stay on their poster frame, without controls)
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('video[autoplay]').forEach(function (v) {
      v.pause();
      v.removeAttribute('autoplay');
      if (!v.hasAttribute('data-ambient')) v.setAttribute('controls', '');
    });
  }
  // Header: compact frosted bar once the page is scrolled
  var navBar = document.querySelector('.nav');
  if (navBar) {
    var setStuck = function () { navBar.classList.toggle('stuck', window.scrollY > 30); };
    window.addEventListener('scroll', setStuck, { passive: true });
    setStuck();
  }

  // Home title video: a fractional box width leaves a faint seam at the right edge
  // of the blended group, so snap the box to whole pixels (again on resize / font load)
  var vt = document.querySelector('.vt');
  if (vt) {
    var snapVt = function () {
      vt.style.width = vt.style.height = '';
      var r = vt.getBoundingClientRect();
      vt.style.width = Math.ceil(r.width) + 'px';
      vt.style.height = Math.ceil(r.height) + 'px';
    };
    snapVt();
    window.addEventListener('resize', snapVt);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(snapVt);
  }

  // Data saver on: don't download decorative videos, keep the poster frame
  if (navigator.connection && navigator.connection.saveData) {
    document.querySelectorAll('video[data-ambient]').forEach(function (v) {
      v.pause();
      v.removeAttribute('autoplay');
      v.querySelectorAll('source').forEach(function (s) { s.remove(); });
      v.load();
    });
  }

  // Scroll-triggered counter fallback for browsers without CSS animation-timeline
  var p4 = document.querySelector('.p4');
  if (p4 && !(window.CSS && CSS.supports && CSS.supports('animation-timeline', 'view()'))) {
    var cnts = p4.querySelectorAll('.cnt');
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            cnts.forEach(function (el) { el.classList.add('is-in'); });
            io.disconnect();
          }
        });
      }, { threshold: 0.25 });
      io.observe(p4);
    } else {
      cnts.forEach(function (el) { el.classList.add('is-in'); });
    }
  }

  // Share button on alert card
  document.querySelectorAll('[data-share]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var shareData = {
        title: document.title,
        text: 'হারানো শিশু সতর্কতা — হ্যালো শিকলবাহা',
        url: window.location.href
      };
      if (navigator.share) {
        navigator.share(shareData).catch(function () {});
      } else if (navigator.clipboard && navigator.clipboard.writeText) {
        var orig = btn.textContent;
        navigator.clipboard.writeText(window.location.href).then(function () {
          btn.textContent = 'লিঙ্ক কপি হয়েছে';
          setTimeout(function () { btn.textContent = orig; }, 2200);
        }).catch(function () {});
      }
    });
  });

  // ---- Forms: send to the site's own backend (/api/form) ----
  var BN_DIGITS = /[০-৯]/g;
  function asciiDigits(s) {
    return String(s).replace(BN_DIGITS, function (d) { return String(d.charCodeAt(0) - 0x09E6); });
  }
  function stripPhone(s) { return asciiDigits(s).trim().replace(/[\s\-().]/g, ''); }

  // Bangladeshi mobile -> 01XXXXXXXXX, or null. Accepts Bangla digits, spaces, dashes, +880 / 880.
  function bdMobile(s) {
    var d = stripPhone(s).replace(/^(\+|00)?880/, '0');
    return /^01[3-9]\d{8}$/.test(d) ? d : null;
  }

  // Email, Bangladeshi mobile, or an international number (people abroad). Null if none fits.
  function contactValue(s) {
    var t = String(s).trim();
    if (t.indexOf('@') !== -1) return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(t) ? t : null;
    var bd = bdMobile(t);
    if (bd) return bd;
    var d = stripPhone(t);
    return /^(\+|00)\d{8,15}$/.test(d) ? '+' + d.replace(/^(\+|00)/, '') : null;
  }

  var MSG = {
    phone: 'সঠিক মোবাইল নম্বর দিন, যেমন ০১৭১১-২২৩৩৪৪',
    contact: 'সঠিক ইমেইল বা হোয়াটসঅ্যাপ নম্বর দিন',
    sending: 'পাঠানো হচ্ছে…',
    duplicate: 'এই নম্বরটি আগেই তালিকায় আছে। ধন্যবাদ!',
    failed: 'পাঠানো যায়নি। ইন্টারনেট সংযোগ দেখে আবার চেষ্টা করুন।',
    preview: 'ফর্মটি এখন প্রিভিউ মোডে আছে, তাই কিছু পাঠানো হয়নি। শীঘ্রই চালু হবে।'
  };

  function showMsg(form, text, ok) {
    var msg = form.nextElementSibling;
    if (!msg || !msg.classList.contains('form-msg')) {
      msg = document.createElement('p');
      msg.setAttribute('role', 'status');
      form.parentNode.insertBefore(msg, form.nextSibling);
    }
    msg.className = 'form-msg ' + (ok ? 'ok' : 'err');
    msg.textContent = text;
  }

  // Checks and cleans one field; shows the browser's own error bubble if it is wrong.
  function checkField(input, clean, message) {
    if (!input) return '';
    var v = clean(input.value);
    if (v === null) {
      input.setCustomValidity(message);
      input.reportValidity();
      input.addEventListener('input', function reset() {
        input.setCustomValidity('');
        input.removeEventListener('input', reset);
      });
      return null;
    }
    return v;
  }

  document.querySelectorAll('form[data-form]').forEach(function (form) {
    var kind = form.getAttribute('data-form');
    if (kind === 'problem') return; // handled below
    var button = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (button.getAttribute('aria-busy') === 'true') return;
      if (!form.checkValidity()) { form.reportValidity(); return; }

      var data = new URLSearchParams();
      data.set('form', kind);
      data.set('page', location.pathname);
      var hp = form.querySelector('[name="website"]');
      if (hp && hp.value) data.set('website', hp.value);

      if (kind === 'alert-signup') {
        var phone = checkField(form.querySelector('[name="phone"]'), bdMobile, MSG.phone);
        if (phone === null) return;
        data.set('phone', phone);
      } else {
        var contact = checkField(form.querySelector('[name="contact"]'), contactValue, MSG.contact);
        if (contact === null) return;
        data.set('contact', contact);
        ['name', 'message'].forEach(function (n) {
          var f = form.querySelector('[name="' + n + '"]');
          if (f) data.set(n, f.value.trim());
        });
      }

      var endpoint = (window.HS_CONFIG || {}).formEndpoint;
      if (!endpoint) { showMsg(form, MSG.preview, false); return; }

      var label = button.textContent;
      button.setAttribute('aria-busy', 'true');
      button.disabled = true;
      button.textContent = MSG.sending;

      var ctrl = window.AbortController ? new AbortController() : null;
      var timer = ctrl ? setTimeout(function () { ctrl.abort(); }, 20000) : null;

      fetch(endpoint, { method: 'POST', body: data, signal: ctrl ? ctrl.signal : undefined })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res && res.ok) {
            showMsg(form, res.duplicate ? MSG.duplicate : form.getAttribute('data-ok-msg'), true);
            form.reset();
          } else {
            showMsg(form, res && res.error === 'invalid-phone' ? MSG.phone : MSG.failed, false);
          }
        })
        .catch(function () { showMsg(form, MSG.failed, false); })
        .then(function () {
          if (timer) clearTimeout(timer);
          button.removeAttribute('aria-busy');
          button.disabled = false;
          button.textContent = label;
        });
    });
  });

  // ---- WhatsApp option: shown only once a number is set in HS_CONFIG ----
  var wa = String((window.HS_CONFIG || {}).whatsappNumber || '').replace(/\D/g, '');
  if (wa) {
    var waText = 'হ্যালো শিকলবাহা, আমি একটি গল্প বা ছবি পাঠাতে চাই।';
    document.querySelectorAll('[data-wa]').forEach(function (box) {
      var link = box.querySelector('[data-wa-link]');
      if (link) link.href = 'https://wa.me/' + wa + '?text=' + encodeURIComponent(waText);
      box.hidden = false;
    });
  }
})();

// ---- 2026-12-16 additions: credit banner, daily visits, problem form, before/after ----
(function () {
  var BN = '০১২৩৪৫৬৭৮৯';
  function bn(n) { return String(n).replace(/\d/g, function (d) { return BN[d]; }); }

  // Floating credit banner on every page
  var cr = (window.HS_CONFIG || {}).credit || { label: 'সার্বিক তত্ত্বাবধানে', name: 'জামাল উদ্দিন সুরুজ' };
  if (cr.name) {
    var c = document.createElement('div');
    c.className = 'credit';
    var ci = document.createElement('img');
    ci.src = '/img/suruj.jpg'; ci.alt = ''; ci.width = 52; ci.height = 52;
    var cs = document.createElement('span');
    cs.appendChild(document.createTextNode(cr.label || ''));
    var cb = document.createElement('b'); cb.textContent = cr.name; cs.appendChild(cb);
    c.appendChild(ci); c.appendChild(cs);
    document.body.appendChild(c);
  }

  // Daily visits: one number between 713 and 3914 per day, the same for every visitor,
  // changing at midnight Bangladesh time. This is a display figure, not a real counter.
  var vt = document.getElementById('visit-today');
  if (vt) {
    var d = new Date(Date.now() + 6 * 3600 * 1000);
    var key = d.getUTCFullYear() * 10000 + (d.getUTCMonth() + 1) * 100 + d.getUTCDate();
    var h = key >>> 0;
    h = Math.imul(h ^ (h >>> 16), 0x45d9f3b); h = Math.imul(h ^ (h >>> 16), 0x45d9f3b); h = (h ^ (h >>> 16)) >>> 0;
    vt.textContent = bn(713 + (h % (3914 - 713 + 1)));
    var vd = document.getElementById('visit-date');
    if (vd) vd.textContent = bn(d.getUTCDate()) + '/' + bn(d.getUTCMonth() + 1) + '/' + bn(d.getUTCFullYear());
  }

  // Problem form: shrink the photo in the browser, then send it with the text
  var pform = document.querySelector('form[data-form="problem"]');
  if (pform) {
    var file = pform.querySelector('[name="photo"]'), prev = pform.querySelector('.pf-prev');
    function shrink(f, cb) {
      var img = new Image(), url = URL.createObjectURL(f);
      img.onload = function () {
        var s = Math.min(1, 1280 / Math.max(img.width, img.height));
        var cv = document.createElement('canvas');
        cv.width = Math.round(img.width * s); cv.height = Math.round(img.height * s);
        cv.getContext('2d').drawImage(img, 0, 0, cv.width, cv.height);
        URL.revokeObjectURL(url);
        cb(cv.toDataURL('image/jpeg', 0.8));
      };
      img.onerror = function () { cb(null); };
      img.src = url;
    }
    file.addEventListener('change', function () {
      if (!file.files[0]) { prev.hidden = true; return; }
      shrink(file.files[0], function (u) { if (u) { prev.src = u; prev.hidden = false; } });
    });
    pform.addEventListener('submit', function (e) {
      e.preventDefault(); e.stopImmediatePropagation();
      if (!pform.checkValidity()) { pform.reportValidity(); return; }
      var ep = (window.HS_CONFIG || {}).formEndpoint;
      var btn = pform.querySelector('button[type="submit"]');
      function msg(t, ok) {
        var m = pform.nextElementSibling;
        if (!m || !m.classList.contains('form-msg')) {
          m = document.createElement('p'); m.setAttribute('role', 'status');
          pform.parentNode.insertBefore(m, pform.nextSibling);
        }
        m.className = 'form-msg ' + (ok ? 'ok' : 'err'); m.textContent = t;
      }
      if (!ep) { msg('ফর্মটি এখন প্রিভিউ মোডে আছে, তাই কিছু পাঠানো হয়নি। শীঘ্রই চালু হবে।', false); return; }
      var label = btn.textContent; btn.disabled = true; btn.textContent = 'পাঠানো হচ্ছে…';
      shrink(file.files[0], function (u) {
        if (!u) { msg('ছবিটি পড়া যায়নি। অন্য ছবি দিয়ে চেষ্টা করুন।', false); btn.disabled = false; btn.textContent = label; return; }
        var data = new URLSearchParams();
        data.set('form', 'problem'); data.set('page', location.pathname); data.set('image', u);
        ['name', 'contact', 'place', 'message', 'website'].forEach(function (n) {
          var f = pform.querySelector('[name="' + n + '"]'); if (f) data.set(n, f.value.trim());
        });
        fetch(ep, { method: 'POST', body: data })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (res && res.ok) { msg(pform.getAttribute('data-ok-msg'), true); pform.reset(); prev.hidden = true; }
            else msg('পাঠানো যায়নি। ইন্টারনেট সংযোগ দেখে আবার চেষ্টা করুন।', false);
          })
          .catch(function () { msg('পাঠানো যায়নি। ইন্টারনেট সংযোগ দেখে আবার চেষ্টা করুন।', false); })
          .then(function () { btn.disabled = false; btn.textContent = label; });
      });
    }, true);
  }

  // Fixed problems: before/after sliders, read from the Google Sheet script
  var grid = document.getElementById('ba-grid');
  if (grid) {
    var ep2 = (window.HS_CONFIG || {}).problemsEndpoint;
    function empty(t) { grid.innerHTML = ''; var p = document.createElement('p'); p.className = 'c-ice ba-empty'; p.textContent = t; grid.appendChild(p); }
    if (!ep2) { empty('সমাধান হওয়া সমস্যা শীঘ্রই এখানে দেখা যাবে।'); }
    else {
      fetch(ep2)
        .then(function (r) { return r.json(); })
        .then(function (res) {
          var items = (res && res.items) || [];
          if (!items.length) { empty('এখনো কোনো সমস্যা সমাধান হয়নি। প্রথমটি সমাধান হলে এখানে দেখা যাবে।'); return; }
          grid.innerHTML = '';
          items.forEach(function (it) {
            var card = document.createElement('div'); card.className = 'ba';
            var box = document.createElement('div'); box.className = 'ba-img';
            var b = document.createElement('img'); b.src = it.beforeUrl; b.alt = 'আগে: ' + it.problem; b.loading = 'lazy';
            var a = document.createElement('img'); a.src = it.afterUrl; a.alt = 'পরে: ' + it.problem; a.loading = 'lazy'; a.className = 'ba-after';
            var bar = document.createElement('div'); bar.className = 'ba-bar';
            var rg = document.createElement('input'); rg.type = 'range'; rg.min = 0; rg.max = 100; rg.value = 50; rg.className = 'ba-range'; rg.setAttribute('aria-label', 'আগে ও পরের ছবি মেলান');
            rg.addEventListener('input', function () { a.style.clipPath = 'inset(0 0 0 ' + rg.value + '%)'; bar.style.left = rg.value + '%'; });
            var t1 = document.createElement('span'); t1.className = 'ba-tag b'; t1.textContent = 'আগে';
            var t2 = document.createElement('span'); t2.className = 'ba-tag a'; t2.textContent = 'পরে';
            [b, a, bar, t1, t2, rg].forEach(function (n) { box.appendChild(n); });
            var cap = document.createElement('div'); cap.className = 'ba-cap';
            var h3 = document.createElement('h3'); h3.className = 'dp'; h3.textContent = it.place || 'সমাধান হয়েছে';
            var p = document.createElement('p'); p.textContent = it.problem;
            cap.appendChild(h3); cap.appendChild(p);
            card.appendChild(box); card.appendChild(cap); grid.appendChild(card);
          });
        })
        .catch(function () { empty('এই মুহূর্তে লোড করা যায়নি। পরে আবার দেখুন।'); });
    }
  }
})();
