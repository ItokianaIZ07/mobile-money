<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>History — MoneyLink</title>
<meta name="viewport" content="width=1440">
<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
<div class="proto-bar">
  <div><span class="proto-label">MoneyLink Prototype —</span> Client Interface</div>
  <div class="proto-tabs"><a href="../operator/dashboard.html"><button>Switch to Operator Interface</button></a></div>
</div>
<div class="toast-stack" id="toast-stack"></div>
<div class="client-shell">
    <nav class="client-topnav">
      <div class="client-brand">
        <div class="brand-mark">ML</div>
        <span class="brand-name">MoneyLink</span>
      </div>
      <div class="client-nav-links">
        <a class="client-nav-link" href="dashboard.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>Dashboard</a>
        <a class="client-nav-link" href="deposit.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"/></svg>Deposit</a>
        <a class="client-nav-link" href="withdrawal.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>Withdrawal</a>
        <a class="client-nav-link" href="transfer.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3l4 4-4 4M21 7H9M7 21l-4-4 4-4M3 17h12"/></svg>Transfer</a>
        <a class="client-nav-link active" href="history.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>History</a>
        <a class="client-nav-link" href="profile.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg>Profile</a>
        <a class="client-nav-link logout" href="login.html"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>Logout</a>
        <div class="client-user-chip">
          <div class="op-avatar" style="width:26px;height:26px;font-size:11px;">RB</div>
          <span class="small" style="font-weight:600;">Rindra B.</span>
        </div>
      </div>
    </nav>
    <div class="client-content">

      <h1 class="page-title section-gap">Transaction History</h1>
      <div class="card">
        <div class="table-toolbar">
          <div class="toolbar-left">
            <div class="search-bar">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
              <input class="input" placeholder="Search transactions…">
            </div>
          </div>
          <div class="toolbar-right">
            <select class="select" style="width:150px;"><option>All types</option><option>Deposit</option><option>Withdrawal</option><option>Transfer</option></select>
            <select class="select" style="width:150px;"><option>Last 30 days</option><option>Last 90 days</option><option>This year</option></select>
          </div>
        </div>
        <table class="data-table">
          <thead><tr><th>Date</th><th>Description</th><th>Type</th><th>Amount</th><th>Status</th><th></th></tr></thead>
          <tbody id="history-tbody"></tbody>
        </table>
        <div class="pagination">
          <span class="page-info">Showing 1–6 of 214 transactions</span>
          <div class="page-nav"><button class="page-btn" disabled>‹</button><button class="page-btn active">1</button><button class="page-btn">2</button><button class="page-btn">3</button><button class="page-btn">›</button></div>
        </div>
      </div>

    </div>
  </div>
<div class="modal-overlay" id="modal-overlay-tx-detail">
  <div class="modal" id="modal-tx-detail">
    <div class="modal-header"><span class="title">Transaction Details</span><button class="modal-close" onclick="closeModal('modal-tx-detail')">✕</button></div>
    <div class="modal-body">
      <div style="text-align:center;margin-bottom:var(--sp-6);">
        <div class="kpi-value" style="font-size:28px;">Ar 60,000</div>
        <span class="badge badge-success" style="margin-top:var(--sp-2);"><span class="badge-dot"></span>Completed</span>
      </div>
      <div class="summary-row"><span class="muted">Transaction ID</span><span style="font-weight:600;">TX-77031</span></div>
      <div class="summary-row"><span class="muted">Type</span><span style="font-weight:600;">Transfer</span></div>
      <div class="summary-row"><span class="muted">Recipient</span><span style="font-weight:600;">Tiana Rakotomalala</span></div>
      <div class="summary-row"><span class="muted">Fee</span><span style="font-weight:600;">Ar 1,200</span></div>
      <div class="summary-row"><span class="muted">Date &amp; time</span><span style="font-weight:600;">Jul 19, 2026 — 6:48 PM</span></div>
    </div>
    <div class="modal-footer"><button class="btn btn-outline btn-block" onclick="closeModal('modal-tx-detail')">Close</button></div>
  </div>
</div>
</body>
</html>
