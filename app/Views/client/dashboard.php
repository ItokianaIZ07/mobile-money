<?php
function formatNumero($numero)
{
  $numero = str_replace(" ", "", $numero);

  if (strlen($numero) != 10) {
    return null;
  }

  $numero = substr($numero, 1);

  return substr($numero, 0, 2) . " " .
    substr($numero, 2, 2) . " " .
    substr($numero, 4, 3) . " " .
    substr($numero, 7, 2);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Dashboard — MoneyLink</title>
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
        <a class="client-nav-link active" href="/client/"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="9" rx="1.5" />
            <rect x="14" y="3" width="7" height="5" rx="1.5" />
            <rect x="14" y="12" width="7" height="9" rx="1.5" />
            <rect x="3" y="16" width="7" height="5" rx="1.5" />
          </svg>Dashboard</a>
        <a class="client-nav-link" href="/client/depot">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M19 12l-7 7-7-7" />
          </svg>
          Depot
        </a>

        <a class="client-nav-link" href="withdrawal.html">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 19V5M5 12l7-7 7 7" />
          </svg>
          Retrait
        </a>
        <a class="client-nav-link" href="transfer.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12" />
          </svg>Transfer</a>
        <a class="client-nav-link" href="history.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 3" />
          </svg>History</a>
        <a class="client-nav-link" href="profile.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21v-1a8 8 0 0 1 16 0v1" />
          </svg>Profile</a>
        <a class="client-nav-link logout" href="/client/logout"><svg width="16" height="16" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <path d="M16 17l5-5-5-5M21 12H9" />
          </svg>Logout</a>
      </div>
    </nav>
    <div class="client-content">

      <div class="balance-card">
        <div>
          <div class="label">Solde disponible</div>
          <div class="amount">Ar <?= number_format($solde, 2, ".", ",") ?></div>
          <div class="acct">+261 <?= formatNumero($numero) ?> · MyOpérateur</div>
        </div>
        <div class="actions">
          <a class="btn btn-on-brand" href="history.html">Voir l'historique</a>
          <a class="btn" style="background:var(--white);color:var(--primary-darker);" href="transfer.html">Envoyer de
            l'argent</a>
        </div>
      </div>

      <div class="quick-actions">
        <a class="qa-card" href="deposit.html" style="text-decoration:none;">
          <span class="qa-icon" style="background:var(--secondary-lighter);color:var(--secondary-dark);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 19V5M5 12l7-7 7 7" />
            </svg>
          </span>
          <div>
            <div class="qa-title">Depot</div>
            <div class="qa-desc">Ajouter de l'argent à votre compte</div>
          </div>
        </a>
        <a class="qa-card" href="withdrawal.html" style="text-decoration:none;">
          <span class="qa-icon" style="background:var(--warning-light);color:#92400E;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 5v14M19 12l-7 7-7-7" />
            </svg>
          </span>
          <div>
            <div class="qa-title">Retrait</div>
            <div class="qa-desc">Prendre de l'argent de votre compte</div>
          </div>
        </a>
        <a class="qa-card" href="transfer.html" style="text-decoration:none;">
          <span class="qa-icon" style="background:var(--primary-lighter);color:var(--primary);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12" />
            </svg>
          </span>
          <div>
            <div class="qa-title">Transfert</div>
            <div class="qa-desc">Transferer de l'argent</div>
          </div>
        </a>
        <a class="qa-card" href="history.html" style="text-decoration:none;">
          <span class="qa-icon" style="background:var(--gray-100);color:var(--gray-600);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9" />
              <path d="M12 7v5l3 3" />
            </svg>
          </span>
          <div>
            <div class="qa-title">Historique</div>
            <div class="qa-desc">Voir les anciennes transactions</div>
          </div>
        </a>
      </div>

      <div class="card card-pad">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--sp-2);">
          <h2 class="section-title">Transaction récente</h2>
          <a class="btn btn-ghost btn-sm" href="history.html">Voir tout</a>
        </div>

        <?php foreach ($historiques as $h) { ?>

          <div class="tx-list-item">

            <?php
            $typeMouvement = strtolower($h["typeMouvement"]);
            ?>

            <?php if ($typeMouvement == "depot" || $typeMouvement == "dépôt") { ?>

              <!-- Icône dépôt -->
              <span class="tx-icon" style="background:var(--secondary-lighter);color:var(--secondary-dark);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 19V5M5 12l7-7 7 7" />
                </svg>
              </span>


            <?php } elseif ($typeMouvement == "retrait") { ?>

              <!-- Icône retrait -->
              <span class="tx-icon" style="background:var(--warning-light);color:#92400E;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 5v14M19 12l-7 7-7-7" />
                </svg>
              </span>


            <?php } elseif ($typeMouvement == "transfert") { ?>

              <!-- Icône transfert -->
              <span class="tx-icon" style="background:var(--primary-lighter);color:var(--primary);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12" />
                </svg>
              </span>


            <?php } else { ?>

              <!-- Icône par défaut -->
              <span class="tx-icon" style="background:var(--gray-100);color:var(--gray-600);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 7v5l3 3" />
                </svg>
              </span>

            <?php } ?>


            <div class="tx-main">

              <div class="tx-title">

                <?php if ($typeMouvement == "depot" || $typeMouvement == "dépôt") { ?>

                  Dépôt d'argent

                <?php } elseif ($typeMouvement == "retrait") { ?>

                  Retrait d'argent

                <?php } elseif ($typeMouvement == "transfert") { ?>

                  Transfert d'argent

                  <?php if ($h["type"] == "DEBIT") { ?>
                    vers <?= esc($h["destinataire"]) ?>
                  <?php } else { ?>
                    reçu de <?= esc($h["destinataire"]) ?>
                  <?php } ?>

                <?php } else { ?>

                  <?= esc($h["typeMouvement"]) ?>

                <?php } ?>

              </div>


              <div class="tx-sub">
                <?= date("d M Y H:i", strtotime($h["dateMouvement"])) ?>
              </div>

            </div>


            <?php if ($h["type"] == "CREDIT") { ?>

              <div class="tx-amount pos">
                + Ar <?= number_format($h["montant"], 0, ',', ' ') ?>
              </div>

            <?php } else { ?>

              <div class="tx-amount neg">
                − Ar <?= number_format($h["montant"], 0, ',', ' ') ?>
              </div>

            <?php } ?>

          </div>

        <?php } ?>

      </div>

    </div>
  </div>
  <!-- <script src="../assets/app.js"></script> -->
</body>

</html>