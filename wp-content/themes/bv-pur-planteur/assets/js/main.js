/**
 * B&V Pur Planteur — main.js
 * Comprehensive vanilla JavaScript for the theme.
 *
 * Expects window.bvppData = { nonce, ajaxUrl, homeUrl }
 * (set via wp_localize_script in functions.php)
 *
 * Global export: window.bvppConsent (cookie-consent API)
 */

'use strict';

// ─────────────────────────────────────────────────────────────────────────────
// UTILITIES
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Set a browser cookie.
 * @param {string} name
 * @param {string} value
 * @param {number|null} days  null = session cookie
 */
function setCookie(name, value, days) {
  let expires = '';
  if (days !== null && days !== undefined) {
    const d = new Date();
    d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
    expires = '; expires=' + d.toUTCString();
  }
  document.cookie =
    encodeURIComponent(name) + '=' + encodeURIComponent(value) +
    expires + '; path=/; SameSite=Lax';
}

/**
 * Read a browser cookie value.
 * @param {string} name
 * @returns {string|null}
 */
function getCookie(name) {
  const key = encodeURIComponent(name) + '=';
  const parts = document.cookie.split(';');
  for (let i = 0; i < parts.length; i++) {
    let c = parts[i].trim();
    if (c.indexOf(key) === 0) {
      return decodeURIComponent(c.substring(key.length));
    }
  }
  return null;
}

/**
 * Lightweight querySelectorAll helper.
 * @param {string} selector
 * @param {Element} [ctx=document]
 * @returns {Element[]}
 */
function $$(selector, ctx) {
  return Array.from((ctx || document).querySelectorAll(selector));
}

/**
 * Single element helper.
 * @param {string} selector
 * @param {Element} [ctx=document]
 * @returns {Element|null}
 */
function $(selector, ctx) {
  return (ctx || document).querySelector(selector);
}

/**
 * Focusable elements selector for focus-trapping.
 */
const FOCUSABLE =
  'a[href], area[href], input:not([disabled]), select:not([disabled]), ' +
  'textarea:not([disabled]), button:not([disabled]), iframe, object, embed, ' +
  '[tabindex]:not([tabindex="-1"]), [contenteditable]';

/**
 * Trap focus within an element.
 * Returns a cleanup function to remove the listener.
 * @param {Element} el
 * @returns {Function}
 */
