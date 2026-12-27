/**
 * COFTRACE public landing interactions
 */
document.addEventListener('DOMContentLoaded', function () {
  const nav = document.getElementById('lpNav');
  const navMenu = document.getElementById('lpNavMenu');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.body.classList.add('lp-js');
  initPriceCharts();
  initLiveRates();
  initMiniTraceability();
  initFeaturedCarousel();
  initQuantitySteppers();

  const onScroll = () => {
    if (!nav) {
      return;
    }
    nav.classList.toggle('is-scrolled', window.scrollY > 24);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const scrollProgress = document.querySelector('[data-scroll-progress]');
  const scrollProgressBar = scrollProgress ? scrollProgress.querySelector('.lp-scroll-progress-bar') : null;
  let progressQueued = false;

  const updateScrollProgress = () => {
    progressQueued = false;
    const scrollable = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = scrollable > 0 ? Math.min(Math.max(window.scrollY / scrollable, 0), 1) : 0;
    if (scrollProgressBar) {
      scrollProgressBar.style.transform = `scaleX(${ratio})`;
    }
    if (scrollProgress) {
      scrollProgress.classList.toggle('is-active', window.scrollY > 4);
    }
  };

  const queueScrollProgress = () => {
    if (progressQueued) {
      return;
    }
    progressQueued = true;
    window.requestAnimationFrame(updateScrollProgress);
  };

  updateScrollProgress();
  window.addEventListener('scroll', queueScrollProgress, { passive: true });
  window.addEventListener('resize', queueScrollProgress, { passive: true });
  window.addEventListener('load', queueScrollProgress, { once: true });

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

/* ------------------------------------------------------------------
 * Public reference price chart
 * ------------------------------------------------------------------ */

let lpChartInstance = 0;

const lpFormatPrice = (value, digits = 2) => {
  if (value === null || value === undefined || Number.isNaN(Number(value))) {
    return '—';
  }
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: digits,
    maximumFractionDigits: digits,
  }).format(Number(value));
};

const lpFormatIdr = (value) => {
  if (value === null || value === undefined || Number.isNaN(Number(value))) {
    return '—';
  }
  return 'Rp ' + new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0,
  }).format(Math.round(Number(value)));
};

const lpConvertIdr = (value, currency, rate) => {
  const number = Number(value);
  const rateValue = Number(rate);
  if (!Number.isFinite(number) || !Number.isFinite(rateValue) || rateValue <= 0) {
    return null;
  }
  if (String(currency || '').toUpperCase() !== 'USD') {
    return null;
  }
  return number * rateValue;
};

const lpFormatAxis = (value) => {
  const number = Number(value);
  if (!Number.isFinite(number)) {
    return '—';
  }
  const fractionDigits = Math.abs(number) >= 1000 ? 0 : 2;
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: fractionDigits,
    maximumFractionDigits: fractionDigits,
  }).format(number);
};

const lpEsc = (value) => String(value).replace(/[<>&"']/g, (char) => ({
  '<': '&lt;', '>': '&gt;', '&': '&amp;', '"': '&quot;', "'": '&apos;',
})[char]);

const lpRelativeTime = (iso) => {
  if (!iso) return 'waktu tidak tercatat';
  const date = new Date(iso);
  if (Number.isNaN(date.getTime())) return 'waktu tidak tercatat';
  const seconds = Math.round((Date.now() - date.getTime()) / 1000);
  if (seconds < 10) return 'baru saja';
  if (seconds < 60) return `${seconds} detik lalu`;
  if (seconds < 3600) return `${Math.floor(seconds / 60)} menit lalu`;
  if (seconds < 86400) return `${Math.floor(seconds / 3600)} jam lalu`;
  return `${Math.floor(seconds / 86400)} hari lalu`;
};

const lpLabelIndices = (count, max = 6) => {
  if (count <= 1) return [0];
  if (count <= max) return Array.from({ length: count }, (_, i) => i);
  const step = (count - 1) / (max - 1);
  const indices = new Set();
  for (let i = 0; i < max; i += 1) {
    indices.add(Math.round(i * step));
  }
  return Array.from(indices).sort((a, b) => a - b);
};

/**
 * Skala sumbu-Y yang "enak dibaca" (kelipatan 1/2/2,5/5).
 */
