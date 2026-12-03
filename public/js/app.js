/* SPBU BPS Kabupaten Nunukan — perilaku antarmuka */
(function () {
  'use strict';

  function renderIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons({ attrs: { 'stroke-width': 1.75 } });
    }
  }

  function setupSidebar() {
    var sidebar = document.querySelector('.sidebar');
    if (!sidebar) return;

    var overlay = document.querySelector('.sidebar-overlay');
    var toggles = document.querySelectorAll('[data-sidebar-toggle]');

    function close() {
      sidebar.classList.remove('open');
      if (overlay) overlay.classList.remove('show');
      document.body.style.overflow = '';
    }

    toggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var isOpen = sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('show', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
      });
    });

    if (overlay) overlay.addEventListener('click', close);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
    });
  }

  function setupFlash() {
    document.querySelectorAll('[data-flash]').forEach(function (el) {
      var timeout = parseInt(el.getAttribute('data-flash'), 10) || 5000;
      window.setTimeout(function () {
        el.style.transition = 'opacity .3s';
        el.style.opacity = '0';
        window.setTimeout(function () { el.remove(); }, 320);
      }, timeout);
    });
  }

  function setupPasswordToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = document.querySelector(btn.getAttribute('data-toggle-password'));
        if (!target) return;
        var show = target.type === 'password';
        target.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        var icon = btn.querySelector('[data-lucide]');
        if (icon) {
          icon.setAttribute('data-lucide', show ? 'eye-off' : 'eye');
          renderIcons();
        }
      });
    });
  }

  /*
   * Saran pencarian instan. Endpoint dibaca dari <meta name="search-suggest-url">.
   * Hanya aktif bila halaman menyediakannya (portal publik).
   */
  function setupSearchSuggest() {
    var meta = document.querySelector('meta[name="search-suggest-url"]');
    if (!meta) return;

    var endpoint = meta.getAttribute('content');
    if (!endpoint) return;

    document.querySelectorAll('.searchbar input[type="search"]').forEach(function (input) {
      var form = input.closest('form');
      if (!form || form.dataset.suggestReady === '1') return;
      form.dataset.suggestReady = '1';
      form.classList.add('has-suggest');

      // Dropdown ditempel ke <body> dan diposisikan fixed agar tidak
      // terpotong elemen induk ber-overflow: hidden (.hero, .page-banner).
      var box = document.createElement('div');
      box.className = 'search-suggest search-suggest--floating';
      box.hidden = true;
      document.body.appendChild(box);

      var items = [];
      var active = -1;
      var timer = null;
      var controller = null;

      function position() {
        if (box.hidden) return;

        var rect = input.getBoundingClientRect();
        var gap = 8;
        var spaceBelow = Math.max(0, window.innerHeight - rect.bottom - gap);
        var spaceAbove = Math.max(0, rect.top - gap);
        // Utamakan membuka ke bawah; pindah ke atas hanya bila ruang
        // bawah benar-benar sempit.
        var openUp = spaceBelow < 160 && spaceAbove > spaceBelow;
        var available = openUp ? spaceAbove : spaceBelow;
        var height = Math.max(140, Math.min(300, available));

        box.style.maxHeight = height + 'px';
        box.style.left = Math.max(8, rect.left) + 'px';
        box.style.width = Math.max(200, rect.width) + 'px';

        var actual = Math.min(box.offsetHeight, height);
        box.style.top = openUp
          ? Math.max(8, rect.top - actual - gap) + 'px'
          : Math.min(rect.bottom + gap, window.innerHeight - actual - gap) + 'px';
      }

      function close() {
        box.hidden = true;
        box.innerHTML = '';
        items = [];
        active = -1;
      }

      function render(payload) {
        items = payload.data || [];
        active = -1;
        box.innerHTML = '';

        if (items.length === 0) {
          close();
          return;
        }

        items.forEach(function (item, index) {
          var link = document.createElement('a');
          link.className = 'search-suggest-item';
          link.href = item.url;
          link.dataset.index = String(index);

          // Cegah blur pada input sebelum klik diproses.
          link.addEventListener('mousedown', function (event) { event.preventDefault(); });

          var title = document.createElement('span');
          title.className = 't';
          title.textContent = item.title;
          link.appendChild(title);

          var metaLine = document.createElement('span');
          metaLine.className = 'm';
          metaLine.textContent = item.category || 'Konten';
          if (item.locked) {
            metaLine.textContent += ' · Terkunci';
          }
          link.appendChild(metaLine);

          box.appendChild(link);
        });

        box.hidden = false;
        position();
      }

      function highlight() {
        box.querySelectorAll('.search-suggest-item').forEach(function (el, index) {
          el.classList.toggle('active', index === active);
          if (index === active && el.scrollIntoView) {
            el.scrollIntoView({ block: 'nearest' });
          }
        });
      }

      function load() {
        var q = input.value.trim();

        if (q.length < 2) {
          close();
          return;
        }

        if (controller) controller.abort();
        controller = new AbortController();

        fetch(endpoint + '?q=' + encodeURIComponent(q), {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          signal: controller.signal
        })
          .then(function (response) { return response.ok ? response.json() : { data: [] }; })
          .then(render)
          .catch(function (error) {
            if (error && error.name === 'AbortError') return;
            close();
          });
      }

      input.addEventListener('input', function () {
        window.clearTimeout(timer);
        timer = window.setTimeout(load, 200);
      });

      input.addEventListener('keydown', function (event) {
        if (box.hidden) return;

        if (event.key === 'ArrowDown') {
          event.preventDefault();
          active = Math.min(active + 1, items.length - 1);
          highlight();
        } else if (event.key === 'ArrowUp') {
          event.preventDefault();
          active = Math.max(active - 1, 0);
          highlight();
        } else if (event.key === 'Enter' && active >= 0 && items[active]) {
          event.preventDefault();
          window.location.href = items[active].url;
        } else if (event.key === 'Escape') {
          close();
        }
      });

      input.addEventListener('blur', function () {
        window.setTimeout(close, 150);
      });

      window.addEventListener('scroll', position, { passive: true });
      window.addEventListener('resize', position);
    });
  }

  /*
   * Tombol "Salin tautan" pada halaman detail konten.
   */
  function setupCopyLink() {
    document.querySelectorAll('[data-copy-link]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var label = btn.querySelector('[data-copy-label]');
        var original = label ? label.textContent : '';

        function done() {
          if (!label) return;
          label.textContent = 'Tersalin!';
          btn.classList.add('is-done');
          window.setTimeout(function () {
            label.textContent = original;
            btn.classList.remove('is-done');
          }, 2000);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(window.location.href).then(done).catch(fallback);
        } else {
          fallback();
        }

        function fallback() {
          var temp = document.createElement('textarea');
          temp.value = window.location.href;
          temp.setAttribute('readonly', '');
          temp.style.position = 'absolute';
          temp.style.left = '-9999px';
          document.body.appendChild(temp);
          temp.select();
          try { document.execCommand('copy'); done(); } catch (e) { /* diamkan */ }
          document.body.removeChild(temp);
        }
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    renderIcons();
    setupSidebar();
    setupFlash();
    setupPasswordToggle();
    setupSearchSuggest();
    setupCopyLink();
  });
})();
