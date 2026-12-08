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
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('video[autoplay]').forEach(function (v) {
      v.pause();
      v.removeAttribute('autoplay');
      v.setAttribute('controls', '');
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

  // Preview/demo handling for static forms until a backend (e.g. Formspree/Netlify) is wired
  document.querySelectorAll('form[data-demo-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (form.getAttribute('action') && form.getAttribute('action') !== '#') return;
      e.preventDefault();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      var msg = form.querySelector('.form-msg');
      if (!msg) {
        msg = document.createElement('p');
        msg.className = 'form-msg ok';
        msg.setAttribute('role', 'status');
        form.appendChild(msg);
      } else {
        msg.className = 'form-msg ok';
      }
      msg.textContent = form.getAttribute('data-demo-msg') || 'ধন্যবাদ! ফর্মটি এখন প্রিভিউ মোডে আছে—চালুর আগে ফর্ম সার্ভিস যুক্ত করা হবে।';
      form.reset();
    });
  });
})();