const lpNiceScale = (min, max, steps = 4) => {
  if (!Number.isFinite(min) || !Number.isFinite(max)) {
    return null;
  }
  if (max - min < 1e-9) {
    const spread = Math.max(Math.abs(max) * 0.02, 0.01);
    min -= spread;
    max += spread;
  }

  const raw = (max - min) / steps;
  const magnitude = Math.pow(10, Math.floor(Math.log10(raw)));
  const normalized = raw / magnitude;
  const stepValue = (normalized <= 1 ? 1 : normalized <= 2 ? 2 : normalized <= 2.5 ? 2.5 : normalized <= 5 ? 5 : 10) * magnitude;
  const lower = Math.floor(min / stepValue) * stepValue;
  const upper = Math.ceil(max / stepValue) * stepValue;

  const ticks = [];
  const total = Math.round((upper - lower) / stepValue) + 1;
  for (let i = 0; i < total; i += 1) {
    ticks.push(Number((lower + stepValue * i).toFixed(6)));
  }

  return { min: lower, max: upper, ticks };
};

/**
 * Kurva halus monotone cubic (Fritsch–Carlson) — tidak melewati titik data
 * sehingga tidak menyesatkan pembacaan harga.
 */
const lpSmoothPath = (points) => {
  if (!points.length) return '';
  if (points.length === 1) {
    return `M${points[0].x.toFixed(2)},${points[0].y.toFixed(2)}`;
  }

  const n = points.length;
  const slopes = [];
  for (let i = 0; i < n - 1; i += 1) {
    const dx = points[i + 1].x - points[i].x;
    slopes.push(dx === 0 ? 0 : (points[i + 1].y - points[i].y) / dx);
  }

  const tangents = new Array(n);
  tangents[0] = slopes[0];
  tangents[n - 1] = slopes[n - 2];
  for (let i = 1; i < n - 1; i += 1) {
    tangents[i] = slopes[i - 1] * slopes[i] <= 0 ? 0 : (slopes[i - 1] + slopes[i]) / 2;
  }

  for (let i = 0; i < n - 1; i += 1) {
    if (slopes[i] === 0) {
      tangents[i] = 0;
      tangents[i + 1] = 0;
      continue;
    }
    const a = tangents[i] / slopes[i];
    const b = tangents[i + 1] / slopes[i];
    const magnitude = Math.hypot(a, b);
    if (magnitude > 3) {
      tangents[i] = (3 * slopes[i] * a) / magnitude;
      tangents[i + 1] = (3 * slopes[i] * b) / magnitude;
    }
  }

  let path = `M${points[0].x.toFixed(2)},${points[0].y.toFixed(2)}`;
  for (let i = 0; i < n - 1; i += 1) {
    const third = (points[i + 1].x - points[i].x) / 3;
    const c1x = points[i].x + third;
    const c1y = points[i].y + tangents[i] * third;
    const c2x = points[i + 1].x - third;
    const c2y = points[i + 1].y - tangents[i + 1] * third;
    path += ` C${c1x.toFixed(2)},${c1y.toFixed(2)} ${c2x.toFixed(2)},${c2y.toFixed(2)} ${points[i + 1].x.toFixed(2)},${points[i + 1].y.toFixed(2)}`;
  }

  return path;
};

