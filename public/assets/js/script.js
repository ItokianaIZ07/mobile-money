/* ============================================================
   MODALS
============================================================ */
function openModal(id){
  const ov = document.getElementById('modal-overlay-'+id.replace('modal-',''));
  if(ov) ov.classList.add('open');
}
function closeModal(id){
  const ov = document.getElementById('modal-overlay-'+id.replace('modal-',''));
  if(ov) ov.classList.remove('open');
}
document.addEventListener('DOMContentLoaded', ()=>{
  document.querySelectorAll('.modal-overlay').forEach(ov=>{
    ov.addEventListener('click', e=>{ if(e.target===ov) ov.classList.remove('open'); });
  });
});

function editPrefix(id,prefix){

    document.getElementById('prefix-id').value=id;

    document.querySelector('[name="prefix"]').value=prefix;


    document.getElementById('prefix-form').action =
        "/operator/prefixes/update/"+id;


    openModal('modal-prefix');
}

/* ============================================================
   TOASTS
============================================================ */
function showToast(type,title,msg){
  const stack = document.getElementById('toast-stack');
  if(!stack) return;
  const el = document.createElement('div');
  el.className = 'toast ' + type;
  el.innerHTML = '<svg class="toast-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'+
    (type==='success' ? '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>' : '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>') +
    '</svg><div><div class="toast-title">'+title+'</div><div class="toast-msg">'+msg+'</div></div><button class="toast-close" onclick="this.parentElement.remove()">\u2715</button>';
  stack.appendChild(el);
  setTimeout(()=>{ if(el.parentElement) el.remove(); }, 5000);
}

/* ============================================================
   DROPDOWN (header user menu)
============================================================ */
function toggleDropdown(id){
  const el = document.getElementById('dd-'+id);
  if(el) el.classList.toggle('open');
}
document.addEventListener('click', e=>{
  if(!e.target.closest('.dropdown')) document.querySelectorAll('.dropdown-menu').forEach(m=>m.classList.remove('open'));
});

/* ============================================================
   PREFIX SEARCH / EMPTY STATE (Prefix Management page)
============================================================ */
function filterPrefixes(q){
  const tbody = document.getElementById('prefix-tbody');
  const table = document.getElementById('prefix-table');
  const empty = document.getElementById('prefix-empty');
  if(!tbody) return;
  q = q.trim().toLowerCase();
  const rows = tbody.querySelectorAll('tr');
  let visible = 0;
  rows.forEach(r=>{
    const match = r.dataset.name.includes(q);
    r.style.display = match ? '' : 'none';
    if(match) visible++;
  });
  empty.style.display = visible===0 ? 'flex' : 'none';
  table.style.display = visible===0 ? 'none' : 'table';
}

/* ============================================================
   SKELETON LOADING HELPERS
============================================================ */
function skeletonRow(cols){
  let tds = '';
  for(let i=0;i<cols;i++){ tds += '<td><div class="skeleton skel-line" style="width:'+(60+Math.random()*30)+'%;"></div></td>'; }
  return '<tr>'+tds+'</tr>';
}

/* Client Accounts page (operator) */
const accountsData = [
  ['+261 34 12 345 67','Rindra Bemananjara','Ar 1,284,650','Active','Today, 09:12 AM'],
  ['+261 32 55 108 22','Hery Andrianjafy','Ar 452,300','Active','Today, 08:47 AM'],
  ['+261 33 98 765 43','Tiana Rakotomalala','Ar 89,900','Active','Yesterday, 6:48 PM'],
  ['+261 34 77 220 91','Nirina Rasoamanana','Ar 0','Suspended','Jul 12, 2026'],
  ['+261 32 41 662 08','Fara Ravalisoa','Ar 2,140,500','Active','Jul 17, 2026'],
  ['+261 33 19 904 55','Solofo Randrianja','Ar 617,200','Active','Jul 17, 2026'],
  ['+261 34 60 331 77','Voahangy Rakotondrabe','Ar 12,050','Active','Jul 10, 2026'],
  ['+261 32 88 447 12','Mamy Andriamahefa','Ar 305,000','Suspended','Jun 29, 2026'],
];
function populateAccounts(){
  const tbody = document.getElementById('accounts-tbody');
  if(!tbody) return;
  tbody.innerHTML = Array(6).fill(0).map(()=>skeletonRow(6)).join('');
  setTimeout(()=>{
    tbody.innerHTML = accountsData.map(r=>{
      const statusBadge = r[3]==='Active'
        ? '<span class="badge badge-success"><span class="badge-dot"></span>Active</span>'
        : '<span class="badge badge-danger"><span class="badge-dot"></span>Suspended</span>';
      return '<tr><td class="cell-strong">'+r[0]+'</td><td>'+r[1]+'</td><td class="cell-strong">'+r[2]+'</td><td>'+statusBadge+'</td><td class="cell-muted">'+r[4]+'</td>'+
        '<td><div class="row-actions"><button class="btn btn-ghost btn-sm">View</button><button class="btn btn-ghost btn-sm">Suspend</button></div></td></tr>';
    }).join('');
  }, 700);
}

