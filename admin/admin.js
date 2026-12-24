/* Admin panel behaviour. No libraries; every feature is optional and keyed off data- attributes. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- Sidebar (mobile) ---------- */
  var side = $('#side'), backdrop = $('#sideBackdrop'), menuBtn = $('#menuBtn');
  function setSide(open) {
    if (!side) return;
    side.classList.toggle('open', open);
    if (backdrop) backdrop.hidden = !open;
    if (menuBtn) menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (menuBtn) menuBtn.addEventListener('click', function () { setSide(!side.classList.contains('open')); });
  if (backdrop) backdrop.addEventListener('click', function () { setSide(false); });

  /* ---------- User menu ---------- */
  var userBtn = $('#userBtn'), userPop = $('#userPop');
  if (userBtn && userPop) {
    userBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      userPop.hidden = !userPop.hidden;
      userBtn.setAttribute('aria-expanded', userPop.hidden ? 'false' : 'true');
    });
    document.addEventListener('click', function (e) { if (!userPop.hidden && !userPop.contains(e.target)) { userPop.hidden = true; userBtn.setAttribute('aria-expanded', 'false'); } });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    setSide(false);
    if (userPop && !userPop.hidden) { userPop.hidden = true; userBtn.focus(); }
  });

  /* ---------- Toasts: flash messages slide in and fade out ---------- */
  $$('#toasts .alert').forEach(function (a, i) {
    a.setAttribute('role', a.classList.contains('alert-error') ? 'alert' : 'status');
    var x = document.createElement('button');
    x.type = 'button'; x.className = 'toast-x'; x.setAttribute('aria-label', 'Dismiss'); x.innerHTML = '&times;';
    x.addEventListener('click', function () { a.remove(); });
    a.appendChild(x);
    if (!a.classList.contains('alert-error')) setTimeout(function () { a.classList.add('out'); setTimeout(function () { a.remove(); }, 400); }, 4500 + i * 400);
  });

  /* ---------- Confirm dialog for destructive forms ---------- */
  var dlg = null;
  function confirmBox(msg, okLabel, onOk) {
    if (!dlg) {
      dlg = document.createElement('div');
      dlg.className = 'modal'; dlg.hidden = true;
      dlg.innerHTML = '<div class="modal-card" role="alertdialog" aria-modal="true" aria-labelledby="mdlT"><div class="modal-ic">!</div><h3 id="mdlT"></h3><p>This cannot be undone.</p><div class="modal-actions"><button type="button" class="btn btn-light" data-x>Cancel</button><button type="button" class="btn btn-danger-solid" data-ok></button></div></div>';
      document.body.appendChild(dlg);
      dlg.addEventListener('click', function (e) { if (e.target === dlg || e.target.hasAttribute('data-x')) close(); });
      dlg.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    }
    var last = document.activeElement;
    function close() { dlg.hidden = true; if (last) last.focus(); }
    $('h3', dlg).textContent = msg;
    var ok = $('[data-ok]', dlg);
    ok.textContent = okLabel || 'Delete';
    ok.onclick = function () { close(); onOk(); };
    dlg.hidden = false;
    $('[data-x]', dlg).focus();
  }
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (f._confirmed) return;
      e.preventDefault();
      confirmBox(f.getAttribute('data-confirm'), f.getAttribute('data-confirm-ok'), function () { f._confirmed = true; f.submit(); });
    });
  });

  /* ---------- Clickable table rows ---------- */
  $$('tr[data-href]').forEach(function (tr) {
    tr.addEventListener('click', function (e) {
      if (e.target.closest('a, button, form, input, select, label')) return;
      window.location = tr.getAttribute('data-href');
    });
  });

  /* ---------- Instant filter for lists: <input data-filter="#tableId"> ---------- */
  $$('input[data-filter]').forEach(function (inp) {
    var target = $(inp.getAttribute('data-filter'));
    if (!target) return;
    var rows = $$('tbody tr', target), empty = $(inp.getAttribute('data-empty') || '#noMatch');
    inp.addEventListener('input', function () {
      var q = inp.value.toLowerCase().trim(), shown = 0;
      rows.forEach(function (r) { var hit = !q || r.textContent.toLowerCase().indexOf(q) !== -1; r.hidden = !hit; if (hit) shown++; });
      if (empty) empty.hidden = shown > 0;
    });
  });

  /* ---------- Forms: unsaved-changes guard, counters, auto-grow, image preview ---------- */
  $$('form[data-guard]').forEach(function (f) {
    var dirty = false, bar = $('.savebar', f), st = bar && $('.state', bar);
    function mark() { dirty = true; if (bar) bar.classList.add('dirty'); if (st && st.getAttribute('data-dirty')) st.textContent = st.getAttribute('data-dirty'); }
    f.addEventListener('input', mark);
    f.addEventListener('change', mark);
    f.addEventListener('submit', function () { dirty = false; var b = $('button[type=submit], .savebar .btn:not(.btn-light)', f); if (b) { b.classList.add('loading'); } });
    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
    document.addEventListener('keydown', function (e) {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's') { e.preventDefault(); if (f.requestSubmit) f.requestSubmit(); else f.submit(); }
    });
  });

  $$('[data-max]').forEach(function (el) {
    var max = +el.getAttribute('data-max');
    var c = document.createElement('div'); c.className = 'counter';
    el.insertAdjacentElement('afterend', c);
    function upd() { var n = el.value.length; c.textContent = n + ' / ' + max; c.classList.toggle('over', n > max); }
    el.addEventListener('input', upd); upd();
  });

  function grow(t) { t.style.height = 'auto'; t.style.height = Math.min(t.scrollHeight + 2, 640) + 'px'; }
  $$('textarea[data-grow]').forEach(function (t) { grow(t); t.addEventListener('input', function () { grow(t); }); });

  $$('.uploader').forEach(function (u) {
    var input = $('input[type=file]', u), img = $('.uploader-img', u), name = $('.uploader-name', u);
    if (!input) return;
    function show(file) {
      if (!file) return;
      if (name) name.textContent = file.name + ' · ' + Math.round(file.size / 1024) + ' KB';
      if (img && /^image\//.test(file.type)) {
        var r = new FileReader();
        r.onload = function () { img.src = r.result; img.hidden = false; u.classList.add('has-img'); };
        r.readAsDataURL(file);
      }
      var rm = $('input[type=checkbox][name$="_remove"]', u); if (rm) rm.checked = false;
    }
    input.addEventListener('change', function () { show(input.files[0]); });
    ['dragenter', 'dragover'].forEach(function (ev) { u.addEventListener(ev, function (e) { e.preventDefault(); u.classList.add('drag'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { u.addEventListener(ev, function (e) { e.preventDefault(); u.classList.remove('drag'); }); });
    u.addEventListener('drop', function (e) {
      if (!e.dataTransfer.files.length) return;
      input.files = e.dataTransfer.files;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });

  /* Slug preview: <input data-slug-from="#title" data-slug-prefix="/courses/"> */
  function slugify(s) { return s.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '').replace(/&/g, ' and ').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); }
  $$('input[data-slug-from]').forEach(function (inp) {
    var src = $(inp.getAttribute('data-slug-from')), out = $(inp.getAttribute('data-slug-out'));
    function upd() { if (out) out.textContent = inp.value.trim() ? slugify(inp.value) : (src ? slugify(src.value) : ''); }
    inp.addEventListener('input', upd); if (src) src.addEventListener('input', upd); upd();
  });

  /* ---------- Tabs: <div data-tabs> with [role=tab][aria-controls] ---------- */
  $$('[data-tabs]').forEach(function (box) {
    var tabs = $$('[role=tab]', box);
    function sel(t, focus) {
      tabs.forEach(function (x) {
        var on = x === t;
        x.setAttribute('aria-selected', on ? 'true' : 'false');
        x.tabIndex = on ? 0 : -1;
        var p = document.getElementById(x.getAttribute('aria-controls')); if (p) p.hidden = !on;
      });
      if (focus) t.focus();
      if (history.replaceState) history.replaceState(null, '', '#' + t.getAttribute('aria-controls'));
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { sel(t); });
      t.addEventListener('keydown', function (e) {
        var j = e.key === 'ArrowRight' || e.key === 'ArrowDown' ? i + 1 : e.key === 'ArrowLeft' || e.key === 'ArrowUp' ? i - 1 : null;
        if (j === null) return;
        e.preventDefault(); sel(tabs[(j + tabs.length) % tabs.length], true);
      });
    });
    var start = tabs.filter(function (t) { return '#' + t.getAttribute('aria-controls') === location.hash; })[0]
      // open the tab that holds a field with an error, if any
      || tabs.filter(function (t) { var p = document.getElementById(t.getAttribute('aria-controls')); return p && p.querySelector('.has-error'); })[0]
      || tabs[0];
    if (start) sel(start);
  });

  /* ---------- Password: show/hide and strength ---------- */
  $$('[data-reveal]').forEach(function (b) {
    var inp = document.getElementById(b.getAttribute('data-reveal'));
    b.addEventListener('click', function () {
      var show = inp.type === 'password';
      inp.type = show ? 'text' : 'password';
      b.setAttribute('aria-pressed', show ? 'true' : 'false');
      b.textContent = show ? 'Hide' : 'Show';
    });
  });
  $$('input[data-strength]').forEach(function (inp) {
    var meter = document.getElementById(inp.getAttribute('data-strength'));
    if (!meter) return;
    var bar = $('i', meter), txt = $('span', meter);
    inp.addEventListener('input', function () {
      var v = inp.value, s = 0;
      if (v.length >= 8) s++; if (v.length >= 12) s++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
      var lvl = !v ? 0 : v.length < 8 ? 1 : s <= 2 ? 2 : s <= 3 ? 3 : 4;
      meter.setAttribute('data-level', lvl);
      txt.textContent = ['', 'Too short', 'Weak', 'Good', 'Strong'][lvl];
    });
  });
})();