function trapFocus(el) {
  function handler(e) {
    if (e.key !== 'Tab') return;
    const focusable = $$(FOCUSABLE, el).filter(
      (n) => !n.closest('[hidden]') && n.offsetParent !== null
    );
    if (!focusable.length) { e.preventDefault(); return; }
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (e.shiftKey) {
      if (document.activeElement === first) {
        e.preventDefault();
        last.focus();
      }
    } else {
      if (document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  }
  document.addEventListener('keydown', handler);
  return () => document.removeEventListener('keydown', handler);
}

// ─────────────────────────────────────────────────────────────────────────────
// 1. AGE GATE
// ─────────────────────────────────────────────────────────────────────────────

function initAgeGate() {
  const overlay = $('#age-gate');
  if (!overlay) return;

  const COOKIE_NAME = 'bvpp_age_verified';
  const SESSION_KEY = 'bvpp_age_verified';

  // Already verified?
  if (getCookie(COOKIE_NAME) === '1' || sessionStorage.getItem(SESSION_KEY) === '1') {
    overlay.hidden = true;
    overlay.setAttribute('aria-hidden', 'true');
    return;
  }

  // Show overlay
  overlay.hidden = false;
  overlay.removeAttribute('aria-hidden');
  document.body.style.overflow = 'hidden';

  // Focus the confirm button for accessibility
  const confirmBtn = overlay.querySelector('.age-gate__confirm');
  const leaveBtn = overlay.querySelector('.age-gate__leave');
  const rememberChk = overlay.querySelector('#age-gate-remember');

  if (confirmBtn) confirmBtn.focus();

  function closeAgeGate() {
    const persistent = rememberChk && rememberChk.checked;
    setCookie(COOKIE_NAME, '1', persistent ? 365 : null);
    sessionStorage.setItem(SESSION_KEY, '1');
    overlay.hidden = true;
    overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  if (confirmBtn) {
    confirmBtn.addEventListener('click', function () {
      closeAgeGate();
    });
  }

  if (leaveBtn) {
    leaveBtn.addEventListener('click', function () {
      window.location = 'https://www.google.com';
    });
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// 2. COOKIE CONSENT
// ─────────────────────────────────────────────────────────────────────────────

const bvppConsent = (function () {
  const LS_KEY = 'bvpp_cookies_consent';

  let _prefs = null;

  function _load() {
    try {
      const raw = localStorage.getItem(LS_KEY);
      if (raw) _prefs = JSON.parse(raw);
    } catch (e) {
      _prefs = null;
    }
  }

  function _save(prefs) {
    _prefs = prefs;
    localStorage.setItem(LS_KEY, JSON.stringify(prefs));
  }

  function isAllowed(type) {
    if (!_prefs) return false;
    return _prefs[type] === true;
  }

  function _loadGA() {
    // Placeholder: inject Google Analytics script if analytics consented
    if (typeof window.bvppData !== 'undefined' && window.bvppData.gaId) {
      const s = document.createElement('script');
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + window.bvppData.gaId;
      s.async = true;
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      function gtag() { window.dataLayer.push(arguments); }
      gtag('js', new Date());
      gtag('config', window.bvppData.gaId);
    }
  }

  function init() {
    _load();

    const banner = $('#cookie-banner');
    const modal = $('#cookie-preferences-modal');
    if (!banner) return;

    if (_prefs !== null) {
      banner.hidden = true;
      if (_prefs.analytics) _loadGA();
      return;
    }

    // Show banner after 1 second delay
    setTimeout(function () {
      banner.hidden = false;
      banner.removeAttribute('aria-hidden');
    }, 1000);

    const btnAcceptAll = banner.querySelector('.cookie-accept-all');
    const btnEssential = banner.querySelector('.cookie-accept-essential');
    const btnCustomize = banner.querySelector('.cookie-customize');

    function hideBanner() {
      banner.hidden = true;
      banner.setAttribute('aria-hidden', 'true');
    }

    if (btnAcceptAll) {
      btnAcceptAll.addEventListener('click', function () {
        _save({ analytics: true, marketing: true });
        hideBanner();
        _loadGA();
      });
    }

    if (btnEssential) {
      btnEssential.addEventListener('click', function () {
        _save({ analytics: false, marketing: false });
        hideBanner();
      });
    }

    if (btnCustomize && modal) {
      btnCustomize.addEventListener('click', function () {
        modal.hidden = false;
        modal.removeAttribute('aria-hidden');
      });

      const btnSavePrefs = modal.querySelector('.cookie-save-preferences');
      if (btnSavePrefs) {
        btnSavePrefs.addEventListener('click', function () {
          const analyticsChk = modal.querySelector('#pref-analytics');
          const marketingChk = modal.querySelector('#pref-marketing');
          const prefs = {
            analytics: analyticsChk ? analyticsChk.checked : false,
            marketing: marketingChk ? marketingChk.checked : false,
          };
          _save(prefs);
          modal.hidden = true;
          modal.setAttribute('aria-hidden', 'true');
          hideBanner();
          if (prefs.analytics) _loadGA();
        });
      }

      const btnCloseModal = modal.querySelector('.cookie-modal-close');
      if (btnCloseModal) {
        btnCloseModal.addEventListener('click', function () {
          modal.hidden = true;
          modal.setAttribute('aria-hidden', 'true');
        });
      }
    }
  }

  return { init, isAllowed };
})();

// Expose globally
window.bvppConsent = bvppConsent;

// ─────────────────────────────────────────────────────────────────────────────
// 3. SCROLL HEADER + BACK TO TOP
// ─────────────────────────────────────────────────────────────────────────────

function initScrollHeader() {
  const header = $('.site-header');
  const backToTop = $('#back-to-top');

  if (!header && !backToTop) return;

  let ticking = false;

  function onScroll() {
    if (!ticking) {
      requestAnimationFrame(function () {
        const y = window.scrollY || window.pageYOffset;

        if (header) {
          if (y > 80) {
            header.classList.add('scrolled');
          } else {
            header.classList.remove('scrolled');
          }
        }

        if (backToTop) {
          if (y > 400) {
            backToTop.classList.add('visible');
            backToTop.setAttribute('aria-hidden', 'false');
          } else {
            backToTop.classList.remove('visible');
            backToTop.setAttribute('aria-hidden', 'true');
          }
        }

        ticking = false;
      });
      ticking = true;
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// 4. HAMBURGER / MOBILE MENU
// ─────────────────────────────────────────────────────────────────────────────

function initMobileMenu() {
  const toggle = $('#nav-toggle, .hamburger-btn');
  const overlay = $('#nav-overlay, .nav-overlay');
  const menu = $('#primary-menu, .nav-menu');

  if (!toggle) return;

  let removeFocusTrap = null;

  function openMenu() {
    document.body.classList.add('nav-menu-open');
    toggle.setAttribute('aria-expanded', 'true');
    if (menu) menu.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (menu) {
      removeFocusTrap = trapFocus(menu);
      // Focus first link in menu
      const firstLink = menu.querySelector('a');
      if (firstLink) setTimeout(() => firstLink.focus(), 50);
    }
  }

  function closeMenu() {
    document.body.classList.remove('nav-menu-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (menu) menu.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (removeFocusTrap) { removeFocusTrap(); removeFocusTrap = null; }
    toggle.focus();
  }

  toggle.addEventListener('click', function () {
    if (document.body.classList.contains('nav-menu-open')) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  if (overlay) {
    overlay.addEventListener('click', closeMenu);
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && document.body.classList.contains('nav-menu-open')) {
      closeMenu();
    }
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 5. SMOOTH SCROLL
// ─────────────────────────────────────────────────────────────────────────────

function initSmoothScroll() {
  document.addEventListener('click', function (e) {
    const link = e.target.closest('a[href^="#"]');
    if (!link) return;

    const href = link.getAttribute('href');
    if (href === '#' || href === '#0') return;

    const target = document.querySelector(href);
    if (!target) return;

    e.preventDefault();

    const header = $('.site-header');
    const headerHeight = header ? header.offsetHeight : 0;
    const targetTop = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 16;

    window.scrollTo({ top: targetTop, behavior: 'smooth' });

    // Update URL without jumping
    if (history.pushState) {
      history.pushState(null, null, href);
    }
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 6. ANIMATE ON SCROLL (IntersectionObserver)
// ─────────────────────────────────────────────────────────────────────────────

function initAnimateOnScroll() {
  if (!('IntersectionObserver' in window)) {
    // Fallback: show all
    $$('.animate-on-scroll').forEach(function (el) {
      el.classList.add('is-visible');
    });
    return;
  }

  const observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          const el = entry.target;
          el.classList.add('is-visible');

          // Stagger grid children
          const parent = el.parentElement;
          if (parent && parent.classList.contains('grid-stagger')) {
            const siblings = Array.from(parent.children);
            const idx = siblings.indexOf(el);
            el.style.transitionDelay = (idx * 0.1) + 's';
          }

          observer.unobserve(el);
        }
      });
    },
    {
      threshold: 0.2,
      rootMargin: '0px 0px -50px 0px',
    }
  );

  $$('.animate-on-scroll').forEach(function (el) {
    observer.observe(el);
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 7. COUNTER ANIMATION
// ─────────────────────────────────────────────────────────────────────────────

function initCounterAnimation() {
  if (!('IntersectionObserver' in window)) return;

  const DURATION = 2000; // ms

  function easeOut(t) {
    return 1 - Math.pow(1 - t, 3);
  }

  function animateCounter(el) {
    const target = parseFloat(el.dataset.target) || 0;
    const suffix = el.dataset.suffix || '';
    const prefix = el.dataset.prefix || '';
    const decimals = el.dataset.decimals ? parseInt(el.dataset.decimals, 10) : 0;
    const start = performance.now();

    function step(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / DURATION, 1);
      const value = easeOut(progress) * target;
      el.textContent = prefix + value.toFixed(decimals) + suffix;
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = prefix + target.toFixed(decimals) + suffix;
      }
    }

    requestAnimationFrame(step);
  }

  const observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 }
  );

  $$('.stat-counter').forEach(function (el) {
    observer.observe(el);
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 8. PRODUCT FILTER
// ─────────────────────────────────────────────────────────────────────────────

function initProductFilter() {
  const tabs = $$('.filter-tab');
  const cards = $$('.product-card');

  if (!tabs.length || !cards.length) return;

  function setActive(tab) {
    tabs.forEach(function (t) {
      t.classList.remove('active');
      t.setAttribute('aria-selected', 'false');
    });
    tab.classList.add('active');
    tab.setAttribute('aria-selected', 'true');
  }

  function filterCards(gamme) {
    cards.forEach(function (card) {
      const cardGamme = card.dataset.gamme || '';
      const show = gamme === 'all' || cardGamme === gamme;

      if (show) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(10px)';
        card.style.display = '';
        // Animate in
        requestAnimationFrame(function () {
          requestAnimationFrame(function () {
            card.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          });
        });
      } else {
        card.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
        card.style.opacity = '0';
        card.style.transform = 'translateY(10px)';
        setTimeout(function () {
          if (card.style.opacity === '0') {
            card.style.display = 'none';
          }
        }, 280);
      }
    });
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      const gamme = tab.dataset.filter || 'all';
      setActive(tab);
      filterCards(gamme);
      // Update URL hash
      if (history.pushState) {
        history.pushState(null, null, gamme === 'all' ? '#produits' : '#' + gamme);
      }
    });
  });

  // Restore from hash
  const hash = window.location.hash.replace('#', '');
  if (hash) {
    const matchingTab = tabs.find(function (t) { return t.dataset.filter === hash; });
    if (matchingTab) {
      setActive(matchingTab);
      filterCards(hash);
    }
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// 9. PRODUCT TABS (single product page)
// ─────────────────────────────────────────────────────────────────────────────

function initProductTabs() {
  const tabLists = $$('[role="tablist"]');
  if (!tabLists.length) return;

  tabLists.forEach(function (tabList) {
    const tabs = $$('[role="tab"]', tabList);
    if (!tabs.length) return;

    function activateTab(tab) {
      // Deactivate all
      tabs.forEach(function (t) {
        t.setAttribute('aria-selected', 'false');
        t.setAttribute('tabindex', '-1');
        const panel = document.getElementById(t.getAttribute('aria-controls'));
        if (panel) {
          panel.hidden = true;
          panel.setAttribute('aria-hidden', 'true');
        }
      });

      // Activate chosen
      tab.setAttribute('aria-selected', 'true');
      tab.setAttribute('tabindex', '0');
      tab.focus();
      const panel = document.getElementById(tab.getAttribute('aria-controls'));
      if (panel) {
        panel.hidden = false;
        panel.setAttribute('aria-hidden', 'false');
      }
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activateTab(tab);
      });

      tab.addEventListener('keydown', function (e) {
        const idx = tabs.indexOf(tab);
        let nextIdx;
        if (e.key === 'ArrowRight') {
          nextIdx = (idx + 1) % tabs.length;
        } else if (e.key === 'ArrowLeft') {
          nextIdx = (idx - 1 + tabs.length) % tabs.length;
        } else if (e.key === 'Home') {
          nextIdx = 0;
        } else if (e.key === 'End') {
          nextIdx = tabs.length - 1;
        } else {
          return;
        }
        e.preventDefault();
        activateTab(tabs[nextIdx]);
      });
    });

    // Activate first tab by default
    activateTab(tabs[0]);
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 10. FAQ ACCORDION
// ─────────────────────────────────────────────────────────────────────────────

function initFaqAccordion() {
  const questions = $$('.faq-question');
  if (!questions.length) return;

  questions.forEach(function (question) {
    const answer = question.nextElementSibling;
    if (!answer || !answer.classList.contains('faq-answer')) return;

    // Initial state
    answer.style.maxHeight = '0';
    answer.style.overflow = 'hidden';
    answer.style.transition = 'max-height 0.35s ease';
    question.setAttribute('aria-expanded', 'false');
    question.setAttribute('role', 'button');
    question.setAttribute('tabindex', '0');

    function toggle() {
      const isOpen = question.getAttribute('aria-expanded') === 'true';
      if (isOpen) {
        answer.style.maxHeight = '0';
        question.setAttribute('aria-expanded', 'false');
      } else {
        answer.style.maxHeight = answer.scrollHeight + 'px';
        question.setAttribute('aria-expanded', 'true');
      }
    }

    question.addEventListener('click', toggle);
    question.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggle();
      }
    });
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 11. DEVIS FORM (inline toggle + AJAX)
// ─────────────────────────────────────────────────────────────────────────────

function initDevisForm() {
  const toggleBtn = $('#devis-toggle-btn, .devis-toggle');
  const formWrapper = $('#devis-form-wrapper, .devis-form-wrapper');
  const form = $('#devis-form, .devis-form form');

  if (!toggleBtn || !formWrapper) return;

  // Slide toggle
  formWrapper.style.maxHeight = '0';
  formWrapper.style.overflow = 'hidden';
  formWrapper.style.transition = 'max-height 0.4s ease';

  let isOpen = false;

  toggleBtn.addEventListener('click', function () {
    isOpen = !isOpen;
    if (isOpen) {
      formWrapper.style.maxHeight = formWrapper.scrollHeight + 'px';
      toggleBtn.setAttribute('aria-expanded', 'true');
    } else {
      formWrapper.style.maxHeight = '0';
      toggleBtn.setAttribute('aria-expanded', 'false');
    }
  });

  if (!form) return;

  // AJAX submit
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const data = new FormData(form);
    const submitBtn = form.querySelector('[type="submit"]');
    const msgEl = form.querySelector('.devis-message, .form-message');

    // Client-side validation
    let valid = true;
    form.querySelectorAll('[required]').forEach(function (field) {
      if (!field.value.trim()) {
        field.classList.add('error');
        valid = false;
      } else {
        field.classList.remove('error');
      }
    });

    const emailField = form.querySelector('[type="email"]');
    if (emailField && emailField.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) {
      emailField.classList.add('error');
      valid = false;
    }

    if (!valid) {
      if (msgEl) {
        msgEl.textContent = 'Veuillez remplir tous les champs requis correctement.';
        msgEl.className = 'devis-message error';
      }
      return;
    }

    const ajaxUrl = (window.bvppData && window.bvppData.ajaxUrl) || '/wp-admin/admin-ajax.php';
    const nonce = (window.bvppData && window.bvppData.nonce) || '';

    data.append('action', 'bvpp_submit_devis');
    data.append('nonce', nonce);

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.dataset.originalText = submitBtn.textContent;
      submitBtn.textContent = 'Envoi en cours…';
    }

    fetch(ajaxUrl, { method: 'POST', body: data })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitBtn.dataset.originalText || 'Envoyer';
        }
        if (json.success) {
          if (msgEl) {
            msgEl.textContent = json.data && json.data.message
              ? json.data.message
              : 'Votre demande de devis a bien été envoyée. Nous vous contacterons rapidement.';
            msgEl.className = 'devis-message success';
          }
          form.reset();
        } else {
          if (msgEl) {
            msgEl.textContent = json.data && json.data.message
              ? json.data.message
              : 'Une erreur est survenue. Veuillez réessayer.';
            msgEl.className = 'devis-message error';
          }
        }
      })
      .catch(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitBtn.dataset.originalText || 'Envoyer';
        }
        if (msgEl) {
          msgEl.textContent = 'Erreur réseau. Veuillez réessayer.';
          msgEl.className = 'devis-message error';
        }
      });
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 12. CONTACT FORM AJAX
// ─────────────────────────────────────────────────────────────────────────────

function initContactForm() {
  const form = $('#contact-form, .contact-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const msgEl = form.querySelector('.contact-message, .form-message');
    const submitBtn = form.querySelector('[type="submit"]');
    let valid = true;

    // Required fields
    form.querySelectorAll('[required]').forEach(function (field) {
      if (!field.value.trim()) {
        field.classList.add('error');
        valid = false;
      } else {
        field.classList.remove('error');
      }
    });

    // Email format
    const emailField = form.querySelector('[type="email"]');
    if (emailField && emailField.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) {
      emailField.classList.add('error');
      valid = false;
    }

    if (!valid) {
      if (msgEl) {
        msgEl.textContent = 'Veuillez corriger les champs en rouge.';
        msgEl.className = 'contact-message error';
      }
      return;
    }

    const data = new FormData(form);
    const ajaxUrl = (window.bvppData && window.bvppData.ajaxUrl) || '/wp-admin/admin-ajax.php';
    const nonce = (window.bvppData && window.bvppData.nonce) || '';

    data.append('action', 'bvpp_submit_contact');
    data.append('nonce', nonce);

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.dataset.originalText = submitBtn.textContent;
      submitBtn.textContent = 'Envoi…';
      submitBtn.classList.add('loading');
    }

    fetch(ajaxUrl, { method: 'POST', body: data })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitBtn.dataset.originalText || 'Envoyer';
          submitBtn.classList.remove('loading');
        }
        if (json.success) {
          if (msgEl) {
            msgEl.textContent = json.data && json.data.message
              ? json.data.message
              : 'Message envoyé ! Nous vous répondrons dans les plus brefs délais.';
            msgEl.className = 'contact-message success';
          }
          form.reset();
        } else {
          if (msgEl) {
            msgEl.textContent = json.data && json.data.message
              ? json.data.message
              : 'Erreur lors de l\'envoi. Veuillez réessayer.';
            msgEl.className = 'contact-message error';
          }
        }
      })
      .catch(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitBtn.dataset.originalText || 'Envoyer';
          submitBtn.classList.remove('loading');
        }
        if (msgEl) {
          msgEl.textContent = 'Erreur réseau. Veuillez réessayer.';
          msgEl.className = 'contact-message error';
        }
      });
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 13. NEWSLETTER FORM
// ─────────────────────────────────────────────────────────────────────────────

function initNewsletterForm() {
  const forms = $$('.newsletter-form, #newsletter-form');
  if (!forms.length) return;

  forms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const emailField = form.querySelector('[type="email"]');
      const consentChk = form.querySelector('.newsletter-consent, [name="newsletter_consent"]');
      const msgEl = form.querySelector('.newsletter-message, .form-message');
      const submitBtn = form.querySelector('[type="submit"]');

      // Email validation
      if (!emailField || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value.trim())) {
        if (msgEl) {
          msgEl.textContent = 'Veuillez saisir une adresse email valide.';
          msgEl.className = 'newsletter-message error';
        }
        if (emailField) emailField.classList.add('error');
        return;
      }

      // Consent check
      if (consentChk && !consentChk.checked) {
        if (msgEl) {
          msgEl.textContent = 'Vous devez accepter les conditions pour vous inscrire.';
          msgEl.className = 'newsletter-message error';
        }
        return;
      }

      const data = new FormData(form);
      const ajaxUrl = (window.bvppData && window.bvppData.ajaxUrl) || '/wp-admin/admin-ajax.php';
      const nonce = (window.bvppData && window.bvppData.nonce) || '';

      data.append('action', 'bvpp_newsletter_signup');
      data.append('nonce', nonce);

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.dataset.originalText = submitBtn.textContent;
        submitBtn.textContent = 'Inscription…';
      }

      fetch(ajaxUrl, { method: 'POST', body: data })
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = submitBtn.dataset.originalText || "S'inscrire";
          }
          if (json.success) {
            if (msgEl) {
              msgEl.textContent = json.data && json.data.message
                ? json.data.message
                : 'Merci pour votre inscription à notre newsletter !';
              msgEl.className = 'newsletter-message success';
            }
            form.reset();
          } else {
            if (msgEl) {
              msgEl.textContent = json.data && json.data.message
                ? json.data.message
                : 'Erreur lors de l\'inscription. Veuillez réessayer.';
              msgEl.className = 'newsletter-message error';
            }
          }
        })
        .catch(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = submitBtn.dataset.originalText || "S'inscrire";
          }
          if (msgEl) {
            msgEl.textContent = 'Erreur réseau. Veuillez réessayer.';
            msgEl.className = 'newsletter-message error';
          }
        });
    });
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 14. GALLERY LIGHTBOX (vanilla, no jQuery)
// ─────────────────────────────────────────────────────────────────────────────

