(function () {
  "use strict";

  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return "۰۱۲۳۴۵۶۷۸۹"[d]; }); };
  var cfg = window.LABKHAND || { slides: [] };
  var toastEl = document.getElementById('toast');
  var toastT;
  var tokenMeta = document.querySelector('meta[name="csrf-token"]');
  var token = tokenMeta ? tokenMeta.getAttribute('content') : '';
  var pad2 = function (n) { return String(n).padStart(2, '0'); };

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastT);
    toastT = setTimeout(function () { toastEl.classList.remove('show'); }, 2600);
  }

  function setCart(n) {
    document.querySelectorAll('[data-cart]').forEach(function (e) { e.textContent = fa(n); });
  }

  /* ---------- add to cart ---------- */
  function addToCart(btn) {
    var url = btn.getAttribute('data-url');
    if (!url) return;
    btn.disabled = true;

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token
      },
      body: JSON.stringify({ qty: 1 })
    }).then(function (res) {
      return res.json().then(function (data) { return { ok: res.ok, data: data }; });
    }).then(function (r) {
      if (!r.ok) { showToast('افزودن به سبد انجام نشد.'); return; }
      setCart(r.data.count);
      btn.classList.add('added');
      showToast(r.data.message || 'به سبد خرید اضافه شد.');
    }).catch(function () {
      showToast('ارتباط برقرار نشد. صفحه را دوباره باز کنید.');
    }).then(function () {
      btn.disabled = false;
    });
  }

  /* ---------- global click handling ---------- */
  document.addEventListener('click', function (e) {
    var add = e.target.closest('[data-add]');
    if (add) { e.preventDefault(); addToCart(add); return; }

    var fav = e.target.closest('.fav');
    if (fav) {
      fav.classList.toggle('on');
      fav.textContent = fav.classList.contains('on') ? '♥' : '♡';
      showToast(fav.classList.contains('on') ? 'به علاقه‌مندی‌ها اضافه شد.' : 'از علاقه‌مندی‌ها حذف شد.');
      return;
    }

    var t = e.target.closest('[data-toast]');
    if (t) { showToast(t.getAttribute('data-toast')); return; }

    var sc = e.target.closest('[data-scroll]');
    if (sc) {
      var el = document.getElementById(sc.getAttribute('data-scroll'));
      if (el) el.scrollBy({ left: 340 * Number(sc.getAttribute('data-dir')), behavior: 'smooth' });
    }
  });

  /* ---------- search forms ---------- */
  document.querySelectorAll('[data-search]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var q = form.querySelector('input').value.trim();
      if (!q) {
        e.preventDefault();
        showToast('نام محصول، برند یا کد کالا را بنویسید.');
      }
    });
  });

  /* ---------- drawer ---------- */
  var drawer = document.getElementById('drawer');
  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  }
  var burger = document.getElementById('burger');
  if (burger) burger.addEventListener('click', function () { setDrawer(true); });
  var drawerX = document.getElementById('drawerX');
  if (drawerX) drawerX.addEventListener('click', function () { setDrawer(false); });
  if (drawer) {
    drawer.addEventListener('click', function (e) {
      if (e.target === drawer || e.target.tagName === 'A') setDrawer(false);
    });
  }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setDrawer(false); });

  /* ---------- countdown to midnight ---------- */
  function tick() {
    var now = new Date();
    var end = new Date(now);
    end.setHours(23, 59, 59, 999);
    var s = Math.max(0, Math.floor((end - now) / 1000));
    var h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), ss = s % 60;
    var html = '<i>' + fa(pad2(ss)) + '</i><em>:</em><i>' + fa(pad2(m)) + '</i><em>:</em><i>' + fa(pad2(h)) + '</i>';
    document.querySelectorAll('[data-count]').forEach(function (e) { e.innerHTML = html; });
  }
  tick();
  setInterval(tick, 1000);

  /* ---------- hero slider ---------- */
  var slides = cfg.slides || [];
  var heroI = 0;
  var heroNum = document.getElementById('heroNum');
  function showHero(i) {
    if (!slides.length) return;
    heroI = (i + slides.length) % slides.length;
    var s = slides[heroI];
    var set = function (id, val, html) {
      var el = document.getElementById(id);
      if (!el) return;
      if (html) el.innerHTML = val || ''; else el.textContent = val || '';
    };
    set('heroTag', s.tag);
    set('heroTitle', s.title, true);
    set('heroText', s.text);
    set('heroPrice', s.price);
    var btn = document.getElementById('heroBtn');
    if (btn) { btn.textContent = s.button || 'مشاهده و خرید ←'; btn.setAttribute('href', s.link || '#amazing'); }
    var img = document.getElementById('heroImg');
    if (img && s.image) { img.src = s.image; img.alt = s.title ? String(s.title).replace(/<[^>]*>/g, '') : ''; }
    if (heroNum) heroNum.textContent = fa(pad2(heroI + 1)) + ' / ' + fa(pad2(slides.length));
  }
  document.querySelectorAll('[data-hero]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (slides.length < 2) {
        showToast('این بنر از ' + fa(slides.length) + ' اسلاید موجود است.');
        return;
      }
      showHero(heroI + Number(b.getAttribute('data-hero')));
    });
  });
  if (heroNum && slides.length) heroNum.textContent = fa(pad2(1)) + ' / ' + fa(pad2(slides.length));
  if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    setInterval(function () { if (!document.hidden) showHero(heroI + 1); }, 7000);
  }

  /* ---------- new arrivals tabs ---------- */
  var newTabs = document.getElementById('newTabs');
  var newTrack = document.getElementById('newTrack');
  if (newTabs && newTrack) {
    newTabs.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      newTabs.querySelectorAll('button').forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var period = b.getAttribute('data-period');
      newTrack.querySelectorAll('.hCard').forEach(function (card) {
        var ok = period === 'week' || period === 'month' || card.getAttribute('data-period') === period;
        card.style.display = ok ? '' : 'none';
      });
    });
  }

  /* ---------- best sellers categories ---------- */
  var sideCats = document.getElementById('sideCats');
  var bestList = document.getElementById('bestList');
  if (sideCats && bestList) {
    sideCats.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      sideCats.querySelectorAll('button').forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var id = b.getAttribute('data-bc');
      bestList.querySelectorAll('[data-bc-group]').forEach(function (g) {
        g.style.display = g.getAttribute('data-bc-group') === id ? '' : 'none';
      });
    });
  }

  /* ---------- blog tabs ---------- */
  var blogTabs = document.getElementById('blogTabs');
  var blogTrack = document.getElementById('blogTrack');
  if (blogTabs && blogTrack) {
    blogTabs.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      blogTabs.querySelectorAll('button').forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      var cat = b.getAttribute('data-bcat');
      blogTrack.querySelectorAll('.blogCard').forEach(function (card) {
        card.style.display = (cat === 'all' || card.getAttribute('data-bcat') === cat) ? '' : 'none';
      });
    });
  }

  /* ---------- mobile slider dots + counter ---------- */
  (function () {
    var ids = ['circleTrack', 'catTrack', 'amazingTrack', 'newTrack', 'bestList', 'specList', 'blogTrack'];
    ids.forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;

      var meta = document.createElement('div');
      meta.className = 'sliderMeta';
      meta.innerHTML = '<span class="cnt"></span><span class="dots"></span>';
      if (id === 'circleTrack') meta.classList.add('counterOnly');
      el.parentNode.insertBefore(meta, el.nextSibling);

      var cnt = meta.querySelector('.cnt'), dots = meta.querySelector('.dots'), raf = 0;

      function items() {
        if (id === 'bestList') {
          var group = el.querySelector('.bestGroup:not([style*="none"])') || el.querySelector('.bestGroup');
          return group ? Array.prototype.slice.call(group.children) : [];
        }
        return Array.prototype.slice.call(el.children).filter(function (c) { return c.style.display !== 'none'; });
      }

      function update() {
        var list = items();
        var n = list.length;
        if (!n) { cnt.textContent = ''; return; }
        var max = el.scrollWidth - el.clientWidth, idx = 0;
        if (max > 4) idx = Math.round(Math.abs(el.scrollLeft) / max * (n - 1));
        idx = Math.max(0, Math.min(n - 1, idx));
        cnt.textContent = fa(idx + 1) + ' از ' + fa(n);
        Array.prototype.forEach.call(dots.children, function (d, i) { d.classList.toggle('on', i === idx); });
      }

      function build() {
        var list = items();
        dots.innerHTML = '';
        list.forEach(function (child, idx) {
          var b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'اسلاید ' + fa(idx + 1));
          b.innerHTML = '<i></i>';
          b.onclick = function () {
            var c = items()[idx];
            if (c) c.scrollIntoView({ behavior: 'smooth', inline: 'start', block: 'nearest' });
          };
          dots.appendChild(b);
        });
        update();
      }

      el.addEventListener('scroll', function () {
        if (raf) return;
        raf = requestAnimationFrame(function () { raf = 0; update(); });
      }, { passive: true });

      new MutationObserver(build).observe(el, { childList: true, subtree: true, attributes: true, attributeFilter: ['style'] });
      build();
    });
  })();
})();
