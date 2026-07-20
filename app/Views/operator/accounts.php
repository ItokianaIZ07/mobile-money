<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Client Accounts — MoneyLink</title>
    <meta name="viewport" content="width=1440">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>

<body>
    <div class="proto-bar">
        <div><span class="proto-label">MoneyLink Prototype —</span> Operator Interface</div>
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
                <a class="op-nav-item" href="/operator/prefixes"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16v4H4zM4 12h10v4H4zM4 20h6v0H4z" />
                    </svg>Prefix Management</a>
                <a class="op-nav-item" href="/operator/operations"><svg width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M2 12h20" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>Operation Types</a>
                <div class="nav-section-label">Clients</div>
                <a class="op-nav-item active" href="/operator/accounts"><svg width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2" />
                        <circle cx="18" cy="8" r="3" />
                        <path d="M22 21v-1.5a4.5 4.5 0 0 0-3-4.24" />
                    </svg>Client Accounts</a>
                <div class="nav-section-label">Reports</div>
                <a class="op-nav-item" href="/operator/revenue"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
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
                <span>Operator Console</span><span class="sep">/</span><span class="current">Client Accounts</span>
            </div>
            <div class="op-content">
                <div class="op-page-head">
                    <div>
                        <h1 class="page-title">Client Accounts</h1>
                        <div class="sub">48,206 registered client accounts</div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:-56px;margin-bottom:var(--sp-6);">
                    <button class="btn btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 3v12M7 10l5 5 5-5M4 21h16" />
                        </svg>
                        Export CSV
                    </button>
                </div>
                <div class="card">
                    <div class="table-toolbar">
                        <div class="toolbar-left">
                            <div class="search-bar">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8"
                                    stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="M21 21l-4.3-4.3" />
                                </svg>
                                <input class="input" placeholder="Search by phone number or client name…">
                            </div>
                        </div>
                        <div class="toolbar-right">
                            <select class="select" style="width:150px;">
                                <option>All statuses</option>
                                <option>Active</option>
                                <option>Suspended</option>
                            </select>
                            <select class="select" style="width:150px;">
                                <option>All operators</option>
                                <option>Orange</option>
                                <option>Telma</option>
                                <option>Airtel</option>
                            </select>
                        </div>
                    </div>
                    <table class="data-table" id="accounts-table">
                        <thead>
                            <tr>
                                <th>Phone Number</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Last Transaction</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="accounts-tbody">

                            <?php foreach ($comptes as $c): ?>
                                <tr>
                                    <td>
                                        <?= esc($c['numero']) ?>
                                    </td>
                                    <td>
                                        Ar <?= number_format($c['solde'], 0, ',', ' ') ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <span class="badge-dot"></span>
                                            Active
                                        </span>
                                    </td>
                                    <td>
                                        <?= $c['date'] ?? 'Aucune transaction' ?>
                                    </td>
                                    <td>
                                        <div class="row-actions">
                                            <button class="btn btn-ghost btn-sm">
                                                View
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                    <div class="pagination">
                        <span class="page-info">Showing 1–8 of 48,206 accounts</span>
                        <div class="page-nav">
                            <button class="page-btn" disabled>‹</button>
                            <button class="page-btn active">1</button>
                            <button class="page-btn">2</button>
                            <button class="page-btn">3</button>
                            <button class="page-btn">›</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>