@include('bms.tabs.admin-billing.kpi-summary')
@include('bms.tabs.admin-billing.building-summary-table')
@include('bms.tabs.admin-billing.debit-notes-table')
@include('bms.tabs.admin-billing.active-contracts-table')
@include('bms.tabs.admin-billing.debit-detail-modal')

<script>
  const ADMIN_BILLING_PAGE_STATE = {
    bld: { page: 1, perPage: 5 },
    dn: { page: 1, perPage: 5 },
    ct: { page: 1, perPage: 5 },
  };

  function paginateAdminBillingRows(matchedRows, stateKey, containerId, unitLabel) {
    const state = ADMIN_BILLING_PAGE_STATE[stateKey];
    const container = document.getElementById(containerId);
    const total = matchedRows.length;
    const totalPages = Math.max(1, Math.ceil(total / state.perPage));
    if (state.page > totalPages) state.page = totalPages;
    if (state.page < 1) state.page = 1;

    const startIdx = (state.page - 1) * state.perPage;
    const endIdx = startIdx + state.perPage;

    matchedRows.forEach((row, idx) => {
      row.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
    });

    if (!container) return;
    if (total === 0) {
      container.style.display = 'none';
      container.innerHTML = '';
      return;
    }

    const from = startIdx + 1;
    const to = Math.min(endIdx, total);
    let pageButtons = '';
    for (let p = 1; p <= totalPages; p++) {
      const isActive = p === state.page;
      pageButtons += `<button type="button" onclick="goAdminBillingPage('${stateKey}', ${p})" style="min-width:30px;height:30px;padding:0 8px;border-radius:6px;border:1px solid ${isActive ? '#2563eb' : '#cbd5e1'};background:${isActive ? '#2563eb' : '#fff'};color:${isActive ? '#fff' : '#334155'};font-size:12.5px;font-weight:700;cursor:pointer;">${p}</button>`;
    }

    container.style.display = 'flex';
    container.innerHTML = `
      <span style="font-size:12.5px;color:#64748b;">Hiển thị <strong style="color:#0f172a;">${from}–${to}</strong> / <strong style="color:#0f172a;">${total}</strong> ${unitLabel}</span>
      <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
        <button type="button" onclick="goAdminBillingPage('${stateKey}', ${state.page - 1})" ${state.page <= 1 ? 'disabled' : ''} style="height:30px;padding:0 10px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:${state.page <= 1 ? '#94a3b8' : '#334155'};font-size:12px;font-weight:600;cursor:${state.page <= 1 ? 'not-allowed' : 'pointer'};">Trước</button>
        ${pageButtons}
        <button type="button" onclick="goAdminBillingPage('${stateKey}', ${state.page + 1})" ${state.page >= totalPages ? 'disabled' : ''} style="height:30px;padding:0 10px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:${state.page >= totalPages ? '#94a3b8' : '#334155'};font-size:12px;font-weight:600;cursor:${state.page >= totalPages ? 'not-allowed' : 'pointer'};">Sau</button>
      </div>
    `;
  }

  function goAdminBillingPage(stateKey, pageNum) {
    if (!ADMIN_BILLING_PAGE_STATE[stateKey]) return;
    ADMIN_BILLING_PAGE_STATE[stateKey].page = pageNum;
    if (stateKey === 'bld') {
      filterAdminBuildingSummary(false);
    } else {
      filterAdminBillingRows(false);
    }
  }

  function doAdminBuildingSummarySearch() {
    filterAdminBuildingSummary(true);
  }

  function filterAdminBuildingSummary(resetPage = true) {
    if (resetPage) ADMIN_BILLING_PAGE_STATE.bld.page = 1;
    const inp = document.getElementById('billing-building-summary-search');
    if (typeof toggleSearchClearBtn === 'function' && inp) {
      toggleSearchClearBtn(inp, 'btn-clear-bld-summary-search');
    }
    const kw = (inp?.value || '').trim().toLowerCase();

    const matched = [];
    document.querySelectorAll('.admin-billing-bld-row').forEach(row => {
      const hay = (row.getAttribute('data-building-search') || row.innerText || '').toLowerCase();
      if (!kw || hay.includes(kw)) {
        matched.push(row);
      } else {
        row.style.display = 'none';
      }
    });

    const countEl = document.getElementById('admin-bld-summary-visible-count');
    if (countEl) countEl.textContent = String(matched.length);

    const emptyRow = document.getElementById('admin-bld-summary-empty-row');
    if (emptyRow) emptyRow.style.display = (matched.length === 0 && document.querySelectorAll('.admin-billing-bld-row').length > 0) ? '' : 'none';

    paginateAdminBillingRows(matched, 'bld', 'admin-bld-summary-pagination', 'tòa nhà');
  }

  function clearAdminBuildingSummarySearch() {
    const inp = document.getElementById('billing-building-summary-search');
    if (inp) inp.value = '';
    filterAdminBuildingSummary(true);
  }

  function selectAdminBillingBuilding(buildingId) {
    const bldSelect = document.getElementById('billing-building-filter');
    if (bldSelect) {
      bldSelect.value = buildingId || 'ALL';
      filterAdminBillingRows(true);
      const target = document.getElementById('billing-search-input');
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  function resetAdminBillingFilters() {
    const inp = document.getElementById('billing-search-input');
    const bld = document.getElementById('billing-building-filter');
    const st = document.getElementById('billing-status-filter');
    if (inp) inp.value = '';
    if (bld) bld.value = 'ALL';
    if (st) st.value = 'ALL';
    filterAdminBillingRows(true);
  }

  function filterAdminBillingRows(resetPage = true) {
    if (resetPage) {
      ADMIN_BILLING_PAGE_STATE.dn.page = 1;
      ADMIN_BILLING_PAGE_STATE.ct.page = 1;
    }
    const kw = (document.getElementById('billing-search-input')?.value || '').trim().toLowerCase();
    const bld = document.getElementById('billing-building-filter')?.value || 'ALL';
    const st = document.getElementById('billing-status-filter')?.value || 'ALL';

    const dnMatched = [];
    document.querySelectorAll('.admin-billing-dn-row').forEach(row => {
      const rowBld = row.getAttribute('data-building-id') || '';
      const rowSt = row.getAttribute('data-status-group') || '';
      const matchKw = !kw || row.innerText.toLowerCase().includes(kw);
      const matchBld = bld === 'ALL' || rowBld === bld;
      const matchSt = st === 'ALL' || rowSt === st;
      if (matchKw && matchBld && matchSt) {
        dnMatched.push(row);
      } else {
        row.style.display = 'none';
      }
    });
    const dnCountEl = document.getElementById('admin-billing-visible-count');
    if (dnCountEl) dnCountEl.textContent = String(dnMatched.length);
    paginateAdminBillingRows(dnMatched, 'dn', 'admin-dn-pagination', 'phiếu cước');

    const ctMatched = [];
    document.querySelectorAll('.admin-billing-ct-row').forEach(row => {
      const rowBld = row.getAttribute('data-building-id') || '';
      const matchKw = !kw || row.innerText.toLowerCase().includes(kw);
      const matchBld = bld === 'ALL' || rowBld === bld;
      if (matchKw && matchBld) {
        ctMatched.push(row);
      } else {
        row.style.display = 'none';
      }
    });
    const ctCountEl = document.getElementById('admin-contracts-billing-count');
    if (ctCountEl) ctCountEl.textContent = String(ctMatched.length);
    paginateAdminBillingRows(ctMatched, 'ct', 'admin-ct-pagination', 'hợp đồng');
  }

  document.addEventListener('DOMContentLoaded', () => {
    filterAdminBuildingSummary(true);
    filterAdminBillingRows(true);
  });

  function openAdminDebitDetailModal(payload) {
    const modal = document.getElementById('modal-admin-debit-detail');
    if (!modal || !payload) return;

    document.getElementById('adm-dn-code').textContent = payload.code || 'DN';
    const badge = document.getElementById('adm-dn-status-badge');
    badge.className = 'mo-badge ' + (payload.status_badge || 'warning');
    badge.textContent = payload.status_label || '---';

    document.getElementById('adm-dn-subtitle').textContent =
      (payload.tenant || '') + ' • ' + (payload.building || '') + ' • Kỳ ' + (payload.period || '---');
    document.getElementById('adm-dn-type').textContent = payload.note_type || '---';
    document.getElementById('adm-dn-contract').textContent = payload.contract_number || '---';
    document.getElementById('adm-dn-issue-date').textContent = payload.issue_date || '---';
    document.getElementById('adm-dn-due-date').textContent = payload.due_date || '---';
    document.getElementById('adm-dn-sub').textContent = payload.sub_total || '0 đ';
    document.getElementById('adm-dn-vat-pct').textContent = String(payload.vat_percent ?? 10);
    document.getElementById('adm-dn-vat').textContent = payload.vat_amount || '0 đ';
    document.getElementById('adm-dn-total').textContent = payload.total_amount || '0 đ';
    document.getElementById('adm-dn-paid-rem').textContent =
      (payload.paid_amount || '0 đ') + ' / Nợ: ' + (payload.remaining_amount || '0 đ');

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const detailsBody = document.getElementById('adm-dn-details-body');
    const details = Array.isArray(payload.details) ? payload.details : [];
    if (details.length === 0) {
      detailsBody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:16px;color:#64748b;">Phiếu này chưa có dòng chi tiết cấu thành trong bảng debitnote_detail.</td></tr>';
    } else {
      detailsBody.innerHTML = details.map(d => `
        <tr>
          <td><span class="mo-badge secondary">${esc(d.category)}</span></td>
          <td>${esc(d.description)}</td>
          <td style="text-align:right;">${esc(d.qty)}</td>
          <td style="text-align:right;">${esc(d.unit_price)}</td>
          <td style="text-align:right;font-weight:700;">${esc(d.amount)}</td>
        </tr>
      `).join('');
    }

    const payBox = document.getElementById('adm-dn-payments-box');
    const payments = Array.isArray(payload.payments) ? payload.payments : [];
    if (payments.length === 0) {
      payBox.innerHTML = '<div style="padding:10px 12px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:8px;">Chưa có giao dịch thanh toán nào được ghi nhận cho phiếu cước này.</div>';
    } else {
      payBox.innerHTML = payments.map(p => `
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:6px;background:#fff;">
          <div>
            <strong style="font-family:monospace;color:#0f172a;">${esc(p.code)}</strong>
            <span style="margin-left:6px;color:#475569;">(${esc(p.method)} • Mã NH: ${esc(p.bank_ref)})</span>
            <div style="font-size:11.5px;color:#64748b;">Thời gian: ${esc(p.paid_at)}</div>
          </div>
          <div style="text-align:right;">
            <strong style="color:#059669;">${esc(p.amount)}</strong>
            <div style="font-size:11px;color:#475569;">${esc(p.status)}</div>
          </div>
        </div>
      `).join('');
    }

    modal.style.display = 'flex';
  }

  function closeAdminDebitDetailModal() {
    const modal = document.getElementById('modal-admin-debit-detail');
    if (modal) modal.style.display = 'none';
  }
</script>
