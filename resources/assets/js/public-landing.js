/**
 * COFTRACE public landing interactions
 */
document.addEventListener('DOMContentLoaded', function () {
  const nav = document.getElementById('lpNav');
  const navMenu = document.getElementById('lpNavMenu');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.body.classList.add('lp-js');

  const onScroll = () => {
    if (!nav) {
      return;
    }
    nav.classList.toggle('is-scrolled', window.scrollY > 24);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function (event) {
      const href = this.getAttribute('href');
      if (!href || href === '#') {
        return;
      }
      const target = document.querySelector(href);
      if (!target) {
        return;
      }
      event.preventDefault();
      const navHeight = nav ? nav.offsetHeight : 0;
      const top = target.getBoundingClientRect().top + window.scrollY - navHeight - 16;
      window.scrollTo({ top: Math.max(0, top), behavior: reduceMotion ? 'auto' : 'smooth' });
      if (navMenu && navMenu.classList.contains('show') && window.bootstrap?.Collapse) {
        window.bootstrap.Collapse.getOrCreateInstance(navMenu).hide();
      }
    });
  });

  const hideMobileNav = () => {
    if (navMenu && navMenu.classList.contains('show') && window.bootstrap?.Collapse) {
      window.bootstrap.Collapse.getOrCreateInstance(navMenu).hide();
    }
  };

  document.addEventListener('click', (event) => {
    const navLink = event.target.closest?.('a.lp-nav-link');
    if (navLink) {
      hideMobileNav();
    }
  });

  const revealTargets = document.querySelectorAll('main .lp-section, main .lp-cta, main .lp-value-strip');
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.06, rootMargin: '0px 0px -32px 0px' }
  );
  revealTargets.forEach((target) => {
    revealObserver.observe(target);
  });

  const timeline = document.querySelector('.lp-timeline');
  const progress = document.querySelector('.lp-timeline-progress');
  const updateTimelineProgress = () => {
    if (!timeline || !progress) {
      return;
    }
    const rect = timeline.getBoundingClientRect();
    const total = timeline.offsetHeight;
    const visible = Math.min(Math.max(window.innerHeight - rect.top, 0), total);
    const ratio = total > 0 ? visible / total : 0;
    progress.style.setProperty('--lp-progress', ratio);
  };
  updateTimelineProgress();
  window.addEventListener('scroll', updateTimelineProgress, { passive: true });
  window.addEventListener('resize', updateTimelineProgress);

  const faqSearch = document.getElementById('faqSearch');
  const faqFilters = document.getElementById('lpFaqFilters');
  const faqEmpty = document.getElementById('lpFaqEmpty');
  const faqReset = document.getElementById('lpFaqReset');
  const faqCount = document.getElementById('lpFaqCount');
  const faqGroups = document.querySelectorAll('[data-faq-group]');
  const faqItems = document.querySelectorAll('[data-faq-item]');

  const normalize = (value) => (value || '').toLowerCase();

  const applyFaqFilter = () => {
    if (!faqGroups.length) {
      return;
    }
    const query = normalize(faqSearch ? faqSearch.value : '');
    const activeFilter = faqFilters
      ? faqFilters.querySelector('.is-active')?.dataset.category || 'all'
      : 'all';
    let visibleCount = 0;

    faqGroups.forEach((group) => {
      const groupItems = group.querySelectorAll('[data-faq-item]');
      let groupVisible = false;
      groupItems.forEach((item) => {
        const matchesQuery = query === '' || normalize(item.textContent || '').includes(query);
        const matchesCategory = activeFilter === 'all' || (item.dataset.faqCategory || '') === activeFilter;
        const visible = matchesQuery && matchesCategory;
        group.classList.toggle('d-none', !visible);
        if (visible) {
          groupVisible = true;
        }
        if (visible) {
          visibleCount += 1;
        }
      });
    });

    if (faqEmpty) {
      faqEmpty.hidden = visibleCount > 0;
    }
    if (faqCount) {
      faqCount.textContent = 'Menampilkan ' + visibleCount + ' pertanyaan';
    }
  };

  if (faqSearch && faqFilters) {
    faqSearch.addEventListener('input', applyFaqFilter);
    faqFilters.addEventListener('click', (event) => {
      const button = event.target.closest('.lp-faq-filter');
      if (!button) {
        return;
      }
      faqFilters.querySelectorAll('.lp-faq-filter').forEach((item) => item.classList.remove('is-active'));
      button.classList.add('is-active');
      applyFaqFilter();
    });
  }
  if (faqReset) {
    faqReset.addEventListener('click', () => {
      if (faqSearch) {
        faqSearch.value = '';
      }
      if (faqFilters) {
        faqFilters.querySelectorAll('.lp-faq-filter').forEach((item) => item.classList.remove('is-active'));
        faqFilters.querySelector('.lp-faq-filter')?.classList.add('is-active');
      }
      applyFaqFilter();
    });
  }
  applyFaqFilter();

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && faqEmpty && !faqEmpty.hidden && faqSearch) {
      faqSearch.focus();
    }
  });
});
