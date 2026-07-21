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
        <div class="proto-tabs"><a href="<?= base_url('/') ?>"><button>Switch to Client Interface</button></a></div>
    </div>
    <div class="toast-stack" id="toast-stack"></div>
    <div class="op-shell">
        <?= $this->include('layouts/aside') ?>
        <div class="op-main">
            <header class="op-header">
                <div class="op-header-right">
                    <div class="dropdown">
                        <button class="op-avatar" style="border:none;cursor:pointer;" onclick="toggleDropdown('user-menu')">JR</button>
                        <div class="dropdown-menu" id="dd-user-menu">
                            <a class="dropdown-item danger" href="<?= base_url('client/logout') ?>">Sign out</a>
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
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add Prefix
                    </button>
                </div>

                <div class="card">
                    <div class="table-toolbar">
                        <div class="toolbar-left">
                            <div class="search-bar">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="M21 21l-4.3-4.3" />
                                </svg>
                                <input class="input" id="prefix-search" placeholder="Search by prefix or operator name…" oninput="filterPrefixes()">
                            </div>
                        </div>
                    </div>
                    <table class="data-table" id="prefix-table">
                        <thead>
                            <tr>
                                <th>Prefix</th>
                                <th>Operator</th>
                                <th>Commission</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="prefix-tbody">
                            <?php foreach ($prefixes as $p): ?>
                                <?php $searchName = strtolower($p['prefix'] . ' ' . ($p['nom_operateur'] ?? '')); ?>
                                <tr data-name="<?= esc($searchName, 'attr') ?>">
                                    <td class="cell-strong"><?= esc($p['prefix']) ?></td>
                                    <td><?= esc($p['nom_operateur']) ?: '—' ?></td>
                                    <td><?= $p['commission'] !== null && $p['commission'] !== '' ? esc($p['commission']) . ' %' : '—' ?></td>
                                    <td>
                                        <div class="row-actions">
                                            <button class="btn btn-ghost btn-sm" onclick="editPrefix(
                                                <?= (int) $p['id'] ?>,
                                                '<?= esc($p['prefix'], 'js') ?>',
                                                <?= (int) $p['id_operateur'] ?>
                                                )">Edit</button>
                                            <a href="<?= base_url('operator/prefixes/delete/' . $p['id']) ?>"
                                                class="btn btn-ghost btn-sm" style="color:var(--danger);"
                                                onclick="return confirm('Supprimer ce prefix ?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div id="prefix-empty" class="empty-state" style="display:none;">
                        <div class="empty-title">No prefixes found</div>
                    </div>
                    <div class="pagination">
                        <span class="page-info" id="prefix-page-info"></span>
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
                        <input class="input" name="prefix" id="prefix-input" placeholder="e.g. 033">
                    </div>
                    <div class="field">
                        <label class="field-label">Opérateur</label>
                        <select class="select" name="id_operateur" id="prefix-operateur">
                            <?php foreach ($operateurs as $op): ?>
                                <option value="<?= $op['id'] ?>">
                                    <?= (bool)$op['is_own'] ? 'MoneyLink (nous)' : esc($op['nom']) . ' — ' . esc($op['commission']) . '%' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="field-hint">Choisissez "MoneyLink (nous)" pour un préfixe qui donne droit à un compte client (ex: 033, 037). Choisissez un opérateur externe pour un préfixe utilisé uniquement lors des transferts sortants (ex: 032, 031).</span>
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