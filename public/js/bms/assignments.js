/* ==========================================================================
       MODULE 5: BUILDING ASSIGNMENT LOGIC (ENDPOINTS 92 - 98)
       ========================================================================== */
    let currentAssignmentBuildingId = '';
    let currentAssignedSalesIds = new Set();
    let currentAssignedPmIds = new Set();
    let currentAssignedAccountantIds = new Set();
    let assignmentBuildingsCache = [];

    function normalizeAssignmentSearchText(str) {
      if (!str) return '';
      return String(str)
        .toLowerCase()
        .replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, 'a')
        .replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, 'e')
        .replace(/ì|í|ị|ỉ|ĩ/g, 'i')
        .replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, 'o')
        .replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, 'u')
        .replace(/ỳ|ý|ỵ|ỷ|ỹ/g, 'y')
        .replace(/đ/g, 'd')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
    }

    function formatAssignmentBuildingLabel(b) {
      if (!b) return '-- Chọn một tòa nhà văn phòng --';
      return `${b.name} [${b.code || b.grade || 'VP'}] - ${b.ward || b.province || 'TP.HCM'}`;
    }

    function renderStaffStatusBadge(status) {
      const raw = (status && typeof status === 'object') ? (status.value || '') : status;
      const normalized = String(raw || 'ACTIVE').toUpperCase();
      const isActive = (normalized === 'ACTIVE');
      return `<span class="badge-filament ${isActive ? 'success' : 'danger'}">${escapeHtml(normalized)}</span>`;
    }

    function updateAssignmentBuildingTriggerLabel(buildingId) {
      const labelEl = document.getElementById('assignment-building-trigger-label');
      if (!labelEl) return;
      if (!buildingId) {
        labelEl.textContent = '-- Chọn một tòa nhà văn phòng --';
        return;
      }
      const found = assignmentBuildingsCache.find(b => String(b.id) === String(buildingId));
      labelEl.textContent = found ? formatAssignmentBuildingLabel(found) : '-- Chọn một tòa nhà văn phòng --';
    }

    function renderAssignmentBuildingOptions(query = '') {
      const listEl = document.getElementById('assignment-building-options');
      if (!listEl) return;

      const normQuery = normalizeAssignmentSearchText(query);
      const filtered = normQuery
        ? assignmentBuildingsCache.filter(b => normalizeAssignmentSearchText(formatAssignmentBuildingLabel(b)).includes(normQuery))
        : assignmentBuildingsCache;

      if (!filtered || filtered.length === 0) {
        listEl.innerHTML = '<div style="padding:14px 12px; text-align:center; font-size:13px; color:#64748b;">Không tìm thấy tòa nhà phù hợp.</div>';
        return;
      }

      listEl.innerHTML = filtered.map(b => {
        const isSelected = String(b.id) === String(currentAssignmentBuildingId);
        return `
          <button type="button"
            onclick="selectAssignmentBuilding('${escapeHtml(b.id)}')"
            style="width:100%; text-align:left; padding:9px 12px; border:none; border-radius:6px; cursor:pointer; display:flex; align-items:center; justify-content:space-between; gap:8px; font-size:13.5px; margin-bottom:2px; background:${isSelected ? '#2563eb' : 'transparent'}; color:${isSelected ? '#ffffff' : '#0f172a'}; font-weight:${isSelected ? '700' : '500'};"
            onmouseover="if('${escapeHtml(b.id)}' !== String(currentAssignmentBuildingId)){this.style.background='#eff6ff';}"
            onmouseout="if('${escapeHtml(b.id)}' !== String(currentAssignmentBuildingId)){this.style.background='transparent';}">
            <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(formatAssignmentBuildingLabel(b))}</span>
            ${isSelected ? '<i class="fa-solid fa-check" style="font-size:12px; flex-shrink:0;"></i>' : ''}
          </button>
        `;
      }).join('');
    }

    function filterAssignmentBuildingOptions(query) {
      renderAssignmentBuildingOptions(query);
    }

    function closeAssignmentBuildingDropdown() {
      const dd = document.getElementById('assignment-building-dropdown');
      const chev = document.getElementById('assignment-building-chevron');
      if (dd) dd.style.display = 'none';
      if (chev) chev.style.transform = 'rotate(0deg)';
    }

    function toggleAssignmentBuildingDropdown(event) {
      if (event) event.stopPropagation();
      const dd = document.getElementById('assignment-building-dropdown');
      const chev = document.getElementById('assignment-building-chevron');
      const searchInput = document.getElementById('assignment-building-search');
      if (!dd) return;

      const isOpen = (dd.style.display === 'block');
      if (isOpen) {
        closeAssignmentBuildingDropdown();
        return;
      }

      if (searchInput) searchInput.value = '';
      renderAssignmentBuildingOptions('');
      dd.style.display = 'block';
      if (chev) chev.style.transform = 'rotate(180deg)';
      if (searchInput) {
        setTimeout(() => searchInput.focus(), 20);
      }
    }

    function selectAssignmentBuilding(buildingId) {
      const select = document.getElementById('select-assignment-building');
      if (select) {
        select.value = buildingId;
      }
      updateAssignmentBuildingTriggerLabel(buildingId);
      closeAssignmentBuildingDropdown();
      onBuildingAssignmentChange(buildingId);
    }

    if (!window._assignmentBuildingOutsideListenerBound) {
      window._assignmentBuildingOutsideListenerBound = true;
      document.addEventListener('click', function (e) {
        const picker = document.getElementById('assignment-building-picker');
        if (picker && !picker.contains(e.target)) {
          closeAssignmentBuildingDropdown();
        }
      });
    }

    // Helper nạp danh sách tòa nhà cho dropdown Phân công RBAC
    async function fetchStaffBuildingsList() {
      if (Array.isArray(adminBuildingsList) && adminBuildingsList.length > 0) {
        return adminBuildingsList;
      }
      try {
        const token = getSanctumToken();
        const res = await fetch('/api/v1/admin/buildings?per_page=100', {
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token, 'X-User-Role': 'admin' }
        });
        if (res.ok) {
          const json = await res.json();
          const list = json.data?.data || json.data || [];
          if (list && list.length > 0) return list;
        }
      } catch (e) {
        console.error('fetchStaffBuildingsList error:', e);
      }
      return (typeof BUILDINGS_DATA !== 'undefined' && Array.isArray(BUILDINGS_DATA)) ? BUILDINGS_DATA : [];
    }

    // Nạp danh sách các tòa nhà vào dropdown phân công
    async function populateBuildingAssignmentDropdown(preferredBuildingId = null) {
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin' && curRole !== 'pm' && curRole !== 'property_manager') return;

      const select = document.getElementById('select-assignment-building');
      if (!select) return;

      let buildings = await fetchStaffBuildingsList();
      if ((!buildings || buildings.length === 0) && typeof BUILDINGS_DATA !== 'undefined' && Array.isArray(BUILDINGS_DATA) && BUILDINGS_DATA.length > 0) {
        buildings = BUILDINGS_DATA;
      }

      if (!buildings || buildings.length === 0) {
        assignmentBuildingsCache = [];
        select.innerHTML = '<option value="">-- Hệ thống chưa có dữ liệu tòa nhà --</option>';
        updateAssignmentBuildingTriggerLabel('');
        renderAssignmentBuildingOptions('');
        return;
      }

      assignmentBuildingsCache = buildings;
      select.innerHTML = '<option value="">-- Chọn một tòa nhà văn phòng --</option>' + buildings.map(b => `
        <option value="${b.id}" ${(preferredBuildingId && preferredBuildingId === b.id) ? 'selected' : ''}>
          ${escapeHtml(formatAssignmentBuildingLabel(b))}
        </option>
      `).join('');

      const targetId = preferredBuildingId
        ? preferredBuildingId
        : (!currentAssignmentBuildingId && buildings.length > 0 ? buildings[0].id : currentAssignmentBuildingId);

      if (targetId) {
        select.value = targetId;
        updateAssignmentBuildingTriggerLabel(targetId);
        renderAssignmentBuildingOptions('');
        onBuildingAssignmentChange(targetId);
      } else {
        updateAssignmentBuildingTriggerLabel('');
        renderAssignmentBuildingOptions('');
      }
    }

    // Khi người dùng đổi tòa nhà trong dropdown
    function onBuildingAssignmentChange(buildingId) {
      if (!buildingId) {
        currentAssignmentBuildingId = '';
        const boxInfo = document.getElementById('box-assignment-building-info');
        if (boxInfo) boxInfo.style.display = 'none';
        const tbSales = document.getElementById('tbody-building-assigned-sales');
        const tbPm = document.getElementById('tbody-building-assigned-pm');
        const tbAcc = document.getElementById('tbody-building-assigned-accountants');
        if (tbSales) tbSales.innerHTML = '<tr><td colspan="7" style="text-align:center; padding: 25px; color:#94a3b8;">Vui lòng chọn tòa nhà để xem danh sách Sales phụ trách.</td></tr>';
        if (tbPm) tbPm.innerHTML = '<tr><td colspan="7" style="text-align:center; padding: 25px; color:#94a3b8;">Vui lòng chọn tòa nhà để xem danh sách BQL phụ trách.</td></tr>';
        if (tbAcc) tbAcc.innerHTML = '<tr><td colspan="7" style="text-align:center; padding: 25px; color:#94a3b8;">Vui lòng chọn tòa nhà để xem danh sách Kế toán phụ trách.</td></tr>';
        return;
      }
      currentAssignmentBuildingId = buildingId;

      // Cập nhật ngay thông tin tóm tắt của tòa nhà từ BUILDINGS_DATA
      if (typeof BUILDINGS_DATA !== 'undefined' && Array.isArray(BUILDINGS_DATA)) {
        const found = BUILDINGS_DATA.find(b => String(b.id) === String(buildingId));
        if (found) {
          const boxInfo = document.getElementById('box-assignment-building-info');
          if (boxInfo) {
            boxInfo.style.display = 'flex';
            const codeEl = document.getElementById('info-bld-code');
            const nameEl = document.getElementById('info-bld-name');
            const addrEl = document.getElementById('info-bld-address');
            const gradeEl = document.getElementById('info-bld-grade');
            if (codeEl) codeEl.innerText = found.code || found.id?.substring(0, 8) || 'BLD';
            if (nameEl) nameEl.innerText = found.name || '---';
            if (addrEl) addrEl.innerText = found.address || found.district || 'TP.HCM';
            if (gradeEl) gradeEl.innerText = found.grade || 'Hạng A';
          }
        }
      }

      loadBuildingAssignments(buildingId);
    }

    function reloadBuildingAssignments() {
      if (currentAssignmentBuildingId) {
        loadBuildingAssignments(currentAssignmentBuildingId);
      } else {
        populateBuildingAssignmentDropdown();
      }
    }

    // Mở nhanh modal phân công tòa nhà từ bất kỳ đâu (ví dụ nút trên bảng tòa nhà)
    function openBuildingAssignmentsFromBuilding(buildingId, buildingName, buildingCode = '') {
      openBuildingAssignmentsModal(buildingId, buildingName, buildingCode);
    }

    function openBuildingAssignmentsModal(buildingId, buildingName = '', buildingCode = '') {
      currentAssignmentBuildingId = buildingId;
      const modal = document.getElementById('modal-building-assignments');
      if (modal) modal.style.display = 'flex';

      const nameEl = document.getElementById('mba-bld-name');
      const codeEl = document.getElementById('mba-bld-code');
      if (nameEl) nameEl.innerText = buildingName || 'Tòa nhà';
      if (codeEl) codeEl.innerText = buildingCode || '---';

      // Phân định thẩm quyền RBAC: Ban Quản Lý KHÔNG được gán/gỡ BQL hoặc Kế toán (quyền thuộc Super Admin)
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      const isAdmin = (curRole === 'admin' || curRole === 'super_admin');

      const btnAddPm = document.getElementById('mba-btn-add-pm');
      const btnAddAcc = document.getElementById('mba-btn-add-acc');
      const pmTitle = document.getElementById('mba-title-pm');
      const pmSub = document.getElementById('mba-sub-pm');
      const accTitle = document.getElementById('mba-title-acc');
      const accSub = document.getElementById('mba-sub-acc');
      const thPmAction = document.getElementById('mba-th-pm-action');
      const thAccAction = document.getElementById('mba-th-acc-action');

      if (btnAddPm) btnAddPm.style.display = isAdmin ? 'inline-flex' : 'none';
      if (btnAddAcc) btnAddAcc.style.display = isAdmin ? 'inline-flex' : 'none';

      if (!isAdmin) {
        if (pmTitle) pmTitle.innerText = 'Đội Ngũ Ban Quản Lý & Kỹ Thuật Tòa Nhà';
        if (pmSub) pmSub.innerText = 'Danh sách nhân sự BQL do Admin phân công phụ trách vận hành và kỹ thuật tại cao ốc.';
        if (accTitle) accTitle.innerText = 'Kế Toán Phụ Trách Công Nợ Tòa Nhà';
        if (accSub) accSub.innerText = 'Nhân sự kế toán do Admin phân công theo dõi công nợ, xuất Debit Note và đối soát cước.';
        if (thPmAction) thPmAction.innerText = 'Thẩm Quyền';
        if (thAccAction) thAccAction.innerText = 'Thẩm Quyền';
      } else {
        if (pmTitle) pmTitle.innerText = 'Gán Ban Quản Lý (PM) Vào Tòa Nhà';
        if (pmSub) pmSub.innerText = 'Nhân viên BQL phụ trách trực tiếp xử lý sự cố kỹ thuật, phê duyệt thi công và nghiệm thu bảo trì.';
        if (accTitle) accTitle.innerText = 'Gán Kế Toán Theo Dõi Công Nợ';
        if (accSub) accSub.innerText = 'Kế toán phụ trách lập phiếu thu (Debit Note), gửi thông báo thanh toán và đối soát tiền thuê hàng tháng.';
        if (thPmAction) thPmAction.innerText = 'Thao Tác';
        if (thAccAction) thAccAction.innerText = 'Thao Tác';
      }

      switchMbaTab('sales');
      loadBuildingAssignments(buildingId);
    }

    function switchMbaTab(tabName) {
      document.querySelectorAll('.mba-panel').forEach(p => p.style.display = 'none');
      document.querySelectorAll('.mba-tab-btn').forEach(b => {
        b.classList.remove('active');
        b.style.color = '#64748b';
        b.style.borderBottomColor = 'transparent';
      });

      const panel = document.getElementById('mba-panel-' + tabName);
      if (panel) panel.style.display = 'block';

      const btn = document.getElementById('mba-tab-btn-' + tabName);
      if (btn) {
        btn.classList.add('active');
        btn.style.color = '#2563eb';
        btn.style.borderBottomColor = '#2563eb';
      }
    }

    function goToBuildingAssignments(buildingId = null) {
      if (buildingId) {
        openBuildingAssignmentsModal(buildingId);
        return;
      }
      const navItemStaff = document.getElementById('nav-item-staff');
      if (typeof switchFilamentTab === 'function') {
        switchFilamentTab('tab-admin-staff', navItemStaff, true);
      }
      const btnAssignments = document.getElementById('btn-subtab-assignments');
      if (typeof switchStaffSubTab === 'function') {
        switchStaffSubTab('assignments', btnAssignments, true);
      }
    }

    // =========================================================================
    // API 92: GET /api/v1/admin/buildings/{buildingId}/assignments
    // Xem danh sách toàn bộ đội ngũ nhân sự phụ trách tòa nhà
    // =========================================================================
    async function loadBuildingAssignments(buildingId) {
      if (!buildingId) return;
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin' && curRole !== 'pm' && curRole !== 'property_manager') return;
      const isAdmin = (curRole === 'admin' || curRole === 'super_admin');

      const tbSales = document.getElementById('tbody-building-assigned-sales');
      const tbPm = document.getElementById('tbody-building-assigned-pm');
      const tbAcc = document.getElementById('tbody-building-assigned-accountants');

      const mbaTbSales = document.getElementById('mba-tbody-sales');
      const mbaTbPm = document.getElementById('mba-tbody-pm');
      const mbaTbAcc = document.getElementById('mba-tbody-acc');

      const loadingHtml = (role) => `<tr><td colspan="7" style="text-align:center; padding:20px; color:#94a3b8;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu ${role}...</td></tr>`;
      if (tbSales) tbSales.innerHTML = loadingHtml('Sales');
      if (tbPm) tbPm.innerHTML = loadingHtml('BQL');
      if (tbAcc) tbAcc.innerHTML = loadingHtml('Kế toán');

      if (mbaTbSales) mbaTbSales.innerHTML = loadingHtml('Sales');
      if (mbaTbPm) mbaTbPm.innerHTML = loadingHtml('BQL');
      if (mbaTbAcc) mbaTbAcc.innerHTML = loadingHtml('Kế toán');

      const token = getSanctumToken();
      try {
        const res = await fetch(`/api/v1/admin/buildings/${buildingId}/assignments`, {
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        const json = await res.json();
        if (!res.ok) {
          if (typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF) {
            renderFallbackAssignments(buildingId, tbSales, tbPm, tbAcc, mbaTbSales, mbaTbPm, mbaTbAcc);
            return;
          }
          const errMsg = json.message || 'Không thể tải phân công nhân sự.';
          const errHtml = `<tr><td colspan="7" style="text-align:center; color:#ef4444; padding:20px;">${escapeHtml(errMsg)}</td></tr>`;
          if (tbSales) tbSales.innerHTML = errHtml;
          if (tbPm) tbPm.innerHTML = errHtml;
          if (tbAcc) tbAcc.innerHTML = errHtml;
          if (mbaTbSales) mbaTbSales.innerHTML = errHtml;
          if (mbaTbPm) mbaTbPm.innerHTML = errHtml;
          if (mbaTbAcc) mbaTbAcc.innerHTML = errHtml;
          return;
        }

        const data = json.data || {};
        const bld = data.building || {};
        const sales = data.sales || [];
        const managers = data.managers || [];
        const accountants = data.accountants || [];

        // Lưu set id để lọc khi gán thêm
        currentAssignedSalesIds = new Set(sales.map(s => String(s.id)));
        currentAssignedPmIds = new Set(managers.map(m => String(m.id)));
        currentAssignedAccountantIds = new Set(accountants.map(a => String(a.id)));

        // Cập nhật thông tin tòa nhà
        const boxInfo = document.getElementById('box-assignment-building-info');
        if (boxInfo) {
          boxInfo.style.display = 'flex';
          const cEl = document.getElementById('info-bld-code');
          const nEl = document.getElementById('info-bld-name');
          const aEl = document.getElementById('info-bld-address');
          const gEl = document.getElementById('info-bld-grade');
          if (cEl) cEl.innerText = bld.code || bld.building_code || '---';
          if (nEl) nEl.innerText = bld.name || '---';
          if (aEl) aEl.innerText = bld.address || (bld.district ? bld.district + ', TP.HCM' : 'TP.HCM');
          if (gEl) gEl.innerText = bld.grade || 'Tiêu chuẩn';
        }

        const badgeAssignments = document.getElementById('badge-count-assignments');
        if (badgeAssignments) {
          badgeAssignments.innerText = `${sales.length + managers.length + accountants.length} NV`;
        }

        const mbaBadgeSales = document.getElementById('mba-badge-sales');
        const mbaBadgePm = document.getElementById('mba-badge-pm');
        const mbaBadgeAcc = document.getElementById('mba-badge-acc');
        if (mbaBadgeSales) mbaBadgeSales.innerText = sales.length;
        if (mbaBadgePm) mbaBadgePm.innerText = managers.length;
        if (mbaBadgeAcc) mbaBadgeAcc.innerText = accountants.length;

        const mbaBldName = document.getElementById('mba-bld-name');
        const mbaBldCode = document.getElementById('mba-bld-code');
        if (mbaBldName && bld.name) mbaBldName.innerText = bld.name;
        if (mbaBldCode && (bld.building_code || bld.code)) mbaBldCode.innerText = bld.building_code || bld.code;

        // Render Sales Table (API 92)
        if (sales.length === 0) {
          const emptySales = '<tr><td colspan="7" style="text-align:center; padding:25px; color:#94a3b8;">Chưa có nhân viên Sales nào được phân công phụ trách tòa nhà này.</td></tr>';
          if (tbSales) tbSales.innerHTML = emptySales;
          if (mbaTbSales) mbaTbSales.innerHTML = emptySales;
        } else {
          const salesHtml = sales.map(s => {
            const assignedAt = s.assigned_at ? new Date(s.assigned_at).toLocaleString('vi-VN') : 'Mặc định';
            return `
              <tr>
                <td><span style="font-family:monospace; font-weight:700; color:#0f3361;">${escapeHtml(s.employee_code || 'SL-' + s.id.substring(0, 4))}</span></td>
                <td><strong>${escapeHtml(s.full_name || '---')}</strong></td>
                <td>
                  <div style="font-size:12px; color:#2563eb;">${escapeHtml(s.email)}</div>
                  <div style="font-size:11.5px; color:#64748b;">${escapeHtml(s.phone || '---')}</div>
                </td>
                <td><span style="font-weight:700;">${s.max_concurrent_leads || 10}</span> leads</td>
                <td>${renderStaffStatusBadge(s.status)}</td>
                <td><span style="font-size:12px; color:#64748b;">${assignedAt}</span></td>
                <td style="text-align:right;">
                  <button class="btn-mo-outline" style="padding:4px 10px; font-size:12px; color:#dc2626; border-color:#fca5a5;" onclick="removeSalesAssignment('${s.id}', '${escapeHtml(s.full_name)}')" title="Gỡ Sales khỏi tòa nhà">
                    <i class="fa-solid fa-user-minus"></i> Gỡ Bỏ
                  </button>
                </td>
              </tr>
            `;
          }).join('');
          if (tbSales) tbSales.innerHTML = salesHtml;
          if (mbaTbSales) mbaTbSales.innerHTML = salesHtml;
        }

        // Render Property Managers Table (API 92)
        if (managers.length === 0) {
          const emptyPm = '<tr><td colspan="7" style="text-align:center; padding:25px; color:#94a3b8;">Chưa có Ban Quản Lý được phân công phụ trách tòa nhà này.</td></tr>';
          if (tbPm) tbPm.innerHTML = emptyPm;
          if (mbaTbPm) mbaTbPm.innerHTML = emptyPm;
        } else {
          const deptLabels = { TECHNICAL: 'Kỹ thuật', SECURITY: 'An ninh', CLEANING: 'Vệ sinh', CUSTOMER_CARE: 'CSKH' };
          const pmHtml = managers.map(p => {
            const assignedAt = p.assigned_at ? new Date(p.assigned_at).toLocaleString('vi-VN') : 'Mặc định';
            return `
              <tr>
                <td><span style="font-family:monospace; font-weight:700; color:#b45309;">${escapeHtml(p.employee_code || 'PM-' + p.id.substring(0, 4))}</span></td>
                <td>
                  <strong>${escapeHtml(p.full_name || '---')}</strong>
                  <div style="font-size:11.5px; color:#64748b;">${escapeHtml(p.email)}</div>
                </td>
                <td><span style="color:#dc2626; font-weight:700;"><i class="fa-solid fa-phone-volume"></i> ${escapeHtml(p.emergency_hotline || p.phone || '---')}</span></td>
                <td><span style="background:#f1f5f9; padding:2px 8px; border-radius:4px; font-size:11.5px;">${deptLabels[p.department] || p.department || 'BQL'}</span></td>
                <td>${renderStaffStatusBadge(p.status)}</td>
                <td><span style="font-size:12px; color:#64748b;">${assignedAt}</span></td>
                <td style="text-align:right;">
                  ${isAdmin ? `
                  <button class="btn-mo-outline" style="padding:4px 10px; font-size:12px; color:#dc2626; border-color:#fca5a5;" onclick="removePmAssignment('${p.id}', '${escapeHtml(p.full_name)}')" title="Gỡ BQL khỏi tòa nhà">
                    <i class="fa-solid fa-user-minus"></i> Gỡ Bỏ
                  </button>
                  ` : `
                  <span class="badge-filament info" style="font-size:11px; background:#eff6ff; color:#1d4ed8; padding:3px 8px; border-radius:6px; font-weight:600;">
                    <i class="fa-solid fa-shield-halved"></i> Phân công quản trị
                  </span>
                  `}
                </td>
              </tr>
            `;
          }).join('');
          if (tbPm) tbPm.innerHTML = pmHtml;
          if (mbaTbPm) mbaTbPm.innerHTML = pmHtml;
        }

        // Render Accountants Table
        if (accountants.length === 0) {
          const emptyAcc = '<tr><td colspan="7" style="text-align:center; padding:25px; color:#94a3b8;">Chưa có Kế toán được phân công theo dõi công nợ cho tòa nhà này.</td></tr>';
          if (tbAcc) tbAcc.innerHTML = emptyAcc;
          if (mbaTbAcc) mbaTbAcc.innerHTML = emptyAcc;
        } else {
          const accHtml = accountants.map(a => {
            const assignedAt = a.assigned_at ? new Date(a.assigned_at).toLocaleString('vi-VN') : 'Mặc định';
            const canAdjust = !!a.can_approve_adjustment;
            return `
              <tr>
                <td><span style="font-family:monospace; font-weight:700; color:#065f46;">${escapeHtml(a.employee_code || 'ACC-' + a.id.substring(0, 4))}</span></td>
                <td><strong>${escapeHtml(a.full_name || '---')}</strong></td>
                <td>
                  <div style="font-size:12px; color:#2563eb;">${escapeHtml(a.email)}</div>
                  <div style="font-size:11.5px; color:#64748b;">${escapeHtml(a.phone || '---')}</div>
                </td>
                <td>
                  ${canAdjust 
                    ? '<span style="color:#15803d; font-weight:700; font-size:11.5px;"><i class="fa-solid fa-circle-check"></i> Được phép duyệt cước</span>' 
                    : '<span style="color:#64748b; font-size:11.5px;">Chỉ xem & lập phiếu</span>'}
                </td>
                <td>${renderStaffStatusBadge(a.status)}</td>
                <td><span style="font-size:12px; color:#64748b;">${assignedAt}</span></td>
                <td style="text-align:right;">
                  ${isAdmin ? `
                  <button class="btn-mo-outline" style="padding:4px 10px; font-size:12px; color:#dc2626; border-color:#fca5a5;" onclick="removeAccountantAssignment('${a.id}', '${escapeHtml(a.full_name)}')" title="Gỡ Kế toán khỏi tòa nhà">
                    <i class="fa-solid fa-user-minus"></i> Gỡ Bỏ
                  </button>
                  ` : `
                  <span class="badge-filament info" style="font-size:11px; background:#eff6ff; color:#1d4ed8; padding:3px 8px; border-radius:6px; font-weight:600;">
                    <i class="fa-solid fa-shield-halved"></i> Phân công quản trị
                  </span>
                  `}
                </td>
              </tr>
            `;
          }).join('');
          if (tbAcc) tbAcc.innerHTML = accHtml;
          if (mbaTbAcc) mbaTbAcc.innerHTML = accHtml;
        }

      } catch (err) {
        console.error('Load building assignments error:', err);
        if (typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF) {
          renderFallbackAssignments(buildingId, tbSales, tbPm, tbAcc, mbaTbSales, mbaTbPm, mbaTbAcc);
        } else {
          const errHtml = '<tr><td colspan="7" style="text-align:center; color:#ef4444; padding:20px;">Lỗi kết nối máy chủ phân công.</td></tr>';
          if (tbSales) tbSales.innerHTML = errHtml;
          if (tbPm) tbPm.innerHTML = errHtml;
          if (tbAcc) tbAcc.innerHTML = errHtml;
          if (mbaTbSales) mbaTbSales.innerHTML = errHtml;
          if (mbaTbPm) mbaTbPm.innerHTML = errHtml;
          if (mbaTbAcc) mbaTbAcc.innerHTML = errHtml;
        }
      }
    }

    // Render dự phòng khi chưa tải được API phân công
    function renderFallbackAssignments(buildingId, tbSales, tbPm, tbAcc, mbaTbSales = null, mbaTbPm = null, mbaTbAcc = null) {
      if (!mbaTbSales) mbaTbSales = document.getElementById('mba-tbody-sales');
      if (!mbaTbPm) mbaTbPm = document.getElementById('mba-tbody-pm');
      if (!mbaTbAcc) mbaTbAcc = document.getElementById('mba-tbody-acc');

      if (typeof SERVER_STAFF === 'undefined' || !SERVER_STAFF) return;
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      const isAdmin = (curRole === 'admin' || curRole === 'super_admin');
      const filterAssigned = (list) => (list || []).filter(item => {
        const blds = item.buildings || item.assigned_buildings || [];
        return blds.some(b => String(b.id) === String(buildingId));
      });
      const sales = filterAssigned(SERVER_STAFF.sales);
      const managers = filterAssigned(SERVER_STAFF.pm);
      const accountants = filterAssigned(SERVER_STAFF.accountants);

      currentAssignedSalesIds = new Set(sales.map(s => String(s.id)));
      currentAssignedPmIds = new Set(managers.map(m => String(m.id)));
      currentAssignedAccountantIds = new Set(accountants.map(a => String(a.id)));

      const badgeAssignments = document.getElementById('badge-count-assignments');
      if (badgeAssignments) badgeAssignments.innerText = `${sales.length + managers.length + accountants.length} NV`;

      const mbaBadgeSales = document.getElementById('mba-badge-sales');
      const mbaBadgePm = document.getElementById('mba-badge-pm');
      const mbaBadgeAcc = document.getElementById('mba-badge-acc');
      if (mbaBadgeSales) mbaBadgeSales.innerText = sales.length;
      if (mbaBadgePm) mbaBadgePm.innerText = managers.length;
      if (mbaBadgeAcc) mbaBadgeAcc.innerText = accountants.length;

      const salesHtml = sales.length === 0
        ? '<tr><td colspan="7" style="text-align:center; padding:25px; color:#94a3b8;">Chưa có nhân viên Sales nào được phân công phụ trách tòa nhà này.</td></tr>'
        : sales.map(s => `<tr><td><span style="font-family:monospace; font-weight:700; color:#0f3361;">${escapeHtml(s.employee_code || 'SL')}</span></td><td><strong>${escapeHtml(s.full_name || s.name || '---')}</strong></td><td><div style="font-size:12px; color:#2563eb;">${escapeHtml(s.email)}</div></td><td><span style="font-weight:700;">${s.max_concurrent_leads || 10}</span> leads</td><td>${renderStaffStatusBadge(s.status)}</td><td><span style="font-size:12px; color:#64748b;">Mặc định</span></td><td style="text-align:right;"><button class="btn-mo-outline" style="padding:4px 10px; font-size:12px; color:#dc2626;" onclick="removeSalesAssignment('${s.id}', '${escapeHtml(s.full_name || s.name)}')"><i class="fa-solid fa-user-minus"></i> Gỡ Bỏ</button></td></tr>`).join('');

      if (tbSales) tbSales.innerHTML = salesHtml;
      if (mbaTbSales) mbaTbSales.innerHTML = salesHtml;

      const pmHtml = managers.length === 0
        ? '<tr><td colspan="7" style="text-align:center; padding:25px; color:#94a3b8;">Chưa có Ban Quản Lý được phân công phụ trách tòa nhà này.</td></tr>'
        : managers.map(p => `<tr><td><span style="font-family:monospace; font-weight:700; color:#b45309;">${escapeHtml(p.employee_code || 'PM')}</span></td><td><strong>${escapeHtml(p.full_name || p.name || '---')}</strong></td><td><span style="color:#dc2626; font-weight:700;">${escapeHtml(p.emergency_hotline || p.phone || '0901234567')}</span></td><td><span style="background:#f1f5f9; padding:2px 8px; border-radius:4px; font-size:11.5px;">Kỹ thuật</span></td><td>${renderStaffStatusBadge(p.status)}</td><td><span style="font-size:12px; color:#64748b;">Mặc định</span></td><td style="text-align:right;">${isAdmin ? `<button class="btn-mo-outline" style="padding:4px 10px; font-size:12px; color:#dc2626;" onclick="removePmAssignment('${p.id}', '${escapeHtml(p.full_name || p.name)}')"><i class="fa-solid fa-user-minus"></i> Gỡ Bỏ</button>` : `<span class="badge-filament info" style="font-size:11px; background:#eff6ff; color:#1d4ed8; padding:3px 8px; border-radius:6px; font-weight:600;"><i class="fa-solid fa-shield-halved"></i> Admin phân công</span>`}</td></tr>`).join('');

      if (tbPm) tbPm.innerHTML = pmHtml;
      if (mbaTbPm) mbaTbPm.innerHTML = pmHtml;

      const accHtml = accountants.length === 0
        ? '<tr><td colspan="7" style="text-align:center; padding:25px; color:#94a3b8;">Chưa có Kế toán được phân công theo dõi công nợ cho tòa nhà này.</td></tr>'
        : accountants.map(a => `<tr><td><span style="font-family:monospace; font-weight:700; color:#065f46;">${escapeHtml(a.employee_code || 'ACC')}</span></td><td><strong>${escapeHtml(a.full_name || a.name || '---')}</strong></td><td><div style="font-size:12px; color:#2563eb;">${escapeHtml(a.email)}</div></td><td><span style="color:#15803d; font-weight:700; font-size:11.5px;">Được phép duyệt cước</span></td><td>${renderStaffStatusBadge(a.status)}</td><td><span style="font-size:12px; color:#64748b;">Mặc định</span></td><td style="text-align:right;">${isAdmin ? `<button class="btn-mo-outline" style="padding:4px 10px; font-size:12px; color:#dc2626;" onclick="removeAccountantAssignment('${a.id}', '${escapeHtml(a.full_name || a.name)}')"><i class="fa-solid fa-user-minus"></i> Gỡ Bỏ</button>` : `<span class="badge-filament info" style="font-size:11px; background:#eff6ff; color:#1d4ed8; padding:3px 8px; border-radius:6px; font-weight:600;"><i class="fa-solid fa-shield-halved"></i> Admin phân công</span>`}</td></tr>`).join('');

      if (tbAcc) tbAcc.innerHTML = accHtml;
      if (mbaTbAcc) mbaTbAcc.innerHTML = accHtml;
    }

    // =========================================================================
    // API 93: POST /api/v1/admin/buildings/{buildingId}/assignments/sales
    // Gán Sales vào Tòa nhà
    // =========================================================================
    async function openAssignBuildingSalesModal() {
      if (!currentAssignmentBuildingId) {
        const sel = document.getElementById('select-assignment-building');
        if (sel && sel.value) {
          currentAssignmentBuildingId = sel.value;
        }
      }

      if (!currentAssignmentBuildingId) {
        if (typeof moToast === 'function') moToast('Vui lòng chọn một tòa nhà trước khi phân công Sales.', 'warning');
        else moNotify.fromAlert('Vui lòng chọn một tòa nhà trước khi phân công Sales.');
        return;
      }

      const bldName = document.getElementById('mba-bld-name')?.innerText || document.getElementById('info-bld-name')?.innerText || 'Tòa nhà';
      const bldTitleEl = document.getElementById('assign-sales-modal-building-name');
      if (bldTitleEl) bldTitleEl.innerText = 'Tòa nhà: ' + bldName;
      const bldInput = document.getElementById('assign-sales-building-id');
      if (bldInput) bldInput.value = currentAssignmentBuildingId;

      const container = document.getElementById('assign-sales-checkboxes-container');
      if (container) {
        container.innerHTML = '<span style="color:#94a3b8; font-size:12px;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách nhân viên Sales...</span>';
      }
      openModal('modal-assign-sales');

      const token = getSanctumToken();
      try {
        let allSales = [];
        const res = await fetch('/api/v1/admin/users/sales?per_page=100', {
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        if (res.ok) {
          const json = await res.json();
          allSales = json.data?.data || json.data || [];
        }
        if ((!allSales || allSales.length === 0) && typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF.sales) {
          allSales = SERVER_STAFF.sales;
        }

        // Lọc các sales chưa gán
        const availableSales = allSales.filter(s => !currentAssignedSalesIds.has(String(s.id)));

        if (!container) return;

        if (availableSales.length === 0) {
          container.innerHTML = '<span style="color:#64748b; font-size:12.5px;">Tất cả nhân viên Sales đã được phân công vào tòa nhà này, hoặc không có nhân viên Sales mới nào.</span>';
          return;
        }

        container.innerHTML = availableSales.map(s => `
          <label class="building-check-label">
            <input type="checkbox" name="assign_sales_chk[]" value="${s.id}">
            <span><strong>${escapeHtml(s.full_name || s.name)}</strong> <small style="color:#64748b;">(${escapeHtml(s.employee_code || s.email)})</small></span>
          </label>
        `).join('');

      } catch (e) {
        if (!container) return;
        if (typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF.sales && SERVER_STAFF.sales.length > 0) {
          const availableSales = SERVER_STAFF.sales.filter(s => !currentAssignedSalesIds.has(String(s.id)));
          if (availableSales.length === 0) {
            container.innerHTML = '<span style="color:#64748b; font-size:12.5px;">Tất cả nhân viên Sales đã được phân công vào tòa nhà này.</span>';
          } else {
            container.innerHTML = availableSales.map(s => `
              <label class="building-check-label">
                <input type="checkbox" name="assign_sales_chk[]" value="${s.id}">
                <span><strong>${escapeHtml(s.full_name || s.name)}</strong> <small style="color:#64748b;">(${escapeHtml(s.employee_code || s.email)})</small></span>
              </label>
            `).join('');
          }
        } else {
          container.innerHTML = '<span style="color:#ef4444; font-size:12px;">Lỗi kết nối khi tải danh sách Sales.</span>';
        }
      }
    }
    window.openAssignBuildingSalesModal = openAssignBuildingSalesModal;
    window.openAssignSalesModal = openAssignBuildingSalesModal;

    async function handleAssignSalesSubmit(e) {
      e.preventDefault();
      const buildingId = document.getElementById('assign-sales-building-id').value;
      const checkedBoxes = document.querySelectorAll('input[name="assign_sales_chk[]"]:checked');
      const salesIds = Array.from(checkedBoxes).map(cb => cb.value);

      if (salesIds.length === 0) {
        moNotify.fromAlert('Vui lòng tích chọn ít nhất một nhân viên Sales để phân công.');
        return;
      }

      const isActiveEl = document.getElementById('assign-sales-is-active');
      const isActive = isActiveEl ? isActiveEl.checked : true;
      const token = getSanctumToken();
      const btn = document.getElementById('btn-submit-assign-sales');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang gán...';

      try {
        const res = await fetch(`/api/v1/admin/buildings/${buildingId}/assignments/sales`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify({ sales_ids: salesIds, is_active: isActive })
        });
        const json = await res.json();
        if (res.ok) {
          if (typeof moToast === 'function') moToast(json.message || 'Phân công Sales vào tòa nhà thành công!', 'success');
          else moNotify.fromAlert(json.message || 'Phân công Sales vào tòa nhà thành công!');
          closeModal('modal-assign-sales');
          loadBuildingAssignments(buildingId);
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          const errMsg = json.message || JSON.stringify(json.errors || 'Thất bại');
          if (typeof moToast === 'function') moToast(errMsg, 'error');
          else moNotify.fromAlert('Lỗi: ' + errMsg);
        }
      } catch (err) {
        console.error('Assign sales error:', err);
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    }

    // =========================================================================
    // API 94: DELETE /api/v1/admin/buildings/{buildingId}/assignments/sales/{saleId}
    // Gỡ Sales khỏi Tòa nhà
    // =========================================================================
    async function removeSalesAssignment(saleId, saleName) {
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin') {
        if (typeof moToast === 'function') moToast('Chức năng gỡ phân công Sales thuộc thẩm quyền của Admin.', 'warning');
        else moNotify.fromAlert('Chức năng gỡ phân công Sales thuộc thẩm quyền của Admin.');
        return;
      }

      const executeDelete = async () => {
        const token = getSanctumToken();
        const res = await fetch(`/api/v1/admin/buildings/${currentAssignmentBuildingId}/assignments/sales/${saleId}`, {
          method: 'DELETE',
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        const json = await res.json();
        if (!res.ok) {
          throw new Error(json.message || 'Không thể gỡ Sales khỏi tòa nhà.');
        }
        return json.message || `Đã gỡ nhân viên Sales [${saleName}] khỏi tòa nhà thành công.`;
      };

      if (typeof moConfirmAction === 'function') {
        moConfirmAction({
          title: 'Xác Nhận Gỡ Nhân Viên Sales',
          message: 'Bạn có chắc chắn muốn gỡ nhân sự này khỏi danh sách phụ trách tòa nhà?',
          targetName: `Chuyên viên: ${saleName}`,
          note: 'Nhân viên sau khi gỡ sẽ không còn quyền phụ trách và nhận lead tự động của tòa nhà này.',
          confirmText: 'Gỡ Khỏi Tòa Nhà',
          cancelText: 'Hủy bỏ',
          type: 'danger',
          action: executeDelete,
          onSuccess: () => {
            if (typeof moToast === 'function') {
              moToast(`Đã gỡ nhân viên Sales [${saleName}] khỏi tòa nhà thành công.`, 'success', 'Thành công');
            }
            loadBuildingAssignments(currentAssignmentBuildingId);
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          }
        });
      } else {
        if (!confirm(`Bạn có chắc muốn gỡ nhân viên Sales [${saleName}] khỏi danh sách phụ trách tòa nhà này?`)) return;
        try {
          const msg = await executeDelete();
          if (typeof moToast === 'function') moToast(msg, 'success');
          else moNotify.fromAlert(msg);
          loadBuildingAssignments(currentAssignmentBuildingId);
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } catch (err) {
          if (typeof moToast === 'function') moToast(err.message, 'error');
          else moNotify.fromAlert('Lỗi: ' + err.message);
        }
      }
    }

    // =========================================================================
    // API 95: POST /api/v1/admin/buildings/{buildingId}/assignments/property-managers
    // Gán Ban Quản Lý (PM) vào Tòa nhà
    // =========================================================================
    async function openAssignPmModal() {
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin') {
        moNotify.fromAlert('Chức năng phân công Ban Quản Lý thuộc thẩm quyền riêng của Admin.');
        return;
      }
      if (!currentAssignmentBuildingId) {
        const sel = document.getElementById('select-assignment-building');
        if (sel && sel.value) {
          currentAssignmentBuildingId = sel.value;
        }
      }
      if (!currentAssignmentBuildingId) {
        if (typeof moToast === 'function') moToast('Vui lòng chọn một tòa nhà trước khi gán BQL.', 'warning');
        else moNotify.fromAlert('Vui lòng chọn một tòa nhà trước khi gán BQL.');
        return;
      }

      const bldName = document.getElementById('mba-bld-name')?.innerText || document.getElementById('info-bld-name')?.innerText || 'Tòa nhà';
      document.getElementById('assign-pm-modal-building-name').innerText = 'Tòa nhà: ' + bldName;
      document.getElementById('assign-pm-building-id').value = currentAssignmentBuildingId;

      const select = document.getElementById('assign-pm-select');
      select.innerHTML = '<option value="">-- Đang tải danh sách PM... --</option>';
      openModal('modal-assign-pm');

      const token = getSanctumToken();
      try {
        let allPm = [];
        const res = await fetch('/api/v1/admin/users/property-managers?per_page=100', {
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        if (res.ok) {
          const json = await res.json();
          allPm = json.data?.data || json.data || [];
        }
        if ((!allPm || allPm.length === 0) && typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF.pm) {
          allPm = SERVER_STAFF.pm;
        }

        // Lọc PM chưa gán
        const availablePm = allPm.filter(p => !currentAssignedPmIds.has(String(p.id)));

        if (availablePm.length === 0) {
          select.innerHTML = '<option value="">-- Tất cả PM đã được phân công vào tòa nhà này --</option>';
          return;
        }

        select.innerHTML = '<option value="">-- Chọn nhân sự Ban Quản Lý --</option>' + availablePm.map(p => `
          <option value="${p.id}">
            ${escapeHtml(p.full_name || p.name)} (${escapeHtml(p.department || 'BQL')}) - ${escapeHtml(p.emergency_hotline || p.phone || p.email)}
          </option>
        `).join('');

      } catch (e) {
        if (typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF.pm && SERVER_STAFF.pm.length > 0) {
          const availablePm = SERVER_STAFF.pm.filter(p => !currentAssignedPmIds.has(String(p.id)));
          if (availablePm.length === 0) {
            select.innerHTML = '<option value="">-- Tất cả PM đã được phân công vào tòa nhà này --</option>';
          } else {
            select.innerHTML = '<option value="">-- Chọn nhân sự Ban Quản Lý --</option>' + availablePm.map(p => `
              <option value="${p.id}">
                ${escapeHtml(p.full_name || p.name)} (${escapeHtml(p.department || 'BQL')}) - ${escapeHtml(p.emergency_hotline || p.phone || p.email)}
              </option>
            `).join('');
          }
        } else {
          select.innerHTML = '<option value="">-- Lỗi tải danh sách PM --</option>';
        }
      }
    }

    async function handleAssignPmSubmit(e) {
      e.preventDefault();
      const buildingId = document.getElementById('assign-pm-building-id').value;
      const pmId = document.getElementById('assign-pm-select').value;
      const isHeadEl = document.getElementById('assign-pm-is-head');
      const isHead = isHeadEl ? isHeadEl.checked : false;

      if (!pmId) {
        moNotify.fromAlert('Vui lòng chọn nhân sự Ban Quản Lý.');
        return;
      }

      const token = getSanctumToken();
      const btn = document.getElementById('btn-submit-assign-pm');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang gán...';

      try {
        const res = await fetch(`/api/v1/admin/buildings/${buildingId}/assignments/property-managers`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify({ pm_id: pmId, is_primary: isHead, is_head_manager: isHead })
        });
        const json = await res.json();
        if (res.ok) {
          if (typeof moToast === 'function') moToast(json.message || 'Gán Ban Quản Lý vào tòa nhà thành công!', 'success');
          else moNotify.fromAlert(json.message || 'Gán Ban Quản Lý vào tòa nhà thành công!');
          closeModal('modal-assign-pm');
          loadBuildingAssignments(buildingId);
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          const errMsg = json.message || JSON.stringify(json.errors || 'Thất bại');
          if (typeof moToast === 'function') moToast(errMsg, 'error');
          else moNotify.fromAlert('Lỗi: ' + errMsg);
        }
      } catch (err) {
        console.error('Assign PM error:', err);
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    }

    // =========================================================================
    // API 96: DELETE /api/v1/admin/buildings/{buildingId}/assignments/property-managers/{pmId}
    // Gỡ Ban Quản Lý khỏi Tòa nhà
    // =========================================================================
    async function removePmAssignment(pmId, pmName) {
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin') {
        if (typeof moToast === 'function') moToast('Chức năng gỡ phân công Ban Quản Lý thuộc thẩm quyền của Admin.', 'warning');
        else moNotify.fromAlert('Chức năng gỡ phân công Ban Quản Lý thuộc thẩm quyền riêng của Admin.');
        return;
      }

      const executeDelete = async () => {
        const token = getSanctumToken();
        const res = await fetch(`/api/v1/admin/buildings/${currentAssignmentBuildingId}/assignments/property-managers/${pmId}`, {
          method: 'DELETE',
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        const json = await res.json();
        if (!res.ok) {
          throw new Error(json.message || 'Không thể gỡ Ban Quản Lý khỏi tòa nhà.');
        }
        return json.message || `Đã gỡ Ban Quản Lý [${pmName}] khỏi tòa nhà thành công.`;
      };

      if (typeof moConfirmAction === 'function') {
        moConfirmAction({
          title: 'Xác Nhận Gỡ Ban Quản Lý',
          message: 'Bạn có chắc muốn gỡ Ban Quản Lý này khỏi danh sách phụ trách tòa nhà?',
          targetName: `Quản lý: ${pmName}`,
          note: 'Nhân sự sau khi gỡ sẽ không còn quyền phê duyệt hợp đồng hoặc quản lý sự cố của tòa nhà này.',
          confirmText: 'Gỡ Khỏi Tòa Nhà',
          cancelText: 'Hủy bỏ',
          type: 'danger',
          action: executeDelete,
          onSuccess: () => {
            if (typeof moToast === 'function') {
              moToast(`Đã gỡ Ban Quản Lý [${pmName}] khỏi tòa nhà thành công.`, 'success', 'Thành công');
            }
            loadBuildingAssignments(currentAssignmentBuildingId);
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          }
        });
      } else {
        if (!confirm(`Bạn có chắc muốn gỡ Ban Quản Lý [${pmName}] khỏi danh sách phụ trách tòa nhà này?`)) return;
        try {
          const msg = await executeDelete();
          if (typeof moToast === 'function') moToast(msg, 'success');
          else moNotify.fromAlert(msg);
          loadBuildingAssignments(currentAssignmentBuildingId);
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } catch (err) {
          if (typeof moToast === 'function') moToast(err.message, 'error');
          else moNotify.fromAlert('Lỗi: ' + err.message);
        }
      }
    }

    // =========================================================================
    // API 97: POST /api/v1/admin/buildings/{buildingId}/assignments/accountants
    // Gán Kế toán vào Tòa nhà
    // =========================================================================
    async function openAssignAccountantModal() {
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin') {
        moNotify.fromAlert('Chức năng phân công Kế toán thuộc thẩm quyền riêng của Admin.');
        return;
      }
      if (!currentAssignmentBuildingId) {
        const sel = document.getElementById('select-assignment-building');
        if (sel && sel.value) {
          currentAssignmentBuildingId = sel.value;
        }
      }
      if (!currentAssignmentBuildingId) {
        if (typeof moToast === 'function') moToast('Vui lòng chọn một tòa nhà trước khi gán Kế toán.', 'warning');
        else moNotify.fromAlert('Vui lòng chọn một tòa nhà trước khi gán Kế toán.');
        return;
      }

      const bldName = document.getElementById('mba-bld-name')?.innerText || document.getElementById('info-bld-name')?.innerText || 'Tòa nhà';
      document.getElementById('assign-acc-modal-building-name').innerText = 'Tòa nhà: ' + bldName;
      document.getElementById('assign-acc-building-id').value = currentAssignmentBuildingId;

      const container = document.getElementById('assign-acc-checkboxes-container');
      container.innerHTML = '<span style="color:#94a3b8; font-size:12px;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách Kế toán...</span>';
      openModal('modal-assign-accountant');

      const token = getSanctumToken();
      try {
        let allAcc = [];
        const res = await fetch('/api/v1/admin/users/accountants?per_page=100', {
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        if (res.ok) {
          const json = await res.json();
          allAcc = json.data?.data || json.data || [];
        }
        if ((!allAcc || allAcc.length === 0) && typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF.accountants) {
          allAcc = SERVER_STAFF.accountants;
        }

        // Lọc Kế toán chưa gán
        const availableAcc = allAcc.filter(a => !currentAssignedAccountantIds.has(String(a.id)));

        if (availableAcc.length === 0) {
          container.innerHTML = '<span style="color:#64748b; font-size:12.5px;">Tất cả nhân viên Kế toán đã được phân công vào tòa nhà này.</span>';
          return;
        }

        container.innerHTML = availableAcc.map(a => `
          <label class="building-check-label">
            <input type="checkbox" name="assign_acc_chk[]" value="${a.id}">
            <span><strong>${escapeHtml(a.full_name || a.name)}</strong> <small style="color:#64748b;">(${escapeHtml(a.employee_code || a.email)})</small></span>
          </label>
        `).join('');

      } catch (e) {
        if (typeof SERVER_STAFF !== 'undefined' && SERVER_STAFF.accountants && SERVER_STAFF.accountants.length > 0) {
          const availableAcc = SERVER_STAFF.accountants.filter(a => !currentAssignedAccountantIds.has(String(a.id)));
          if (availableAcc.length === 0) {
            container.innerHTML = '<span style="color:#64748b; font-size:12.5px;">Tất cả nhân viên Kế toán đã được phân công vào tòa nhà này.</span>';
          } else {
            container.innerHTML = availableAcc.map(a => `
              <label class="building-check-label">
                <input type="checkbox" name="assign_acc_chk[]" value="${a.id}">
                <span><strong>${escapeHtml(a.full_name || a.name)}</strong> <small style="color:#64748b;">(${escapeHtml(a.employee_code || a.email)})</small></span>
              </label>
            `).join('');
          }
        } else {
          container.innerHTML = '<span style="color:#ef4444; font-size:12px;">Lỗi kết nối khi tải danh sách Kế toán.</span>';
        }
      }
    }

    async function handleAssignAccountantSubmit(e) {
      e.preventDefault();
      const buildingId = document.getElementById('assign-acc-building-id').value;
      const checkedBoxes = document.querySelectorAll('input[name="assign_acc_chk[]"]:checked');
      const accountantIds = Array.from(checkedBoxes).map(cb => cb.value);

      if (accountantIds.length === 0) {
        moNotify.fromAlert('Vui lòng tích chọn ít nhất một nhân viên Kế toán để phân công.');
        return;
      }

      const token = getSanctumToken();
      const btn = document.getElementById('btn-submit-assign-acc');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang gán...';

      try {
        const res = await fetch(`/api/v1/admin/buildings/${buildingId}/assignments/accountants`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify({ accountant_ids: accountantIds })
        });
        const json = await res.json();
        if (res.ok) {
          if (typeof moToast === 'function') moToast(json.message || 'Gán Kế toán vào tòa nhà thành công!', 'success');
          else moNotify.fromAlert(json.message || 'Gán Kế toán vào tòa nhà thành công!');
          closeModal('modal-assign-accountant');
          loadBuildingAssignments(buildingId);
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          const errMsg = json.message || JSON.stringify(json.errors || 'Thất bại');
          if (typeof moToast === 'function') moToast(errMsg, 'error');
          else moNotify.fromAlert('Lỗi: ' + errMsg);
        }
      } catch (err) {
        console.error('Assign Accountant error:', err);
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    }

    // =========================================================================
    // API 98: DELETE /api/v1/admin/buildings/{buildingId}/assignments/accountants/{accountantId}
    // Gỡ Kế toán khỏi Tòa nhà
    // =========================================================================
    async function removeAccountantAssignment(accountantId, accountantName) {
      const curRole = String(localStorage.getItem('auth_role') || '').toLowerCase();
      if (curRole !== 'admin' && curRole !== 'super_admin') {
        if (typeof moToast === 'function') moToast('Chức năng gỡ phân công Kế toán thuộc thẩm quyền của Admin.', 'warning');
        else moNotify.fromAlert('Chức năng gỡ phân công Kế toán thuộc thẩm quyền riêng của Admin.');
        return;
      }

      const executeDelete = async () => {
        const token = getSanctumToken();
        const res = await fetch(`/api/v1/admin/buildings/${currentAssignmentBuildingId}/assignments/accountants/${accountantId}`, {
          method: 'DELETE',
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        const json = await res.json();
        if (!res.ok) {
          throw new Error(json.message || 'Không thể gỡ Kế toán khỏi tòa nhà.');
        }
        return json.message || `Đã gỡ Kế toán [${accountantName}] khỏi tòa nhà thành công.`;
      };

      if (typeof moConfirmAction === 'function') {
        moConfirmAction({
          title: 'Xác Nhận Gỡ Kế Toán',
          message: 'Bạn có chắc muốn gỡ Kế toán này khỏi danh sách theo dõi tòa nhà?',
          targetName: `Kế toán: ${accountantName}`,
          note: 'Nhân sự sau khi gỡ sẽ không còn quyền theo dõi công nợ và xuất hóa đơn cước cho tòa nhà này.',
          confirmText: 'Gỡ Khỏi Tòa Nhà',
          cancelText: 'Hủy bỏ',
          type: 'danger',
          action: executeDelete,
          onSuccess: () => {
            if (typeof moToast === 'function') {
              moToast(`Đã gỡ Kế toán [${accountantName}] khỏi tòa nhà thành công.`, 'success', 'Thành công');
            }
            loadBuildingAssignments(currentAssignmentBuildingId);
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          }
        });
      } else {
        if (!confirm(`Bạn có chắc muốn gỡ Kế toán [${accountantName}] khỏi danh sách theo dõi tòa nhà này?`)) return;
        try {
          const msg = await executeDelete();
          if (typeof moToast === 'function') moToast(msg, 'success');
          else moNotify.fromAlert(msg);
          loadBuildingAssignments(currentAssignmentBuildingId);
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } catch (err) {
          if (typeof moToast === 'function') moToast(err.message, 'error');
          else moNotify.fromAlert('Lỗi: ' + err.message);
        }
      }
    }
