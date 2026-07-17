<style>
    :root {
        --brand: {{ $branding['theme'] ?? '#0F3040' }};
        --brand-600: #0d2a37;
        --brand-700: #081a22;
        --brand-soft: #e7eef1;
        --brand-tint: #f3f6f8;
        --accent: #21b6a8;      /* teal accent — distinctive against the deep navy */
        --accent-2: #f4a340;
        --ok: #1f9d55;
        --warn: #d97706;
        --danger: #dc2626;
        --line: #e6ebee;
        --muted: #6b7a83;
        --ink: #16242b;
        --radius: 14px;
        --shadow: 0 1px 2px rgba(15,48,64,.05), 0 8px 24px -12px rgba(15,48,64,.18);
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: 'Inter', 'Noto Sans Bengali', system-ui, sans-serif;
        background: var(--brand-tint);
        color: var(--ink);
        font-size: 14.5px;
        -webkit-font-smoothing: antialiased;
    }
    html[lang="bn"] body { font-family: 'Noto Sans Bengali', 'Inter', system-ui, sans-serif; }
    ::-webkit-scrollbar { width: 10px; height: 10px; }
    ::-webkit-scrollbar-thumb { background: #c4d0d6; border-radius: 10px; border: 2px solid var(--brand-tint); }
    ::-webkit-scrollbar-thumb:hover { background: #a9b9c1; }

    .app-wrapper { display: flex; min-height: 100vh; }

    /* ===== Sidebar — distinctive deep gradient with accent rail ===== */
    .sidebar {
        width: 258px;
        background: linear-gradient(185deg, var(--brand) 0%, var(--brand-700) 100%);
        color: #cfdbe1; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; z-index: 1030;
        transition: transform .2s ease; box-shadow: 4px 0 24px -18px rgba(0,0,0,.6);
    }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.14); border-color: transparent; }
    .sidebar-brand {
        display: flex; align-items: center; gap: 11px; padding: 20px 18px;
        font-weight: 700; color: #fff; font-size: 15.5px; letter-spacing:.2px;
        border-bottom: 1px solid rgba(255,255,255,.08);
        position: sticky; top: 0; background: linear-gradient(185deg, var(--brand), var(--brand-600)); z-index:2;
    }
    .sidebar-brand img { width: 36px; height: 36px; object-fit: contain; border-radius: 9px; background:#fff; padding:3px; }
    .sidebar-brand i { font-size: 26px; color: var(--accent); }
    .sidebar-brand span { line-height:1.15; }
    .sidebar-nav { padding: 8px 12px 34px; }
    .sidebar-nav a {
        position: relative; display: flex; align-items: center; gap: 12px; padding: 9.5px 14px; margin: 2px 0;
        color: #aebec7; text-decoration: none; font-size: 14px; border-radius: 10px; transition: all .14s ease;
    }
    .sidebar-nav a i { font-size: 17px; width: 20px; text-align: center; color:#8ba0ab; transition: color .14s; }
    .sidebar-nav a:hover { background: rgba(255,255,255,.055); color: #fff; }
    .sidebar-nav a:hover i { color: var(--accent); }
    .sidebar-nav a.active {
        background: linear-gradient(90deg, rgba(33,182,168,.18), rgba(255,255,255,.02));
        color: #fff; font-weight: 600;
    }
    .sidebar-nav a.active::before {
        content:""; position:absolute; left:-12px; top:50%; transform:translateY(-50%);
        width:4px; height:22px; background:var(--accent); border-radius:0 4px 4px 0;
    }
    .sidebar-nav a.active i { color: var(--accent); }
    .nav-label { padding: 15px 14px 5px; font-size: 10.5px; text-transform: uppercase; letter-spacing: .11em; color: #62808d; font-weight: 700; }

    /* ===== Main ===== */
    .app-main { flex: 1; margin-left: 258px; display: flex; flex-direction: column; min-width: 0; }
    .topbar {
        background: rgba(255,255,255,.85); backdrop-filter: saturate(1.4) blur(8px);
        border-bottom: 1px solid var(--line); padding: 0 24px; height: 62px;
        display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 1020;
    }
    .page-title { font-size: 18px; font-weight: 700; margin: 0; color: var(--brand); letter-spacing:.2px; }
    .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
    .topbar-right .btn-light { background: var(--brand-tint); border: 1px solid var(--line); font-weight:500; }
    .btn-toggle { display: none; background: var(--brand-soft); color: var(--brand); border: 0; }
    .content { padding: 24px; flex: 1; max-width: 1500px; width: 100%; }

    /* ===== Cards ===== */
    .card { border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); background:#fff; }
    .card-header {
        background: #fff; border-bottom: 1px solid var(--line); font-weight: 650; padding: 14px 18px;
        border-radius: var(--radius) var(--radius) 0 0 !important; color: var(--brand); font-size: 14.5px;
    }
    .card-body { padding: 18px; }
    .list-group-item { border-color: var(--line); }

    /* ===== Stat tiles — layered with a soft ring motif ===== */
    .stat-card {
        border-radius: var(--radius); padding: 20px 22px; color: #fff; position: relative; overflow: hidden;
        box-shadow: var(--shadow); transition: transform .16s ease;
    }
    .stat-card:hover { transform: translateY(-3px); }
    .stat-card::after {
        content:""; position:absolute; right:-30px; bottom:-42px; width:130px; height:130px;
        border-radius:50%; background:rgba(255,255,255,.09);
    }
    .stat-card::before {
        content:""; position:absolute; right:6px; top:-38px; width:96px; height:96px;
        border-radius:50%; border:14px solid rgba(255,255,255,.07);
    }
    .stat-card .stat-icon { position: absolute; right: 16px; top: 15px; font-size: 40px; opacity: .28; z-index:1; }
    .stat-card .stat-value { font-size: 27px; font-weight: 750; letter-spacing:.3px; position:relative; z-index:1; }
    .stat-card .stat-label { font-size: 12.5px; opacity: .92; position:relative; z-index:1; }
    .bg-brand { background: var(--brand); }
    .bg-brand-2 { background: linear-gradient(135deg,#17566a,#0F3040); }
    .bg-ok { background: linear-gradient(135deg,#1fb083,#12805c); }
    .bg-warn { background: linear-gradient(135deg,#f0a83c,#d97a12); }
    .bg-info2 { background: linear-gradient(135deg,#2f8fbf,#1c5b87); }

    /* ===== Buttons ===== */
    .btn { border-radius: 9px; font-weight: 550; }
    .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; }
    .btn-brand:hover { background: var(--brand-600); border-color: var(--brand-600); color: #fff; box-shadow:0 6px 16px -8px var(--brand); }
    .btn-outline-brand { border-color: var(--brand); color: var(--brand); background:#fff; }
    .btn-outline-brand:hover { background: var(--brand); color: #fff; }
    a { color: var(--brand); text-decoration: none; }
    a:hover { color: var(--brand-600); }

    /* ===== Tables ===== */
    .table { --bs-table-hover-bg: var(--brand-tint); --bs-table-cell-padding-y: .72rem; --bs-table-cell-padding-x: .9rem; margin: 0; }
    .table thead th {
        background: var(--brand-tint); color: var(--brand); font-size: 11.5px; text-transform: uppercase;
        letter-spacing: .04em; border-bottom: 1px solid var(--line); white-space: nowrap; padding: 11px 14px;
    }
    .table td, .table th { vertical-align: middle; }
    .table tbody tr { transition: background .1s; }
    /* Action columns never wrap and keep even spacing between icon buttons */
    .table td.text-end { white-space: nowrap; }
    td .btn + .btn, td .btn + form, td form + .btn, td form + form { margin-left: 5px; }
    td form.d-inline { vertical-align: middle; }
    /* Wide tables scroll inside their card on small screens instead of breaking the layout */
    .card-body.p-0 { overflow-x: auto; }
    /* Edge gutter so table content aligns with the card header and never touches the card border */
    .card-body.p-0 > .table > thead > tr > *:first-child,
    .card-body.p-0 > .table > tbody > tr > *:first-child,
    .card-body.p-0 > .table > tfoot > tr > *:first-child { padding-left: 1.15rem; }
    .card-body.p-0 > .table > thead > tr > *:last-child,
    .card-body.p-0 > .table > tbody > tr > *:last-child,
    .card-body.p-0 > .table > tfoot > tr > *:last-child { padding-right: 1.15rem; }
    /* Keep inline forms in the page header aligned with sibling buttons */
    .page-head form { margin: 0; }

    /* ===== Forms ===== */
    .form-label { font-weight: 600; font-size: 13px; margin-bottom: 5px; color: #29393f; }
    .form-control, .form-select { border-color: #d7dfe3; border-radius: 9px; }
    .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(15,48,64,.1); }
    .required::after { content: " *"; color: var(--danger); }
    .input-group-text { background: var(--brand-tint); border-color:#d7dfe3; }

    /* ===== Badges ===== */
    .badge { font-weight: 600; letter-spacing:.2px; }
    .badge-soft { background: var(--brand-soft); color: var(--brand); }
    .badge.bg-paid { background: var(--ok) !important; }
    .badge.bg-unpaid { background: var(--danger) !important; }
    .badge.bg-partial { background: var(--warn) !important; }

    .text-brand { color: var(--brand) !important; }
    .bg-light { background: var(--brand-tint) !important; }

    /* ===== Page head ===== */
    .page-head { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
    .page-head h2 { font-size: 21px; font-weight: 750; margin: 0; color: var(--brand); display:flex; align-items:center; gap:9px; }
    .page-head h2 i { color: var(--accent); }
    .page-head h2 .count-badge {
        font-size: 12.5px; font-weight: 600; background: var(--brand-soft); color: var(--brand);
        padding: 2px 11px; border-radius: 20px; vertical-align: middle;
    }
    .page-head .spacer { margin-left: auto; }

    /* Quick-action tiles (dashboard) */
    .quick-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .quick-action {
        display: inline-flex; align-items: center; gap: 9px; padding: 11px 16px; border-radius: 11px;
        background: #fff; border: 1px solid var(--line); color: var(--brand); font-weight: 600; font-size: 13.5px;
        box-shadow: 0 1px 2px rgba(15,48,64,.04); transition: transform .12s ease, box-shadow .15s ease, border-color .15s;
    }
    .quick-action i { font-size: 18px; color: var(--accent); }
    .quick-action:hover { transform: translateY(-2px); box-shadow: var(--shadow); border-color: var(--brand-soft); color: var(--brand-600); }

    /* Loading state on submitting buttons */
    .btn.is-loading { pointer-events: none; opacity: .8; }

    /* Scroll-to-top button */
    #scrollTop {
        position: fixed; right: 22px; bottom: 22px; width: 44px; height: 44px; border: 0; border-radius: 50%;
        background: var(--brand); color: #fff; font-size: 19px; cursor: pointer; z-index: 1040;
        box-shadow: 0 8px 20px -6px rgba(15,48,64,.5); opacity: 0; visibility: hidden; transition: opacity .2s, transform .2s;
    }
    #scrollTop:hover { background: var(--brand-600); transform: translateY(-2px); }
    #scrollTop.show { opacity: 1; visibility: visible; }

    .alert { border-radius: 11px; border:0; }
    .alert-success { background:#e6f6ee; color:#0f6b3f; }
    .alert-danger { background:#fdeaea; color:#a01b1b; }
    .alert-warning { background:#fdf3e2; color:#8a5a12; }
    .alert-info { background:#e8f2f8; color:#1c5670; }

    .pagination { --bs-pagination-color: var(--brand); --bs-pagination-active-bg: var(--brand); --bs-pagination-active-border-color: var(--brand); --bs-pagination-hover-color: var(--brand-600); }

    @media (max-width: 992px) {
        .sidebar { transform: translateX(-100%); }
        .sidebar.open { transform: translateX(0); }
        .app-main { margin-left: 0; }
        .btn-toggle { display: inline-flex; }
    }

    @media print {
        .sidebar, .topbar, .no-print { display: none !important; }
        .app-main { margin-left: 0; }
        .content { padding: 0; }
        body { background: #fff; }
        .card { box-shadow: none; border-color:#ccc; }
    }
</style>