function initLightbox() {
  const galleries = $$('.product-gallery, .gallery-lightbox');
  if (!galleries.length) return;

  // Create lightbox DOM
  const lb = document.createElement('div');
  lb.id = 'bvpp-lightbox';
  lb.setAttribute('role', 'dialog');
  lb.setAttribute('aria-modal', 'true');
  lb.setAttribute('aria-label', 'Galerie image');
  lb.hidden = true;
  lb.innerHTML = [
    '<div class="lb-backdrop"></div>',
    '<div class="lb-container">',
    '  <button class="lb-close" aria-label="Fermer">&times;</button>',
    '  <button class="lb-prev" aria-label="Image précédente">&#8249;</button>',
    '  <img class="lb-img" src="" alt="" />',
    '  <button class="lb-next" aria-label="Image suivante">&#8250;</button>',
    '  <div class="lb-caption"></div>',
    '</div>',
  ].join('');
  document.body.appendChild(lb);

  const lbImg = lb.querySelector('.lb-img');
  const lbCaption = lb.querySelector('.lb-caption');
  const lbClose = lb.querySelector('.lb-close');
  const lbPrev = lb.querySelector('.lb-prev');
  const lbNext = lb.querySelector('.lb-next');
  const lbBackdrop = lb.querySelector('.lb-backdrop');

  let images = [];
  let currentIdx = 0;

  function openLightbox(items, idx) {
    images = items;
    currentIdx = idx;
    showImage(currentIdx);
    lb.hidden = false;
    lb.removeAttribute('aria-hidden');
    document.body.style.overflow = 'hidden';
    lbClose.focus();
  }

  function closeLightbox() {
    lb.hidden = true;
    lb.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    images = [];
  }

  function showImage(idx) {
    const item = images[idx];
    if (!item) return;
    lbImg.src = item.full || item.src || '';
    lbImg.alt = item.alt || '';
    if (lbCaption) lbCaption.textContent = item.caption || item.alt || '';
    lbPrev.style.display = images.length > 1 ? '' : 'none';
    lbNext.style.display = images.length > 1 ? '' : 'none';
  }

  lbClose.addEventListener('click', closeLightbox);
  lbBackdrop.addEventListener('click', closeLightbox);

  lbPrev.addEventListener('click', function () {
    currentIdx = (currentIdx - 1 + images.length) % images.length;
    showImage(currentIdx);
  });

  lbNext.addEventListener('click', function () {
    currentIdx = (currentIdx + 1) % images.length;
    showImage(currentIdx);
  });

  document.addEventListener('keydown', function (e) {
    if (lb.hidden) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') { currentIdx = (currentIdx - 1 + images.length) % images.length; showImage(currentIdx); }
    if (e.key === 'ArrowRight') { currentIdx = (currentIdx + 1) % images.length; showImage(currentIdx); }
  });

  // Bind gallery thumbnails
  galleries.forEach(function (gallery) {
    const thumbs = $$('a[data-full], a[href$=".jpg"], a[href$=".jpeg"], a[href$=".png"], a[href$=".webp"], .gallery-thumb', gallery);
    if (!thumbs.length) return;

    const items = thumbs.map(function (a) {
      const img = a.querySelector('img');
      return {
        full: a.dataset.full || a.href || (img && img.src) || '',
        src: (img && img.src) || '',
        alt: (img && img.alt) || a.dataset.caption || '',
        caption: a.dataset.caption || (img && img.alt) || '',
      };
    });

    thumbs.forEach(function (a, i) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        openLightbox(items, i);
      });
    });
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// 15. PARALLAX (performance-safe, prefers-reduced-motion aware)
// ─────────────────────────────────────────────────────────────────────────────

