(() => {
  'use strict';

  const cfg = window.DOMAG_CONFIG || {};
  const strings = cfg.strings || {};

  // Single polite ARIA live announcer for validation and filter updates
  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.classList.add('visually-hidden');
  document.body.append(announcer);
  let announceTimer;

  const announce = (text, delay = 250) => {
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announceTimer = setTimeout(() => {
      announcer.textContent = text;
    }, delay);
  };

  // Fallback light-dismiss for <dialog closedby="any"> in older browsers (Safari)
  if (!('closedBy' in HTMLDialogElement.prototype)) {
    const isOutside = (e, dialog) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
      let pressedOutside = false;
      dialog.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutside(e, dialog);
      });
      dialog.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutside(e, dialog)) dialog.close();
      });
    });
  }

  // Clear dialog returnValue on close so stale choice never leaks
  document.querySelectorAll('dialog').forEach((dialog) => {
    dialog.addEventListener('close', () => {
      dialog.returnValue = '';
    });
  });

  // Polyfill popover only when missing
  if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
    const langBtn = document.getElementById('lang-toggle-btn');
    const langMenu = document.getElementById('lang-popover');
    if (langBtn && langMenu) {
      langBtn.addEventListener('click', () => {
        langMenu.classList.toggle(':popover-open');
      });
    }
  }

  // Language persistence cookie on link click
  document.querySelectorAll('.lang-option[data-lang]').forEach((link) => {
    link.addEventListener('click', () => {
      document.cookie = `domag_lang=${encodeURIComponent(link.dataset.lang)}; path=/; max-age=2592000; SameSite=Lax`;
    });
  });

  // Modal references
  const requestModal = document.getElementById('request-modal');
  const requestForm = document.getElementById('domag-request-form');
  const reqTypeInput = document.getElementById('req-type');
  const reqProductInput = document.getElementById('req-product');
  const reqFeedback = document.getElementById('req-feedback');

  const productModal = document.getElementById('product-modal');
  const productModalTitle = document.getElementById('product-modal-title');
  const productModalBody = document.getElementById('product-modal-body');

  const mobileNavDialog = document.getElementById('mobile-nav-dialog');
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  if (mobileMenuBtn && mobileNavDialog) {
    mobileMenuBtn.addEventListener('click', () => mobileNavDialog.showModal());
  }

  const openRequestModal = (type = 'Product sheets', product = '') => {
    if (!requestModal) return;
    if (reqFeedback) {
      reqFeedback.hidden = true;
      reqFeedback.textContent = '';
      reqFeedback.className = 'form-feedback';
    }
    if (reqTypeInput && type) reqTypeInput.value = type;
    if (reqProductInput && product !== undefined) reqProductInput.value = product;
    requestModal.showModal();
  };

  // Trigger buttons for Request Product Sheets / Ingredient Enquiries
  document.querySelectorAll('[data-open-request]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      openRequestModal(btn.dataset.requestType || 'Product sheets', btn.dataset.requestProduct || '');
    });
  });

  // Close buttons inside dialogs
  document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const dlg = btn.closest('dialog');
      if (dlg) dlg.close('cancel');
    });
  });

  // Render Product Modal details cleanly via DOM APIs (XSS-safe)
  const showProductModal = (item) => {
    if (!productModal || !productModalTitle || !productModalBody) return;
    productModalTitle.textContent = item.title;
    productModalBody.textContent = '';

    if (item.category_name) {
      const pill = document.createElement('span');
      pill.className = 'product-category-pill';
      pill.textContent = item.category_name;
      productModalBody.append(pill);
    }

    if (item.excerpt) {
      const p = document.createElement('p');
      p.style.marginTop = '8px';
      p.textContent = item.excerpt;
      productModalBody.append(p);
    }

    const specs = [
      [strings.active_ingredients || 'Active ingredients', item.active_ingredients],
      [strings.dosage_form || 'Dosage form', item.dosage_form],
      [strings.target_species || 'Target species', item.target_species],
      [strings.pack_sizes || 'Pack sizes', item.pack_sizes],
      [strings.ref_code || 'Reference code', item.ref_code],
      [strings.withdrawal_storage || 'Withdrawal & storage', item.withdrawal_storage],
    ].filter(([, v]) => Boolean(v));

    if (specs.length) {
      const table = document.createElement('table');
      table.className = 'spec-table';
      const tbody = document.createElement('tbody');
      specs.forEach(([label, val]) => {
        const tr = document.createElement('tr');
        const th = document.createElement('th');
        th.scope = 'row';
        th.textContent = label;
        const td = document.createElement('td');
        td.textContent = val;
        tr.append(th, td);
        tbody.append(tr);
      });
      table.append(tbody);
      productModalBody.append(table);
    }

    const actions = document.createElement('div');
    actions.className = 'dialog-actions';
    actions.style.justifyContent = 'space-between';
    actions.style.flexWrap = 'wrap';

    const pageLink = document.createElement('a');
    pageLink.className = 'btn-secondary';
    pageLink.href = item.permalink;
    pageLink.textContent = strings.full_spec_page || 'Open full product page';

    const rightBtns = document.createElement('div');
    rightBtns.style.display = 'flex';
    rightBtns.style.gap = '10px';

    if (item.sheet_pdf_url) {
      const pdfLink = document.createElement('a');
      pdfLink.className = 'btn-secondary';
      pdfLink.href = item.sheet_pdf_url;
      pdfLink.target = '_blank';
      pdfLink.rel = 'noopener';
      pdfLink.textContent = 'PDF Datasheet';
      rightBtns.append(pdfLink);
    }

    const reqBtn = document.createElement('button');
    reqBtn.type = 'button';
    reqBtn.className = 'btn-primary';
    reqBtn.textContent = strings.request_this_sheet || 'Request product sheet';
    reqBtn.addEventListener('click', () => {
      productModal.close();
      openRequestModal('Product sheets', item.title);
    });
    rightBtns.append(reqBtn);

    actions.append(pageLink, rightBtns);
    productModalBody.append(actions);
    productModal.showModal();
  };

  // Delegate clicks on product cards to show Quick View modal (preserving middle-click / Ctrl+click permalink)
  const productsGrid = document.getElementById('domag-products-grid');
  if (productsGrid) {
    productsGrid.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
      const card = e.target.closest('.product-card[data-product-json]');
      if (!card) return;
      e.preventDefault();
      try {
        const item = JSON.parse(card.dataset.productJson);
        showProductModal(item);
      } catch {
        const link = card.querySelector('a');
        if (link) window.location.href = link.href;
      }
    });
  }

  // Live Catalogue Search + Category Tile Filtering on Homepage
  const searchForm = document.getElementById('domag-search-form');
  const searchInput = document.getElementById('domag-search-input');
  const categorySelect = document.getElementById('domag-category-select');
  const statusBar = document.getElementById('catalogue-status-bar');
  const statusText = document.getElementById('catalogue-status-text');
  const resetBtn = document.getElementById('catalogue-reset-btn');
  const categoryTiles = document.querySelectorAll('.category-tile[data-category-slug]');
  const exploreBtn = document.getElementById('explore-catalogue-btn');

  const arrowSvgMarkup = () => {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 20 20');
    svg.setAttribute('width', '18');
    svg.setAttribute('height', '18');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '1.8');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');
    const p1 = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    p1.setAttribute('d', 'M3.5 10h13');
    const p2 = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    p2.setAttribute('d', 'M11.5 5l5 5-5 5');
    svg.append(p1, p2);
    return svg;
  };

  const renderProductCards = (items) => {
    if (!productsGrid) return;
    productsGrid.textContent = '';

    if (!items.length) {
      const empty = document.createElement('div');
      empty.className = 'catalogue-empty';
      const p = document.createElement('p');
      p.textContent = strings.no_products_found || 'No products match your search criteria.';
      empty.append(p);
      productsGrid.append(empty);
      return;
    }

    items.forEach((item) => {
      const article = document.createElement('article');
      article.className = 'product-card';
      article.dataset.productJson = JSON.stringify(item);

      const body = document.createElement('div');
      body.className = 'product-card-body';

      const h3 = document.createElement('h3');
      h3.className = 'product-card-title';
      const a = document.createElement('a');
      a.href = item.permalink;
      a.textContent = item.title;
      h3.append(a);
      body.append(h3);

      if (item.category_name) {
        const pill = document.createElement('span');
        pill.className = 'product-category-pill';
        pill.textContent = item.category_name;
        body.append(pill);
      }

      if (item.active_ingredients) {
        const ing = document.createElement('p');
        ing.className = 'product-ingredients';
        ing.textContent = item.active_ingredients;
        body.append(ing);
      }

      const arrow = document.createElement('span');
      arrow.className = 'product-card-arrow';
      arrow.append(arrowSvgMarkup());

      article.append(body, arrow);
      productsGrid.append(article);
    });
  };

  const syncCategoryTiles = (slug) => {
    categoryTiles.forEach((tile) => {
      tile.setAttribute('aria-pressed', tile.dataset.categorySlug === slug ? 'true' : 'false');
    });
  };

  const fetchProducts = async ({ q = '', category = '', featured = false, label = '' } = {}) => {
    if (!cfg.restProductsUrl || !productsGrid) return;
    const url = new URL(cfg.restProductsUrl, window.location.origin);
    if (q) url.searchParams.set('q', q);
    if (category) url.searchParams.set('category', category);
    if (featured) url.searchParams.set('featured', 'true');

    try {
      const res = await fetch(url.toString(), { headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      const data = await res.json();
      renderProductCards(data.items || []);

      if (statusBar && statusText) {
        if (featured && !q && !category) {
          statusBar.hidden = true;
        } else {
          statusBar.hidden = false;
          const desc = label || (q ? `“${q}”` : 'all products');
          const msg = `Showing ${data.count} product record${data.count === 1 ? '' : 's'} (${desc})`;
          statusText.textContent = msg;
          announce(msg, 120);
        }
      }
    } catch {
      // Allow native form fallback if network fails
    }
  };

  if (searchForm && productsGrid && productsGrid.dataset.homeLive === '1') {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const q = (searchInput?.value || '').trim();
      const cat = categorySelect?.value || '';
      syncCategoryTiles(cat);
      fetchProducts({ q, category: cat, featured: !q && !cat });
    });

    categoryTiles.forEach((tile) => {
      tile.addEventListener('click', () => {
        const slug = tile.dataset.categorySlug || '';
        const wasActive = tile.getAttribute('aria-pressed') === 'true';
        const nextSlug = wasActive ? '' : slug;
        if (categorySelect) categorySelect.value = nextSlug;
        if (searchInput) searchInput.value = '';
        syncCategoryTiles(nextSlug);
        fetchProducts({
          category: nextSlug,
          featured: !nextSlug,
          label: nextSlug ? tile.textContent.replace(/\s+/g, ' ').trim() : '',
        });
        document.getElementById('catalogue')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (categorySelect) categorySelect.value = '';
        syncCategoryTiles('');
        fetchProducts({ featured: true });
      });
    }

    if (exploreBtn) {
      exploreBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (searchInput) searchInput.value = '';
        if (categorySelect) categorySelect.value = '';
        syncCategoryTiles('');
        fetchProducts({ featured: false, label: strings.view_all_catalogue || 'full catalogue' });
        document.getElementById('catalogue')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }
  }

  // Accessible Post-Interaction Validation & ARIA sync (modern-web-guidance)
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
        const fd = new FormData(form);
        const payload = Object.fromEntries(fd.entries());
        const res = await fetch(cfg.restEnquiriesUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': cfg.nonce || '',
          },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Submission error');

        if (feedbackEl) {
          feedbackEl.hidden = false;
          feedbackEl.className = 'form-feedback is-success';
          feedbackEl.textContent = data.message || 'Thank you, your request has been sent.';
        }
        announce(data.message || 'Request submitted successfully.', 80);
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
          feedbackEl.textContent = err.message || 'Could not submit your request.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  });
})();
