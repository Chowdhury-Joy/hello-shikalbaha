// Site settings. See setup/FORMS-SETUP.md.
window.HS_CONFIG = window.HS_CONFIG || {
  // Google Apps Script web app URL (ends in /exec). Empty = forms stay in preview mode.
  formEndpoint: '',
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

  // ---- Forms: send to the Google Sheet (setup/FORMS-SETUP.md) ----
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
