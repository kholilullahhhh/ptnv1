<style>
    .calc-app {
        --calc-primary: var(--bs-primary, #696cff);
        --calc-primary-rgb: var(--bs-primary-rgb, 105, 108, 255);
        --calc-border: var(--bs-border-color, #d9dee3);
        --calc-muted: var(--bs-secondary-color, #697a8d);
        --calc-heading: var(--bs-heading-color, #566a7f);
        --calc-card-bg: var(--bs-card-bg, #ffffff);
        --calc-card-shadow: 0 0.125rem 0.375rem rgba(67, 89, 113, 0.1);
    }

    .calc-app h1, .calc-app h2, .calc-app h3, .calc-app h4 {
        font-family: inherit;
        letter-spacing: 0;
        color: var(--calc-heading);
    }

    .calc-app .calc-serif {
        font-family: inherit;
        font-weight: 600;
        letter-spacing: 0;
        color: var(--calc-heading);
    }

    /* Page header: mengikuti heading halaman admin Sneat */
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
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 0.25rem;
    }
    .calc-app .calc-hero p {
        color: var(--calc-muted);
        font-size: 0.875rem;
        margin-bottom: 0;
        max-width: 820px;
    }
    .calc-app .calc-breadcrumb {
        font-size: 0.75rem;
        text-transform: none;
        letter-spacing: 0;
        color: var(--calc-muted);
        margin-bottom: 0.35rem;
    }
    .calc-app .calc-breadcrumb a {
        color: var(--calc-primary);
        text-decoration: none;
    }
    .calc-app .calc-breadcrumb a:hover { text-decoration: underline; }

    /* Card: disamakan dengan komponen .card Sneat */
    .calc-app .calc-card {
        background: var(--calc-card-bg);
        border: 1px solid var(--calc-border);
        border-radius: 0.5rem;
        box-shadow: var(--calc-card-shadow);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .calc-app .calc-card-header {
        padding: 1rem 1.25rem;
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
        font-size: 1rem;
        font-weight: 600;
        color: var(--calc-heading);
    }
    .calc-app .calc-card-header h5 i { color: var(--calc-primary); }
    .calc-app .calc-card-body { padding: 1.25rem; }

    /* Kartu metrik / KPI */
    .calc-app .calc-metric {
        background: var(--calc-card-bg);
        border: 1px solid var(--calc-border);
        border-radius: 0.5rem;
        box-shadow: var(--calc-card-shadow);
        padding: 1rem 1.15rem;
        height: 100%;
        position: relative;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }
    .calc-app .calc-metric .label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
        color: var(--calc-muted);
        margin-bottom: 0.35rem;
    }
    .calc-app .calc-metric .value {
        font-family: inherit;
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--calc-heading);
        line-height: 1.25;
    }
    .calc-app .calc-metric .sub {
        font-size: 0.78rem;
        color: var(--calc-muted);
        margin-top: 0.25rem;
    }
    .calc-app .calc-metric.accent {
        background: rgba(var(--calc-primary-rgb), 0.06);
        border-color: rgba(var(--calc-primary-rgb), 0.28);
    }
    .calc-app .calc-metric.accent .value { color: var(--calc-primary); }
    .calc-app a:hover > .calc-metric {
        border-color: rgba(var(--calc-primary-rgb), 0.45);
        box-shadow: 0 0.25rem 0.75rem rgba(67, 89, 113, 0.16);
        transform: translateY(-2px);
    }

    /* Badge mengikuti bg-label-* Sneat */
    .calc-app .calc-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.72rem;
        font-weight: 600;
        line-height: 1.2;
        padding: 0.3em 0.55em;
        border-radius: 0.3rem;
        background: rgba(var(--calc-primary-rgb), 0.12);
        color: var(--calc-primary);
        white-space: nowrap;
    }
    .calc-app .calc-badge.forest {
        background: rgba(var(--bs-success-rgb, 113, 221, 55), 0.14);
        color: #3a8e0d;
    }
    .calc-app .calc-badge.warn {
        background: rgba(var(--bs-warning-rgb, 255, 171, 0), 0.16);
        color: #9a6700;
    }
    .calc-app .calc-badge.danger {
        background: rgba(var(--bs-danger-rgb, 255, 62, 29), 0.14);
        color: #c62828;
    }

    /* Tabel mengikuti .table.table-hover Sneat */
    .calc-app .calc-table {
        width: 100%;
        margin-bottom: 0;
        font-size: 0.875rem;
        color: var(--bs-body-color);
        border-collapse: collapse;
    }
    .calc-app .calc-table th {
        padding: 0.7rem 0.9rem;
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--calc-muted);
        font-weight: 600;
        background: transparent;
        border-bottom: 1px solid var(--calc-border);
        white-space: nowrap;
    }
    .calc-app .calc-table td {
        padding: 0.7rem 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(67, 89, 113, 0.08);
    }
    .calc-app .calc-table tbody tr:last-child td { border-bottom: 0; }
    .calc-app .calc-table tbody tr:hover td { background-color: rgba(67, 89, 113, 0.03); }
    .calc-app .calc-table .num {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .calc-app .calc-table .total-row td {
        font-weight: 600;
        color: var(--calc-heading);
        background: rgba(var(--calc-primary-rgb), 0.05);
    }
    .calc-app .calc-table .total-row:hover td {
        background: rgba(var(--calc-primary-rgb), 0.08);
    }

    /* Form & aksi */
    .calc-app .calc-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        align-items: center;
        justify-content: flex-end;
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid var(--calc-border);
    }
    .calc-app .calc-note {
        font-size: 0.78rem;
        color: var(--calc-muted);
    }
    .calc-app .calc-kv {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.55rem 0;
        border-bottom: 1px solid rgba(67, 89, 113, 0.1);
        font-size: 0.85rem;
    }
    .calc-app .calc-kv:last-child { border-bottom: none; }
    .calc-app .calc-kv span:first-child { color: var(--calc-muted); }
    .calc-app .calc-kv span:last-child {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        text-align: right;
    }

    /* Empty state */
    .calc-app .calc-empty {
        background: var(--calc-card-bg);
        border: 1px solid var(--calc-border);
        border-radius: 0.5rem;
        box-shadow: var(--calc-card-shadow);
        padding: 2.5rem 1.5rem;
        text-align: center;
        color: var(--calc-muted);
    }
    .calc-app .calc-empty > i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 0.5rem;
        font-size: 1.5rem;
        color: var(--calc-primary);
        background: rgba(var(--calc-primary-rgb), 0.12);
    }
    .calc-app .calc-empty .calc-serif { color: var(--calc-heading); }

    /* Chart */
    .calc-app .calc-chart-wrap { position: relative; min-height: 280px; }
    .calc-app .calc-chart-wrap canvas { max-height: 300px; }

    /* Loading button */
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

    @media (max-width: 767px) {
        .calc-app .calc-card-header { padding: 0.9rem 1rem; }
        .calc-app .calc-card-body { padding: 1rem; }
        .calc-app .calc-form-actions { justify-content: stretch; }
        .calc-app .calc-form-actions .btn { flex: 1 1 auto; }
        .calc-app .calc-chart-wrap { min-height: 240px; }
    }
</style>