function initPriceCharts() {
  document.querySelectorAll('[data-price-chart]').forEach((root) => {
    const endpoint = root.dataset.endpoint;
    if (!endpoint) return;

    const els = {
      ranges: root.querySelector('[data-chart-ranges]'),
      tabs: root.querySelector('[data-chart-commodities]'),
      status: root.querySelector('[data-chart-status]'),
      statusText: root.querySelector('[data-chart-status-text]'),
      summary: root.querySelector('[data-chart-summary]'),
      svg: root.querySelector('[data-chart-svg]'),
      frame: root.querySelector('[data-chart-frame]'),
      empty: root.querySelector('[data-chart-empty]'),
      tooltip: root.querySelector('[data-chart-tooltip]'),
      foot: root.querySelector('[data-chart-foot]'),
      refresh: root.querySelector('[data-chart-refresh]'),
      sr: root.querySelector('[data-chart-sr]'),
    };

    if (!els.svg || !els.status || !els.statusText) return;

    const refreshSeconds = Math.max(10, parseInt(root.dataset.refresh || '30', 10) || 30);
    const instanceId = (lpChartInstance += 1);

    const state = {
      range: root.dataset.defaultRange || '1m',
      commodityId: null,
      data: null,
      geometry: null,
      requestId: 0,
      timer: null,
      loading: false,
      refreshSeconds,
      activeIndex: null,
      lastWidth: 0,
    };

    const setStatus = (text, tone = '') => {
      els.statusText.textContent = text;
      els.status.classList.toggle('is-simulated', tone === 'simulated');
      els.status.classList.toggle('is-error', tone === 'error');
    };

    const setLoading = (loading) => {
      state.loading = loading;
      root.classList.toggle('is-loading', loading && !state.data);
      if (els.refresh) {
        els.refresh.classList.toggle('is-loading', loading);
        els.refresh.disabled = loading;
      }
    };

    const currentCommodity = () => {
      if (!state.data || !Array.isArray(state.data.commodities) || state.data.commodities.length === 0) {
        return null;
      }
      let commodity = state.data.commodities.find((item) => String(item.id) === String(state.commodityId));
      if (!commodity) {
        commodity = state.data.commodities[0];
        state.commodityId = commodity.id;
      }
      return commodity;
    };

    const renderTabs = () => {
      if (!els.tabs) return;
      const list = state.data?.commodities || [];
      if (list.length <= 1) {
        els.tabs.innerHTML = '';
        els.tabs.hidden = true;
        return;
      }
      els.tabs.hidden = false;
      els.tabs.innerHTML = list.map((item) => {
        const active = String(item.id) === String(state.commodityId);
        return `<button type="button" class="lp-chart-tab ${active ? 'is-active' : ''}" data-commodity="${item.id}" role="tab" aria-selected="${active}">${lpEsc(item.commodity)}</button>`;
      }).join('');
      els.tabs.querySelectorAll('[data-commodity]').forEach((button) => {
        button.addEventListener('click', () => {
          state.commodityId = button.dataset.commodity;
          renderAll();
        });
      });
    };

    const renderSummary = (commodity) => {
      if (!els.summary) return;
      if (!commodity) {
        els.summary.innerHTML = '';
        return;
      }

      const latest = commodity.latest;
      const change = commodity.change;
      const percent = commodity.changePercent;
      let tone = '';
      if (change !== null && change > 0) tone = 'is-up';
      if (change !== null && change < 0) tone = 'is-down';

      const sign = change !== null && change > 0 ? '+' : '';
      const arrow = change === null ? 'subtract' : change < 0 ? 'down' : 'up';
      const deltaValue = change === null ? 'Belum ada pembanding' : `${sign}${lpFormatPrice(change)}`;
      const deltaPercent = change !== null && percent !== null ? `${sign}${lpFormatPrice(percent)}%` : '';
      const currency = lpEsc(commodity.currency || '');
      const unit = lpEsc(commodity.unit || '');
      const context = latest ? `${lpEsc(commodity.commodity)} · ${lpEsc(latest.fullLabel)}` : lpEsc(commodity.commodity);

      const rate = state.data?.exchangeRate || null;
      const rateValue = Number(rate?.rate);
      const latestIdr = latest
        ? (latest.priceIdr !== null && latest.priceIdr !== undefined
          ? Number(latest.priceIdr)
          : lpConvertIdr(latest.price, commodity.currency, rateValue))
        : null;
      const idrLine = latestIdr !== null
        ? `<div class="lp-chart-idr-row">
             <span class="lp-chart-idr">≈ ${lpFormatIdr(latestIdr)}</span>
             <span class="lp-chart-idr-unit">/ ${unit} · kurs ${lpFormatIdr(rateValue)}${rate?.isSimulated ? ' (simulasi)' : ''}</span>
           </div>`
        : '';
      const statIdr = (value) => {
        const converted = lpConvertIdr(value, commodity.currency, rateValue);
        return converted !== null ? `<small class="lp-chart-stat-idr">≈ ${lpFormatIdr(converted)}</small>` : '';
      };

      els.summary.innerHTML = `
        <div class="lp-chart-hero">
          <div class="lp-chart-leading">
            <span class="lp-chart-overline">Harga terakhir</span>
            <div class="lp-chart-value-row">
              <span class="lp-chart-price">${latest ? lpFormatPrice(latest.price) : '—'}</span>
              <span class="lp-chart-unit">${currency}<span> / ${unit}</span></span>
            </div>
            ${idrLine}
            <div class="lp-chart-delta ${tone}">
              <i class="ri-arrow-${arrow}-line" aria-hidden="true"></i>
              <span>${deltaValue}</span>
              ${deltaPercent ? `<span>(${deltaPercent})</span>` : ''}
              ${change === null ? '' : '<span class="lp-chart-delta-label">vs titik sebelumnya</span>'}
            </div>
            <p class="lp-chart-context">${context}</p>
          </div>
          <dl class="lp-chart-stats">
            <div class="lp-chart-stat"><dt>Tertinggi</dt><dd>${lpFormatPrice(commodity.max)}${statIdr(commodity.max)}</dd></div>
            <div class="lp-chart-stat"><dt>Terendah</dt><dd>${lpFormatPrice(commodity.min)}${statIdr(commodity.min)}</dd></div>
            <div class="lp-chart-stat"><dt>Rata-rata</dt><dd>${lpFormatPrice(commodity.average)}${statIdr(commodity.average)}</dd></div>
            <div class="lp-chart-stat"><dt>Titik data</dt><dd>${commodity.points.length}</dd></div>
          </dl>
        </div>
      `;
    };

    const renderFoot = (commodity) => {
      if (!els.foot) return;
      const data = state.data;
      const simulated = data?.isSimulated === true;
      const sourceNames = (data?.sources || []).map((item) => item.source).filter(Boolean);
      let sourceLabel = 'sumber tidak tercatat';
      if (sourceNames.length === 1) {
        sourceLabel = sourceNames[0];
      } else if (sourceNames.length > 1) {
        sourceLabel = `${sourceNames[0]} +${sourceNames.length - 1}`;
      }
      const count = commodity?.points?.length || 0;
      const rate = state.data?.exchangeRate;

      els.foot.innerHTML = `
        <span class="lp-chart-source-chip ${simulated ? 'is-simulated' : 'is-live'}">
          <i class="ri-${simulated ? 'flask-line' : 'database-2-line'}" aria-hidden="true"></i>
          <span>${simulated ? 'Data simulasi' : 'Data tersimpan'} · ${lpEsc(sourceLabel)}</span>
        </span>
        ${rate ? `<span class="lp-chart-rate-chip ${rate.isSimulated ? 'is-simulated' : ''}">
          <i class="ri-exchange-dollar-line" aria-hidden="true"></i>
          <span>USD/IDR ${lpFormatIdr(rate.rate)}${rate.isSimulated ? ' · simulasi' : ''}</span>
        </span>` : ''}
        <span class="lp-chart-updated">Diperbarui ${lpRelativeTime(data?.lastUpdated)}</span>
        <span class="lp-chart-range-info">${lpEsc(data?.rangeLabel || '')} · ${count} titik</span>
        <span class="lp-chart-disclaimer">Indikatif, bukan harga transaksi.</span>
      `;
    };

    const clearHover = () => {
      state.activeIndex = null;
      const line = els.svg.querySelector('[data-hover-line]');
      const point = els.svg.querySelector('[data-hover-point]');
      if (line) line.style.display = 'none';
      if (point) point.style.display = 'none';
      if (els.tooltip) els.tooltip.hidden = true;
    };

    const showPoint = (index) => {
      const geometry = state.geometry;
      if (!geometry) return;
      const point = geometry.points[index];
      if (!point) return;
      state.activeIndex = index;

      const cx = geometry.x(index);
      const cy = geometry.y(Number(point.price));
      const line = els.svg.querySelector('[data-hover-line]');
      const dot = els.svg.querySelector('[data-hover-point]');
      if (line) {
        line.setAttribute('x1', cx.toFixed(2));
        line.setAttribute('x2', cx.toFixed(2));
        line.style.display = '';
      }
      if (dot) {
        dot.setAttribute('cx', cx.toFixed(2));
        dot.setAttribute('cy', cy.toFixed(2));
        dot.style.display = '';
      }

      const previous = index > 0 ? geometry.points[index - 1] : null;
      const diff = previous ? Number(point.price) - Number(previous.price) : null;
      const diffPercent = previous && Number(previous.price) !== 0
        ? (diff / Number(previous.price)) * 100
        : null;
      const diffTone = diff === null || diff === 0 ? '' : diff > 0 ? 'is-up' : 'is-down';
      const diffSign = diff !== null && diff > 0 ? '+' : '';
      const rate = state.data?.exchangeRate;
      const pointIdr = point.priceIdr !== null && point.priceIdr !== undefined
        ? Number(point.priceIdr)
        : lpConvertIdr(point.price, point.currency, rate?.rate);

      if (els.tooltip) {
        const rect = els.svg.getBoundingClientRect();
        const left = (cx / geometry.W) * rect.width;
        const top = (cy / geometry.H) * rect.height;
        const alignX = left < 96 ? '0%' : left > rect.width - 96 ? '-100%' : '-50%';
        const alignY = top < 86 ? '14px' : 'calc(-100% - 14px)';

        els.tooltip.hidden = false;
        els.tooltip.style.left = `${left}px`;
        els.tooltip.style.top = `${top}px`;
        els.tooltip.style.transform = `translate(${alignX}, ${alignY})`;
        els.tooltip.innerHTML = `
          <strong>${lpFormatPrice(point.price)} <span class="lp-chart-tooltip-unit">${lpEsc(point.currency || '')}/${lpEsc(point.unit || '')}</span></strong>
          ${pointIdr !== null ? `<span class="lp-chart-tooltip-idr">≈ ${lpFormatIdr(pointIdr)} / ${lpEsc(point.unit || '')}</span>` : ''}
          <span class="lp-chart-tooltip-date">${lpEsc(point.fullLabel)}</span>
          ${diff !== null && diffPercent !== null
            ? `<span class="lp-chart-tooltip-delta ${diffTone}">${diffSign}${lpFormatPrice(diff)} (${diffSign}${lpFormatPrice(diffPercent)}%)</span>`
            : ''}
        `;
      }

      if (els.sr) {
        const idrText = pointIdr !== null ? `, setara ${lpFormatIdr(pointIdr)}` : '';
        els.sr.textContent = `${point.fullLabel}: ${lpFormatPrice(point.price)} ${point.currency || ''} per ${point.unit || ''}${idrText}`;
      }
    };

    const measure = () => {
      const width = Math.max(320, Math.round(els.frame?.clientWidth || 820));
      const height = width < 560 ? 204 : 248;
      return { width, height };
    };

    const renderChart = (commodity) => {
      const points = commodity?.points || [];
      els.svg.innerHTML = '';
      state.geometry = null;
      clearHover();

      if (points.length === 0) {
        els.svg.style.display = 'none';
        if (els.empty) {
          els.empty.hidden = false;
          els.empty.style.display = 'flex';
        }
        return;
      }

      els.svg.style.display = '';
      if (els.empty) {
        els.empty.hidden = true;
        els.empty.style.display = 'none';
      }

      const { width: W, height: H } = measure();
      state.lastWidth = W;
      els.svg.setAttribute('viewBox', `0 0 ${W} ${H}`);

      const narrow = W < 560;
      const pad = { top: 16, right: narrow ? 12 : 18, bottom: 34, left: narrow ? 44 : 58 };
      const innerW = W - pad.left - pad.right;
      const innerH = H - pad.top - pad.bottom;
      const bottomY = pad.top + innerH;

      const values = points.map((point) => Number(point.price));
      const scale = lpNiceScale(Math.min(...values), Math.max(...values), narrow ? 3 : 4);
      const domainMin = scale.min;
      const domainMax = scale.max;

      const x = (index) => (points.length === 1
        ? pad.left + innerW / 2
        : pad.left + (index / (points.length - 1)) * innerW);
      const y = (value) => pad.top + (1 - ((value - domainMin) / (domainMax - domainMin))) * innerH;

      const parts = [];
      const gradientId = `lpChartGrad${instanceId}`;
      parts.push(`<defs><linearGradient id="${gradientId}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="rgba(24,61,43,0.2)"></stop><stop offset="100%" stop-color="rgba(24,61,43,0)"></stop></linearGradient></defs>`);

      scale.ticks.forEach((value) => {
        const gy = y(value);
        parts.push(`<line class="lp-chart-grid-line" x1="${pad.left}" y1="${gy.toFixed(2)}" x2="${(W - pad.right).toFixed(2)}" y2="${gy.toFixed(2)}"></line>`);
        parts.push(`<text class="lp-chart-axis-text" x="${pad.left - 12}" y="${(gy + 4).toFixed(2)}" text-anchor="end">${lpFormatAxis(value)}</text>`);
      });

      lpLabelIndices(points.length, narrow ? 3 : 6).forEach((index) => {
        parts.push(`<text class="lp-chart-axis-text" x="${x(index).toFixed(2)}" y="${bottomY + 24}" text-anchor="middle">${lpEsc(points[index].label)}</text>`);
      });

      parts.push(`<line class="lp-chart-axis-line" x1="${pad.left}" y1="${bottomY.toFixed(2)}" x2="${(W - pad.right).toFixed(2)}" y2="${bottomY.toFixed(2)}"></line>`);

      if (points.length === 1) {
        const guideY = y(Number(points[0].price));
        parts.push(`<line class="lp-chart-single-guide" x1="${pad.left}" y1="${guideY.toFixed(2)}" x2="${(W - pad.right).toFixed(2)}" y2="${guideY.toFixed(2)}"></line>`);
      }

      const coords = points.map((point, index) => ({
        x: x(index),
        y: y(Number(point.price)),
      }));

      const linePath = lpSmoothPath(coords);

      if (points.length > 1) {
        const areaPath = `${linePath} L${coords[coords.length - 1].x.toFixed(2)},${bottomY.toFixed(2)} L${coords[0].x.toFixed(2)},${bottomY.toFixed(2)} Z`;
        parts.push(`<path d="${areaPath}" fill="url(#${gradientId})"></path>`);
        parts.push(`<path class="lp-chart-line" d="${linePath}"></path>`);
      }

      if (points.length <= 45) {
        coords.forEach((coord) => {
          parts.push(`<circle class="lp-chart-point" cx="${coord.x.toFixed(2)}" cy="${coord.y.toFixed(2)}" r="3"></circle>`);
        });
      }

      const last = coords[coords.length - 1];
      parts.push(`<circle class="lp-chart-now-halo" cx="${last.x.toFixed(2)}" cy="${last.y.toFixed(2)}" r="7"></circle>`);
      parts.push(`<circle class="lp-chart-point-last" cx="${last.x.toFixed(2)}" cy="${last.y.toFixed(2)}" r="4.5"></circle>`);
      parts.push(`<line class="lp-chart-hover-line" data-hover-line x1="0" x2="0" y1="${pad.top}" y2="${bottomY.toFixed(2)}" style="display:none"></line>`);
      parts.push(`<circle class="lp-chart-hover-point" data-hover-point cx="0" cy="0" r="5" style="display:none"></circle>`);

      els.svg.innerHTML = parts.join('');
      state.geometry = { points, x, y, W, H, pad, innerW };

      const onPointer = (event) => {
        const geometry = state.geometry;
        if (!geometry) return;
        const rect = els.svg.getBoundingClientRect();
        if (!rect.width) return;
        const svgX = ((event.clientX - rect.left) / rect.width) * geometry.W;
        let index = Math.round(((svgX - geometry.pad.left) / geometry.innerW) * (geometry.points.length - 1));
        index = Math.max(0, Math.min(geometry.points.length - 1, index));
        showPoint(index);
      };

      els.svg.onpointermove = (event) => {
        if (event.pointerType === 'touch') return;
        onPointer(event);
      };
      els.svg.onpointerdown = onPointer;
      els.svg.onpointerleave = (event) => {
        if (event.pointerType === 'touch') return;
        clearHover();
      };
      els.svg.onblur = clearHover;
    };

    const renderAll = () => {
      const commodity = currentCommodity();
      renderTabs();
      renderSummary(commodity);
      renderChart(commodity);
      renderFoot(commodity);
    };

    const load = async () => {
      const requestId = (state.requestId += 1);
      setLoading(true);

      try {
        const url = new URL(endpoint, window.location.origin);
        url.searchParams.set('range', state.range);
        const response = await fetch(url.toString(), {
          headers: { Accept: 'application/json' },
          cache: 'no-store',
        });
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }
        const payload = await response.json();
        if (requestId !== state.requestId) return;
        state.data = payload.data || payload;
        setStatus(
          state.data?.isSimulated
            ? `Data simulasi · ${lpRelativeTime(state.data?.lastUpdated)}`
            : `Data tersimpan · ${lpRelativeTime(state.data?.lastUpdated)}`,
          state.data?.isSimulated ? 'simulated' : 'live'
        );
        renderAll();
      } catch (error) {
        if (requestId !== state.requestId) return;
        setStatus('Gagal memuat data. Mencoba lagi otomatis…', 'error');
        if (!state.data) {
          if (els.summary) els.summary.innerHTML = '';
          els.svg.style.display = 'none';
          if (els.empty) {
            els.empty.hidden = false;
            els.empty.style.display = 'flex';
          }
        }
      } finally {
        if (requestId === state.requestId) {
          setLoading(false);
        }
      }
    };

    if (els.ranges) {
      els.ranges.querySelectorAll('[data-range]').forEach((button) => {
        button.addEventListener('click', () => {
          const nextRange = button.dataset.range;
          if (!nextRange || nextRange === state.range) return;
          state.range = nextRange;
          els.ranges.querySelectorAll('[data-range]').forEach((item) => {
            const active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
          load();
        });
      });
    }

    if (els.refresh) {
      els.refresh.addEventListener('click', () => load());
    }

    els.svg.addEventListener('keydown', (event) => {
      const geometry = state.geometry;
      if (!geometry) return;
      const total = geometry.points.length;
      if (total === 0) return;

      let index = state.activeIndex === null ? total - 1 : state.activeIndex;
      if (event.key === 'ArrowLeft') {
        index -= 1;
      } else if (event.key === 'ArrowRight') {
        index += 1;
      } else if (event.key === 'Home') {
        index = 0;
      } else if (event.key === 'End') {
        index = total - 1;
      } else if (event.key === 'Escape') {
        clearHover();
        return;
      } else {
        return;
      }

      event.preventDefault();
      showPoint(Math.max(0, Math.min(total - 1, index)));
    });

    if (window.ResizeObserver && els.frame) {
      let scheduled = null;
      const observer = new ResizeObserver(() => {
        if (scheduled) {
          cancelAnimationFrame(scheduled);
        }
        scheduled = requestAnimationFrame(() => {
          scheduled = null;
          const width = Math.max(320, Math.round(els.frame.clientWidth || 0));
          if (!state.geometry || Math.abs(width - state.lastWidth) < 8) {
            return;
          }
          renderChart(currentCommodity());
        });
      });
      observer.observe(els.frame);
    }

    load();

    state.timer = window.setInterval(() => {
      if (document.visibilityState === 'visible') {
        load();
      }
    }, state.refreshSeconds * 1000);

    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') {
        load();
      }
    });
  });
}

