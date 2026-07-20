<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Revenue Statistics — MoneyLink</title>
    <meta name="viewport" content="width=1440">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>

<body>
    <div class="proto-bar">
        <div><span class="proto-label">MoneyLink Prototype —</span> Operator Interface</div>
        <div class="proto-tabs"><a href="../client/login.html"><button>Switch to Client Interface</button></a></div>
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
                <a class="op-nav-item" href="dashboard"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>Dashboard</a>
                <div class="nav-section-label">Configuration</div>
                <a class="op-nav-item" href="prefixes"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16v4H4zM4 12h10v4H4zM4 20h6v0H4z" />
                    </svg>Prefix Management</a>
                <a class="op-nav-item" href="operations"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M2 12h20" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>Operation Types</a>
                <div class="nav-section-label">Clients</div>
                <a class="op-nav-item" href="accounts"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2" />
                        <circle cx="18" cy="8" r="3" />
                        <path d="M22 21v-1.5a4.5 4.5 0 0 0-3-4.24" />
                    </svg>Client Accounts</a>
                <div class="nav-section-label">Reports</div>
                <a class="op-nav-item active" href="revenue"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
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
                            <a class="dropdown-item danger" href="../client/login.html">Sign out</a>
                        </div>
                    </div>
                </div>
            </header>
            <div class="breadcrumb">
                <span>Operator Console</span><span class="sep">/</span><span class="current">Revenue Statistics</span>
            </div>
            <div class="op-content">
                <div class="op-page-head">
                    <div>
                        <h1 class="page-title">Revenue Statistics</h1>
                        <div class="sub">Fee income across all operators and operation types</div>
                    </div>
                </div>

                <div class="card card-pad section-gap">
                    <div class="filter-row">
                        <select class="select" style="width:170px;">
                            <option>Last 6 months</option>
                            <option>Last 12 months</option>
                            <option>Custom range</option>
                        </select>
                        <select class="select" style="width:170px;">
                            <option>All operators</option>
                            <option>Orange</option>
                            <option>Telma</option>
                            <option>Airtel</option>
                        </select>
                        <select class="select" style="width:170px;">
                            <option>All operation types</option>
                            <option>Deposit</option>
                            <option>Withdrawal</option>
                            <option>Transfer</option>
                        </select>
                        <button class="btn btn-outline">Apply Filters</button>
                    </div>
                </div>

                <div class="kpi-grid section-gap" style="grid-template-columns:repeat(4,1fr);">
                    <div class="kpi-card">
                        <div class="kpi-value">Ar <?= number_format($kpi['revenue'], 0, ',', ' ') ?></div>
                        <div class="kpi-label">Revenue this quarter</div>
                        <div class="kpi-delta up">▲ 8.4%</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value">Ar <?= number_format($kpi['revenue'], 0, ',', ' ') ?></div>
                        <div class="kpi-label">Revenue this month</div>
                        <div class="kpi-delta up">▲ 5.6%</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value">Ar <?= number_format($kpi['averageFee'], 0, ',', ' ') ?></div>
                        <div class="kpi-label">Avg. fee per transaction</div>
                        <div class="kpi-delta down">▼ 0.8%</div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-value"><?= number_format($kpi['transactions']) ?></div>
                        <div class="kpi-label">Fee-generating transactions</div>
                        <div class="kpi-delta up">▲ 3.9%</div>
                    </div>
                </div>

                <div class="card chart-card section-gap">
                    <h2 class="section-title" style="margin-bottom:var(--sp-5);">Revenue by month</h2>
                    <?php
                    $max = max(array_column($monthlyRevenue, 'revenu'));
                    $months = [
                        '01' => 'Jan',
                        '02' => 'Feb',
                        '03' => 'Mar',
                        '04' => 'Apr',
                        '05' => 'May',
                        '06' => 'Jun',
                        '07' => 'Jul',
                        '08' => 'Aug',
                        '09' => 'Sep',
                        '10' => 'Oct',
                        '11' => 'Nov',
                        '12' => 'Dec'
                    ];
                    ?>

                    <div class="bar-chart">
                        <?php foreach ($monthlyRevenue as $month): ?>
                            <?php
                            $height = $max > 0 ? ($month['revenu'] / $max) * 100 : 0;
                            ?>
                            <div class="bar-col">
                                <div class="bar secondary" style="height:<?= $height ?>%;"></div>
                                <span class="bar-label"><?= $months[$month['mois']] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card section-gap">
                    <div class="table-toolbar">
                        <h2 class="section-title">Gain — Notre opérateur vs Autres opérateurs</h2>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Réseau</th>
                                <th>Transactions</th>
                                <th>Volume</th>
                                <th>Frais de base</th>
                                <th>Commission externe</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($byNetwork as $r): ?>
                                <tr>
                                    <td class="cell-strong"><?= esc($r['operateur']) ?></td>
                                    <td><?= number_format($r['transactions']) ?></td>
                                    <td>Ar <?= number_format($r['volume'], 0, ',', ' ') ?></td>
                                    <td>Ar <?= number_format($r['frais_base'], 0, ',', ' ') ?></td>
                                    <td>Ar <?= number_format($r['commission_externe'], 0, ',', ' ') ?></td>
                                    <td class="cell-strong">Ar
                                        <?= number_format($r['frais_base'] + $r['commission_externe'], 0, ',', ' ') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <div class="table-toolbar">
                        <h2 class="section-title">Montants à envoyer à chaque opérateur</h2>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Opérateur</th>
                                <th>Transactions</th>
                                <th>Montant total transféré</th>
                                <th>Commission retenue</th>
                                <th>Montant à envoyer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($toSettle as $s): ?>
                                <tr>
                                    <td class="cell-strong"><?= esc($s['operateur']) ?></td>
                                    <td><?= number_format($s['transactions']) ?></td>
                                    <td>Ar <?= number_format($s['montant_total'], 0, ',', ' ') ?></td>
                                    <td>Ar <?= number_format($s['commission_retenue'], 0, ',', ' ') ?></td>
                                    <td class="cell-strong">Ar <?= number_format($s['montant_a_envoyer'], 0, ',', ' ') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>