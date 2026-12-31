<style>
    .calc-app {
        --calc-primary: var(--bs-primary, #666cff);
        --calc-primary-rgb: var(--bs-primary-rgb, 102, 108, 255);
        --calc-secondary: var(--bs-secondary, #6d788d);
        --calc-secondary-rgb: var(--bs-secondary-rgb, 109, 120, 141);
        --calc-border: var(--bs-border-color, #e5e6e8);
        --calc-muted: var(--bs-secondary-color, #676b7b);
        --calc-heading: var(--bs-heading-color, #3b4056);
        --calc-card-bg: var(--bs-card-bg, #ffffff);
        --calc-card-radius: var(--bs-card-border-radius, 0.625rem);
        --calc-card-shadow: var(--bs-card-box-shadow, 0 0.25rem 0.875rem 0 rgba(38, 43, 67, 0.16));
        --calc-soft: var(--bs-tertiary-bg, rgba(38, 43, 67, 0.06));
        --calc-primary-soft: var(--bs-primary-bg-subtle, rgba(102, 108, 255, 0.08));
        --calc-primary-border: var(--bs-primary-border-subtle, rgba(102, 108, 255, 0.2));
    }

    .calc-app h1, .calc-app h2, .calc-app h3, .calc-app h4 {
        font-family: inherit;
        letter-spacing: 0;
        color: var(--calc-heading);
    }

    .calc-app .calc-serif {
        font-family: inherit;
        font-weight: 500;
        letter-spacing: 0;
        color: var(--calc-heading);
    }

    /* Page header (mengikuti header halaman admin template) */
    .calc-app .calc-hero {
        background: transparent;
        color: inherit;
        border-radius: 0;
        padding: 0;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: visible;
    }
    .calc-app .calc-hero::after { display: none; }
    .calc-app .calc-hero h1 {
        color: var(--calc-heading);
        font-size: calc(1.275rem + 0.3vw);
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 0.3rem;
    }
    .calc-app .calc-hero p {
        color: var(--bs-body-color, #676b7b);
        font-size: 0.875rem;
        margin-bottom: 0;
        max-width: 760px;
    }
    .calc-app .calc-breadcrumb {
        font-size: 0.8125rem;
        text-transform: none;
        letter-spacing: 0;
        color: var(--bs-secondary-color, #676b7b);
        margin-bottom: 0.3rem;
    }
    .calc-app .calc-breadcrumb a {
        color: var(--calc-primary);
        text-decoration: none;
        font-weight: 500;
    }
    .calc-app .calc-breadcrumb a:hover { text-decoration: underline; }

    /* Process navigation (6 modul berurutan) */
    .calc-app .calc-process {
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        padding: 0.25rem 0.1rem 0.5rem;
        margin: 0 -0.1rem;
        scrollbar-width: thin;
    }
    .calc-app .calc-process-step {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 8.6rem;
        padding: 0.55rem 0.7rem;
        border: 1px solid var(--calc-border);
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        background: var(--calc-card-bg);
        color: var(--calc-heading);
        text-decoration: none;
        font-size: 0.8125rem;
        font-weight: 500;
        line-height: 1.25;
        box-shadow: 0 0.125rem 0.375rem 0 rgba(38, 43, 67, 0.08);
        transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
    }
    .calc-app .calc-process-step:hover {
        border-color: var(--calc-primary);
        color: var(--calc-primary);
    }
    .calc-app .calc-process-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 1.5rem;
        width: 1.5rem;
        height: 1.5rem;
        border-radius: 50%;
        background: var(--calc-primary-soft);
        color: var(--calc-primary);
        font-size: 0.75rem;
        font-weight: 600;
    }
    .calc-app .calc-process-step.is-active {
        background: var(--calc-primary);
        border-color: var(--calc-primary);
        color: #fff;
    }
    .calc-app .calc-process-step.is-active .calc-process-num {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    /* Card (mengikuti .card Sneat) */
    .calc-app .calc-card {
        background: var(--calc-card-bg);
        border: 0;
        border-radius: var(--calc-card-radius);
        box-shadow: var(--calc-card-shadow);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .calc-app .calc-card-header {
        padding: var(--bs-card-cap-padding-y, 1rem) var(--bs-card-cap-padding-x, 1rem);
        border-bottom: 1px solid var(--calc-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .calc-app .calc-card-header h5 {
        margin: 0;
        font-family: inherit;
        font-size: 1.125rem;
        font-weight: 500;
        color: var(--bs-card-title-color, var(--calc-heading));
    }
    .calc-app .calc-card-header h5 i { color: var(--calc-primary); }
    .calc-app .calc-card-body { padding: var(--bs-card-spacer-y, 1rem) var(--bs-card-spacer-x, 1rem); }
    .calc-app .calc-card-soft { background: var(--bs-body-bg, #f7f7f9); }

    /* Metric / KPI */
    .calc-app .calc-metric {
        background: var(--calc-card-bg);
        border: 0;
        border-radius: var(--calc-card-radius);
        box-shadow: var(--calc-card-shadow);
        padding: 1rem;
        height: 100%;
        position: relative;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }
    .calc-app .calc-metric .label {
        font-size: 0.8125rem;
        letter-spacing: 0;
        font-weight: 500;
        color: var(--bs-secondary-color, #676b7b);
        margin-bottom: 0.3rem;
    }
    .calc-app .calc-metric .value {
        font-family: inherit;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--calc-heading);
        line-height: 1.25;
        font-variant-numeric: tabular-nums;
    }
    .calc-app .calc-metric .sub {
        font-size: 0.8125rem;
        color: var(--bs-secondary-color, #676b7b);
        margin-top: 0.25rem;
        line-height: 1.35;
    }
    .calc-app .calc-metric.accent {
        background: var(--calc-primary-soft);
        border: 1px solid var(--calc-primary-border);
        box-shadow: none;
    }
    .calc-app .calc-metric.accent .value { color: var(--calc-primary); }
    .calc-app a:hover > .calc-metric {
        border-color: var(--calc-primary);
        box-shadow: var(--bs-box-shadow-lg, 0 0.375rem 1.25rem 0 rgba(38, 43, 67, 0.18));
        transform: translateY(-2px);
    }

    /* Badge (mengikuti .badge bg-label-* template) */
    .calc-app .calc-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.75rem;
        font-weight: 500;
        line-height: 1;
        padding: 0.4em 0.62em;
        border-radius: 0.1875rem;
        background: var(--calc-primary-soft);
        color: var(--calc-primary);
        white-space: nowrap;
    }
    .calc-app .calc-badge.forest {
        background: var(--calc-primary-soft);
        color: var(--calc-primary);
    }
    .calc-app .calc-badge.coffee {
        background: var(--bs-info-bg-subtle, rgba(38, 198, 249, 0.15));
        color: var(--bs-info-text-emphasis, #0f4f64);
    }
    .calc-app .calc-badge.warn {
        background: var(--bs-warning-bg-subtle, rgba(253, 181, 40, 0.2));
        color: var(--bs-warning-text-emphasis, #8a5a00);
    }
    .calc-app .calc-badge.danger {
        background: var(--bs-danger-bg-subtle, rgba(255, 77, 73, 0.15));
        color: var(--bs-danger-text-emphasis, #b42318);
    }

    /* Table (mengikuti .table table-hover template) */
    .calc-app .calc-table {
        width: 100%;
        margin-bottom: 0;
        font-size: 0.9375rem;
        color: var(--bs-body-color, #676b7b);
        border-collapse: collapse;
    }
    .calc-app .calc-table th {
        padding: 0.625rem 0.875rem;
        font-size: 0.8125rem;
        letter-spacing: 0.2px;
        text-transform: uppercase;
        color: var(--calc-heading);
        font-weight: 500;
        background: var(--calc-soft);
        border-bottom: 1px solid var(--calc-border);
        white-space: nowrap;
    }
    .calc-app .calc-table td {
        padding: 0.625rem 0.875rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--calc-border);
    }
    .calc-app .calc-table tbody tr:last-child td { border-bottom: 0; }
    .calc-app .calc-table tbody tr:hover td { background-color: var(--calc-soft); }
    .calc-app .calc-table .num {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .calc-app .calc-table .total-row td {
        font-weight: 600;
        color: var(--calc-heading);
        background: var(--calc-soft);
    }
    .calc-app .calc-table .total-row:hover td {
        background: var(--calc-soft);
    }

    /* Form */
    .calc-app .calc-form-section {
        padding-bottom: 1rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid var(--calc-border);
    }
    .calc-app .calc-form-section:last-of-type {
        border-bottom: 0;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .calc-app .calc-section-title {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--calc-heading);
        margin-bottom: 0.2rem;
    }
    .calc-app .calc-section-title i { color: var(--calc-primary); }
    .calc-app .calc-section-desc {
        font-size: 0.8125rem;
        color: var(--bs-body-color, #676b7b);
        margin-bottom: 0.85rem;
    }
    .calc-app .calc-help {
        font-size: 0.8125rem;
        color: var(--bs-body-color, #676b7b);
        margin-top: 0.25rem;
        line-height: 1.35;
    }
    .calc-app .calc-field-unit {
        position: relative;
    }
    .calc-app .calc-field-unit .form-control {
        padding-right: 4.25rem;
    }
    .calc-app .calc-field-unit .unit {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--bs-secondary-color, #676b7b);
        pointer-events: none;
        white-space: nowrap;
    }
    .calc-app .calc-field-unit:has(.is-invalid) .unit { top: 35%; }
    .calc-app .calc-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        align-items: center;
        justify-content: flex-end;
        margin-top: 1.1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--calc-border);
    }
    .calc-app .calc-save-option {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-right: auto;
        max-width: 520px;
    }
    .calc-app .calc-save-option .form-check-input { margin-top: 0.2rem; }
    .calc-app .calc-save-option label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--bs-body-color, #676b7b);
    }
    .calc-app .calc-save-option .calc-help { margin-top: 0.1rem; }
    .calc-app .calc-note {
        font-size: 0.8125rem;
        color: var(--bs-secondary-color, #676b7b);
    }
    .calc-app .calc-kv {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.55rem 0;
        border-bottom: 1px solid var(--calc-border);
        font-size: 0.9375rem;
    }
    .calc-app .calc-kv:last-child { border-bottom: none; }
    .calc-app .calc-kv span:first-child { color: var(--bs-secondary-color, #676b7b); }
    .calc-app .calc-kv span:last-child {
        font-weight: 500;
        font-variant-numeric: tabular-nums;
        text-align: right;
    }

    /* Progressive disclosure */
    .calc-app .calc-disclosure {
        border: 1px solid var(--calc-border);
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        background: var(--calc-card-bg);
        margin-bottom: 1rem;
        overflow: hidden;
    }
    .calc-app .calc-disclosure > summary {
        list-style: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
        font-size: 0.9375rem;
        font-weight: 500;
        color: var(--calc-heading);
        user-select: none;
    }
    .calc-app .calc-disclosure > summary:hover { background: var(--calc-soft); }
    .calc-app .calc-disclosure > summary::-webkit-details-marker { display: none; }
    .calc-app .calc-disclosure > summary::after {
        content: "\ea4e";
        font-family: "remixicon";
        font-size: 1rem;
        color: var(--bs-secondary-color, #676b7b);
        transition: transform 0.18s ease;
        flex: 0 0 auto;
    }
    .calc-app .calc-disclosure[open] > summary::after { transform: rotate(180deg); }
    .calc-app .calc-disclosure > summary .summary-sub {
        display: block;
        font-size: 0.8125rem;
        font-weight: 400;
        color: var(--bs-secondary-color, #676b7b);
        margin-top: 0.1rem;
    }
    .calc-app .calc-disclosure[open] > summary {
        border-bottom: 1px solid var(--calc-border);
        background: var(--calc-soft);
    }
    .calc-app .calc-disclosure-body { padding: 1rem; }
    .calc-app .calc-disclosure .calc-disclosure .calc-disclosure-body { padding: 0.85rem; }

    /* Dashboard module cards */
    .calc-app .calc-module-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }
    .calc-app .calc-module-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: var(--calc-card-bg);
        border: 0;
        border-radius: var(--calc-card-radius);
        box-shadow: var(--calc-card-shadow);
        padding: 1rem;
        color: inherit;
        text-decoration: none;
        transition: box-shadow 0.15s ease, transform 0.15s ease;
    }
    .calc-app .calc-module-card:hover {
        box-shadow: var(--bs-box-shadow-lg, 0 0.375rem 1.25rem 0 rgba(38, 43, 67, 0.18));
        transform: translateY(-2px);
        color: inherit;
    }
    .calc-app .calc-module-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }
    .calc-app .calc-module-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.35rem;
        height: 2.35rem;
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        background: var(--calc-primary-soft);
        color: var(--calc-primary);
        font-size: 1.15rem;
    }
    .calc-app .calc-module-num {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--bs-secondary-color, #676b7b);
        letter-spacing: 0.04em;
    }
    .calc-app .calc-module-card h3 {
        font-size: 1.0625rem;
        font-weight: 500;
        margin-bottom: 0.3rem;
    }
    .calc-app .calc-module-card p {
        font-size: 0.8125rem;
        color: var(--bs-body-color, #676b7b);
        margin-bottom: 0.65rem;
        line-height: 1.4;
    }
    .calc-app .calc-module-purpose {
        font-size: 0.75rem;
        color: var(--bs-info-text-emphasis, #0f4f64);
        background: var(--bs-info-bg-subtle, rgba(38, 198, 249, 0.15));
        border-radius: var(--bs-border-radius, 0.375rem);
        padding: 0.4rem 0.55rem;
        margin-bottom: 0.8rem;
        line-height: 1.35;
    }
    .calc-app .calc-module-cta {
        margin-top: auto;
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--calc-primary);
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Dashboard helpers */
    .calc-app .calc-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.85rem;
    }
    .calc-app .calc-section-head h2 {
        font-size: 1.125rem;
        font-weight: 500;
        margin: 0;
    }
    .calc-app .calc-section-head p {
        font-size: 0.8125rem;
        color: var(--bs-body-color, #676b7b);
        margin: 0.2rem 0 0;
    }
    .calc-app .calc-chart-panel {
        background: var(--calc-card-bg);
        border: 1px solid var(--calc-border);
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        padding: 0.85rem;
        height: 100%;
    }
    .calc-app .calc-chart-panel .title {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--calc-heading);
        margin-bottom: 0.5rem;
    }
    .calc-app .calc-fact-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem 1.75rem;
        padding: 0.85rem 1rem;
        background: var(--bs-body-bg, #f7f7f9);
        border: 1px solid var(--calc-border);
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        font-size: 0.8125rem;
        color: var(--bs-body-color, #676b7b);
    }
    .calc-app .calc-fact-strip strong {
        color: var(--calc-heading);
        font-size: 0.9375rem;
        font-variant-numeric: tabular-nums;
    }
    .calc-app .calc-inline-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    /* Result highlight */
    .calc-app .calc-result-hero {
        background: var(--calc-card-bg);
        border: 0;
        border-radius: var(--calc-card-radius);
        box-shadow: var(--calc-card-shadow);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }
    .calc-app .calc-result-hero .eyebrow {
        font-size: 0.8125rem;
        font-weight: 500;
        letter-spacing: 0;
        text-transform: none;
        color: var(--calc-primary);
        margin-bottom: 0.3rem;
    }
    .calc-app .calc-result-hero .main-value {
        font-size: clamp(1.7rem, 4vw, 2.15rem);
        font-weight: 700;
        color: var(--calc-primary);
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }
    .calc-app .calc-result-hero .main-label {
        font-size: 0.9375rem;
        color: var(--calc-heading);
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    .calc-app .calc-result-hero .main-sub {
        font-size: 0.8125rem;
        color: var(--bs-body-color, #676b7b);
    }
    .calc-app .calc-result-hero .calc-hero-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
        gap: 1rem;
        align-items: center;
    }
    .calc-app .calc-result-hero .calc-hero-secondary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem;
    }
    .calc-app .calc-result-hero .mini-metric {
        background: var(--calc-soft);
        border: 0;
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        padding: 0.65rem 0.75rem;
    }
    .calc-app .calc-result-hero .mini-metric .label {
        font-size: 0.75rem;
        color: var(--bs-secondary-color, #676b7b);
        margin-bottom: 0.15rem;
    }
    .calc-app .calc-result-hero .mini-metric .value {
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--calc-heading);
        font-variant-numeric: tabular-nums;
        line-height: 1.25;
    }
    .calc-app .calc-result-disclaimer {
        font-size: 0.8125rem;
        color: var(--bs-secondary-color, #676b7b);
        margin-top: 0.85rem;
        border-top: 1px solid var(--calc-border);
        padding-top: 0.65rem;
    }

    /* Empty state */
    .calc-app .calc-empty {
        background: var(--calc-card-bg);
        border: 0;
        border-radius: var(--calc-card-radius);
        box-shadow: var(--calc-card-shadow);
        padding: 2.2rem 1.5rem;
        text-align: center;
        color: var(--bs-body-color, #676b7b);
    }
    .calc-app .calc-empty > i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: var(--bs-border-radius-lg, 0.5rem);
        font-size: 1.5rem;
        color: var(--calc-primary);
        background: var(--calc-primary-soft);
    }
    .calc-app .calc-empty .calc-serif { color: var(--calc-heading); }

    /* Chart */
    .calc-app .calc-chart-wrap { position: relative; min-height: 260px; }
    .calc-app .calc-chart-wrap canvas { max-height: 290px; }

    /* Loading button (tombol memakai style .btn template) */
    .calc-app .btn.is-loading { opacity: 0.8; pointer-events: none; }
    .calc-app .btn.is-loading .calc-spinner {
        display: inline-block;
        width: 0.85rem;
        height: 0.85rem;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        animation: calc-spin 0.7s linear infinite;
        margin-right: 0.4rem;
        vertical-align: -0.12rem;
    }
    @keyframes calc-spin { to { transform: rotate(360deg); } }

    /* Responsive table -> stacked cards */
    @media (min-width: 1200px) {
        .calc-app .calc-hero h1 { font-size: 1.5rem; }
    }
    @media (max-width: 991px) {
        .calc-app .calc-module-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767px) {
        .calc-app .calc-hero h1 { font-size: 1.3rem; }
        .calc-app .calc-form-actions { justify-content: stretch; flex-direction: column; align-items: stretch; }
        .calc-app .calc-form-actions .btn { width: 100%; }
        .calc-app .calc-save-option { max-width: none; margin-right: 0; }
        .calc-app .calc-result-hero { padding: 1rem; }
        .calc-app .calc-result-hero .calc-hero-grid { grid-template-columns: 1fr; }
        .calc-app .calc-result-hero .calc-hero-secondary { grid-template-columns: 1fr 1fr; }
        .calc-app .calc-module-grid { grid-template-columns: 1fr; }
        .calc-app .calc-chart-wrap { min-height: 230px; }
        .calc-app .calc-process-step { min-width: 7.9rem; }

        .calc-app .calc-table-stack thead { display: none; }
        .calc-app .calc-table-stack,
        .calc-app .calc-table-stack tbody,
        .calc-app .calc-table-stack tr,
        .calc-app .calc-table-stack td { display: block; width: 100%; }
        .calc-app .calc-table-stack tr {
            padding: 0.75rem 0.9rem;
            border-bottom: 1px solid var(--calc-border);
        }
        .calc-app .calc-table-stack tbody tr:last-child { border-bottom: 0; }
        .calc-app .calc-table-stack td {
            border: 0;
            padding: 0.25rem 0;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
            text-align: right;
        }
        .calc-app .calc-table-stack td::before {
            content: attr(data-label);
            flex: 0 0 38%;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--bs-secondary-color, #676b7b);
            padding-top: 0.1rem;
        }
        .calc-app .calc-table-stack td > div:not(.d-inline-flex) {
            flex: 1 1 auto;
            min-width: 0;
        }
        .calc-app .calc-table-stack td[data-label=""]::before { display: none; }
        .calc-app .calc-table-stack td[data-label=""] { justify-content: flex-start; text-align: left; }
        .calc-app .calc-table-stack td.num { white-space: normal; }
        .calc-app .calc-table-stack .total-row td { background: transparent; }
    }
</style>
