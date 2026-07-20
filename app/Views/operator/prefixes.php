<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Prefix Management — MoneyLink</title>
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
        <?= $this->include('layouts/aside') ?>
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
                <span>Operator Console</span><span class="sep">/</span><span class="current">Prefix Management</span>
            </div>
            <div class="op-content">
                <div class="op-page-head">
                    <div>
                        <h1 class="page-title">Prefix Management</h1>
                        <div class="sub">Map phone number prefixes to mobile money operators</div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:-56px;margin-bottom:var(--sp-6);">
                    <button class="btn btn-primary" onclick="openModal('modal-prefix')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add Prefix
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
                                <input class="input" id="prefix-search" placeholder="Search by prefix or operator name…"
                                    oninput="filterPrefixes(this.value)">
                            </div>
                        </div>
                        <div class="toolbar-right">
                            <select class="select" style="width:170px;">
                                <option>All statuses</option>
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <table class="data-table" id="prefix-table">
                        <thead>
                            <tr>
                                <th>Prefix</th>
                                <th>Country</th>
                                <th>Status</th>
                                <th>Linked Clients</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="prefix-tbody">
                            <?php foreach ($prefixes as $p): ?>
                                <tr>
                                    <td><?= esc($p['prefix']) ?></td>
                                    <td>Madagascar</td>
                                    <td><span class="badge badge-success"><span class="badge-dot"></span>Active</span></td>
                                    <td>18,204</td>
                                    <td>
                                        <div class="row-actions">
                                            <button class="btn btn-ghost btn-sm" onclick="editPrefix(
                                                <?= $p['id'] ?>,
                                                '<?= $p['prefix'] ?>'
                                                )">
                                                Edit
                                            </button>
                                            <a href="<?= base_url('operator/prefixes/delete/' . $p['id']) ?>"
                                                class="btn btn-ghost btn-sm" style="color:var(--danger);"
                                                onclick="return confirm('Supprimer ce prefix ?')">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div id="prefix-empty" class="empty-state" style="display:none;">
                        <div class="empty-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-4.3-4.3" />
                            </svg>
                        </div>
                        <div class="empty-title">No prefixes found</div>
                        <div class="empty-desc">Try a different search term, or add a new prefix mapping to get started.
                        </div>
                    </div>
                    <div class="pagination">
                        <span class="page-info">Showing 1–4 of 4 prefixes</span>
                        <div class="page-nav">
                            <button class="page-btn" disabled>‹</button>
                            <button class="page-btn active">1</button>
                            <button class="page-btn" disabled>›</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal-overlay" id="modal-overlay-prefix">
        <div class="modal" id="modal-prefix">
            <form id="prefix-form" action="<?= base_url('operator/prefixes/create') ?>" method="post">
                <input type="hidden" id="prefix-id" name="id">
                <div class="modal-header"><span class="title">Add Prefix</span><button class="modal-close"
                        onclick="closeModal('modal-prefix')" type="button">✕</button></div>
                <div class="modal-body">
                    <div class="field"><label class="field-label">Prefix code</label><input class="input" name="prefix"
                            placeholder="e.g. 032"></div>
                    <div class="field-inline">
                        <div class="field"><label class="field-label">Country</label><select class="select">
                                <option>Madagascar</option>
                            </select></div>
                        <div class="field"><label class="field-label">Status</label><select class="select">
                                <option>Active</option>
                                <option>Inactive</option>
                            </select></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" onclick="closeModal('modal-prefix')" type="button">Cancel</button>
                    <button class="btn btn-primary" type="submit">Save Prefix</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal-overlay" id="modal-overlay-delete-prefix">
        <div class="modal" id="modal-delete-prefix">
            <div class="modal-body" style="padding-top:var(--sp-8);">
                <div class="confirm-icon-wrap" style="background:var(--danger-light);color:var(--danger);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6" />
                    </svg>
                </div>
                <div class="card-title" style="font-size:16px;margin-bottom:6px;">Delete this entry?</div>
                <div class="body-text muted">This action cannot be undone. Any linked records will keep referencing the
                    deleted entry as archived.</div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('modal-delete-prefix')">Cancel</button>
                <button class="btn btn-danger"
                    onclick="closeModal('modal-delete-prefix');showToast('success','Deleted','The entry was removed.')">Delete</button>
            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>

</html>