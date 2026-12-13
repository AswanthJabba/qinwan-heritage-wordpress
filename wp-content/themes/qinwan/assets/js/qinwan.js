/**
 * Qinwan Heritage interactive behaviors:
 * - Sticky header state
 * - Mobile drawer accessibility & focus handling
 * - Reserve Now modal & WordPress AJAX form submissions
 * - Video Storyboard modal (Slide 43)
 * - Unit collection filtering & Neighborhood category filter
 * - Progressive reveal observer
 */
(function () {
  'use strict';

  const header = document.getElementById('qw-header');
  const toggleBtn = document.getElementById('qw-menu-toggle');
  const drawer = document.getElementById('qw-mobile-drawer');
  const drawerClose = document.getElementById('qw-drawer-close');
  const reserveModal = document.getElementById('qw-reserve-modal');
  const videoModal = document.getElementById('qw-video-modal');

  // Sticky Header scroll detection
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 36);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Mobile Drawer
  function setDrawer(open) {
    if (!drawer || !toggleBtn) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (toggleBtn) toggleBtn.addEventListener('click', () => setDrawer(true));
  if (drawerClose) drawerClose.addEventListener('click', () => setDrawer(false));

  // Modal helpers
  function openModal(modal) {
    if (!modal) return;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeAllModals() {
    [reserveModal, videoModal].forEach((m) => {
      if (m) {
        m.classList.remove('is-open');
        m.setAttribute('aria-hidden', 'true');
      }
    });
    if (!drawer || !drawer.classList.contains('is-open')) {
      document.body.style.overflow = '';
    }
  }

  document.querySelectorAll('[data-close-modal]').forEach((el) => {
    el.addEventListener('click', closeAllModals);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAllModals();
      setDrawer(false);
    }
  });

  // Wire Reserve Now triggers (buttons & WP menu item .qw-nav-reserve a)
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-open-reserve], .qw-nav-reserve a');
    if (trigger) {
      e.preventDefault();
      setDrawer(false);
      const unitSelect = document.getElementById('qw-m-unit');
      const preset = trigger.getAttribute('data-unit');
      if (unitSelect && preset) {
        for (const opt of unitSelect.options) {
          if (opt.value.includes(preset)) {
            opt.selected = true;
            break;
          }
        }
      }
      openModal(reserveModal);
    }
  });

  // Ensure WP menu Download Brochure item gets download attribute
  document.querySelectorAll('.qw-nav-brochure a').forEach((a) => {
    a.setAttribute('download', 'Qinwan-Digital-Brochure.pdf');
    a.setAttribute('target', '_blank');
    a.setAttribute('rel', 'noopener');
  });

  // Slide 43 Video Storyboard Modal (delegated so both inner Play button and card work seamlessly)
  document.addEventListener('click', (e) => {
    const card = e.target.closest('[data-video-story]');
    if (!card || !videoModal) return;
    const title = card.getAttribute('data-video-title') || '';
    const desc = card.getAttribute('data-video-desc') || '';
    const img = card.getAttribute('data-video-img') || '';
    const eyebrow = card.getAttribute('data-video-eyebrow') || 'QINWAN FILM';
    const titleEl = document.getElementById('qw-video-title');
    const descEl = document.getElementById('qw-video-desc');
    const frameEl = document.getElementById('qw-video-frame');
    const eyeEl = document.getElementById('qw-video-eyebrow');
    if (titleEl) titleEl.textContent = title;
    if (descEl) descEl.textContent = desc;
    if (eyeEl) eyeEl.textContent = eyebrow;
    if (frameEl && img) {
      frameEl.src = img;
      frameEl.alt = title;
    }
    openModal(videoModal);
  });

  // Interactive Tabs (Units / Location filters)
  document.querySelectorAll('[data-filter-group]').forEach((group) => {
    const buttons = group.querySelectorAll('[data-filter-val]');
    const targetSel = group.getAttribute('data-filter-group');
    const items = document.querySelectorAll(targetSel);
    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        buttons.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        const val = btn.getAttribute('data-filter-val');
        items.forEach((item) => {
          const cat = item.getAttribute('data-filter-cat') || '';
          item.style.display = (val === 'all' || cat === val) ? '' : 'none';
        });
      });
    });
  });

  // WordPress AJAX Form Submissions
  document.querySelectorAll('[data-qinwan-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const statusEl = form.querySelector('.qw-form-status');
      const submitBtn = form.querySelector('button[type="submit"]');
      const labelEl = submitBtn ? submitBtn.querySelector('.qw-btn-label') : null;
      const origText = labelEl ? labelEl.textContent : '';

      if (submitBtn) submitBtn.disabled = true;
      if (labelEl) labelEl.textContent = 'Submitting...';
      if (statusEl) {
        statusEl.className = 'qw-form-status';
        statusEl.textContent = '';
      }

      try {
        const fd = new FormData(form);
        fd.append('action', 'qinwan_submit_inquiry');
        fd.append('nonce', (window.qinwanConfig && window.qinwanConfig.nonce) || '');

        const res = await fetch((window.qinwanConfig && window.qinwanConfig.ajaxUrl) || '/wp-admin/admin-ajax.php', {
          method: 'POST',
          body: fd,
        });
        const data = await res.json();
        if (data && data.success) {
          if (statusEl) {
            statusEl.className = 'qw-form-status is-success';
            statusEl.textContent = data.data.message;
          }
          form.reset();
        } else {
          throw new Error((data && data.data && data.data.message) || 'Submission error.');
        }
      } catch (err) {
        if (statusEl) {
          statusEl.className = 'qw-form-status is-error';
          statusEl.textContent = err.message || 'Please email sales@qinwan.sa directly.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (labelEl) labelEl.textContent = origText;
      }
    });
  });

  // Chapter navigator scrollspy (Madinah and other long editorial pages)
  const chapterLinks = Array.from(document.querySelectorAll('.qw-chapter-scroll a[href^="#"]'));
  if (chapterLinks.length && 'IntersectionObserver' in window) {
    const byId = new Map();
    chapterLinks.forEach((a) => {
      const target = document.getElementById(a.getAttribute('href').slice(1));
      if (target) byId.set(target, a);
    });
    const spy = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const link = byId.get(entry.target);
          if (!link) return;
          chapterLinks.forEach((l) => l.classList.toggle('is-active', l === link));
          const bar = link.parentElement;
          if (bar && bar.scrollWidth > bar.clientWidth) {
            bar.scrollTo({ left: link.offsetLeft - 24, behavior: 'smooth' });
          }
        });
      },
      { rootMargin: '-45% 0px -50% 0px' }
    );
    byId.forEach((_, section) => spy.observe(section));
  }

  // Scroll Reveal Observer (immediately show above-the-fold items)
  const reveals = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -40px 0px', threshold: 0.08 }
    );
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }
})();
