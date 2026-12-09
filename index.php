<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT id, package_name, category, price, available_seats FROM packages ORDER BY id DESC');
$records = $stmt->fetchAll();

$totalRecords = count($records);
$totalSeats = array_sum(array_column($records, 'available_seats'));
$avgPrice = $totalRecords > 0 ? number_format(array_sum(array_column($records, 'price')) / $totalRecords, 2) : '0.00';

$msg = $_GET['msg'] ?? '';
$toastText = '';
if ($msg === 'created') {
    $toastText = 'New record added to jimenez2450362.packages successfully.';
} elseif ($msg === 'updated') {
    $toastText = 'Record updated in jimenez2450362.packages successfully.';
} elseif ($msg === 'deleted') {
    $toastText = 'Record deleted from jimenez2450362.packages successfully.';
}

$pageTitle = 'Travel Package Information System';
$systemName = 'Travel Package System';
$caseNumber = '05';
$systemIcon = '✈️';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('wt_theme_mode') === 'light') {
                    document.documentElement.classList.add('light-init');
                }
            } catch (e) {}
        })();
    </script>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        :root {
            --bg-gradient: linear-gradient(135deg, #060b16 0%, #0d172a 52%, #071926 100%);
            --surface: rgba(17, 24, 39, 0.82);
            --surface-strong: rgba(15, 23, 42, 0.96);
            --surface-subtle: rgba(148, 163, 184, 0.08);
            --border: rgba(255, 255, 255, 0.13);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --accent: #00f5d4;
            --accent-glow: rgba(0, 245, 212, 0.25);
            --gold: #ffd700;
            --success: #4ade80;
            --success-bg: rgba(74, 222, 128, 0.14);
            --warning: #fbbf24;
            --warning-bg: rgba(251, 191, 36, 0.14);
            --danger: #f87171;
            --danger-bg: rgba(239, 68, 68, 0.15);
            --input-bg: rgba(10, 15, 28, 0.72);
            --shadow: 0 20px 45px rgba(0, 0, 0, 0.42);
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html.light-init body,
        body.light-mode {
            --bg-gradient: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 55%, #dbeafe 100%);
            --surface: rgba(255, 255, 255, 0.9);
            --surface-strong: rgba(255, 255, 255, 0.98);
            --surface-subtle: rgba(15, 23, 42, 0.05);
            --border: rgba(15, 23, 42, 0.12);
            --text: #0f172a;
            --muted: #334155;
            --accent: #0284c7;
            --accent-glow: rgba(2, 132, 199, 0.2);
            --gold: #dc2626;
            --success: #15803d;
            --success-bg: rgba(22, 163, 74, 0.12);
            --warning: #b45309;
            --warning-bg: rgba(217, 119, 6, 0.12);
            --danger: #dc2626;
            --danger-bg: rgba(220, 38, 38, 0.11);
            --input-bg: rgba(255, 255, 255, 0.96);
            --shadow: 0 18px 38px rgba(15, 23, 42, 0.1);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            transition: background 0.35s ease, color 0.35s ease;
            overflow-wrap: break-word;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
            background: var(--surface-strong);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            padding: 12px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--accent), var(--gold));
            color: #060b16;
            font-weight: 800;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-text {
            min-width: 0;
        }

        .brand-text strong {
            display: block;
            font-size: 0.98rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-text span {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 0.5px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .nav-btn, .theme-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 10px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.25s var(--ease), border-color 0.25s ease, color 0.25s ease;
        }

        .nav-btn:hover, .theme-btn:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
            color: var(--accent);
        }

        .nav-btn.active-case {
            border-color: var(--accent);
            background: rgba(0, 245, 212, 0.14);
            color: var(--accent);
        }

        .theme-btn {
            padding: 8px 11px;
            font-size: 1rem;
        }

        .subnav-bar {
            width: 100%;
            background: rgba(0, 245, 212, 0.05);
            border-bottom: 1px solid var(--border);
            padding: 9px 5%;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 0.8rem;
        }

        .db-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--success);
            font-weight: 700;
        }

        .case-switcher {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .case-switcher .nav-btn {
            padding: 5px 10px;
            font-size: 0.76rem;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            min-width: 0;
            margin: 0 auto;
            padding: 28px 5% 64px;
        }

        .container-narrow {
            max-width: 720px;
        }

        .toast-banner {
            background: var(--success-bg);
            border: 1px solid rgba(74, 222, 128, 0.42);
            color: var(--success);
            border-radius: 14px;
            padding: 13px 18px;
            margin-bottom: 18px;
            font-size: 0.9rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px 20px;
            box-shadow: var(--shadow);
        }

        .kpi-card span {
            display: block;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .kpi-card strong {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--accent);
        }

        .table-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .search-box {
            position: relative;
            flex: 1 1 280px;
            max-width: 420px;
        }

        .search-box input {
            padding-left: 38px;
        }

        .search-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.95rem;
            color: var(--muted);
            pointer-events: none;
        }

        .page-header {
            background: var(--surface);
            border: 1px solid var(--border);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 22px;
            padding: 26px 28px;
            margin-bottom: 22px;
            box-shadow: var(--shadow);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .page-header > div {
            min-width: 0;
            max-width: 100%;
        }

        .kicker {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 4px;
        }

        .page-header h1 {
            font-size: clamp(1.45rem, 2.8vw, 2.05rem);
            line-height: 1.22;
            margin-bottom: 4px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 10px 18px;
            border-radius: 12px;
            border: 1px solid transparent;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.25s var(--ease), box-shadow 0.25s ease, border-color 0.25s ease, filter 0.25s ease;
        }

        .btn-primary {
            background: var(--accent);
            color: #060b16;
            box-shadow: 0 8px 22px var(--accent-glow);
        }

        body.light-mode .btn-primary {
            color: #ffffff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 12px 28px var(--accent-glow);
        }

        .btn-secondary {
            background: var(--surface-subtle);
            color: var(--text);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-danger {
            background: #ef4444;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.28);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            filter: brightness(1.07);
        }

        .panel-card {
            background: var(--surface);
            border: 1px solid var(--border);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 22px;
            padding: 24px;
            box-shadow: var(--shadow);
            min-width: 0;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.92rem;
        }

        thead {
            background: var(--surface-subtle);
        }

        th {
            padding: 14px 16px;
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--accent);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            color: var(--text);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: var(--surface-subtle);
        }

        .id-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 8px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.82rem;
            font-weight: 700;
            background: var(--surface-subtle);
            border: 1px solid var(--border);
            color: var(--gold);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .badge-success {
            background: var(--success-bg);
            color: var(--success);
        }

        .badge-warning {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .badge-info {
            background: rgba(0, 245, 212, 0.14);
            color: var(--accent);
        }

        .row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid var(--border);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .action-link:hover {
            transform: translateY(-1px);
        }

        .action-view {
            background: rgba(0, 245, 212, 0.12);
            color: var(--accent);
        }

        .action-edit {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .action-delete {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field-group label {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--text);
        }

        .field-hint {
            font-size: 0.78rem;
            color: var(--muted);
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="date"],
        select {
            width: 100%;
            max-width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--input-bg);
            color: var(--text);
            font-family: inherit;
            font-size: 16px;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 6px;
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid rgba(239, 68, 68, 0.38);
            color: var(--danger);
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert-error ul {
            margin-left: 18px;
            margin-top: 6px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .detail-item {
            background: var(--surface-subtle);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 16px;
        }

        .detail-item.full-span {
            grid-column: 1 / -1;
        }

        .detail-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: var(--accent);
            margin-bottom: 4px;
        }

        .detail-value {
            font-size: 1.02rem;
            font-weight: 600;
            color: var(--text);
        }

        .delete-warning-box {
            background: var(--danger-bg);
            border: 1px solid rgba(239, 68, 68, 0.35);
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .delete-warning-box h2 {
            color: var(--danger);
            font-size: 1.12rem;
            margin-bottom: 6px;
        }

        .empty-state {
            text-align: center;
            padding: 36px 16px;
            color: var(--muted);
        }

        @media (max-width: 720px) {
            .topbar {
                padding: 11px 4%;
            }

            .hide-mobile {
                display: none;
            }

            .kpi-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 22px 4% 48px;
            }

            .page-header, .panel-card {
                padding: 20px 16px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            .table-responsive {
                border: none;
                overflow: visible;
            }

            tbody tr {
                background: var(--surface-subtle);
                border: 1px solid var(--border);
                border-radius: 16px;
                padding: 12px 14px;
                margin-bottom: 14px;
            }

            tbody tr:last-child {
                margin-bottom: 0;
            }

            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 8px 0;
                border-bottom: 1px dashed var(--border);
                text-align: right;
            }

            td:last-child {
                border-bottom: none;
                padding-top: 12px;
                justify-content: flex-start;
            }

            td::before {
                content: attr(data-label);
                font-size: 0.74rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.7px;
                color: var(--accent);
                text-align: left;
                flex-shrink: 0;
            }

            td.actions-cell::before {
                display: none;
            }

            .row-actions {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
            }

            .action-link {
                justify-content: center;
                padding: 9px 8px;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand-group">
        <div class="brand-icon"><?= $systemIcon ?></div>
        <div class="brand-text">
            <strong><?= htmlspecialchars($systemName, ENT_QUOTES, 'UTF-8') ?></strong>
            <span>CASE <?= htmlspecialchars($caseNumber, ENT_QUOTES, 'UTF-8') ?> &bull; jimenez2450362</span>
        </div>
    </div>
    <div class="topbar-actions">
        <a href="../5-cases-system.html" class="nav-btn">&larr; 5 Cases</a>
        <a href="../index.html" class="nav-btn hide-mobile">Portfolio</a>
        <button type="button" id="themeToggleBtn" class="theme-btn" title="Toggle Dark / Light Mode" aria-label="Toggle Dark or Light Mode">🌙</button>
    </div>
</header>
<div class="subnav-bar">
    <span class="db-status-pill">&#9989; DB: jimenez2450362 &bull; CREATE TABLE Active</span>
    <div class="case-switcher">
        <a href="../plant-nursery-system/index.php" class="nav-btn">01 Plants</a>
        <a href="../volunteer-assignment-system/index.php" class="nav-btn">02 Volunteers</a>
        <a href="../club-member-system/index.php" class="nav-btn">03 Members</a>
        <a href="../parking-permit-system/index.php" class="nav-btn">04 Permits</a>
        <a href="../travel-package-system/index.php" class="nav-btn active-case">05 Packages</a>
    </div>
</div>

<main class="container">
    <?php if ($toastText !== ''): ?>
        <div class="toast-banner" id="toastBanner">
            <span>&#9989; <?= htmlspecialchars($toastText, ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="nav-btn" onclick="document.getElementById('toastBanner').remove()" style="padding:4px 10px;">Dismiss</button>
        </div>
    <?php endif; ?>

    <section class="page-header">
        <div>
            <span class="kicker">TOUR & PACKAGE CATALOG</span>
            <h1>Travel Package Information System</h1>
            <p>Manage advertised tour packages, pricing, and remaining seat availability.</p>
        </div>
        <a href="create.php" class="btn btn-primary">+ Add New Package</a>
    </section>

    <section class="kpi-grid">
        <div class="kpi-card"><span>Tour Packages</span><strong><?= $totalRecords ?></strong></div>
        <div class="kpi-card"><span>Available Seats</span><strong><?= $totalSeats ?></strong></div>
        <div class="kpi-card"><span>Average Rate</span><strong>&#8369;<?= $avgPrice ?></strong></div>
    </section>

    <section class="panel-card">
        <div class="table-toolbar">
            <div class="search-box">
                <span class="search-icon">&#128269;</span>
                <input type="text" id="liveSearchInput" placeholder="Filter records instantly..." aria-label="Filter records">
            </div>
            <span id="rowCounterBadge" class="badge badge-info">Showing <?= count($records) ?> record(s)</span>
        </div>

        <?php if (empty($records)): ?>
            <div class="empty-state">
                <p>No records found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Package Name</th><th>Category</th><th>Price</th><th>Available Seats</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row): ?>
                            <tr>
                                <td data-label="ID"><span class="id-pill">#<?= htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Package Name"><strong><?= htmlspecialchars($row['package_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Category"><?= htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Price"><strong>&#8369;<?= htmlspecialchars(number_format((float)$row['price'], 2), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Available Seats">
                                    <span class="badge <?= (int)$row['available_seats'] > 0 ? 'badge-success' : 'badge-warning' ?>">
                                        <?= htmlspecialchars((string)$row['available_seats'], ENT_QUOTES, 'UTF-8') ?> seats
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <div class="row-actions">
                                        <a href="view.php?id=<?= urlencode((string)$row['id']) ?>" class="action-link action-view">View</a>
                                        <a href="edit.php?id=<?= urlencode((string)$row['id']) ?>" class="action-link action-edit">Edit</a>
                                        <a href="delete.php?id=<?= urlencode((string)$row['id']) ?>" class="action-link action-delete">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<script>
    (function () {
        const btn = document.getElementById('themeToggleBtn');
        const body = document.body;
        const html = document.documentElement;

        function applySavedTheme() {
            let isLight = false;
            try {
                isLight = localStorage.getItem('wt_theme_mode') === 'light';
            } catch (e) {}
            body.classList.toggle('light-mode', isLight);
            html.classList.remove('light-init');
            if (btn) btn.textContent = isLight ? '☀️' : '🌙';
        }

        applySavedTheme();

        if (btn) {
            btn.addEventListener('click', function () {
                const nextLight = !body.classList.contains('light-mode');
                body.classList.toggle('light-mode', nextLight);
                btn.textContent = nextLight ? '☀️' : '🌙';
                try {
                    localStorage.setItem('wt_theme_mode', nextLight ? 'light' : 'dark');
                } catch (e) {}
            });
        }

        const searchInput = document.getElementById('liveSearchInput');
        const counterBadge = document.getElementById('rowCounterBadge');
        const tableRows = Array.from(document.querySelectorAll('tbody tr'));
        if (searchInput && tableRows.length > 0) {
            searchInput.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();
                let visible = 0;
                tableRows.forEach(function (tr) {
                    const match = tr.textContent.toLowerCase().includes(query);
                    tr.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (counterBadge) {
                    counterBadge.textContent = 'Showing ' + visible + ' of ' + tableRows.length + ' record(s)';
                }
            });
        }
    })();
</script>
</body>
</html>
