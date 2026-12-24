(function () {
  'use strict';

  // Mobile menu
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Header shadow on scroll
  var header = document.getElementById('siteHeader');
  window.addEventListener('scroll', function () {
    if (header) header.classList.toggle('scrolled', window.scrollY > 10);
  }, { passive: true });

  // Reveal on scroll
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }

  // Animated counters: <strong data-count="2500" data-suffix="+">
  var counters = document.querySelectorAll('[data-count]');
  var runCounter = function (el) {
    var target = parseInt(el.getAttribute('data-count'), 10) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    var start = null;
    var step = function (ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / 1400, 1);
      el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString('en-IN') + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if ('IntersectionObserver' in window && !reduceMotion) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { runCounter(en.target); co.unobserve(en.target); }
      });
    });
    counters.forEach(function (el) { co.observe(el); });
  }

  // Gallery filter + lightbox
  var filterBtns = document.querySelectorAll('[data-filter]');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = btn.getAttribute('data-filter');
      filterBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('.g-item').forEach(function (it) {
        it.style.display = (f === 'all' || it.getAttribute('data-cat') === f) ? '' : 'none';
      });
    });
  });
  var lb = document.getElementById('lightbox');
  if (lb) {
    var lbImg = lb.querySelector('img');
    document.querySelectorAll('.g-item img').forEach(function (img) {
      img.addEventListener('click', function () { lbImg.src = img.src; lbImg.alt = img.alt; lb.classList.add('open'); });
    });
    lb.addEventListener('click', function (e) { if (e.target !== lbImg) lb.classList.remove('open'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') lb.classList.remove('open'); });
  }
})();

/* Searchable dropdown for <select data-enhance>.
   The native select stays in the page (visually hidden) and keeps the value,
   so the form posts exactly as before and still works without JavaScript. */
(function () {
  'use strict';
  var uid = 0;
  var chevron = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
  var tick = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
  var lens = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>';

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }
  function norm(s) { return (s || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim(); }

  function enhance(select) {
    var id = 'dd' + (++uid);
    var wrap = el('div', 'dd');
    var btn = el('button', 'dd-btn');
    btn.type = 'button';
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    var val = el('span', 'dd-val');
    var arrow = el('span', 'dd-arrow'); arrow.innerHTML = chevron;
    btn.appendChild(val); btn.appendChild(arrow);

    var pop = el('div', 'dd-pop'); pop.hidden = true;
    var sbox = el('div', 'dd-search');
    var sic = el('span', 'dd-search-ic'); sic.innerHTML = lens;
    var search = el('input');
    search.type = 'text';
    search.placeholder = select.getAttribute('data-search') || 'Search…';
    search.setAttribute('autocomplete', 'off');
    search.setAttribute('role', 'combobox');
    search.setAttribute('aria-expanded', 'true');
    search.setAttribute('aria-controls', id + '-list');
    search.setAttribute('aria-autocomplete', 'list');
    sbox.appendChild(sic); sbox.appendChild(search);
    var list = el('ul', 'dd-list'); list.id = id + '-list'; list.setAttribute('role', 'listbox');
    var empty = el('p', 'dd-empty', 'No match. Try another word, or pick “Not sure yet”.'); empty.hidden = true;
    pop.appendChild(sbox); pop.appendChild(list); pop.appendChild(empty);

    // Label: name the button and the list after it, and open on click.
    var label = select.id ? document.querySelector('label[for="' + select.id + '"]') : null;
    if (label) {
      if (!label.id) label.id = id + '-label';
      btn.setAttribute('aria-labelledby', label.id + ' ' + id + '-val');
      list.setAttribute('aria-labelledby', label.id);
      search.setAttribute('aria-labelledby', label.id);
      label.addEventListener('click', function (e) { e.preventDefault(); btn.focus(); });
    }
    val.id = id + '-val';

    // Build options from the select (groups become headers).
    var items = [];
    var n = 0;
    Array.prototype.forEach.call(select.children, function (node) {
      if (node.tagName === 'OPTGROUP') {
        var head = el('li', 'dd-group');
        head.setAttribute('role', 'presentation');
        head.appendChild(el('span', '', node.label));
        var count = el('span', 'dd-count', String(node.children.length));
        head.appendChild(count);
        list.appendChild(head);
        var groupItems = [];
        Array.prototype.forEach.call(node.children, function (o) { groupItems.push(addOption(o, node.label)); });
        head._items = groupItems;
      } else if (node.tagName === 'OPTION') {
        addOption(node, '');
      }
    });
    function addOption(o, group) {
      var li = el('li', 'dd-opt' + (o.value === '' ? ' dd-opt-none' : ''));
      li.id = id + '-o' + (n++);
      li.setAttribute('role', 'option');
      var t = el('span', 'dd-opt-t', o.textContent);
      li.appendChild(t);
      if (o.getAttribute('data-meta')) li.appendChild(el('span', 'dd-meta', o.getAttribute('data-meta')));
      var tk = el('span', 'dd-tick'); tk.innerHTML = tick; li.appendChild(tk);
      var item = { li: li, opt: o, key: norm(o.textContent + ' ' + group) };
      li.addEventListener('mousedown', function (e) { e.preventDefault(); });
      li.addEventListener('click', function () { choose(item); });
      li.addEventListener('mousemove', function () { setActive(item, false); });
      list.appendChild(li);
      items.push(item);
      return item;
    }

    select.classList.add('dd-native');
    select.setAttribute('tabindex', '-1');
    select.setAttribute('aria-hidden', 'true');
    select.parentNode.insertBefore(wrap, select);
    wrap.appendChild(btn); wrap.appendChild(pop); wrap.appendChild(select);

    var active = null;
    function sync() {
      var o = select.options[select.selectedIndex];
      val.textContent = o ? o.textContent : '';
      wrap.classList.toggle('is-empty', !o || o.value === '');
      items.forEach(function (it) {
        var on = it.opt === o;
        it.li.setAttribute('aria-selected', on ? 'true' : 'false');
        it.li.classList.toggle('is-selected', on);
      });
    }
    function visible() { return items.filter(function (it) { return !it.li.hidden; }); }
    function setActive(item, scroll) {
      if (active) active.li.classList.remove('is-active');
      active = item;
      if (!item) { search.removeAttribute('aria-activedescendant'); return; }
      item.li.classList.add('is-active');
      search.setAttribute('aria-activedescendant', item.li.id);
      if (scroll) {
        var top = item.li.offsetTop, bottom = top + item.li.offsetHeight;
        if (top < list.scrollTop + 34) list.scrollTop = Math.max(0, top - 34);
        else if (bottom > list.scrollTop + list.clientHeight) list.scrollTop = bottom - list.clientHeight;
      }
    }
    function filter() {
      var q = norm(search.value);
      var words = q ? q.split(' ') : [];
      items.forEach(function (it) {
        it.li.hidden = words.length > 0 && !words.every(function (w) { return it.key.indexOf(w) !== -1; });
      });
      Array.prototype.forEach.call(list.querySelectorAll('.dd-group'), function (h) {
        h.hidden = h._items.every(function (it) { return it.li.hidden; });
      });
      var vis = visible();
      empty.hidden = vis.length > 0;
      setActive(vis.filter(function (it) { return it.opt.value !== '' || !q; })[0] || vis[0] || null, true);
    }
    function place() {
      // Open upwards when there is not enough room below (inside the viewport or a clipping parent).
      wrap.classList.remove('dd-up');
      var r = btn.getBoundingClientRect();
      var bottom = window.innerHeight, top = 0, p = wrap.parentElement;
      while (p && p !== document.body) {
        var cs = getComputedStyle(p);
        if (cs.overflowY !== 'visible') {
          var pr = p.getBoundingClientRect(); bottom = Math.min(bottom, pr.bottom); top = Math.max(top, pr.top);
        }
        p = p.parentElement;
      }
      var head = document.getElementById('siteHeader');
      if (head && getComputedStyle(head).position === 'sticky') top = Math.max(top, head.getBoundingClientRect().bottom);
      // Prefer opening downwards; size the list to the room that is actually there.
      var below = bottom - r.bottom - 12, above = r.top - top - 12;
      var chrome = sbox.offsetHeight + 14;
      var up = below < 260 && above > below;
      wrap.classList.toggle('dd-up', up);
      list.style.maxHeight = Math.max(150, Math.min(300, (up ? above : below) - chrome)) + 'px';
    }
    function open() {
      if (!pop.hidden) return;
      closeAll(wrap);
      pop.hidden = false;
      wrap.classList.add('is-open');
      document.documentElement.classList.add('dd-open');
      btn.setAttribute('aria-expanded', 'true');
      search.value = '';
      filter();
      var cur = items.filter(function (it) { return it.opt.selected; })[0];
      if (cur) setActive(cur, true);
      place();
      // On touch devices focusing the search would pop up the keyboard over the list.
      if (window.matchMedia('(hover: hover)').matches) search.focus(); else pop.focus();
    }
    function close(focusBtn) {
      if (pop.hidden) return;
      pop.hidden = true;
      wrap.classList.remove('is-open', 'dd-up');
      document.documentElement.classList.remove('dd-open');
      btn.setAttribute('aria-expanded', 'false');
      if (focusBtn) btn.focus();
    }
    wrap._close = close;
    function choose(item) {
      select.value = item.opt.value;
      if (select.value !== item.opt.value) item.opt.selected = true;
      select.dispatchEvent(new Event('change', { bubbles: true }));
      wrap.classList.remove('has-error');
      sync();
      close(true);
    }
    function move(step) {
      var vis = visible();
      if (!vis.length) return;
      var i = vis.indexOf(active);
      i = i === -1 ? 0 : Math.max(0, Math.min(vis.length - 1, i + step));
      setActive(vis[i], true);
    }

    btn.addEventListener('click', function () { if (pop.hidden) open(); else close(true); });
    btn.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(); }
    });
    search.addEventListener('input', filter);
    pop.setAttribute('tabindex', '-1');
    // Clicking the list or its scrollbar must not take focus away (that would close it).
    list.addEventListener('mousedown', function (e) { e.preventDefault(); });
    pop.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
      else if (e.key === 'Home' && e.target !== search) { e.preventDefault(); setActive(visible()[0], true); }
      else if (e.key === 'Enter') { e.preventDefault(); if (active) choose(active); }
      else if (e.key === 'Escape') { e.preventDefault(); close(true); }
      else if (e.key === 'Tab') { close(false); }
    });
    wrap.addEventListener('focusout', function (e) {
      if (!wrap.contains(e.relatedTarget)) close(false);
    });
    select.addEventListener('change', sync);
    if (select.form) select.form.addEventListener('reset', function () { setTimeout(sync, 0); });
    sync();
  }

  function closeAll(except) {
    Array.prototype.forEach.call(document.querySelectorAll('.dd.is-open'), function (w) { if (w !== except) w._close(false); });
  }
  document.addEventListener('mousedown', function (e) { if (!e.target.closest || !e.target.closest('.dd')) closeAll(null); });
  window.addEventListener('resize', function () { closeAll(null); });

  Array.prototype.forEach.call(document.querySelectorAll('select[data-enhance]'), enhance);
})();
