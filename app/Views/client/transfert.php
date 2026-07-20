<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transfer — MoneyLink</title>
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
        <a class="client-nav-link" href="/client/"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>Dashboard</a>
        <a class="client-nav-link" href="/client/depot"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"/></svg>Deposit</a>
        <a class="client-nav-link" href="/client/retrait"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>Withdrawal</a>
        <a class="client-nav-link active" href="/client/transfert"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12"/></svg>Transfer</a>
        <a class="client-nav-link" href="history.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>History</a>
        <a class="client-nav-link logout" href="/client/logout"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>Logout</a>
      </div>
    </nav>
    <div class="client-content">

      <h1 class="page-title section-gap">Transfer</h1>
      <div class="grid-2">
        <div class="card card-pad">
          <div class="field">
            <label class="field-label">Recipient phone number</label>
            <div class="input-prefix-wrap">
              <span class="prefix-slug">+261</span>
              <input class="input" id="transfer-phone" placeholder="33 98 765 43" oninput="verifyRecipient(this.value)">
            </div>
          </div>
          <div class="recipient-box" id="recipient-box" style="display:none;">
            <div class="recipient-avatar">TR</div>
            <div>
              <div style="font-weight:700;font-size:14px;color:var(--gray-900);">Tiana Rakotomalala</div>
              <div class="small muted">Verified recipient · Orange Mobile Money</div>
            </div>
          </div>
          <div class="field">
            <label class="field-label">Amount to send</label>
            <div class="input-suffix-wrap">
              <input class="input" id="transfer-amount" placeholder="0" style="font-size:20px;font-weight:700;" oninput="calcTransferFee(this.value)">
              <span class="suffix">Ar</span>
            </div>
          </div>
          <button class="btn btn-primary btn-block btn-lg" onclick="openModal('modal-transfer-confirm')">Review Transfer</button>
        </div>
        <div class="card card-pad">
          <div class="card-title" style="margin-bottom:var(--sp-4);">Transfer summary</div>
          <div class="summary-row"><span class="muted">Amount</span><span id="tr-amt-out" style="font-weight:600;">Ar 0</span></div>
          <div class="summary-row"><span class="muted">Transfer fee</span><span id="tr-fee-out" style="font-weight:600;">Ar 0</span></div>
          <div class="summary-row total"><span>Total to pay</span><span id="tr-total-out">Ar 0</span></div>
        </div>
      </div>

    </div>
  </div>
<div class="modal-overlay" id="modal-overlay-transfer-confirm">
  <div class="modal" id="modal-transfer-confirm">
    <div class="modal-header"><span class="title">Confirm Transfer</span><button class="modal-close" onclick="closeModal('modal-transfer-confirm')">✕</button></div>
    <div class="modal-body">
      <div class="recipient-box" style="margin-bottom:var(--sp-5);">
        <div class="recipient-avatar">TR</div>
        <div><div style="font-weight:700;font-size:14px;">Tiana Rakotomalala</div><div class="small muted">+261 33 98 765 43</div></div>
      </div>
      <div class="summary-row"><span class="muted">Amount</span><span id="tr-modal-amt" style="font-weight:700;">Ar 0</span></div>
      <div class="summary-row"><span class="muted">Transfer fee</span><span id="tr-modal-fee" style="font-weight:700;">Ar 0</span></div>
      <div class="summary-row total"><span>Total to pay</span><span id="tr-modal-total">Ar 0</span></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-transfer-confirm')">Cancel</button>
      <button class="btn btn-secondary" onclick="closeModal('modal-transfer-confirm');showToast('success','Transfer sent','Amount sent to Tiana Rakotomalala.')">Confirm Transfer</button>
    </div>
  </div>
</div>
</body>
</html>