function initParallax() {
  // Respect user motion preference
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reducedMotion.matches) return;

  const heroes = $$('.hero-parallax, [data-parallax]');
  if (!heroes.length) return;

  let ticking = false;

  function updateParallax() {
    const scrollY = window.pageYOffset;
    heroes.forEach(function (el) {
      const speed = parseFloat(el.dataset.parallaxSpeed) || 0.4;
      const rect = el.getBoundingClientRect();
      const viewH = window.innerHeight;

      // Only update if element is near viewport
      if (rect.bottom < -viewH || rect.top > viewH * 2) return;

      const offset = (rect.top + scrollY) * speed;
      const bg = el.querySelector('.hero-bg, .parallax-bg, .hero__bg') || el;
      bg.style.transform = 'translate3d(0, ' + (offset * 0.2) + 'px, 0)';
    });
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      requestAnimationFrame(updateParallax);
      ticking = true;
    }
  }, { passive: true });

  // Initial
  updateParallax();
}

// ─────────────────────────────────────────────────────────────────────────────
// 16. LANGUAGE SWITCHER
// ─────────────────────────────────────────────────────────────────────────────

function initLanguageSwitcher() {
  const switchers = $$('.lang-switcher [data-lang], .language-switcher [data-lang]');
  if (!switchers.length) return;

  const LS_KEY = 'bvpp_lang';
  const htmlEl = document.documentElement;

  function applyLang(lang) {
    htmlEl.classList.remove('lang-fr', 'lang-en');
    htmlEl.classList.add('lang-' + lang);
    htmlEl.setAttribute('lang', lang === 'fr' ? 'fr-FR' : 'en-US');
    localStorage.setItem(LS_KEY, lang);

    // Update active state on switcher buttons
    switchers.forEach(function (btn) {
      btn.classList.toggle('active', btn.dataset.lang === lang);
      btn.setAttribute('aria-pressed', btn.dataset.lang === lang ? 'true' : 'false');
    });
  }

  // Restore saved or detect browser preference
  const saved = localStorage.getItem(LS_KEY);
  const detected = navigator.language && navigator.language.startsWith('fr') ? 'fr' : 'en';
  applyLang(saved || detected);

  switchers.forEach(function (btn) {
    btn.addEventListener('click', function () {
      applyLang(btn.dataset.lang);
    });
  });
}

// ─────────────────────────────────────────────────────────────────────────────
// BOOT — DOMContentLoaded
// ─────────────────────────────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {
  initAgeGate();
  bvppConsent.init();
  initScrollHeader();
  initMobileMenu();
  initSmoothScroll();
  initAnimateOnScroll();
  initCounterAnimation();
  initProductFilter();
  initProductTabs();
  initFaqAccordion();
  initDevisForm();
  initContactForm();
  initNewsletterForm();
  initLightbox();
  initParallax();
  initLanguageSwitcher();
});