/* ------------------------------------------------------------------
 * Mini supply-chain traceability journey (Produk Unggulan)
 * ------------------------------------------------------------------ */

function initMiniTraceability() {
  const journeys = document.querySelectorAll('.supply-chain-journey.scj-mini');
  if (!journeys.length) {
    return;
  }

  const closeStep = (step) => {
    if (!step) {
      return;
    }
    step.classList.remove('is-open');
    const button = step.querySelector('.scj-mini-node');
    if (button) {
      button.setAttribute('aria-expanded', 'false');
    }
  };

  const closeAll = (except = null) => {
    document.querySelectorAll('.supply-chain-journey.scj-mini .scj-mini-step.is-open').forEach((step) => {
      if (step !== except) {
        closeStep(step);
      }
    });
  };

  journeys.forEach((journey) => {
    journey.querySelectorAll('.scj-mini-node').forEach((button) => {
      button.addEventListener('click', (event) => {
        event.preventDefault();
        const step = button.closest('.scj-mini-step');
        if (!step) {
          return;
        }
        const willOpen = !step.classList.contains('is-open');
        closeAll(step);
        step.classList.toggle('is-open', willOpen);
        button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      });
    });
  });

  document.addEventListener('click', (event) => {
    if (event.target.closest?.('.supply-chain-journey.scj-mini .scj-mini-step')) {
      return;
    }
    closeAll();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeAll();
    }
  });
}

