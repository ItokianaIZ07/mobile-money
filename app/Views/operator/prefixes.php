<?php

/** @var array $prefixesOwn */
/** @var array $prefixesOther */

$allPrefixes = [];
foreach ($prefixesOwn as $p) {
    $p['is_own'] = 1;
    $allPrefixes[] = $p;
}
foreach ($prefixesOther as $p) {
    $p['is_own'] = 0;
    $allPrefixes[] = $p;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Prefix Management — MoneyLink</title>
    <meta name="viewport" content="width=1440">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>

<body>
    <script>window.APP_BASE_URL = "<?= base_url() ?>";</script>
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

                <?php if (session()->getFlashdata('success')): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            showToast('success', 'Succès', <?= json_encode(session()->getFlashdata('success')) ?>);
                        });
                    </script>
                <?php endif; ?>

                <div class="op-page-head">
                    <div>
                        <h1 class="page-title">Prefix Management</h1>
                        <div class="sub">Map phone number prefixes to mobile money operators</div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:-56px;margin-bottom:var(--sp-6);">
                    <button class="btn btn-primary" onclick="openAddPrefixModal()">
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
                                    oninput="applyPrefixFilter(this.value)">
                            </div>
                        </div>
                        <div class="toolbar-right">
                            <select class="select" id="prefix-type-filter" style="width:170px;"
                                onchange="applyPrefixFilter(document.getElementById('prefix-search').value)">
                                <option value="">All types</option>
                                <option value="1">Notre opérateur</option>
                                <option value="0">Autre opérateur</option>
                            </select>
                        </div>
                    </div>
                    <table class="data-table" id="prefix-table">
                        <thead>
                            <tr>
                                <th>Prefix</th>
                                <th>Type</th>
                                <th>Commission</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="prefix-tbody">
                            <?php foreach ($allPrefixes as $p): ?>
                                <?php
                                $isOwn = (int) $p['is_own'];
                                $nom = $p['nom_operateur'] ?? '';
                                $commission = $p['commission_pct'] ?? '';
                                $searchName = strtolower($p['prefix'] . ' ' . $nom);
                                ?>
                                <tr data-type="<?= $isOwn ?>" data-name="<?= esc($searchName, 'attr') ?>">
                                    <td class="cell-strong"><?= esc($p['prefix']) ?></td>
                                    <td>
                                        <?php if ($isOwn): ?>
                                            <span class="badge badge-success"><span class="badge-dot"></span>Notre opérateur</span>
                                        <?php else: ?>
                                            <?= esc($nom) ?: '—' ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $isOwn ? '—' : (esc($commission) !== '' ? esc($commission) . ' %' : '—') ?></td>
                                    <td>
                                        <div class="row-actions">
                                            <button class="btn btn-ghost btn-sm" onclick="editPrefix(
                                                <?= (int) $p['id'] ?>,
                                                '<?= esc($p['prefix'], 'js') ?>',
                                                <?= $isOwn ?>,
                                                '<?= esc($nom, 'js') ?>',
                                                '<?= esc($commission, 'js') ?>'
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
                        <span class="page-info" id="prefix-page-info">Showing 0 of 0 prefixes</span>
                        <div class="page-nav" id="prefix-page-nav"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal-overlay" id="modal-overlay-prefix">
        <div class="modal" id="modal-prefix">
            <form id="prefix-form" action="<?= base_url('operator/prefixes/create') ?>" method="post">
                <input type="hidden" id="prefix-id" name="id">
                <div class="modal-header"><span class="title" id="prefix-modal-title">Add Prefix</span>
                    <button class="modal-close" onclick="closeModal('modal-prefix')" type="button">✕</button>
                </div>
                <div class="modal-body">
                    <div class="field">
                        <label class="field-label">Prefix code</label>
                        <input class="input" name="prefix" id="prefix-input" placeholder="e.g. 032">
                    </div>
                    <div class="field">
                        <label class="field-label">Type</label>
                        <select class="select" name="is_own" id="prefix-is-own"
                            onchange="toggleOtherFields(this.value)">
                            <option value="1">Notre opérateur</option>
                            <option value="0">Autre opérateur</option>
                        </select>
                    </div>
                    <div id="other-operator-fields" style="display:none;">
                        <div class="field">
                            <label class="field-label">Nom de l'opérateur</label>
                            <input class="input" name="nom_operateur" id="prefix-operateur" placeholder="ex: Orange">
                        </div>
                        <div class="field">
                            <label class="field-label">Commission transfert (%)</label>
                            <input class="input" type="number" step="0.01" name="commission_pct" id="prefix-commission"
                                placeholder="ex: 1.5">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" type="button" onclick="closeModal('modal-prefix')">Cancel</button>
                    <button class="btn btn-primary" type="submit">Save Prefix</button>
                </div>
            </form>
        </div>
    </div>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>

</html>