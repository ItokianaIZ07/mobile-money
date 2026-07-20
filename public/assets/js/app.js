/* ============================================================
   GLOBAL CONFIG
   Doit être défini dans le <head> ou avant ce script, depuis la vue :
   <script>window.APP_BASE_URL = "<?= base_url() ?>";</script>
============================================================ */
const APP_BASE_URL = (window.APP_BASE_URL || '/').replace(/\/$/, '') + '/';

/* ============================================================
   MODALS
============================================================ */
function openModal(id){
  const ov = document.getElementById('modal-overlay-'+id.replace('modal-',''));
  if(ov) ov.classList.add('open');
}
function openAddPrefixModal() {
    resetPrefixForm();
    openModal('modal-prefix');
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

function toggleOtherFields(isOwn) {
  document.getElementById('other-operator-fields').style.display = isOwn === '0' ? 'block' : 'none';
}

function editPrefix(id, prefix, isOwn, nomOperateur, commissionPct) {
  document.getElementById('prefix-form').action = APP_BASE_URL + 'operator/prefixes/update/' + id;
  document.getElementById('prefix-id').value = id;
  document.getElementById('prefix-input').value = prefix;
  document.getElementById('prefix-is-own').value = isOwn;
  document.getElementById('prefix-operateur').value = nomOperateur || '';
  document.getElementById('prefix-commission').value = commissionPct || '';
  toggleOtherFields(String(isOwn));
  document.getElementById('prefix-modal-title').textContent = 'Edit Prefix';
  openModal('modal-prefix');
}

function resetPrefixForm() {
  const form = document.getElementById('prefix-form');
  if (!form) return;
  form.action = APP_BASE_URL + 'operator/prefixes/create';
  document.getElementById('prefix-id').value = '';
  document.getElementById('prefix-input').value = '';
  document.getElementById('prefix-is-own').value = '1';
  document.getElementById('prefix-operateur').value = '';
  document.getElementById('prefix-commission').value = '';
  toggleOtherFields('1');
  document.getElementById('prefix-modal-title').textContent = 'Add Prefix';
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
   PREFIX SEARCH / PAGINATION / EMPTY STATE (Prefix Management page)
============================================================ */
const PrefixTable = (function () {
  const PAGE_SIZE = 8;
  let currentPage = 1;

  function getAllRows() {
    const tbody = document.getElementById('prefix-tbody');
    return tbody ? Array.from(tbody.querySelectorAll('tr')) : [];
  }

  function getFilteredRows() {
    const input = document.getElementById('prefix-search');
    const q = input ? input.value.trim().toLowerCase() : '';
    return getAllRows().filter(r => !q || (r.dataset.name || '').includes(q));
  }

  function render() {
    const tbody = document.getElementById('prefix-tbody');
    if (!tbody) return;

    const table = document.getElementById('prefix-table');
    const empty = document.getElementById('prefix-empty');
    const pageInfo = document.getElementById('page-info');
    const pageNav = document.getElementById('page-nav');

    const allRows = getAllRows();
    const filtered = getFilteredRows();

    allRows.forEach(r => r.style.display = 'none');

    if (filtered.length === 0) {
      if (empty) empty.style.display = 'flex';
      if (table) table.style.display = 'none';
      if (pageInfo) pageInfo.textContent = 'Aucun préfixe trouvé';
      if (pageNav) pageNav.innerHTML = '';
      return;
    }

    if (empty) empty.style.display = 'none';
    if (table) table.style.display = 'table';

    const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * PAGE_SIZE;
    const pageRows = filtered.slice(start, start + PAGE_SIZE);
    pageRows.forEach(r => r.style.display = '');

    if (pageInfo) {
      pageInfo.textContent = `Showing ${start + 1}–${start + pageRows.length} of ${filtered.length} prefixes`;
    }

    if (pageNav) {
      pageNav.innerHTML = '';

      const prevBtn = document.createElement('button');
      prevBtn.className = 'page-btn';
      prevBtn.textContent = '‹';
      prevBtn.disabled = currentPage <= 1;
      prevBtn.onclick = () => { currentPage--; render(); };
      pageNav.appendChild(prevBtn);

      for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement('button');
        btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
        btn.textContent = i;
        btn.onclick = () => { currentPage = i; render(); };
        pageNav.appendChild(btn);
      }

      const nextBtn = document.createElement('button');
      nextBtn.className = 'page-btn';
      nextBtn.textContent = '›';
      nextBtn.disabled = currentPage >= totalPages;
      nextBtn.onclick = () => { currentPage++; render(); };
      pageNav.appendChild(nextBtn);
    }
  }

  function filter() {
    currentPage = 1;
    render();
  }

  function init() {
    if (document.getElementById('prefix-tbody')) render();
  }

  return { filter, render, init };
})();

function filterPrefixes() {
  PrefixTable.filter();
}

/* ============================================================
   SKELETON LOADING HELPERS
============================================================ */
function skeletonRow(cols){
  let tds = '';
  for(let i=0;i<cols;i++){ tds += '<td><div class="skeleton skel-line" style="width:'+(60+Math.random()*30)+'%;"></div></td>'; }
  return '<tr>'+tds+'</tr>';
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
  PrefixTable.init();
});