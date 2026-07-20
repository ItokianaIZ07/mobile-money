<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Historique — MoneyLink</title>
    <meta name="viewport" content="width=1440">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>

<body>
    <div class="client-shell">

        <nav class="client-topnav">

            <div class="client-brand">
                <div class="brand-mark">ML</div>
                <span class="brand-name">MoneyLink</span>
            </div>


            <div class="client-nav-links">

                <a class="client-nav-link" href="/client/">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                    Tableau de bord
                </a>


                <a class="client-nav-link" href="/client/depot">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 19V5M5 12l7-7 7 7" />
                    </svg>
                    Dépôt
                </a>


                <a class="client-nav-link" href="/client/retrait">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M19 12l-7 7-7-7" />
                    </svg>
                    Retrait
                </a>


                <a class="client-nav-link" href="/client/transfert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12" />
                    </svg>
                    Transfert
                </a>


                <a class="client-nav-link active" href="/client/historique">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 3" />
                    </svg>
                    Historique
                </a>


                <a class="client-nav-link logout" href="/client/logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    Déconnexion
                </a>

            </div>

        </nav>


        <div class="client-content">


            <h1 class="page-title section-gap">
                Historique des transactions
            </h1>


            <div class="card">


                <form method="get" action="/client/historique" class="table-toolbar">

                    <div class="toolbar-left">

                        <div class="search-bar">

                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-4.3-4.3" />
                            </svg>

                            <input class="input" placeholder="Rechercher une transaction..." name="search">

                        </div>

                    </div>


                    <div class="toolbar-right">

                        <select name="type" class="select" style="width:150px;">
                            <option value="">Tous les types</option>
                            <option value="depot" <?= ($selectedType === 'depot') ? 'selected' : '' ?>>Dépôt</option>
                            <option value="retrait" <?= ($selectedType === 'retrait') ? 'selected' : '' ?>>Retrait</option>
                            <option value="transfert" <?= ($selectedType === 'transfert') ? 'selected' : '' ?>>Transfert
                            </option>
                        </select>


                        <select name="period" class="select" style="width:150px;">
                            <option value="">Toute période</option>
                            <option value="30" <?= ($selectedPeriod === '30') ? 'selected' : '' ?>>30 derniers jours
                            </option>
                            <option value="90" <?= ($selectedPeriod === '90') ? 'selected' : '' ?>>90 derniers jours
                            </option>
                            <option value="365" <?= ($selectedPeriod === '365') ? 'selected' : '' ?>>Cette année</option>
                        </select>

                        <button class="btn btn-outline btn-sm" type="submit">Appliquer</button>

                    </div>

                </form>



                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>


                    <tbody id="history-tbody">

                        <?php if (empty($historiques)): ?>

                            <tr>
                                <td colspan="6" style="text-align:center;padding:var(--sp-6);">
                                    Aucun historique trouvé.
                                </td>
                            </tr>


                        <?php else: ?>


                            <?php foreach ($historiques as $h): ?>

                                <tr>

                                    <td>
                                        <?= esc(date("d M Y H:i", strtotime($h["dateMouvement"]))) ?>
                                    </td>


                                    <td>
                                        <?= esc($h["description"]) ?>
                                    </td>


                                    <td>
                                        <?= esc(ucfirst($h["typeMouvement"])) ?>
                                    </td>


                                    <td>

                                        <?php if ($h["type"] === "CREDIT"): ?>

                                            <span style="color:var(--success);font-weight:600;">
                                                + Ar <?= number_format((float) $h["montant"], 0, ',', ' ') ?>
                                            </span>


                                        <?php else: ?>

                                            <span style="color:var(--danger);font-weight:600;">
                                                - Ar <?= number_format((float) $h["montant"], 0, ',', ' ') ?>
                                            </span>


                                        <?php endif; ?>

                                    </td>


                                    <td>
                                        <?= esc($h["type"]) ?>
                                    </td>


                                    <td>
                                        <button class="btn btn-outline btn-sm" type="button">
                                            Voir
                                        </button>
                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        <?php endif; ?>


                    </tbody>

                </table>

            </div>


        </div>

    </div>



    <div class="modal-overlay" id="modal-overlay-tx-detail">

        <div class="modal" id="modal-tx-detail">


            <div class="modal-header">

                <span class="title">
                    Détails de la transaction
                </span>

                <button class="modal-close" onclick="closeModal('modal-tx-detail')">
                    ✕
                </button>

            </div>



            <div class="modal-body">


                <div style="text-align:center;margin-bottom:var(--sp-6);">

                    <div class="kpi-value" style="font-size:28px;">
                        Ar 60,000
                    </div>


                    <span class="badge badge-success" style="margin-top:var(--sp-2);">
                        <span class="badge-dot"></span>
                        Terminé
                    </span>


                </div>


                <div class="summary-row">
                    <span class="muted">Identifiant de transaction</span>
                    <span style="font-weight:600;">TX-77031</span>
                </div>


                <div class="summary-row">
                    <span class="muted">Type</span>
                    <span style="font-weight:600;">Transfert</span>
                </div>


                <div class="summary-row">
                    <span class="muted">Destinataire</span>
                    <span style="font-weight:600;">Tiana Rakotomalala</span>
                </div>


                <div class="summary-row">
                    <span class="muted">Frais</span>
                    <span style="font-weight:600;">Ar 1,200</span>
                </div>


                <div class="summary-row">
                    <span class="muted">Date et heure</span>
                    <span style="font-weight:600;">
                        19 Juil. 2026 — 18:48
                    </span>
                </div>


            </div>



            <div class="modal-footer">

                <button class="btn btn-outline btn-block" onclick="closeModal('modal-tx-detail')">
                    Fermer
                </button>

            </div>


        </div>

    </div>


</body>

</html>