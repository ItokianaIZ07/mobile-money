<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Retrait — MoneyLink</title>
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
          <rect x="3" y="3" width="7" height="9" rx="1.5"/>
          <rect x="14" y="3" width="7" height="5" rx="1.5"/>
          <rect x="14" y="12" width="7" height="9" rx="1.5"/>
          <rect x="3" y="16" width="7" height="5" rx="1.5"/>
        </svg>
        Tableau de bord
      </a>

      <a class="client-nav-link" href="/client/depot">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
        Dépôt
      </a>

      <a class="client-nav-link active" href="/client/retrait">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 5v14M19 12l-7 7-7-7"/>
        </svg>
        Retrait
      </a>

      <a class="client-nav-link" href="/client/transfert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12"/>
        </svg>
        Transfert
      </a>

      <a class="client-nav-link" href="/client/historique">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="9"/>
          <path d="M12 7v5l3 3"/>
        </svg>
        Historique
      </a>

      <a class="client-nav-link" href="/client/profil">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="8" r="4"/>
          <path d="M4 21v-1a8 8 0 0 1 16 0v1"/>
        </svg>
        Profil
      </a>

      <a class="client-nav-link logout" href="/client/logout">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <path d="M16 17l5-5-5-5M21 12H9"/>
        </svg>
        Déconnexion
      </a>
    </div>
  </nav>

  <div class="client-content">

    <h1 class="page-title section-gap">Retrait d'argent</h1>

    <div class="grid-2">

      <div class="card card-pad">

        <div class="field">
          <label class="field-label">Montant à retirer</label>

          <div class="input-suffix-wrap">
            <input
              type="number"
              class="input"
              id="withdraw-amount"
              placeholder="0"
              style="font-size:20px;font-weight:700;" >

            <span class="suffix">Ar</span>
          </div>

          <span class="field-hint">
            Solde disponible : Ar <?= number_format($solde, 0, ".", " ") ?>
          </span>
        </div>
        <button id="valid-btn" class="btn btn-primary btn-block btn-lg">
          Valider
        </button> 

      </div>

      <div class="card card-pad">

        <div class="card-title" style="margin-bottom:var(--sp-4);">
          Récapitulatif
        </div>

        <div class="summary-row">
          <span class="muted">Montant du retrait</span>
          <span id="wd-amt-out" style="font-weight:600;">Ar 0</span>
        </div>

        <div class="summary-row">
          <span class="muted">Frais</span>
          <span id="wd-fee-out" style="font-weight:600;">Ar 0</span>
        </div>

        <div class="summary-row total">
          <span>Total débité</span>
          <span id="wd-total-out">Ar 0</span>
        </div>

      </div>

    </div>

  </div>

</div>

</body>
<script src="/assets/js/client/retrait.js"></script>
</html>