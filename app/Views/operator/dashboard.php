<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard — MoneyLink</title>
    <meta name="viewport" content="width=1440">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>

<body>
    <div class="proto-bar">
        <div><span class="proto-label">MoneyLink Prototype —</span> Operator Interface</div>
        <div class="proto-tabs"><a href="<?= base_url('client/login') ?>"><button>Switch to Client Interface</button></a></div>
    </div>
    <div class="toast-stack" id="toast-stack"></div>
    <div class="op-shell">
        <aside class="op-sidebar">
            <div class="brand">
                <div class="brand-mark">ML</div>
                <div>
                    <div class="brand-name">MoneyLink</div>
                    <div class="brand-sub">Operator Console</div>
                </div>
            </div>
            <nav class="op-nav">
                <div class="nav-section-label">Overview</div>
                <a class="op-nav-item active" href="<?= base_url('dashboard') ?>"><svg width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>Dashboard</a>
                <div class="nav-section-label">Configuration</div>
                <a class="op-nav-item" href="<?= base_url('prefixes') ?>"><svg width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16v4H4zM4 12h10v4H4zM4 20h6v0H4z" />
                    </svg>Prefix Management</a>
                <a class="op-nav-item" href="<?= base_url('operations') ?>"><svg width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M2 12h20" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>Operation Types</a>
                <div class="nav-section-label">Clients</div>
                <a class="op-nav-item" href="<?= base_url('accounts') ?>"><svg width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2" />
                        <circle cx="18" cy="8" r="3" />
                        <path d="M22 21v-1.5a4.5 4.5 0 0 0-3-4.24" />
                    </svg>Client Accounts</a>
                <div class="nav-section-label">Reports</div>
                <a class="op-nav-item" href="<?= base_url('revenue') ?>"><svg width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18" />
                        <path d="M7 15l4-5 3 3 5-7" />
                    </svg>Revenue Statistics</a>
            </nav>
            <div class="op-sidebar-footer">
                <div class="op-profile-chip">
                    <div class="op-avatar">JR</div>
                    <div>
                        <div class="name">Julien Rakoto</div>
                        <div class="role">System Administrator</div>
                    </div>
                </div>
            </div>
        </aside>
        <div class="op-main">
            <header class="op-header">
                <div class="search-bar" style="min-width:340px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4.3-4.3" />
                    </svg>
                    <input class="input" placeholder="Search clients, transactions, prefixes…">
                </div>
                <div class="op-header-right">
                    <button class="header-icon-btn" title="Notifications">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.7 21a2 2 0 0 1-3.4 0" />
                        </svg>
                        <span class="notif-dot"></span>
                    </button>
                    <button class="header-icon-btn" title="Help">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.7-2.5 2-2.5 3.5" />
                            <path d="M12 17h.01" />
                        </svg>
                    </button>
                    <div class="dropdown">
                        <button class="op-avatar" style="border:none;cursor:pointer;"
                            onclick="toggleDropdown('user-menu')">JR</button>
                        <div class="dropdown-menu" id="dd-user-menu">
                            <div class="dropdown-item">Account settings</div>
                            <div class="dropdown-item">Team members</div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item danger" href="<?= base_url('client/logout') ?>">Sign out</a>
                        </div>
                    </div>
                </div>
            </header>
            <div class="breadcrumb">
                <span>Operator Console</span><span class="sep">/</span><span class="current">Dashboard</span>
            </div>
            <div class="op-content">
                <div class="op-page-head">
                    <div>
                        <h1 class="page-title">Dashboard</h1>
                        <div class="sub">Overview of platform activity — today, 20 Jul 2026</div>
                    </div>
                </div>

                <div class="kpi-grid section-gap">
                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-icon" style="background:var(--primary-lighter);color:var(--primary);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="9" cy="8" r="4" />
                                    <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2" />
                                </svg>
                            </span>
                        </div>
                        <div class="kpi-value"><?= number_format($total_clients, 0, '.', ',') ?></div>
                        <div class="kpi-label">Total Clients</div>
                        <div class="kpi-delta up">▲ 3.2% vs last week</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-icon"
                                style="background:var(--secondary-lighter);color:var(--secondary-dark);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M12 5v14M19 12l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                        <div class="kpi-value">Ar <?= number_format($total_deposits, 1, '.', ',') ?></div>
                        <div class="kpi-label">Deposits</div>
                        <div class="kpi-delta up">▲ 6.8% vs last week</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-icon" style="background:var(--warning-light);color:#92400E;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M12 19V5M5 12l7-7 7 7" />
                                </svg>
                            </span>
                        </div>
                        <div class="kpi-value">Ar <?= number_format($total_withdrawals, 1, '.', ',') ?></div>
                        <div class="kpi-label">Withdrawals</div>
                        <div class="kpi-delta down">▼ 1.4% vs last week</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-icon" style="background:var(--primary-lighter);color:var(--primary);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12" />
                                </svg>
                            </span>
                        </div>
                        <div class="kpi-value">Ar <?= number_format($total_transfers, 1, '.', ',') ?></div>
                        <div class="kpi-label">Transfers</div>
                        <div class="kpi-delta up">▲ 4.1% vs last week</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-icon"
                                style="background:var(--secondary-lighter);color:var(--secondary-dark);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v10M9 10h4.5a2 2 0 1 1 0 4H9" />
                                </svg>
                            </span>
                        </div>
                        <div class="kpi-value">Ar <?= number_format($total_revenue, 2, '.', ',') ?></div>
                        <div class="kpi-label">Revenue (fees)</div>
                        <div class="kpi-delta up">▲ 5.6% vs last week</div>
                    </div>
                </div>

                <div class="grid-2 section-gap">
                    <div class="card chart-card">
                        <div class="card-header" style="padding:0 0 var(--sp-5);border:none;">
                            <h2 class="section-title">Revenue overview</h2>
                            <div class="tab-row">
                                <button class="tab-btn active">6M</button>
                                <button class="tab-btn">1Y</button>
                                <button class="tab-btn">All</button>
                            </div>
                        </div>
                        <?php 
                        $vals = array_column($monthlyRevenue, 'revenu');
                        $maxRev = !empty($vals) ? max($vals) : 0;
                        ?>
                        <div class="bar-chart">
                            <?php foreach ($monthlyRevenue as $mRow): ?>
                                <?php $pctHeight = $maxRev > 0 ? ($mRow['revenu'] / $maxRev) * 100 : 0; ?>
                                <div class="bar-col">
                                    <div class="bar" style="height:<?= $pctHeight ?>%;" title="Ar <?= number_format($mRow['revenu'], 0) ?>"></div>
                                    <span class="bar-label"><?= esc($mRow['label']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card card-pad">
                        <h2 class="section-title" style="margin-bottom:var(--sp-5);">Operation split</h2>
                        <div style="display:flex;flex-direction:column;gap:var(--sp-4);">
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                                    <span>Deposits</span><span style="font-weight:600;"><?= $split['deposit'] ?>%</span>
                                </div>
                                <div style="height:8px;background:var(--gray-100);border-radius:4px;">
                                    <div style="width:<?= $split['deposit'] ?>%;height:100%;background:var(--primary);border-radius:4px;"></div>
                                </div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                                    <span>Withdrawals</span><span style="font-weight:600;"><?= $split['withdrawal'] ?>%</span>
                                </div>
                                <div style="height:8px;background:var(--gray-100);border-radius:4px;">
                                    <div style="width:<?= $split['withdrawal'] ?>%;height:100%;background:var(--warning);border-radius:4px;"></div>
                                </div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                                    <span>Transfers</span><span style="font-weight:600;"><?= $split['transfer'] ?>%</span>
                                </div>
                                <div style="height:8px;background:var(--gray-100);border-radius:4px;">
                                    <div style="width:<?= $split['transfer'] ?>%;height:100%;background:var(--secondary);border-radius:4px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="table-toolbar">
                        <h2 class="section-title">Recent transactions</h2>
                        <button class="btn btn-outline btn-sm">View all</button>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Client</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_transactions)): ?>
                                <?php foreach ($recent_transactions as $tx): ?>
                                    <tr>
                                        <td class="cell-strong">TX-<?= $tx['tx_id'] ?></td>
                                        <td><?= esc($tx['client_num'] ?? 'N/A') ?></td>
                                        <td><?= ucfirst(esc($tx['type_nom'])) ?></td>
                                        <td class="cell-strong">Ar <?= number_format($tx['montant'], 0, '.', ',') ?></td>
                                        <td>
                                            <span class="badge badge-success"><span class="badge-dot"></span>Completed</span>
                                        </td>
                                        <td class="cell-muted"><?= date('h:i A', strtotime($tx['date'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center;" class="cell-muted">No transactions found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>