<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Opérateurs — MoneyLink</title>
    <meta name="viewport" content="width=1440">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>

<body>
    <div class="proto-bar">
        <div><span class="proto-label">MoneyLink Prototype —</span> Operator Interface</div>
        <div class="proto-tabs"><a href="<?= base_url('/') ?>"><button>Switch to Client Interface</button></a></div>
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
                <a class="op-nav-item" href="<?= base_url('operator/dashboard') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>Dashboard</a>
                <div class="nav-section-label">Configuration</div>
                <a class="op-nav-item" href="<?= base_url('operator/prefixes') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16v4H4zM4 12h10v4H4zM4 20h6v0H4z" />
                    </svg>Prefix Management</a>
                <a class="op-nav-item" href="<?= base_url('operator/operations') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M2 12h20" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>Operation Types</a>
                <a class="op-nav-item active" href="<?= base_url('operator/operateurs') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M8 12h8M12 8v8" />
                    </svg>Opérateurs</a>
                <div class="nav-section-label">Clients</div>
                <a class="op-nav-item" href="<?= base_url('operator/accounts') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2" />
                        <circle cx="18" cy="8" r="3" />
                        <path d="M22 21v-1.5a4.5 4.5 0 0 0-3-4.24" />
                    </svg>Client Accounts</a>
                <div class="nav-section-label">Reports</div>
                <a class="op-nav-item" href="<?= base_url('operator/revenue') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                <span>Operator Console</span><span class="sep">/</span><span class="current">Opérateurs</span>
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
                        <h1 class="page-title">Opérateurs</h1>
                        <div class="sub">Opérateurs externes et % de commission sur les transferts vers ces réseaux</div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:-56px;margin-bottom:var(--sp-6);">
                    <button class="btn btn-primary" onclick="openModal('modal-operateur')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add Operateur
                    </button>
                </div>

                <div class="card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Type</th>
                                <th>Commission</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($operateurs as $o): ?>
                                <tr>
                                    <td class="cell-strong"><?= esc($o['nom']) ?></td>
                                    <td>
                                        <?php if ((bool)$o['is_own']): ?>
                                            <span class="badge badge-success"><span class="badge-dot"></span>MoneyLink (nous)</span>
                                        <?php else: ?>
                                            <span class="badge">Opérateur externe</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $o['commission'] !== null ? esc($o['commission']) . ' %' : '—' ?></td>
                                    <td>
                                        <?php if (!(bool)$o['is_own']): ?>
                                            <div class="row-actions">
                                                <button class="btn btn-ghost btn-sm" onclick="openEditOperateur(
                                                    <?= (int)$o['id'] ?>,
                                                    '<?= esc($o['nom'], 'js') ?>',
                                                    <?= $o['commission'] !== null ? esc($o['commission']) : 0 ?>
                                                )">Edit</button>
                                                <a href="<?= base_url('operator/operateurs/delete/' . $o['id']) ?>"
                                                    class="btn btn-ghost btn-sm" style="color:var(--danger);"
                                                    onclick="return confirm('Supprimer cet opérateur ?')">Delete</a>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modal-overlay-operateur">
        <div class="modal" id="modal-operateur">
            <form id="operateur-form" action="<?= base_url('operator/operateurs/create') ?>" method="post">
                <input type="hidden" id="operateur-id" name="id">
                <div class="modal-header"><span class="title" id="operateur-modal-title">Add Operateur</span>
                    <button type="button" class="modal-close" onclick="closeModal('modal-operateur')">✕</button>
                </div>
                <div class="modal-body">
                    <div class="field">
                        <label class="field-label">Nom de l'opérateur</label>
                        <input class="input" type="text" name="nom" id="operateur-nom" placeholder="ex: Orange Money">
                    </div>
                    <div class="field">
                        <label class="field-label">Commission (%)</label>
                        <input class="input" type="number" step="0.01" min="0" max="100" name="commission" id="operateur-commission" placeholder="ex: 1.5">
                        <span class="field-hint">Pourcentage retenu sur chaque transfert envoyé vers cet opérateur.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('modal-operateur')">Cancel</button>
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
        function openEditOperateur(id, nom, commission) {
            const form = document.getElementById('operateur-form');
            form.action = "<?= base_url('operator/operateurs/update') ?>/" + id;
            document.getElementById('operateur-id').value = id;
            document.getElementById('operateur-nom').value = nom;
            document.getElementById('operateur-commission').value = commission;
            document.getElementById('operateur-modal-title').textContent = 'Edit Operateur';
            openModal('modal-operateur');
        }
    </script>
</body>

</html>