/* Client History page (client) */
const historyData = [
  ['Jul 19, 2026','Transfer to Tiana R.','Transfer','\u2212 Ar 60,000','Completed'],
  ['Jul 19, 2026','Deposit at Agent \u2014 Ivandry','Deposit','+ Ar 250,000','Completed'],
  ['Jul 17, 2026','Withdrawal \u2014 Analakely branch','Withdrawal','\u2212 Ar 100,000','Completed'],
  ['Jul 14, 2026','Bill payment \u2014 JIRAMA','Bill Payment','\u2212 Ar 45,200','Completed'],
  ['Jul 10, 2026','Transfer from Hery A.','Transfer','+ Ar 30,000','Completed'],
  ['Jul 05, 2026','Withdrawal \u2014 Ambohipo','Withdrawal','\u2212 Ar 20,000','Failed'],
];
function populateHistory(){
  const tbody = document.getElementById('history-tbody');
  if(!tbody) return;
  tbody.innerHTML = Array(6).fill(0).map(()=>skeletonRow(6)).join('');
  setTimeout(()=>{
    tbody.innerHTML = historyData.map(r=>{
      const badge = r[4]==='Completed'
        ? '<span class="badge badge-success"><span class="badge-dot"></span>Completed</span>'
        : '<span class="badge badge-danger"><span class="badge-dot"></span>Failed</span>';
      const amtClass = r[3].startsWith('+') ? 'tx-amount pos' : 'tx-amount neg';
      return '<tr><td class="cell-muted">'+r[0]+'</td><td class="cell-strong">'+r[1]+'</td><td>'+r[2]+'</td><td class="'+amtClass+'">'+r[3]+'</td><td>'+badge+'</td>'+
        '<td><button class="btn btn-ghost btn-sm" onclick="openModal(\'modal-tx-detail\')">Details</button></td></tr>';
    }).join('');
  }, 700);
}

/* ============================================================
   FORM HELPERS: fee calculators + recipient verification
============================================================ */
function fmt(n){ return 'Ar ' + Math.round(n).toLocaleString('en-US'); }

function calcWithdrawalFee(val){
  const amt = parseFloat(val) || 0;
  const fee = amt * 0.015;
  const set = (id,v)=>{ const el=document.getElementById(id); if(el) el.textContent = v; };
  set('wd-amt-out', fmt(amt));
  set('wd-fee-out', fmt(fee));
  set('wd-total-out', fmt(amt+fee));
  set('wd-modal-amt', fmt(amt));
  set('wd-modal-fee', fmt(fee));
  set('wd-modal-total', fmt(amt+fee));
}
function calcTransferFee(val){
  const amt = parseFloat(val) || 0;
  const fee = amt < 50000 ? 500 : amt * 0.01;
  const set = (id,v)=>{ const el=document.getElementById(id); if(el) el.textContent = v; };
  set('tr-amt-out', fmt(amt));
  set('tr-fee-out', fmt(fee));
  set('tr-total-out', fmt(amt+fee));
  set('tr-modal-amt', fmt(amt));
  set('tr-modal-fee', fmt(fee));
  set('tr-modal-total', fmt(amt+fee));
}
function verifyRecipient(val){
  const box = document.getElementById('recipient-box');
  if(!box) return;
  box.style.display = val.replace(/\s/g,'').length >= 8 ? 'flex' : 'none';
}

/* ============================================================
   LOGIN / LOGOUT (real page redirects)
============================================================ */
function clientLogin(){
  window.location.href = 'dashboard.html';
}
function clientLogout(){
  window.location.href = 'login.html';
}

/* ============================================================
   AUTO-INIT per page (elements are only present on relevant pages)
============================================================ */
document.addEventListener('DOMContentLoaded', ()=>{
  if(document.getElementById('accounts-tbody')) populateAccounts();
  if(document.getElementById('history-tbody')) populateHistory();
});