/* ------------------------------------------------------------------
 * Quantity stepper (detail produk)
 * ------------------------------------------------------------------ */

function initQuantitySteppers() {
  document.querySelectorAll('[data-qty-step]').forEach((button) => {
    button.addEventListener('click', () => {
      const control = button.closest('.lp-product-qty-control');
      const input = control?.querySelector('input[type="number"]');

      if (!input) {
        return;
      }

      const step = Number(button.dataset.qtyStep || 0);
      const min = input.min !== '' ? Number(input.min) : 1;
      const max = input.max !== '' ? Number(input.max) : Number.POSITIVE_INFINITY;
      const current = Number(input.value) || min;
      const next = Math.min(max, Math.max(min, current + step));

      input.value = String(next);
      input.dispatchEvent(new Event('input', { bubbles: true }));
    });
  });
}

/* ------------------------------------------------------------------
 * Single product showcase carousel (Produk Unggulan)
 * ------------------------------------------------------------------ */

function initFeaturedCarousel() {
  document.querySelectorAll('[data-featured-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-featured-track]');
    const slides = track ? Array.from(track.querySelectorAll('[data-featured-slide]')) : [];
    if (!track || slides.length === 0) {
      return;
    }

    const total = slides.length;
    const viewport = carousel.querySelector('.lp-featured-viewport');
    const prev = carousel.querySelector('[data-featured-prev]');
    const next = carousel.querySelector('[data-featured-next]');
    const counter = carousel.querySelector('[data-featured-counter]');
    const progress = carousel.querySelector('[data-featured-progress]');
    const pad = (value) => String(value).padStart(2, '0');
    let index = 0;

    const render = () => {
      track.style.transform = `translateX(-${index * 100}%)`;

      // overflow:hidden masih bisa tergeser oleh fokus/anchor; pastikan selalu kembali ke awal.
      if (viewport) {
        viewport.scrollLeft = 0;
        viewport.scrollTop = 0;
      }

      slides.forEach((slide, i) => {
        const active = i === index;
        slide.classList.toggle('is-active', active);
        slide.toggleAttribute('inert', !active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });

      if (counter) {
        counter.textContent = `${pad(index + 1)} / ${pad(total)}`;
      }
      if (progress) {
        progress.style.width = `${((index + 1) / total) * 100}%`;
      }

      const disabled = total < 2;
      [prev, next].forEach((button) => {
        if (button) {
          button.disabled = disabled;
        }
      });
    };

    // Autoplay 6 detik; berhenti saat kursor/fokus berada di carousel
    // atau tab tidak aktif, dan dihormati saat reduced motion.
    const autoplayDelay = 6000;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let autoplayId = null;

    const stopAutoplay = () => {
      if (autoplayId !== null) {
        window.clearInterval(autoplayId);
        autoplayId = null;
      }
    };

    const startAutoplay = () => {
      stopAutoplay();

      if (reduceMotion || total < 2 || document.hidden) {
        return;
      }

      autoplayId = window.setInterval(() => {
        index = (index + 1) % total;
        render();
      }, autoplayDelay);
    };

    const go = (direction) => {
      index = (index + direction + total) % total;
      render();
      startAutoplay();
    };

    prev?.addEventListener('click', () => go(-1));
    next?.addEventListener('click', () => go(1));

    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);
    carousel.addEventListener('focusin', stopAutoplay);
    carousel.addEventListener('focusout', (event) => {
      if (!carousel.contains(event.relatedTarget)) {
        startAutoplay();
      }
    });
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        stopAutoplay();
      } else {
        startAutoplay();
      }
    });

    carousel.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        go(-1);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        go(1);
      }
    });

    render();
    startAutoplay();
  });
}

