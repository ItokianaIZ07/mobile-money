<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Deposit — MoneyLink</title>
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
        <a class="client-nav-link" href="/client/"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="9" rx="1.5" />
            <rect x="14" y="3" width="7" height="5" rx="1.5" />
            <rect x="14" y="12" width="7" height="9" rx="1.5" />
            <rect x="3" y="16" width="7" height="5" rx="1.5" />
          </svg>Dashboard</a>
        <a class="client-nav-link active" href="/client/">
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
        </a><a class="client-nav-link" href="transfer.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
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
        <a class="client-nav-link logout" href="/client/logout"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <path d="M16 17l5-5-5-5M21 12H9" />
          </svg>Logout</a>
      </div>
    </nav>
    <div class="client-content">

      <h1 class="page-title section-gap">Deposit</h1>
      <div class="grid-2">
        <div class="card card-pad">
          <div class="alert alert-info section-gap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              style="flex-shrink:0;margin-top:1px;">
              <circle cx="12" cy="12" r="9" />
              <path d="M12 8h.01M11 12h1v4h1" />
            </svg>
            <div>Rendez-vous chez un agent agréé et communiquez votre numéro de téléphone pour effectuer un dépôt en
              espèces.</div>
          </div>
          <div class="field">
            <label class="field-label">Montant à déposer</label>
            <div class="input-suffix-wrap">
              <input id="depot" class="input" id="deposit-amount" placeholder="0"
                style="font-size:20px;font-weight:700;">
              <span class="suffix">Ar</span>
            </div>
          </div>
          <button class="btn btn-primary btn-block btn-lg" id="confirm">Déposer</button>
        </div>
        <div class="card card-pad">
          <div class="card-title" style="margin-bottom:var(--sp-4);">Historique Compte</div>
          <div class="summary-row"><span class="muted">Solde disponible</span><span style="font-weight:600;"
              id="solde">Ar <?= number_format($solde, 2, ".", ",") ?></span></div>
        </div>
      </div>

    </div>
  </div>
  <div class="modal-overlay" id="modal-overlay-deposit-confirm">
    <div class="modal" id="modal-deposit-confirm">
      <div class="modal-header"><span class="title">Confirmer la Deposition</span><button class="modal-close"
          id="cancel">✕</button></div>
      <div class="modal-body">
        <div class="summary-row total"><span>Vous allez déposé Ar</span><span id="confirm-depot">0</span></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" id="cancel-btn">Cancel</button>
        <button id="confirm-btn" class="btn btn-secondary">Confirmer la Déposition</button>
      </div>
    </div>
  </div>
  <script src="/assets/js/client/depot.js"></script>
</body>

</html>