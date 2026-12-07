/* Bali Purnama 99 — frontend interactions */
(function () {
  'use strict';

  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

  /* ---------- header scroll ---------- */
  const header = $('.site-header');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- hamburger nav ---------- */
  const navToggle = $('.nav-toggle');
  if (navToggle) {
    const closeNav = () => {
      document.body.classList.remove('nav-open');
      navToggle.setAttribute('aria-expanded', 'false');
    };
    const openNav = () => {
      document.body.classList.add('nav-open');
      navToggle.setAttribute('aria-expanded', 'true');
      const firstLink = $('.nav__link');
      if (firstLink) firstLink.focus({ preventScroll: true });
    };

    navToggle.addEventListener('click', () => {
      if (document.body.classList.contains('nav-open')) {
        closeNav();
      } else {
        openNav();
      }
    });

    const backdrop = $('.nav-backdrop');
    if (backdrop) backdrop.addEventListener('click', closeNav);

    const navClose = $('.nav-close');
    if (navClose) navClose.addEventListener('click', closeNav);

    $$('.nav a').forEach((a) => a.addEventListener('click', closeNav));

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeNav();
    });
  }

  /* ---------- flash messages ---------- */
  $$('.flash').forEach((flash) => {
    const close = $('.flash__close', flash);
    if (close) close.addEventListener('click', () => flash.remove());
    window.setTimeout(() => {
      flash.style.transition = 'opacity .3s, transform .3s';
      flash.style.opacity = '0';
      flash.style.transform = 'translateY(-6px)';
      window.setTimeout(() => flash.remove(), 320);
    }, 6500);
  });

  /* ---------- reveal on scroll ---------- */
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    $$('[data-reveal]').forEach((el) => observer.observe(el));
  } else {
    $$('[data-reveal]').forEach((el) => el.classList.add('is-visible'));
  }

  /* ---------- search form swap ---------- */
  const swap = $('.search-card__swap');
  if (swap) {
    swap.addEventListener('click', () => {
      const form = swap.closest('form');
      if (!form) return;
      const origin = $('[name="origin"]', form);
      const destination = $('[name="destination"]', form);
      if (origin && destination) {
        const tmp = origin.value;
        origin.value = destination.value;
        destination.value = tmp;
      }
    });
  }

  /* ---------- booking search: destination filter ---------- */
  $$('[data-route-source]').forEach((originSelect) => {
    const form = originSelect.closest('form');
    if (!form) return;
    const destSelect = $('[name="destination"]', form);
    if (!destSelect) return;
    const allOptions = Array.from(destSelect.options).map((opt) => ({ value: opt.value, text: opt.text }));
    const filter = () => {
      const current = destSelect.value;
      const origin = originSelect.value;
      destSelect.innerHTML = '';
      const placeholder = new Option('Pilih tujuan', '');
      destSelect.add(placeholder);
      allOptions.forEach((opt) => {
        if (!opt.value) return;
        if (!origin || opt.value !== origin) destSelect.add(new Option(opt.text, opt.value));
      });
      if (current) destSelect.value = current;
    };
    originSelect.addEventListener('change', filter);
    filter();
  });

  /* ---------- seat selection ---------- */
  const seatMap = $('[data-seat-map]');
  if (seatMap) {
    const required = parseInt(seatMap.dataset.required || '1', 10);
    const seats = $$('.seat:not(.is-booked)', seatMap);
    const selected = new Set();
    const selectedLabel = $('#selectedSeats');
    const countLabel = $('#seatCount');
    const priceLabel = $('#summaryTotal');
    const perSeat = parseInt(seatMap.dataset.price || '0', 10);
    const continueBtn = $('#continueBooking');
    const scheduleId = seatMap.dataset.schedule;
    const date = seatMap.dataset.date;

    const money = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
    const update = () => {
      const list = Array.from(selected).sort((a, b) => Number(a) - Number(b));
      if (selectedLabel) selectedLabel.textContent = list.length ? list.join(', ') : 'Belum dipilih';
      if (countLabel) countLabel.textContent = String(list.length);
      if (priceLabel) priceLabel.textContent = money(list.length * perSeat);
      $$('.seat', seatMap).forEach((seat) => {
        const isSelected = selected.has(seat.dataset.seat);
        seat.classList.toggle('is-selected', isSelected);
        seat.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
      });
      if (continueBtn) {
        const ready = list.length === required;
        continueBtn.classList.toggle('is-disabled', !ready);
        continueBtn.setAttribute('aria-disabled', ready ? 'false' : 'true');
        continueBtn.href = ready
          ? continueBtn.dataset.base + '&seats=' + encodeURIComponent(list.join(','))
          : '#';
      }
      const note = $('#seatNote');
      if (note) {
        note.innerHTML = list.length === required
          ? 'Kursi siap. Lanjutkan untuk mengisi data penumpang.'
          : 'Pilih <strong>' + (required - list.length) + '</strong> kursi lagi untuk melanjutkan.';
      }
    };

    seats.forEach((seat) => {
      seat.addEventListener('click', () => {
        const code = seat.dataset.seat;
        if (selected.has(code)) {
          selected.delete(code);
        } else {
          if (selected.size >= required) {
            const first = Array.from(selected)[0];
            selected.delete(first);
          }
          selected.add(code);
        }
        update();
      });
    });
    if (continueBtn) {
      continueBtn.addEventListener('click', (event) => {
        if (continueBtn.getAttribute('aria-disabled') === 'true') {
          event.preventDefault();
        }
      });
    }
    update();
  }

  /* ---------- package quote ---------- */
  const quoteForm = $('[data-quote-form]');
  if (quoteForm) {
    const routeSelect = $('[name="route_id"]', quoteForm);
    const weightInput = $('[name="weight_kg"]', quoteForm);
    const serviceSelect = $('[name="service"]', quoteForm);
    const priceEl = $('#quotePrice');
    const detailEl = $('#quoteDetail');
    const etaEl = $('#quoteEta');
    const money = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    const calculate = () => {
      if (!routeSelect || !priceEl) return;
      const option = routeSelect.options[routeSelect.selectedIndex];
      if (!option || !option.value) {
        priceEl.textContent = 'Rp 0';
        if (detailEl) detailEl.textContent = 'Pilih rute untuk melihat estimasi biaya.';
        if (etaEl) etaEl.textContent = '—';
        return;
      }
      const base = parseFloat(option.dataset.base || '0');
      const perKg = parseFloat(option.dataset.perKg || '0');
      const minWeight = parseFloat(option.dataset.minWeight || '1');
      const weight = Math.max(parseFloat(weightInput && weightInput.value) || minWeight, minWeight);
      const multiplier = serviceSelect && serviceSelect.value === 'express' ? 1.5 : 1;
      const raw = (base + perKg * weight) * multiplier;
      const cost = Math.max(5000, Math.ceil(raw / 500) * 500);
      priceEl.textContent = money(cost);
      if (detailEl) detailEl.textContent = 'Tarif dasar ' + money(base) + ' + ' + money(perKg) + '/kg × ' + weight + ' kg' + (multiplier > 1 ? ' (express +50%)' : '');
      if (etaEl) etaEl.textContent = option.dataset.days || '1 hari';
    };
    [routeSelect, weightInput, serviceSelect].forEach((el) => el && el.addEventListener('input', calculate));
    calculate();
  }

  /* ---------- gallery filter ---------- */
  const filterPills = $$('[data-gallery-filter]');
  if (filterPills.length) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        filterPills.forEach((p) => p.classList.remove('is-active'));
        pill.classList.add('is-active');
        const value = pill.dataset.galleryFilter;
        $$('[data-gallery-item]').forEach((item) => {
          item.style.display = value === 'all' || item.dataset.galleryItem === value ? '' : 'none';
        });
      });
    });
  }

  /* ---------- copy to clipboard ---------- */
  $$('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
      const value = button.dataset.copy;
      try {
        await navigator.clipboard.writeText(value);
        const original = button.innerHTML;
        button.innerHTML = 'Tersalin!';
        window.setTimeout(() => { button.innerHTML = original; }, 1600);
      } catch (e) {
        window.prompt('Salin kode berikut:', value);
      }
    });
  });

  /* ---------- print ---------- */
  $$('[data-print]').forEach((button) => button.addEventListener('click', () => window.print()));

  /* ---------- admin sidebar ---------- */
  const adminToggle = $('.admin-menu-toggle');
  if (adminToggle) {
    adminToggle.addEventListener('click', () => document.body.classList.toggle('admin-nav-open'));
    const backdrop = $('.admin-sidebar-backdrop');
    if (backdrop) backdrop.addEventListener('click', () => document.body.classList.remove('admin-nav-open'));
  }

  /* ---------- confirm forms ---------- */
  $$('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm || 'Yakin ingin melanjutkan?')) {
        event.preventDefault();
      }
    });
  });

  /* ---------- auto slug ---------- */
  $$('[data-slug-source]').forEach((slugInput) => {
    const source = $(slugInput.dataset.slugSource);
    if (!source) return;
    let touched = slugInput.value.trim() !== '';
    slugInput.addEventListener('input', () => { touched = true; });
    source.addEventListener('input', () => {
      if (touched) return;
      slugInput.value = source.value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    });
  });

  /* ---------- password visibility ---------- */
  $$('[data-password-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
      const input = $(toggle.dataset.passwordToggle);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  });
})();