/* ------------------------------------------------------------------
 * Live USD -> IDR conversion for public pricing content
 * ------------------------------------------------------------------ */

function initLiveRates() {
  const roots = document.querySelectorAll('[data-live-rate]');
  if (!roots.length) {
    return;
  }

  const formatDate = (value) => {
    if (!value) {
      return '—';
    }
    const date = new Date(`${value}T00:00:00`);
    if (Number.isNaN(date.getTime())) {
      return value;
    }
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
  };

  roots.forEach((root) => {
    const endpoint = root.dataset.rateEndpoint;
    if (!endpoint) {
      return;
    }

    const poll = Math.max(15000, parseInt(root.dataset.ratePoll || '60000', 10) || 60000);
    let requestId = 0;

    const applyRate = (rate) => {
      const value = Number(rate?.rate);
      if (!Number.isFinite(value) || value <= 0) {
        return;
      }

      document.querySelectorAll('[data-live-rate] [data-rate-value], .lp-table-note [data-rate-value]').forEach((node) => {
        node.textContent = lpFormatIdr(value);
      });
      root.querySelectorAll('[data-rate-source]').forEach((node) => {
        node.textContent = rate.source || 'Tidak tercatat';
      });
      document.querySelectorAll('[data-rate-date]').forEach((node) => {
        node.textContent = formatDate(rate.rateDate);
      });
      document.querySelectorAll('[data-rate-status]').forEach((node) => {
        const simulated = rate.isSimulated === true;
        node.textContent = simulated ? 'Simulasi' : (rate.isLive ? 'Live' : 'Tersimpan');
        node.classList.toggle('is-simulated', simulated);
        node.classList.toggle('is-live', !simulated);
      });
      document.querySelectorAll('[data-usd-to-idr]').forEach((cell) => {
        if (String(cell.dataset.currency || 'USD').toUpperCase() !== 'USD') {
          return;
        }
        const converted = lpConvertIdr(Number(cell.dataset.usd), 'USD', value);
        const target = cell.querySelector('[data-idr-value]');
        if (target && converted !== null) {
          target.textContent = lpFormatIdr(converted);
        }
      });
    };

    const load = async () => {
      const current = (requestId += 1);
      try {
        const response = await fetch(endpoint, {
          headers: { Accept: 'application/json' },
          cache: 'no-store',
        });
        if (!response.ok) {
          return;
        }
        const payload = await response.json();
        if (current !== requestId) {
          return;
        }
        applyRate(payload.data || payload);
      } catch {
        // Biarkan kurs terakhir tetap tampil bila permintaan gagal.
      }
    };

    load();

    window.setInterval(() => {
      if (document.visibilityState === 'visible') {
        load();
      }
    }, poll);

    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') {
        load();
      }
    });
  });
}
