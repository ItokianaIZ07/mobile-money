<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Operation Types — MoneyLink</title>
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
                <a class="op-nav-item" href="/operator/prefixes"><svg width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16v4H4zM4 12h10v4H4zM4 20h6v0H4z" />
                    </svg>Prefix Management</a>
                <a class="op-nav-item active" href="/operator/operations"><svg width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M2 12h20" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>Operation Types</a>
                <div class="nav-section-label">Clients</div>
                <a class="op-nav-item" href="/operator/accounts"><svg width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2" />
                        <circle cx="18" cy="8" r="3" />
                        <path d="M22 21v-1.5a4.5 4.5 0 0 0-3-4.24" />
                    </svg>Client Accounts</a>
                <div class="nav-section-label">Reports</div>
                <a class="op-nav-item" href="/operator/revenue"><svg width="18" height="18" viewBox="0 0 24 24"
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
                            <a class="dropdown-item danger" href="../client/login.html">Sign out</a>
                        </div>
                    </div>
                </div>
            </header>
            <div class="breadcrumb">
                <span>Operator Console</span><span class="sep">/</span><span class="current">Operation Types</span>
            </div>
            <div class="op-content">
                <div class="op-page-head">
                    <div>
                        <h1 class="page-title">Operation Types</h1>
                        <div class="sub">Define transaction categories and their fee ranges</div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:-56px;margin-bottom:var(--sp-6);">
                    <button class="btn btn-primary" onclick="openModal('modal-optype')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add Operation Type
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
                                <input class="input" placeholder="Search operation types…">
                            </div>
                        </div>
                    </div>
                    <!-- ... même en-tête/sidebar, section active "Operation Types" ... -->
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Operation</th>
                                <th>Fee Type</th>
                                <th>Fee Range</th>
                                <th>Min. Amount</th>
                                <th>Max. Amount</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bareme as $b): ?>
                                <tr>
                                    <td><?= esc($b['nom']) ?></td>
                                    <td>Flat</td>
                                    <td>Ar <?= esc($b['frais']) ?></td>
                                    <td>Ar <?= esc($b['montant_min']) ?></td>
                                    <td>Ar <?= esc($b['montant_max']) ?></td>
                                    <td><span class="badge badge-success"><span class="badge-dot"></span>Active</span></td>
                                    <td>
                                        <div class="row-actions">
                                            <button class="btn btn-ghost btn-sm" onclick="openEditBareme(
                                <?= $b['id'] ?>,
                                <?= $b['montant_min'] ?>,
                                <?= $b['montant_max'] ?>,
                                <?= $b['frais'] ?>
                            )">Edit</button>
                                            <a href="<?= base_url('operator/operations/delete/' . $b['id']) ?>"
                                                class="btn btn-ghost btn-sm" style="color:var(--danger);"
                                                onclick="return confirm('Supprimer ce barème ?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Modal Add (existant, select corrigé) -->
                    <div class="modal-overlay" id="modal-overlay-optype">
                        <div class="modal" id="modal-optype">
                            <form action="<?= base_url('operator/operations/createBareme') ?>" method="post">
                                <div class="modal-header"><span class="title">Add Operation Type</span>
                                    <button type="button" class="modal-close"
                                        onclick="closeModal('modal-optype')">✕</button>
                                </div>
                                <div class="modal-body">
                                    <div class="field">
                                        <label class="field-label">Operation name</label>
                                        <select name="id_type_mouvement" class="select">
                                            <?php foreach ($types as $t): ?>
                                                <option value="<?= $t['id'] ?>"><?= esc($t['nom']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="field-label">Frais</label>
                                        <input class="input" type="number" name="frais" placeholder="Ar 0">
                                    </div>
                                    <div class="field-inline">
                                        <div class="field"><label class="field-label">Fee minimum</label>
                                            <input name="montant_min" class="input" type="number" placeholder="Ar 0">
                                        </div>
                                        <div class="field"><label class="field-label">Fee maximum</label>
                                            <input name="montant_max" class="input" type="number" placeholder="Ar 0">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline"
                                        onclick="closeModal('modal-optype')">Cancel</button>
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Edit (nouveau, manquait) -->
                    <div class="modal-overlay" id="modal-overlay-optype-edit">
                        <div class="modal" id="modal-optype-edit">
                            <form id="bareme-edit-form" method="post">
                                <div class="modal-header"><span class="title">Edit Operation Type</span>
                                    <button type="button" class="modal-close"
                                        onclick="closeModal('modal-optype-edit')">✕</button>
                                </div>
                                <div class="modal-body">
                                    <div class="field-inline">
                                        <div class="field"><label class="field-label">Fee minimum</label>
                                            <input name="montant_min" id="edit-montant-min" class="input" type="number">
                                        </div>
                                        <div class="field"><label class="field-label">Fee maximum</label>
                                            <input name="montant_max" id="edit-montant-max" class="input" type="number">
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label class="field-label">Frais</label>
                                        <input class="input" type="number" name="frais" id="edit-frais">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline"
                                        onclick="closeModal('modal-optype-edit')">Cancel</button>
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>