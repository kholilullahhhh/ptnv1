<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .calc-app {
        --calc-forest: #183D2B;
        --calc-coffee: #6F4E37;
        --calc-cream: #F5F0E8;
        --calc-bg: #FAF9F6;
        --calc-dark: #382015;
        --calc-border: rgba(56, 32, 21, 0.12);
        --calc-muted: #7A6A5F;
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--calc-dark);
    }

    .calc-app h1, .calc-app h2, .calc-app h3, .calc-app h4, .calc-app .calc-serif {
        font-family: 'Cormorant Garamond', Georgia, serif;
        letter-spacing: -0.01em;
        color: var(--calc-forest);
    }

    .calc-app .calc-hero {
        background: linear-gradient(135deg, #183D2B 0%, #234e38 55%, #382015 100%);
        color: #F5F0E8;
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .calc-app .calc-hero::after {
        content: "";
        position: absolute;
        right: -60px;
        top: -60px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(245, 240, 232, 0.16), transparent 70%);
    }
    .calc-app .calc-hero h1 {
        color: #F5F0E8;
        font-size: 2.1rem;
        margin-bottom: 0.25rem;
    }
    .calc-app .calc-hero p {
        color: rgba(245, 240, 232, 0.8);
        margin-bottom: 0;
        max-width: 820px;
    }
    .calc-app .calc-hero .calc-breadcrumb {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: rgba(245, 240, 232, 0.65);
        margin-bottom: 0.35rem;
    }
    .calc-app .calc-hero .calc-breadcrumb a { color: rgba(245, 240, 232, 0.9); text-decoration: none; }

    .calc-app .calc-card {
        background: #FFFFFF;
        border: 1px solid var(--calc-border);
        border-radius: 18px;
        box-shadow: 0 12px 30px -22px rgba(56, 32, 21, 0.35);
        margin-bottom: 1.25rem;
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
    .calc-app .calc-card-header h5 { margin: 0; font-weight: 600; }
    .calc-app .calc-card-body { padding: 1.25rem; }

    .calc-app .calc-metric {
        background: #fff;
        border: 1px solid var(--calc-border);
        border-radius: 16px;
        padding: 1rem 1.1rem;
        height: 100%;
        position: relative;
    }
    .calc-app .calc-metric .label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--calc-muted);
        margin-bottom: 0.35rem;
    }
    .calc-app .calc-metric .value {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--calc-forest);
        line-height: 1.15;
    }
    .calc-app .calc-metric .sub { font-size: 0.78rem; color: var(--calc-muted); margin-top: 0.25rem; }
    .calc-app .calc-metric.accent { background: var(--calc-cream); }

    .calc-app .form-label { font-size: 0.82rem; font-weight: 600; color: var(--calc-dark); margin-bottom: 0.3rem; }
    .calc-app .form-control, .calc-app .form-select {
        border-color: rgba(56, 32, 21, 0.18);
        border-radius: 10px;
        font-size: 0.9rem;
        background-color: #fff;
    }
    .calc-app .form-control:focus, .calc-app .form-select:focus {
        border-color: var(--calc-forest);
        box-shadow: 0 0 0 0.2rem rgba(24, 61, 43, 0.12);
    }
    .calc-app .input-group-text {
        background: var(--calc-cream);
        border-color: rgba(56, 32, 21, 0.18);
        border-radius: 10px;
        font-size: 0.82rem;
        color: var(--calc-coffee);
    }

    .calc-app .btn-calc-primary {
        background: var(--calc-forest);
        border: 1px solid var(--calc-forest);
        color: #F5F0E8;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.65rem 1.25rem;
    }
    .calc-app .btn-calc-primary:hover, .calc-app .btn-calc-primary:focus {
        background: var(--calc-dark);
        border-color: var(--calc-dark);
        color: #fff;
    }
    .calc-app .btn-calc-outline {
        background: transparent;
        border: 1px solid var(--calc-forest);
        color: var(--calc-forest);
        border-radius: 10px;
        font-weight: 600;
        padding: 0.55rem 1rem;
    }
    .calc-app .btn-calc-outline:hover { background: var(--calc-cream); color: var(--calc-dark); }
    .calc-app .btn-calc-coffee {
        background: var(--calc-coffee);
        border: 1px solid var(--calc-coffee);
        color: #fff;
        border-radius: 10px;
        font-weight: 600;
    }
    .calc-app .btn-calc-coffee:hover { background: var(--calc-dark); border-color: var(--calc-dark); color: #fff; }
    .calc-app .btn.is-loading { opacity: 0.75; pointer-events: none; }
    .calc-app .btn.is-loading .calc-spinner {
        display: inline-block;
        width: 0.85rem;
        height: 0.85rem;
        border: 2px solid rgba(255,255,255,0.45);
        border-top-color: #fff;
        border-radius: 50%;
        animation: calc-spin 0.7s linear infinite;
        margin-right: 0.4rem;
        vertical-align: -0.12rem;
    }
    @keyframes calc-spin { to { transform: rotate(360deg); } }

    .calc-app .calc-empty {
        border: 1px dashed rgba(111, 78, 55, 0.35);
        border-radius: 16px;
        background: var(--calc-bg);
        padding: 2rem 1.5rem;
        text-align: center;
        color: var(--calc-muted);
    }
    .calc-app .calc-empty i { font-size: 2rem; color: var(--calc-coffee); opacity: 0.7; }

    .calc-app .calc-table { width: 100%; font-size: 0.88rem; margin-bottom: 0; }
    .calc-app .calc-table th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--calc-muted);
        font-weight: 600;
        border-bottom: 1px solid var(--calc-border);
        padding: 0.65rem 0.75rem;
        white-space: nowrap;
    }
    .calc-app .calc-table td {
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid rgba(56, 32, 21, 0.07);
        vertical-align: middle;
    }
    .calc-app .calc-table tr:last-child td { border-bottom: none; }
    .calc-app .calc-table .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .calc-app .calc-table .total-row td { font-weight: 700; background: var(--calc-cream); color: var(--calc-dark); }

    .calc-app .calc-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.25rem 0.55rem;
        border-radius: 999px;
        background: var(--calc-cream);
        color: var(--calc-coffee);
    }
    .calc-app .calc-badge.forest { background: rgba(24, 61, 43, 0.12); color: var(--calc-forest); }
    .calc-app .calc-badge.warn { background: rgba(217, 119, 6, 0.12); color: #9a5b00; }
    .calc-app .calc-badge.danger { background: rgba(185, 28, 28, 0.12); color: #991b1b; }

    .calc-app .calc-section-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--calc-forest);
        margin-bottom: 0.75rem;
    }
    .calc-app .calc-kv { display: flex; justify-content: space-between; gap: 1rem; padding: 0.45rem 0; border-bottom: 1px dashed rgba(56, 32, 21, 0.12); font-size: 0.88rem; }
    .calc-app .calc-kv:last-child { border-bottom: none; }
    .calc-app .calc-kv span:first-child { color: var(--calc-muted); }
    .calc-app .calc-kv span:last-child { font-weight: 600; font-variant-numeric: tabular-nums; }

    .calc-app .calc-chart-wrap { position: relative; min-height: 260px; }
    .calc-app .calc-chart-wrap canvas { max-height: 300px; }

    .calc-app .calc-tabs { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1rem; }
    .calc-app .calc-tabs a {
        font-size: 0.82rem;
        padding: 0.4rem 0.75rem;
        border-radius: 999px;
        border: 1px solid var(--calc-border);
        color: var(--calc-coffee);
        text-decoration: none;
        background: #fff;
    }
    .calc-app .calc-tabs a.active, .calc-app .calc-tabs a:hover {
        background: var(--calc-forest);
        border-color: var(--calc-forest);
        color: #F5F0E8;
    }

    .calc-app .calc-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        align-items: center;
        justify-content: flex-end;
        margin-top: 1rem;
    }
    .calc-app .calc-note { font-size: 0.8rem; color: var(--calc-muted); }
    .calc-app .form-check-label { font-size: 0.86rem; }

    @media (max-width: 767px) {
        .calc-app .calc-hero { padding: 1.25rem; }
        .calc-app .calc-hero h1 { font-size: 1.65rem; }
    }
</style>
