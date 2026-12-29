(function () {
  'use strict';

  var header = document.querySelector('[data-ota-header]');
  var drawer = document.querySelector('[data-ota-drawer]');
  var openBtn = document.querySelector('[data-ota-drawer-open]');
  var closeBtn = document.querySelector('[data-ota-drawer-close]');
  var currencySelect = document.querySelector('[data-ota-currency]');

  function onScroll() {
    if (!header) {
      return;
    }
    header.classList.toggle('is-scrolled', window.scrollY > 120);
  }

  function setDrawerOpen(isOpen) {
    if (!drawer || !openBtn) {
      return;
    }
    drawer.hidden = !isOpen;
    openBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    if (isOpen && closeBtn) {
      closeBtn.focus();
    }
  }

  if (openBtn) {
    openBtn.addEventListener('click', function () {
      setDrawerOpen(true);
    });
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      setDrawerOpen(false);
    });
  }

  if (drawer) {
    drawer.addEventListener('click', function (event) {
      if (event.target === drawer) {
        setDrawerOpen(false);
      }
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && drawer && !drawer.hidden) {
      setDrawerOpen(false);
    }
  });

  if (currencySelect) {
    currencySelect.addEventListener('change', function () {
      var code = currencySelect.value;
      document.cookie = 'ota_currency=' + encodeURIComponent(code) + '; path=/; max-age=2592000; SameSite=Lax';
      window.dispatchEvent(new CustomEvent('ota:currency-changed', { detail: { currency: code } }));
    });
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
