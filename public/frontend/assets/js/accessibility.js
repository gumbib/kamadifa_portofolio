/**
 * Accessibility Widget
 * Provides comprehensive accessibility features for disabled visitors.
 * Settings are persisted in localStorage.
 */
(function () {
  'use strict';

  const STORAGE_KEY = 'a11y_settings';
  const HIDDEN_KEY  = 'a11y_hidden';

  // Default settings
  const defaults = {
    epilepsySafe: false,
    visuallyImpaired: false,
    cognitive: false,
    adhd: false,
    blindness: false,
    textSize: 0,      // 0 = default, -1 to +4
    textSpacing: 0,    // 0 = default, 1-3
    lineHeight: 0,     // 0 = default, 1-3
    highContrast: false,
    saturation: 'default', // default, high, low, mono
    highlightLinks: false,
    bigCursor: false,
    readingGuide: false,
    contentScale: 0,      // -3 to +4
    textMagnifier: false,
    readableFont: false,
    dyslexia: false,
    highlightTitles: false,
    textAlign: 'default'   // default, left, center, right
  };

  let settings = {};
  let panel, overlay, readingGuideEl;

  // --- Helpers ---
  function load() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      settings = saved ? Object.assign({}, defaults, JSON.parse(saved)) : Object.assign({}, defaults);
    } catch (e) {
      settings = Object.assign({}, defaults);
    }
  }

  function save() {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
    } catch (e) { /* silent */ }
  }

  function isHidden() {
    try {
      return localStorage.getItem(HIDDEN_KEY) === 'true';
    } catch (e) {
      return false;
    }
  }

  // --- Apply all settings to DOM ---
  function applyAll() {
    const body = document.body;

    // Remove all accessibility classes
    const classes = body.className.split(' ').filter(function(c) {
      return c.indexOf('a11y-') !== 0;
    });
    body.className = classes.join(' ');

    // Modes
    if (settings.epilepsySafe) body.classList.add('a11y-epilepsy-safe');
    if (settings.visuallyImpaired) body.classList.add('a11y-visually-impaired');
    if (settings.cognitive) body.classList.add('a11y-cognitive');
    if (settings.adhd) body.classList.add('a11y-adhd');
    if (settings.blindness) body.classList.add('a11y-blindness');

    // Text size (mapped to css class level)
    var textLevel = 2 + settings.textSize; // default=2 (100%)
    if (textLevel < 1) textLevel = 1;
    if (textLevel > 6) textLevel = 6;
    if (settings.textSize !== 0) body.classList.add('a11y-text-' + textLevel);

    // Text spacing
    if (settings.textSpacing > 0) body.classList.add('a11y-spacing-' + Math.min(settings.textSpacing, 4));

    // Line height
    if (settings.lineHeight > 0) body.classList.add('a11y-lineheight-' + Math.min(settings.lineHeight, 4));

    // High contrast
    if (settings.highContrast) body.classList.add('a11y-high-contrast');

    // Saturation
    if (settings.saturation !== 'default') body.classList.add('a11y-saturation-' + settings.saturation);

    // Highlight links
    if (settings.highlightLinks) body.classList.add('a11y-highlight-links');

    // Big cursor
    if (settings.bigCursor) body.classList.add('a11y-big-cursor');

    // Reading guide
    if (settings.readingGuide) {
      body.classList.add('a11y-reading-guide-on');
    }

    // Content scaling
    var scaleLevel = 4 + settings.contentScale; // 0 maps to no class, -3=1, +4=7
    if (settings.contentScale !== 0 && scaleLevel >= 1 && scaleLevel <= 7) {
      body.classList.add('a11y-scale-' + scaleLevel);
    }

    // Text magnifier
    if (settings.textMagnifier) body.classList.add('a11y-text-magnifier');

    // Readable font
    if (settings.readableFont) body.classList.add('a11y-readable-font');

    // Dyslexia
    if (settings.dyslexia) body.classList.add('a11y-dyslexia');

    // Highlight titles
    if (settings.highlightTitles) body.classList.add('a11y-highlight-titles');

    // Text alignment
    if (settings.textAlign !== 'default') body.classList.add('a11y-align-' + settings.textAlign);

    // Update UI controls
    syncUI();
    save();
  }

  // --- Sync UI controls to match current settings ---
  function syncUI() {
    if (!panel) return;

    setSwitch('a11y-sw-epilepsy', settings.epilepsySafe);
    setSwitch('a11y-sw-visual', settings.visuallyImpaired);
    setSwitch('a11y-sw-cognitive', settings.cognitive);
    setSwitch('a11y-sw-adhd', settings.adhd);
    setSwitch('a11y-sw-blindness', settings.blindness);
    setSwitch('a11y-sw-contrast', settings.highContrast);
    setSwitch('a11y-sw-links', settings.highlightLinks);
    setSwitch('a11y-sw-cursor', settings.bigCursor);
    setSwitch('a11y-sw-guide', settings.readingGuide);

    // Steppers
    setStepperDisplay('a11y-val-textsize', settings.textSize);
    setStepperDisplay('a11y-val-spacing', settings.textSpacing);
    setStepperDisplay('a11y-val-lineheight', settings.lineHeight);

    // Saturation segments
    var segBtns = panel.querySelectorAll('[data-saturation]');
    for (var i = 0; i < segBtns.length; i++) {
      segBtns[i].classList.remove('active');
      if (segBtns[i].getAttribute('data-saturation') === settings.saturation) {
        segBtns[i].classList.add('active');
      }
    }

    // Readable Experience
    setSwitch('a11y-sw-magnifier', settings.textMagnifier);
    setSwitch('a11y-sw-readable-font', settings.readableFont);
    setSwitch('a11y-sw-dyslexia', settings.dyslexia);
    setSwitch('a11y-sw-highlight-titles', settings.highlightTitles);

    // Content scale display
    var scaleEl = document.getElementById('a11y-val-scale');
    if (scaleEl) {
      scaleEl.textContent = settings.contentScale === 0 ? 'Default' : ((settings.contentScale > 0 ? '+' : '') + (settings.contentScale * 5) + '%');
    }

    // Alignment segments
    var alignBtns = panel.querySelectorAll('[data-align]');
    for (var j = 0; j < alignBtns.length; j++) {
      alignBtns[j].classList.remove('active');
      if (alignBtns[j].getAttribute('data-align') === settings.textAlign) {
        alignBtns[j].classList.add('active');
      }
    }
  }

  function setSwitch(id, value) {
    var el = document.getElementById(id);
    if (el) el.checked = value;
  }

  function setStepperDisplay(id, value) {
    var el = document.getElementById(id);
    if (el) el.textContent = (value > 0 ? '+' : '') + value;
  }

  // --- Open / Close panel ---
  function openPanel() {
    if (panel) panel.classList.add('active');
    if (overlay) overlay.classList.add('active');
  }

  function closePanel() {
    if (panel) panel.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
  }

  // --- Reset ---
  function resetSettings() {
    settings = Object.assign({}, defaults);
    applyAll();
  }

  // --- Hide forever ---
  function hideForever() {
    try {
      localStorage.setItem(HIDDEN_KEY, 'true');
    } catch (e) { /* silent */ }
    var btn = document.getElementById('a11y-trigger');
    if (btn) btn.classList.add('a11y-hidden');
    closePanel();
    resetSettings();
  }

  // --- Reading guide mouse tracking ---
  function initReadingGuide() {
    readingGuideEl = document.querySelector('.a11y-reading-guide');
    document.addEventListener('mousemove', function (e) {
      if (readingGuideEl && settings.readingGuide) {
        readingGuideEl.style.top = (e.clientY - 6) + 'px';
      }
    });
  }

  // --- Bind events ---
  function bindEvents() {
    // Open button
    var trigger = document.getElementById('a11y-trigger');
    if (trigger) {
      trigger.addEventListener('click', openPanel);
    }

    // Close
    var closeBtn = document.getElementById('a11y-close');
    if (closeBtn) closeBtn.addEventListener('click', closePanel);
    if (overlay) overlay.addEventListener('click', closePanel);

    // Keyboard: Escape to close
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closePanel();
    });

    // Mode toggles
    bindSwitch('a11y-sw-epilepsy', 'epilepsySafe');
    bindSwitch('a11y-sw-visual', 'visuallyImpaired');
    bindSwitch('a11y-sw-cognitive', 'cognitive');
    bindSwitch('a11y-sw-adhd', 'adhd');
    bindSwitch('a11y-sw-blindness', 'blindness');
    bindSwitch('a11y-sw-contrast', 'highContrast');
    bindSwitch('a11y-sw-links', 'highlightLinks');
    bindSwitch('a11y-sw-cursor', 'bigCursor');
    bindSwitch('a11y-sw-guide', 'readingGuide');

    // Steppers
    bindStepper('a11y-textsize-minus', 'a11y-textsize-plus', 'textSize', -1, 4);
    bindStepper('a11y-spacing-minus', 'a11y-spacing-plus', 'textSpacing', 0, 4);
    bindStepper('a11y-lineheight-minus', 'a11y-lineheight-plus', 'lineHeight', 0, 4);

    // Saturation segments
    var segBtns = panel.querySelectorAll('[data-saturation]');
    for (var i = 0; i < segBtns.length; i++) {
      segBtns[i].addEventListener('click', function () {
        settings.saturation = this.getAttribute('data-saturation');
        applyAll();
      });
    }

    // Footer buttons
    var resetBtn = document.getElementById('a11y-reset');
    if (resetBtn) resetBtn.addEventListener('click', resetSettings);

    var hideBtn = document.getElementById('a11y-hide');
    if (hideBtn) hideBtn.addEventListener('click', hideForever);

    // Readable Experience toggles
    bindSwitch('a11y-sw-magnifier', 'textMagnifier');
    bindSwitch('a11y-sw-readable-font', 'readableFont');
    bindSwitch('a11y-sw-dyslexia', 'dyslexia');
    bindSwitch('a11y-sw-highlight-titles', 'highlightTitles');

    // Content scaling stepper
    bindStepper('a11y-scale-minus', 'a11y-scale-plus', 'contentScale', -3, 4);

    // Text alignment segments
    var alignBtns = panel.querySelectorAll('[data-align]');
    for (var j = 0; j < alignBtns.length; j++) {
      alignBtns[j].addEventListener('click', function () {
        settings.textAlign = this.getAttribute('data-align');
        applyAll();
      });
    }
  }

  function bindSwitch(id, key) {
    var el = document.getElementById(id);
    if (el) {
      el.addEventListener('change', function () {
        settings[key] = this.checked;
        applyAll();
      });
    }
  }

  function bindStepper(minusId, plusId, key, min, max) {
    var minusBtn = document.getElementById(minusId);
    var plusBtn = document.getElementById(plusId);

    if (minusBtn) {
      minusBtn.addEventListener('click', function () {
        if (settings[key] > min) {
          settings[key]--;
          applyAll();
        }
      });
    }
    if (plusBtn) {
      plusBtn.addEventListener('click', function () {
        if (settings[key] < max) {
          settings[key]++;
          applyAll();
        }
      });
    }
  }

  // --- Blindness mode: add ARIA enhancements ---
  function enhanceARIA() {
    if (!settings.blindness) return;

    // Add role=main to <main> if missing
    var main = document.querySelector('main');
    if (main && !main.getAttribute('role')) main.setAttribute('role', 'main');

    // Add role=navigation to nav
    var navs = document.querySelectorAll('nav');
    for (var i = 0; i < navs.length; i++) {
      if (!navs[i].getAttribute('role')) navs[i].setAttribute('role', 'navigation');
    }

    // Ensure images have alt text
    var imgs = document.querySelectorAll('img:not([alt])');
    for (var j = 0; j < imgs.length; j++) {
      imgs[j].setAttribute('alt', 'Gambar');
    }
  }

  // --- Init ---
  function init() {
    // Check if hidden forever
    if (isHidden()) {
      var trigger = document.getElementById('a11y-trigger');
      if (trigger) trigger.classList.add('a11y-hidden');
      return;
    }

    panel = document.getElementById('a11y-panel');
    overlay = document.getElementById('a11y-overlay');

    load();
    bindEvents();
    initReadingGuide();
    applyAll();
    enhanceARIA();
  }

  // Run when DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
