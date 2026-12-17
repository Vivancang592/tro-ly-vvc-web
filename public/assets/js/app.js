/* ==========================================================================
   Trợ Lý Vvc — JS thuần cho giao diện công khai
   Chỉ gồm: đổi theme, header khi cuộn, menu mobile, reveal, đếm số,
   sao chép, lọc nhóm.
   ========================================================================== */
(function () {
  'use strict';

  var root = document.documentElement;
  var STORAGE_KEY = 'vvc-theme';

  /* ---------- (a) Đổi giao diện sáng/tối ---------- */
  function currentTheme() {
    return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  function applyTheme(theme) {
    root.setAttribute('data-theme', theme);
    try {
      localStorage.setItem(STORAGE_KEY, theme);
    } catch (e) {
      /* trình duyệt chặn localStorage thì bỏ qua */
    }
    document.querySelectorAll('.theme-toggle').forEach(function (btn) {
      btn.setAttribute('data-mode', theme);
      btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
    });
  }

  function initTheme() {
    var theme = currentTheme();
    document.querySelectorAll('.theme-toggle').forEach(function (btn) {
      btn.setAttribute('data-mode', theme);
      btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      btn.addEventListener('click', function () {
        applyTheme(currentTheme() === 'dark' ? 'light' : 'dark');
      });
    });
  }

  /* ---------- (b) Header đổ bóng khi cuộn ---------- */
  function initHeaderScroll() {
    var header = document.querySelector('.site-header');
    if (!header) return;

    var ticking = false;
    function update() {
      header.classList.toggle('is-scrolled', window.scrollY > 8);
      ticking = false;
    }
    window.addEventListener(
      'scroll',
      function () {
        if (!ticking) {
          ticking = true;
          window.requestAnimationFrame(update);
        }
      },
      { passive: true }
    );
    update();
  }

  /* ---------- (c) Menu mobile ---------- */
  function initMobileMenu() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    var toggle = header.querySelector('[data-menu-toggle]');
    if (!toggle) return;

    function setOpen(open) {
      header.setAttribute('data-open', open ? 'true' : 'false');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', function () {
      setOpen(header.getAttribute('data-open') !== 'true');
    });

    header.querySelectorAll('nav a').forEach(function (link) {
      link.addEventListener('click', function () {
        setOpen(false);
      });
    });

    /* Bấm ra ngoài menu thì tự đóng. */
    document.addEventListener('click', function (event) {
      if (header.getAttribute('data-open') !== 'true') return;
      if (header.contains(event.target)) return;
      setOpen(false);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') setOpen(false);
    });
  }

  /* ---------- (d) Reveal khi cuộn ---------- */
  function initReveal() {
    var items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
      items.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    items.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ---------- (e) Đếm số tăng dần ---------- */
  function initCounters() {
    var stats = document.querySelectorAll('.stat[data-count]');
    if (!stats.length) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function format(value) {
      return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function run(el) {
      var target = parseInt(el.getAttribute('data-count'), 10) || 0;
      if (reduce || target === 0) {
        el.textContent = format(target);
        return;
      }
      var duration = 900;
      var start = null;
      function step(timestamp) {
        if (start === null) start = timestamp;
        var progress = Math.min((timestamp - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = format(Math.round(target * eased));
        if (progress < 1) window.requestAnimationFrame(step);
      }
      window.requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
      stats.forEach(run);
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            run(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.4 }
    );

    stats.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ---------- (f) Nút sao chép ---------- */
  function initCopy() {
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
      var original = btn.textContent;
      btn.addEventListener('click', function () {
        var text = btn.getAttribute('data-copy') || '';
        var done = function () {
          btn.textContent = 'Đã sao chép';
          btn.setAttribute('data-copied', 'true');
          window.setTimeout(function () {
            btn.textContent = original;
            btn.removeAttribute('data-copied');
          }, 2000);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(done, function () {
            fallbackCopy(text, done);
          });
        } else {
          fallbackCopy(text, done);
        }
      });
    });
  }

  function fallbackCopy(text, done) {
    var area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    try {
      document.execCommand('copy');
      done();
    } catch (e) {
      /* không sao chép được thì thôi */
    }
    document.body.removeChild(area);
  }

  /* ---------- (g) Lọc nhóm ---------- */
  function initFilters() {
    document.querySelectorAll('[data-filter]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var scope = btn.closest('[data-filter-scope]') || document;
        var value = btn.getAttribute('data-filter');

        scope.querySelectorAll('[data-filter]').forEach(function (other) {
          other.setAttribute('aria-pressed', other === btn ? 'true' : 'false');
        });

        scope.querySelectorAll('[data-group]').forEach(function (group) {
          var match = value === 'all' || group.getAttribute('data-group') === value;
          group.hidden = !match;
        });
      });
    });
  }

  /* ---------- (h) Bộ lọc trang ưu đãi kiểu sàn thương mại điện tử ---------- */
  /* Ô chọn tự vẽ: mở/đóng danh sách, bàn phím, cập nhật nhãn hiển thị. */
  function initShopSelect(wrapper, onChange) {
    if (!wrapper) return null;

    var trigger = wrapper.querySelector('[data-shop-trigger]');
    var valueLabel = wrapper.querySelector('[data-shop-value]');
    var menu = wrapper.querySelector('[data-shop-menu]');
    if (!trigger || !menu) return null;

    var list = menu.querySelector('[data-shop-list]') || menu;
    var searchInput = menu.querySelector('[data-shop-search-input]');
    var noResult = menu.querySelector('[data-shop-no-result]');
    var options = Array.prototype.slice.call(list.querySelectorAll('[data-shop-option]'));
    var current = 'all';

    /* Bỏ dấu tiếng Việt để người dùng gõ "ha noi" vẫn tìm ra "Hà Nội". */
    function normalize(text) {
      return (text || '')
        .toString()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .trim();
    }

    function visibleOptions() {
      return options.filter(function (option) {
        return !option.hidden;
      });
    }

    function filterOptions() {
      if (!searchInput) return;

      var keyword = normalize(searchInput.value);
      var found = 0;

      options.forEach(function (option) {
        var match = keyword === '' || normalize(option.textContent).indexOf(keyword) !== -1;
        option.hidden = !match;
        if (match) found += 1;
      });

      if (noResult) noResult.hidden = found !== 0;
    }

    function resetSearch() {
      if (!searchInput) return;
      searchInput.value = '';
      filterOptions();
    }

    function isOpen() {
      return wrapper.hasAttribute('data-open');
    }

    function open() {
      closeAllShopSelects(wrapper);
      wrapper.setAttribute('data-open', '');
      menu.hidden = false;
      trigger.setAttribute('aria-expanded', 'true');
      resetSearch();

      if (searchInput) {
        searchInput.focus();
        return;
      }

      var selected = list.querySelector('[data-shop-option][aria-selected="true"]');
      if (selected) selected.focus();
    }

    function close() {
      wrapper.removeAttribute('data-open');
      menu.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
      resetSearch();
    }

    function select(option, silent) {
      current = option.getAttribute('data-value');
      options.forEach(function (other) {
        other.setAttribute('aria-selected', other === option ? 'true' : 'false');
      });
      if (valueLabel) valueLabel.textContent = option.textContent.trim();
      close();
      trigger.focus();
      if (!silent && typeof onChange === 'function') onChange(current);
    }

    /* Bấm bên trong danh sách không được làm đóng ô chọn. */
    menu.addEventListener('click', function (event) {
      event.stopPropagation();
    });

    if (searchInput) {
      searchInput.addEventListener('input', filterOptions);

      searchInput.addEventListener('keydown', function (event) {
        var shown = visibleOptions();

        if (event.key === 'ArrowDown') {
          event.preventDefault();
          if (shown.length) shown[0].focus();
        } else if (event.key === 'Enter') {
          event.preventDefault();
          if (shown.length) select(shown[0]);
        } else if (event.key === 'Escape') {
          event.preventDefault();
          close();
          trigger.focus();
        } else if (event.key === 'Tab') {
          close();
        }
      });
    }

    trigger.addEventListener('click', function (event) {
      event.stopPropagation();
      if (isOpen()) {
        close();
      } else {
        open();
      }
    });

    trigger.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        open();
      }
    });

    options.forEach(function (option) {
      option.addEventListener('click', function (event) {
        event.stopPropagation();
        select(option);
      });

      option.addEventListener('keydown', function (event) {
        var shown = visibleOptions();
        var index = shown.indexOf(option);

        if (event.key === 'ArrowDown') {
          event.preventDefault();
          if (shown.length) shown[Math.min(index + 1, shown.length - 1)].focus();
        } else if (event.key === 'ArrowUp') {
          event.preventDefault();
          if (index <= 0 && searchInput) {
            searchInput.focus();
          } else if (shown.length) {
            shown[Math.max(index - 1, 0)].focus();
          }
        } else if (event.key === 'Home') {
          event.preventDefault();
          if (shown.length) shown[0].focus();
        } else if (event.key === 'End') {
          event.preventDefault();
          if (shown.length) shown[shown.length - 1].focus();
        } else if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          select(option);
        } else if (event.key === 'Escape') {
          event.preventDefault();
          close();
          trigger.focus();
        } else if (event.key === 'Tab') {
          close();
        }
      });
    });

    return {
      get value() {
        return current;
      },
      close: close
    };
  }

  var shopSelects = [];

  function closeAllShopSelects(except) {
    shopSelects.forEach(function (entry) {
      if (entry.wrapper !== except) entry.instance.close();
    });
  }

  function initShopFilters() {
    var scope = document.querySelector('[data-shop-scope]');
    if (!scope) return;

    var grid = scope.querySelector('[data-shop-grid]');
    var items = Array.prototype.slice.call(scope.querySelectorAll('[data-shop-item]'));
    if (!grid || !items.length) return;

    var tabs = Array.prototype.slice.call(scope.querySelectorAll('[data-shop-type]'));
    var groupSelect = scope.querySelector('[data-shop-group]');
    var priceSelect = scope.querySelector('[data-shop-price]');
    var sortSelect = scope.querySelector('[data-shop-sort]');
    var provinceSelect = scope.querySelector('[data-shop-province]');
    var countLabel = scope.querySelector('[data-shop-count]');
    var emptyState = scope.querySelector('[data-shop-empty]');

    var state = {
      type: tabs.length ? tabs[0].getAttribute('data-shop-type') : 'all',
      group: 'all',
      price: 'all',
      province: 'all',
      sort: 'default'
    };

    function priceOf(item) {
      var raw = item.getAttribute('data-price');
      if (!raw) return null;
      var value = parseInt(raw, 10);
      return isNaN(value) ? null : value;
    }

    function inPriceRange(value) {
      if (state.price === 'all') return true;
      if (value === null) return false;

      var parts = state.price.split('-');
      var min = parts[0] === '' ? null : parseInt(parts[0], 10);
      var max = parts[1] === '' || parts[1] === undefined ? null : parseInt(parts[1], 10);

      if (min !== null && value < min) return false;
      if (max !== null && value > max) return false;
      return true;
    }

    function matches(item) {
      if (state.type !== 'all' && item.getAttribute('data-type') !== state.type) return false;
      if (state.group !== 'all' && item.getAttribute('data-group') !== state.group) return false;
      if (state.province !== 'all' && item.getAttribute('data-province') !== state.province) return false;
      return inPriceRange(priceOf(item));
    }

    function apply() {
      var visible = 0;

      items.forEach(function (item) {
        var ok = matches(item);
        item.hidden = !ok;
        if (ok) visible += 1;
      });

      if (state.sort !== 'default') {
        var sorted = items.slice().sort(function (a, b) {
          var av = priceOf(a);
          var bv = priceOf(b);
          if (av === null && bv === null) return 0;
          if (av === null) return 1;
          if (bv === null) return -1;
          return state.sort === 'asc' ? av - bv : bv - av;
        });
        sorted.forEach(function (item) {
          grid.appendChild(item);
        });
      } else {
        items.forEach(function (item) {
          grid.appendChild(item);
        });
      }

      if (emptyState) emptyState.hidden = visible !== 0;
      if (countLabel) {
        countLabel.textContent = visible === 0
          ? 'Không tìm thấy sản phẩm phù hợp.'
          : 'Đang hiển thị ' + visible + ' sản phẩm.';
      }
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        state.type = tab.getAttribute('data-shop-type');
        tabs.forEach(function (other) {
          other.setAttribute('aria-pressed', other === tab ? 'true' : 'false');
        });
        apply();
      });
    });

    if (groupSelect) {
      var groupInstance = initShopSelect(groupSelect, function (value) {
        state.group = value;
        apply();
      });
      if (groupInstance) shopSelects.push({ wrapper: groupSelect, instance: groupInstance });
    }

    if (priceSelect) {
      var priceInstance = initShopSelect(priceSelect, function (value) {
        state.price = value;
        apply();
      });
      if (priceInstance) shopSelects.push({ wrapper: priceSelect, instance: priceInstance });
    }

    if (sortSelect) {
      var sortInstance = initShopSelect(sortSelect, function (value) {
        state.sort = value;
        apply();
      });
      if (sortInstance) shopSelects.push({ wrapper: sortSelect, instance: sortInstance });
    }

    if (provinceSelect) {
      var provinceInstance = initShopSelect(provinceSelect, function (value) {
        state.province = value;
        apply();
      });
      if (provinceInstance) shopSelects.push({ wrapper: provinceSelect, instance: provinceInstance });
    }

    document.addEventListener('click', function () {
      closeAllShopSelects(null);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeAllShopSelects(null);
    });

    apply();
  }

  /* ---------- (i) Hộp thoại thông báo giữa màn hình ---------- */
  function initModal() {
    var modal = document.querySelector('[data-modal]');
    if (!modal) return;

    var panel = modal.querySelector('[data-modal-panel]');
    var closers = modal.querySelectorAll('[data-modal-close]');
    var lastFocus = null;

    function open() {
      lastFocus = document.activeElement;
      modal.hidden = false;
      document.body.setAttribute('data-modal-open', 'true');
      var target = modal.querySelector('[data-modal-close].btn') || panel;
      if (target && target.focus) target.focus();
    }

    function close() {
      modal.hidden = true;
      document.body.removeAttribute('data-modal-open');
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    closers.forEach(function (el) {
      el.addEventListener('click', close);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !modal.hidden) close();
    });

    open();
  }

  /* ---------- (j) Hộp thoại ủng hộ tác giả (mã QR ngân hàng) ---------- */
  function initSupportModal() {
    var modal = document.querySelector('[data-support-modal]');
    if (!modal) return;

    var openers = document.querySelectorAll('[data-support-open]');
    var closers = modal.querySelectorAll('[data-support-close]');
    var lastFocus = null;

    function open() {
      lastFocus = document.activeElement;
      modal.hidden = false;
      document.body.setAttribute('data-modal-open', 'true');
      var target = modal.querySelector('[data-support-close]');
      if (target && target.focus) target.focus();
    }

    function close() {
      modal.hidden = true;
      document.body.removeAttribute('data-modal-open');
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    openers.forEach(function (btn) {
      btn.addEventListener('click', open);
    });

    closers.forEach(function (el) {
      el.addEventListener('click', close);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !modal.hidden) close();
    });
  }

  /* ---------- (k) Hộp thoại thông báo popup ---------- */
  function initBannerPopup() {
    var popup = document.querySelector('[data-banner-popup]');
    if (!popup) return;

    var text = popup.getAttribute('data-banner-text') || '';
    var storageKey = 'vvc-banner-dismissed';

    // Đã đóng trong phiên này thì chỉ hiện lại khi người dùng F5 (tải lại trang);
    // chuyển sang trang khác trong cùng tab thì không hiện nữa.
    var dismissed = false;
    try {
      dismissed = sessionStorage.getItem(storageKey) === text;
    } catch (e) {
      /* trình duyệt chặn sessionStorage thì coi như chưa đóng */
    }

    var navigationEntry = window.performance && performance.getEntriesByType
      ? performance.getEntriesByType('navigation')[0]
      : null;
    var isReload = navigationEntry
      ? navigationEntry.type === 'reload'
      : !!(window.performance && performance.navigation && performance.navigation.type === 1);

    if (dismissed && !isReload) return;

    var closers = popup.querySelectorAll('[data-banner-close]');
    var lastFocus = null;

    function open() {
      lastFocus = document.activeElement;
      popup.hidden = false;
      document.body.setAttribute('data-modal-open', 'true');
      var target = popup.querySelector('[data-banner-close]');
      if (target && target.focus) target.focus();
    }

    function close() {
      popup.hidden = true;
      document.body.removeAttribute('data-modal-open');
      try {
        sessionStorage.setItem(storageKey, text);
      } catch (e) {
        /* bỏ qua nếu không ghi được */
      }
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    closers.forEach(function (el) {
      el.addEventListener('click', close);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !popup.hidden) close();
    });

    // Trang có hộp thoại khác đang tự mở (vd. lưu ý tiếp thị ở trang Ưu đãi)
    // thì chờ hộp thoại đó đóng rồi mới hiện thông báo này.
    var notice = document.querySelector('[data-modal]');
    if (notice && !notice.hidden) {
      var observer = new MutationObserver(function () {
        if (notice.hidden) {
          observer.disconnect();
          open();
        }
      });
      observer.observe(notice, { attributes: true, attributeFilter: ['hidden'] });
    } else {
      open();
    }
  }

  /* ---------- Khởi động ---------- */
  function init() {
    initTheme();
    initHeaderScroll();
    initMobileMenu();
    initReveal();
    initCounters();
    initCopy();
    initFilters();
    initShopFilters();
    initModal();
    initSupportModal();
    initBannerPopup();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
