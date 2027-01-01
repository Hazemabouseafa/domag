(() => {
  'use strict';

  const cfg = window.DOMAG_CONFIG || {};

  // Single polite ARIA live announcer for validation & updates
  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.classList.add('visually-hidden');
  document.body.append(announcer);
  let announceTimer;

  const announce = (text, delay = 200) => {
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announceTimer = setTimeout(() => {
      announcer.textContent = text;
    }, delay);
  };

  // Sticky Header scroll shading
  const siteHeader = document.getElementById('site-header');
  const updateHeaderScroll = () => {
    if (!siteHeader) return;
    siteHeader.classList.toggle('is-scrolled', window.scrollY > 36);
  };
  window.addEventListener('scroll', updateHeaderScroll, { passive: true });
  updateHeaderScroll();

  // Responsive Navbar & Nested Submenu Popovers (modern-web-guidance navbar pattern)
  const headerInner = siteHeader?.querySelector('.header-inner');
  const siteMenu = document.getElementById('site-menu');
  const dropdownItems = siteHeader ? [...siteHeader.querySelectorAll('.nav-dropdown')] : [];

  const syncNavbarLayout = () => {
    if (!siteHeader || !headerInner || !siteMenu) return;
    siteHeader.classList.add('is-measuring');
    siteHeader.classList.add('is-wide');
    dropdownItems.forEach((li) => {
      const sub = li.querySelector('.dropdown-list');
      if (sub) sub.hidden = false;
    });

    const wide = headerInner.scrollWidth <= headerInner.clientWidth && window.innerWidth > 940;
    siteHeader.classList.toggle('is-wide', wide);

    if (wide) {
      siteMenu.removeAttribute('popover');
    } else {
      siteMenu.setAttribute('popover', 'auto');
    }

    dropdownItems.forEach((li) => {
      const trigger = li.querySelector('.dropdown-trigger');
      const sub = li.querySelector('.dropdown-list');
      if (!trigger || !sub) return;
      if (wide) {
        sub.setAttribute('popover', 'auto');
        sub.hidden = false;
      } else {
        sub.removeAttribute('popover');
        sub.hidden = true;
      }
      trigger.setAttribute('aria-expanded', 'false');
    });

    requestAnimationFrame(() => siteHeader.classList.remove('is-measuring'));
  };

  if (siteHeader && headerInner) {
    const ro = new ResizeObserver(() => syncNavbarLayout());
    ro.observe(siteHeader);
    syncNavbarLayout();
  }

  // Fallback fixed placement for browsers without CSS position-area
  const supportsAnchor = CSS.supports('position-area', 'block-end');
  dropdownItems.forEach((li) => {
    const trigger = li.querySelector('.dropdown-trigger');
    const sub = li.querySelector('.dropdown-list');
    if (!trigger || !sub) return;

    let hoverPreview = false;

    sub.addEventListener('toggle', (e) => {
      const open = e.newState === 'open';
      trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open && !supportsAnchor && siteHeader.classList.contains('is-wide')) {
        const tr = trigger.getBoundingClientRect();
        const sr = sub.getBoundingClientRect();
        let top = tr.bottom + 6;
        if (top + sr.height > window.innerHeight) top = Math.max(8, tr.top - sr.height - 6);
        let left = Math.min(Math.max(8, tr.left), window.innerWidth - sr.width - 8);
        sub.style.top = `${top}px`;
        sub.style.left = `${left}px`;
      }
      if (!open) hoverPreview = false;
    });

    trigger.addEventListener('click', (e) => {
      if (!siteHeader.classList.contains('is-wide')) {
        e.preventDefault();
        const isHidden = sub.hidden;
        sub.hidden = !isHidden;
        trigger.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
      } else if (hoverPreview) {
        hoverPreview = false;
        e.preventDefault();
      }
    });

    li.addEventListener('pointerenter', (e) => {
      if (!siteHeader.classList.contains('is-wide')) return;
      if (e.pointerType === 'touch' || !window.matchMedia('(hover: hover)').matches) return;
      if (!sub.matches(':popover-open')) {
        hoverPreview = true;
        try {
          sub.showPopover({ source: trigger });
        } catch {
          sub.showPopover?.();
        }
      }
    });

    li.addEventListener('pointerleave', () => {
      if (hoverPreview && sub.matches(':popover-open')) {
        sub.hidePopover?.();
        hoverPreview = false;
      }
    });

    li.addEventListener('focusout', (e) => {
      if (siteHeader.classList.contains('is-wide') && e.relatedTarget && !li.contains(e.relatedTarget)) {
        if (sub.matches(':popover-open')) sub.hidePopover?.();
      }
    });
  });

  // Language persistence cookie
  document.querySelectorAll('.lang-toggle-link[data-lang]').forEach((link) => {
    link.addEventListener('click', () => {
      document.cookie = `domag_lang=${encodeURIComponent(link.dataset.lang)}; path=/; max-age=2592000; SameSite=Lax`;
    });
  });

  // Accessible Horizontal Carousels (modern-web-guidance carousel pattern)
  document.querySelectorAll('.domag-carousel').forEach((carousel) => {
    const track = carousel.querySelector('.carousel-track');
    const slides = track ? [...track.children] : [];
    const prevBtn = carousel.querySelector('[data-direction="previous"]');
    const nextBtn = carousel.querySelector('[data-direction="next"]');
    const markersNav = carousel.querySelector('.carousel-markers');
    const statusEl = carousel.querySelector('[role="status"]');
    if (!track || !slides.length) return;

    let currentIdx = 0;
    let lastAnnounced = 0;
    let scrollTimer;

    // Build marker buttons
    if (markersNav) {
      markersNav.textContent = '';
      slides.forEach((slide, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('aria-label', slide.dataset.markerName || `Go to slide ${idx + 1}`);
        btn.setAttribute('aria-current', idx === 0 ? 'true' : 'false');
        btn.addEventListener('click', () => scrollToSlide(idx, true));
        markersNav.append(btn);
      });
    }

    const markerButtons = markersNav ? [...markersNav.querySelectorAll('button')] : [];

    const updateActiveUI = (idx, shouldAnnounce = false) => {
      currentIdx = idx;
      markerButtons.forEach((b, i) => b.setAttribute('aria-current', i === idx ? 'true' : 'false'));
      if (shouldAnnounce && statusEl && idx !== lastAnnounced) {
        lastAnnounced = idx;
        statusEl.textContent = `Slide ${idx + 1} of ${slides.length}`;
      }
    };

    const scrollToSlide = (idx, userTriggered = true) => {
      const targetIdx = (idx + slides.length) % slides.length;
      const target = slides[targetIdx];
      if (!target) return;
      const offset = target.offsetLeft - track.offsetLeft;
      track.scrollTo({
        left: offset,
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
      });
      updateActiveUI(targetIdx, userTriggered);
    };

    if (prevBtn) prevBtn.addEventListener('click', () => scrollToSlide(currentIdx - 1, true));
    if (nextBtn) nextBtn.addEventListener('click', () => scrollToSlide(currentIdx + 1, true));

    const computeNearestSlide = () => {
      const trackLeft = track.scrollLeft + track.offsetLeft;
      let bestIdx = 0;
      let bestDist = Infinity;
      slides.forEach((s, i) => {
        const dist = Math.abs(s.offsetLeft - trackLeft);
        if (dist < bestDist) {
          bestDist = dist;
          bestIdx = i;
        }
      });
      return bestIdx;
    };

    let rafId;
    track.addEventListener('scroll', () => {
      if (!rafId) {
        rafId = requestAnimationFrame(() => {
          rafId = null;
          updateActiveUI(computeNearestSlide(), false);
        });
      }
      if (!('onscrollend' in window)) {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(() => updateActiveUI(computeNearestSlide(), true), 140);
      }
    }, { passive: true });

    if ('onscrollend' in window) {
      track.addEventListener('scrollend', () => updateActiveUI(computeNearestSlide(), true));
    }
  });

  // Native <dialog> Modals with Safari closedby fallback
  if (!('closedBy' in HTMLDialogElement.prototype)) {
    const outside = (e, dlg) => {
      const r = dlg.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    document.querySelectorAll('dialog[closedby="any"]').forEach((dlg) => {
      let downOutside = false;
      dlg.addEventListener('pointerdown', (e) => { downOutside = outside(e, dlg); });
      dlg.addEventListener('pointerup', (e) => { if (downOutside && outside(e, dlg)) dlg.close(); });
    });
  }

  document.querySelectorAll('dialog').forEach((dlg) => {
    dlg.addEventListener('close', () => { dlg.returnValue = ''; });
  });

  const requestModal = document.getElementById('request-modal');
  const reqTypeInput = document.getElementById('req-type');
  const reqProductInput = document.getElementById('req-product');
  const reqFeedback = document.getElementById('req-feedback');

  document.querySelectorAll('[data-open-request]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!requestModal) return;
      if (reqFeedback) {
        reqFeedback.hidden = true;
        reqFeedback.textContent = '';
      }
      if (reqTypeInput && btn.dataset.requestType) reqTypeInput.value = btn.dataset.requestType;
      if (reqProductInput) reqProductInput.value = btn.dataset.requestProduct || '';
      requestModal.showModal();
    });
  });

  document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('dialog')?.close('cancel');
    });
  });

  // Accessible Post-Interaction Form Validation & REST Enquiry Submission
  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
  const flagged = new WeakSet();
  const dirtyMap = new WeakMap();

  const syncFieldState = (el, forceInvalid = false) => {
    if (!el.matches?.('input, select, textarea') || el.type === 'hidden') return;
    const invalid = supportsUserInvalid
      ? (el.matches(':user-invalid') || (forceInvalid && !el.validity.valid))
      : ((dirtyMap.get(el)?.hasBlurred || forceInvalid) && !el.validity.valid);

    if (!supportsUserInvalid) {
      el.classList.toggle('user-invalid-fallback', invalid);
      el.classList.toggle('user-valid-fallback', !invalid && Boolean(dirtyMap.get(el)?.hasBlurred));
    }

    if (invalid) {
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
    }
  };

  document.querySelectorAll('.domag-form').forEach((form) => {
    form.querySelectorAll('input, select, textarea').forEach((el) => {
      if (el.type !== 'hidden') syncFieldState(el);
    });

    form.addEventListener('blur', (e) => {
      const el = e.target;
      if (!el.matches?.('input, select, textarea')) return;
      const st = dirtyMap.get(el) || { hasInteracted: false, hasBlurred: false };
      st.hasBlurred = true;
      dirtyMap.set(el, st);
      syncFieldState(el);
    }, true);

    form.addEventListener('input', (e) => {
      const el = e.target;
      if (!el.matches?.('input, select, textarea')) return;
      const st = dirtyMap.get(el) || { hasInteracted: false, hasBlurred: false };
      st.hasInteracted = true;
      dirtyMap.set(el, st);
      if (el.getAttribute('aria-invalid') === 'true' || st.hasBlurred) {
        syncFieldState(el);
      }
    });

    form.addEventListener('invalid', (e) => {
      syncFieldState(e.target, true);
    }, true);

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!form.checkValidity()) {
        const firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) {
          syncFieldState(firstInvalid, true);
          firstInvalid.focus();
        }
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      const feedbackEl = form.querySelector('.form-feedback');
      if (submitBtn) submitBtn.disabled = true;

      try {
        const payload = Object.fromEntries(new FormData(form).entries());
        const res = await fetch(cfg.restEnquiriesUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': cfg.nonce || '',
          },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Submission failed');

        if (feedbackEl) {
          feedbackEl.hidden = false;
          feedbackEl.className = 'form-feedback is-success';
          feedbackEl.textContent = data.message || 'Thank you. Your inquiry has been received.';
        }
        announce(data.message || 'Inquiry submitted successfully.', 80);
        form.reset();
        form.querySelectorAll('input, select, textarea').forEach((el) => {
          dirtyMap.delete(el);
          el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
          if (el.type !== 'hidden') syncFieldState(el);
        });
      } catch (err) {
        if (feedbackEl) {
          feedbackEl.hidden = false;
          feedbackEl.className = 'form-feedback is-error';
          feedbackEl.textContent = err.message || 'Could not submit inquiry.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  });

  // Active Ingredients (96) Filter & Search Controller (/ingredients/)
  const ingRoot = document.querySelector('[data-ing-root]');
  if (ingRoot) {
    const groupTabs = [...ingRoot.querySelectorAll('[data-ing-group]')];
    const subButtons = [...ingRoot.querySelectorAll('[data-ing-sub]')];
    const qInput = document.getElementById('ing-filter-q');
    const cards = [...ingRoot.querySelectorAll('.ing-card')];
    const countEl = document.getElementById('ing-result-count');
    const resetBtn = document.getElementById('ing-reset-btn');
    const emptyEl = document.getElementById('ing-empty-state');
    const emptyResetBtn = document.getElementById('ing-empty-reset');

    let state = {
      group: ingRoot.dataset.initialGroup || '',
      sub: ingRoot.dataset.initialSub || '',
      q: (ingRoot.dataset.initialQ || '').trim().toLowerCase(),
    };

    const applyIngredientFilters = () => {
      groupTabs.forEach((tab) => {
        const selected = tab.dataset.ingGroup === state.group;
        tab.setAttribute('aria-selected', selected ? 'true' : 'false');
        tab.setAttribute('tabindex', selected ? '0' : '-1');
      });

      subButtons.forEach((btn) => {
        const subGroup = btn.dataset.subGroup || '';
        const visibleForGroup = !state.group || !subGroup || subGroup === state.group;
        btn.hidden = !visibleForGroup;
        btn.classList.toggle('is-active', btn.dataset.ingSub === state.sub);
      });

      let visible = 0;
      cards.forEach((card) => {
        const matchGroup = !state.group || card.dataset.group === state.group;
        const matchSub = !state.sub || card.dataset.sub === state.sub;
        const matchQ = !state.q || (card.dataset.search || '').includes(state.q);
        const show = matchGroup && matchSub && matchQ;
        card.hidden = !show;
        if (show) visible += 1;
      });

      if (countEl) {
        countEl.textContent = visible === cards.length
          ? `Showing all ${cards.length} DOMAG ingredients`
          : `Showing ${visible} of ${cards.length} DOMAG ingredients`;
      }
      const isFiltered = Boolean(state.group || state.sub || state.q);
      if (resetBtn) resetBtn.hidden = !isFiltered;
      if (emptyEl) emptyEl.hidden = visible > 0;
    };

    groupTabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => {
        state.group = tab.dataset.ingGroup || '';
        if (state.sub) {
          const activeSubBtn = subButtons.find((b) => b.dataset.ingSub === state.sub);
          if (activeSubBtn && state.group && activeSubBtn.dataset.subGroup !== state.group) {
            state.sub = '';
          }
        }
        applyIngredientFilters();
        tab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      });

      tab.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        e.preventDefault();
        const dir = document.documentElement.dir === 'rtl' ? -1 : 1;
        const delta = e.key === 'ArrowRight' ? dir : -dir;
        const nextTab = groupTabs[(idx + delta + groupTabs.length) % groupTabs.length];
        nextTab.focus();
        nextTab.click();
      });
    });

    subButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        state.sub = btn.dataset.ingSub || '';
        applyIngredientFilters();
      });
    });

    if (qInput) {
      qInput.addEventListener('input', () => {
        state.q = qInput.value.trim().toLowerCase();
        applyIngredientFilters();
      });
    }

    const resetAllIng = () => {
      state = { group: '', sub: '', q: '' };
      if (qInput) qInput.value = '';
      applyIngredientFilters();
    };
    if (resetBtn) resetBtn.addEventListener('click', resetAllIng);
    if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetAllIng);

    applyIngredientFilters();
  }

  // Interactive Distribution Map & Region Tabs Controller (/distribution/)
  const distRoot = document.querySelector('[data-dist-root]');
  if (distRoot) {
    const regionTabs = [...distRoot.querySelectorAll('[data-dist-region]')];
    const mapPins = [...distRoot.querySelectorAll('[data-country-pin]')];
    const countryBtns = [...distRoot.querySelectorAll('[data-country-item]')];
    const regionCards = [...distRoot.querySelectorAll('[data-region-card]')];
    const badgeEl = document.getElementById('dist-spotlight-badge');
    const titleEl = document.getElementById('dist-spotlight-title');
    const distReqBtn = document.getElementById('dist-request-btn');

    let activeRegion = 'all';
    let activeCountry = '';

    const renderDistributionState = () => {
      regionTabs.forEach((tab) => {
        const selected = tab.dataset.distRegion === activeRegion;
        tab.setAttribute('aria-selected', selected ? 'true' : 'false');
        tab.setAttribute('tabindex', selected ? '0' : '-1');
      });

      regionCards.forEach((card) => {
        const reg = card.dataset.regionCard;
        const dim = activeRegion !== 'all' && reg !== activeRegion;
        card.classList.toggle('is-dimmed', dim);
        card.classList.toggle('is-highlighted', activeRegion !== 'all' && reg === activeRegion);
      });

      mapPins.forEach((pin) => {
        const inReg = activeRegion === 'all' || pin.dataset.region === activeRegion;
        const isCurrent = pin.dataset.countryPin === activeCountry;
        pin.classList.toggle('is-dimmed', !inReg);
        pin.classList.toggle('is-selected', isCurrent);
        pin.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
      });

      countryBtns.forEach((btn) => {
        const isCurrent = btn.dataset.countryItem === activeCountry;
        btn.classList.toggle('is-selected', isCurrent);
        btn.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
      });

      const currentPin = activeCountry ? mapPins.find((p) => p.dataset.countryPin === activeCountry) : null;
      if (currentPin && badgeEl && titleEl) {
        badgeEl.textContent = currentPin.dataset.regionName || 'Export Market';
        badgeEl.style.backgroundColor = currentPin.dataset.regionColor || '#005CAC';
        titleEl.textContent = `The Netherlands (DOMAG factory) → ${currentPin.dataset.countryName}`;
        if (distReqBtn) {
          distReqBtn.dataset.requestProduct = `Distribution Inquiry — ${currentPin.dataset.countryName}`;
        }
      } else if (badgeEl && titleEl) {
        const tab = regionTabs.find((t) => t.dataset.distRegion === activeRegion);
        badgeEl.textContent = 'DOMAG factory · The Netherlands';
        badgeEl.style.backgroundColor = '';
        titleEl.textContent = activeRegion === 'all'
          ? 'All 25 export destinations active — click any country pin or name to highlight route'
          : `${tab ? tab.textContent.trim() : activeRegion} — select any country for export inquiry`;
        if (distReqBtn) {
          distReqBtn.dataset.requestProduct = activeRegion === 'all' ? '' : (tab ? tab.textContent.trim() : '');
        }
      }
    };

    regionTabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => {
        activeRegion = tab.dataset.distRegion || 'all';
        if (activeCountry) {
          const pin = mapPins.find((p) => p.dataset.countryPin === activeCountry);
          if (pin && activeRegion !== 'all' && pin.dataset.region !== activeRegion) {
            activeCountry = '';
          }
        }
        renderDistributionState();
        tab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      });

      tab.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        e.preventDefault();
        const dir = document.documentElement.dir === 'rtl' ? -1 : 1;
        const delta = e.key === 'ArrowRight' ? dir : -dir;
        const nextTab = regionTabs[(idx + delta + regionTabs.length) % regionTabs.length];
        nextTab.focus();
        nextTab.click();
      });
    });

    const selectCountry = (slug, region) => {
      if (activeCountry === slug) {
        activeCountry = '';
      } else {
        activeCountry = slug;
        if (activeRegion !== 'all' && region && region !== activeRegion) {
          activeRegion = region;
        }
      }
      renderDistributionState();
    };

    mapPins.forEach((pin) => {
      pin.addEventListener('click', () => selectCountry(pin.dataset.countryPin, pin.dataset.region));
    });
    countryBtns.forEach((btn) => {
      btn.addEventListener('click', () => selectCountry(btn.dataset.countryItem, btn.dataset.region));
    });

    renderDistributionState();
  }
})();
