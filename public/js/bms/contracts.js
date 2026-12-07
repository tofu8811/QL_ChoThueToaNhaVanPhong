/* ==========================================================================
       MODULE 3: CONTRACTS & TENANT PORTAL JAVASCRIPT (ENDPOINTS 43 - 56)
       ========================================================================== */
    window.LEASING_CONFIG = window.LEASING_CONFIG || { vatRate: 0.10, vatPercent: 10, depositMonths: 3, defaultPaymentCycle: 1, defaultPaymentDueDay: 5, defaultServiceFeeSqm: 150000 };

    let contractsList = [];
    let currentContractStatus = 'ALL';
    let currentContractSearch = '';
    let currentViewingContract = null;

    function isContractSalesRole() {
      if (window.location.pathname.startsWith('/sales')) return true;
      if (window.isSalesUser === true) return true;
      const role = (window.currentUiRole || localStorage.getItem('auth_role') || '').toLowerCase();
      if (role === 'sales' || role === 'sale') return true;
      try {
        const u = JSON.parse(localStorage.getItem('auth_user') || '{}');
        const uRole = (u.role || '').toLowerCase();
        if (uRole === 'sales' || uRole === 'sale' || (u.email && u.email.toLowerCase().includes('sales'))) return true;
      } catch (e) {}
      const sidebar = document.getElementById('bms-main-sidebar');
      if (sidebar) {
        const roleBadge = sidebar.querySelector('.filament-badge-role')?.textContent || '';
        if (/sales/i.test(roleBadge)) return true;
        const text = sidebar.textContent || '';
        if (text.includes('KINH DOANH & CRM') && !text.includes('QUẢN TRỊ TOÀN DIỆN')) return true;
      }
      const topBadge = document.getElementById('admin-dropdown-role-badge')?.textContent || '';
      if (/sales/i.test(topBadge)) return true;
      const topEmail = document.getElementById('bms-topbar-user-email')?.textContent || '';
      if (/sales/i.test(topEmail)) return true;
      const userNameEl = document.querySelector('.filament-user-name, .bms-user-name, .bms-user-info')?.textContent || '';
      if (/sales/i.test(userNameEl) || /kinh doanh/i.test(userNameEl)) return true;
      return false;
    }

    function isContractAccountantRole() {
      if (window.location.pathname.startsWith('/accountant')) return true;
      const role = (window.currentUiRole || localStorage.getItem('auth_role') || '').toLowerCase();
      if (role === 'accountant' || role === 'ke_toan') return true;
      try {
        const u = JSON.parse(localStorage.getItem('auth_user') || '{}');
        const uRole = (u.role || '').toLowerCase();
        if (uRole === 'accountant' || (u.email && u.email.toLowerCase().includes('acc'))) return true;
      } catch (e) {}
      const sidebar = document.getElementById('bms-main-sidebar');
      if (sidebar) {
        const roleBadge = sidebar.querySelector('.filament-badge-role')?.textContent || '';
        if (/kế toán|accountant/i.test(roleBadge)) return true;
      }
      return false;
    }

    async function loadTenantsListForContracts() {
      if (window.tenantsList && window.tenantsList.length > 0) return window.tenantsList;
      try {
        const res = await fetch('/api/v1/admin/tenants?per_page=100', {
          method: 'GET',
          headers: getAuthHeaders()
        });
        const json = await res.json();
        window.tenantsList = json.data?.data || json.data || [];
      } catch (e) {
        window.tenantsList = [];
      }
      return window.tenantsList;
    }

    // 1. Nạp danh sách Hợp đồng thuê: GET /api/v1/admin/contracts
    async function loadContractsList() {
      if (isContractAccountantRole()) {
        const btnReserve = document.getElementById('btn-reserve-contract');
        const btnCreate = document.getElementById('btn-create-contract');
        if (btnReserve) btnReserve.style.display = 'none';
        if (btnCreate) btnCreate.style.display = 'none';
      }
      const tbody = document.getElementById('admin-contracts-tbody');
      if (tbody) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:24px;color:#94a3b8;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách hợp đồng thuê từ API...</td></tr>';
      }

      try {
        let url = '/api/v1/admin/contracts?per_page=100';
        if (currentContractStatus && currentContractStatus !== 'ALL') {
          url += `&status=${encodeURIComponent(currentContractStatus)}`;
        }
        if (currentContractSearch) {
          url += `&search=${encodeURIComponent(currentContractSearch)}`;
        }

        const res = await fetch(url, {
          method: 'GET',
          headers: getAuthHeaders()
        });

        if (res.status === 401) {
          if (tbody) tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#ef4444;padding:20px;">Vui lòng đăng nhập với tài khoản có thẩm quyền Quản trị / Kế toán / Sales.</td></tr>';
          return;
        }

        const json = await res.json();
        if (res.ok) {
          contractsList = json.data?.data || json.data || [];
          renderContractsTable();
        } else {
          if (tbody) tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;color:#ef4444;padding:20px;">Lỗi: ${escapeHtml(json.message || 'Không thể tải danh sách hợp đồng')}</td></tr>`;
        }
      } catch (err) {
        if (tbody) tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#ef4444;padding:20px;">Lỗi kết nối máy chủ API Hợp đồng.</td></tr>';
      }
    }

    // Helper hiển thị badge trạng thái Hợp đồng
    function getContractStatusBadge(status) {
      switch (status) {
        case 'DRAFT':
          return '<span class="badge-filament" style="background:#f1f5f9;color:#475569;"><i class="fa-solid fa-file-pen"></i> Dự thảo</span>';
        case 'RESERVED':
          return '<span class="badge-filament warning"><i class="fa-solid fa-hourglass-half"></i> Giữ Chỗ (Reserved)</span>';
        case 'ACTIVE':
          return '<span class="badge-filament success"><i class="fa-solid fa-shield-check"></i> Có Hiệu Lực (Active)</span>';
        case 'EXPIRING_SOON':
          return '<span class="badge-filament warning" style="background:#fef3c7;color:#b45309;"><i class="fa-solid fa-clock"></i> Sắp Hết Hạn</span>';
        case 'EXPIRED':
          return '<span class="badge-filament danger"><i class="fa-solid fa-calendar-xmark"></i> Hết Hạn</span>';
        case 'TERMINATED':
          return '<span class="badge-filament danger" style="background:#fef2f2;color:#991b1b;"><i class="fa-solid fa-file-circle-xmark"></i> Đã Thanh Lý</span>';
        default:
          return `<span class="badge-filament">${escapeHtml(status)}</span>`;
      }
    }

    // 2. Render bảng danh sách hợp đồng
    function renderContractsTable() {
      const tbody = document.getElementById('admin-contracts-tbody');
      const countEl = document.getElementById('admin-contracts-count');

      // Chuyên viên Sales chỉ có quyền xem các hợp đồng dự thảo (DRAFT)
      if (isContractSalesRole()) {
        contractsList = (contractsList || []).filter(c => c.status === 'DRAFT');
        // Tự động ẩn nút hoặc tùy chọn bộ lọc không thuộc thẩm quyền Sales
        const statusSelect = document.getElementById('contract-status-select');
        if (statusSelect) {
          Array.from(statusSelect.options).forEach(opt => {
            if (opt.value !== 'ALL' && opt.value !== 'DRAFT') {
              opt.style.display = 'none';
            }
          });
        }
      }

      // Bộ phận Kế toán chỉ xem các hợp đồng chính thức (KHÔNG xem dự thảo / giữ chỗ và không có quyền tạo/sửa/ký)
      if (isContractAccountantRole()) {
        contractsList = (contractsList || []).filter(c => c.status !== 'DRAFT' && c.status !== 'RESERVED');
        const btnReserve = document.getElementById('btn-reserve-contract');
        const btnCreate = document.getElementById('btn-create-contract');
        if (btnReserve) btnReserve.style.display = 'none';
        if (btnCreate) btnCreate.style.display = 'none';
        const statusSelect = document.getElementById('contract-status-select');
        if (statusSelect) {
          Array.from(statusSelect.options).forEach(opt => {
            if (opt.value === 'DRAFT' || opt.value === 'RESERVED') {
              opt.style.display = 'none';
            }
          });
        }
      }

      if (countEl) countEl.innerText = contractsList.length;

      if (!tbody) return;
      if (contractsList.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:32px;color:#94a3b8;">Không có hợp đồng nào phù hợp bộ lọc.</td></tr>';
        return;
      }

      tbody.innerHTML = contractsList.map(c => {
        const contractCode = c.contract_code || c.contract_number || '---';
        const tenantName = c.tenant?.company_name || '---';
        const buildingName = c.building?.name || '---';
        const rentalPeriod = c.formatted_period || `${c.start_date || ''} ➔ ${c.end_date || ''}`;
        const totalRent = c.formatted_monthly_rent || '---';
        const deposit = c.formatted_deposit_amount || '0 đ';
        const leasedArea = Number(c.total_leased_area_sqm || 0);

        return `
          <tr>
            <td>
              <strong style="color:var(--mo-primary);font-family:monospace;font-size:13px;">${escapeHtml(contractCode)}</strong>
              <div style="font-size:11px;color:#94a3b8;">${leasedArea > 0 ? `Tổng diện tích: ${leasedArea.toLocaleString('vi-VN')} m²` : `Ký bởi: ${escapeHtml(c.created_by_sales?.full_name || c.creator?.full_name || 'Sales')}`}</div>
            </td>
            <td>
              <div style="font-weight:700;color:#0f172a;font-size:13px;">${escapeHtml(tenantName)}</div>
              <div style="font-size:11px;color:#64748b;">MST: ${escapeHtml(c.tenant?.tax_code || '---')}</div>
            </td>
            <td>
              <div style="font-weight:600;color:#334155;">${escapeHtml(buildingName)}</div>
              <div style="font-size:11px;color:#0284c7;">
                ${(c.units || []).map(u => `<span style="background:#e0f2fe;padding:1px 5px;border-radius:3px;margin-right:2px;">${escapeHtml(u.unit_code)}</span>`).join('') || '<em style="color:#94a3b8;">Chưa gán sàn</em>'}
              </div>
            </td>
            <td>
              <div style="font-size:12px;color:#334155;font-weight:500;">${rentalPeriod}</div>
            </td>
            <td>
              <div style="font-weight:700;color:#ea580c;font-size:13px;">${totalRent}</div>
              <div style="font-size:11px;color:#64748b;">Cọc: ${deposit}</div>
            </td>
            <td>${getContractStatusBadge(c.status)}</td>
            <td style="text-align:right;white-space:normal;min-width:155px;">
              <a href="/admin/contracts/${c.id}/print" target="_blank" class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#dc2626;border-color:#fca5a5;text-decoration:none;display:inline-flex;align-items:center;gap:4px;" title="Xuất PDF / In Bản Thảo">
                <i class="fa-solid fa-file-pdf"></i> Xuất PDF
              </a>
              <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;margin-left:4px;" onclick="openContractDetailModal('${c.id}')" title="Xem chi tiết & Files">
                <i class="fa-solid fa-eye"></i> Chi tiết
              </button>
              ${(!isContractAccountantRole() && (c.status === 'DRAFT' || c.status === 'RESERVED')) ? `
                <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#0284c7;border-color:#bae6fd;margin-left:4px;" onclick="openEditContractModal('${c.id}')" title="Chỉnh sửa dự thảo">
                  <i class="fa-solid fa-pen-to-square"></i> Sửa
                </button>
                <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#ef4444;border-color:#fecaca;margin-left:4px;" onclick="deleteContract('${c.id}', '${escapeHtml(contractCode)}', '${escapeHtml(tenantName)}')" title="Xóa dự thảo">
                  <i class="fa-solid fa-trash"></i> Xóa
                </button>
                ${isContractSalesRole() ? `
                  <span style="font-size:11px;color:#d97706;background:#fef3c7;padding:3px 7px;border-radius:4px;font-weight:600;margin-left:4px;border:1px solid #fde68a;" title="Chuyên viên Sales không có thẩm quyền ký duyệt hợp đồng. Hợp đồng đang chờ Ban Quản Lý (PM) duyệt.">
                    <i class="fa-solid fa-clock"></i> Chờ PM duyệt
                  </span>
                ` : `
                  <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#16a34a;border-color:#bbf7d0;margin-left:4px;" onclick="signContract('${c.id}', '${escapeHtml(contractCode)}', '${escapeHtml(tenantName)}')" title="Ký duyệt & Kích hoạt">
                    <i class="fa-solid fa-file-signature"></i> Ký Duyệt
                  </button>
                `}
              ` : ''}
              ${(!isContractSalesRole() && !isContractAccountantRole() && (c.status === 'ACTIVE' || c.status === 'EXPIRING_SOON')) ? `
                <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#0284c7;border-color:#bae6fd;margin-left:4px;" onclick="openRenewContractModal('${c.id}', '${escapeHtml(contractCode)}', '${c.end_date}')" title="Gia hạn hợp đồng">
                  <i class="fa-solid fa-calendar-plus"></i> Gia hạn
                </button>
              ` : ''}
              ${(!isContractSalesRole() && !isContractAccountantRole() && (c.status === 'ACTIVE' || c.status === 'EXPIRING_SOON' || c.status === 'EXPIRED')) ? `
                <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#0f766e;border-color:#99f6e4;margin-left:4px;" onclick="openContractHandoverModal('${c.id}', '${escapeHtml(contractCode)}')" title="Lập biên bản bàn giao mặt bằng">
                  <i class="fa-solid fa-clipboard-check"></i> Bàn giao
                </button>
                <button class="btn-mo-outline" style="padding:4px 8px;font-size:12px;color:#dc2626;border-color:#fecaca;margin-left:4px;" onclick="openTerminateContractModal('${c.id}', '${escapeHtml(contractCode)}', ${c.deposit_amount || 0})" title="Thanh lý hợp đồng">
                  <i class="fa-solid fa-file-circle-xmark"></i> Thanh lý
                </button>
              ` : ''}
            </td>
          </tr>
        `;
      }).join('');
    }

    // 3. Mở Modal tạo hợp đồng nháp: POST /api/v1/admin/contracts
    let currentBuildingUnits = [];

    async function openCreateContractModal(presetTenantId = null, presetBuildingId = null, presetUnitId = null, presetLeadId = null) {
      const modal = document.getElementById('modal-create-contract');
      if (!modal) return;
      document.getElementById('form-create-contract')?.reset();

      const leadInput = document.getElementById('contract-lead-id');
      if (leadInput) leadInput.value = presetLeadId || '';

      // Thiết lập ngày mặc định theo kịch bản: 01/12/2026 -> 30/11/2028 (2 năm)
      const startDateInput = document.getElementById('contract-start-date');
      const endDateInput = document.getElementById('contract-end-date');
      const handoverDateInput = document.getElementById('contract-handover-date');
      if (startDateInput) startDateInput.value = '2026-12-01';
      if (endDateInput) endDateInput.value = '2028-11-30';
      if (handoverDateInput) handoverDateInput.value = '2026-12-01';

      // Reset các trường tính toán
      resetContractFinancials();
      const uSelect = document.getElementById('contract-unit-select');
      if (uSelect) uSelect.innerHTML = '<option value="">-- Vui lòng chọn Tòa nhà trước --</option>';

      // Nạp danh sách Khách thuê vào select
      const tSelect = document.getElementById('contract-tenant-select');
      const bSelect = document.getElementById('contract-building-select');

      const list = await loadTenantsListForContracts();

      // Sắp xếp khách mới chốt (chưa có HĐ) lên hàng đầu
      const sortedList = [...(list || [])].sort((a, b) => (a.contracts_count || 0) - (b.contracts_count || 0));

      tSelect.innerHTML = '<option value="">-- Chọn Khách Thuê Doanh Nghiệp --</option>' +
        sortedList.map(t => {
          const isPending = (!t.contracts_count || t.contracts_count === 0);
          const prefix = isPending ? '⭐ [Chờ lập HĐ] ' : '';
          return `<option value="${t.id}" data-pending="${isPending ? 1 : 0}">
            ${prefix}${escapeHtml(t.company_name)} (${escapeHtml(t.tax_code || 'MST chưa có')})
          </option>`;
        }).join('');

      let formBuildings = (typeof BUILDINGS_DATA !== 'undefined' && Array.isArray(BUILDINGS_DATA)) ? [...BUILDINGS_DATA] : [];
      if (isContractSalesRole() || formBuildings.length === 0) {
        try {
          const res = await fetch('/api/v1/admin/buildings?per_page=100', {
            method: 'GET',
            headers: getAuthHeaders()
          });
          if (res.ok) {
            const json = await res.json();
            const apiBuildings = json.data?.data || json.data || [];
            if (apiBuildings.length > 0) {
              formBuildings = apiBuildings;
              window.BUILDINGS_DATA = formBuildings;
            }
          }
        } catch (e) {}
      }

      bSelect.innerHTML = '<option value="">-- Chọn Tòa Nhà Văn Phòng --</option>' +
        formBuildings.map(b => `<option value="${b.id}">${escapeHtml(b.name)}</option>`).join('');

      modal.style.display = 'flex';

      // Nếu Sales chỉ được phân công đúng 1 tòa nhà, tự động chọn luôn tòa nhà đó
      if (formBuildings.length === 1 && !presetBuildingId) {
        bSelect.value = formBuildings[0].id;
        handleContractBuildingChange(formBuildings[0].id);
      }

      // Reset loại hợp đồng về DRAFT mặc định
      const typeSelect = document.getElementById('contract-type-select');
      if (typeSelect) typeSelect.value = 'DRAFT';
      handleContractTypeChange('DRAFT');

      // Hỗ trợ truyền sẵn thông số từ CRM Lead hoặc Tenant
      if (presetTenantId) {
        tSelect.value = presetTenantId;
        await handleContractTenantChange(presetTenantId, presetBuildingId, presetUnitId);
      }
    }

    function closeCreateContractModal() {
      const modal = document.getElementById('modal-create-contract');
      if (modal) modal.style.display = 'none';
      const editIdEl = document.getElementById('contract-edit-id');
      if (editIdEl) editIdEl.value = '';
      handleContractTypeChange('DRAFT');
      const titleEl = document.getElementById('modal-contract-title');
      if (titleEl) titleEl.innerHTML = '<i class="fa-solid fa-file-signature"></i> Khởi Tạo Hợp Đồng Thuê Văn Phòng (Dự Thảo)';
      const subtitleEl = document.getElementById('modal-contract-subtitle');
      if (subtitleEl) subtitleEl.innerHTML = 'Dành cho Chuyên viên Sales & Ban Quản Lý (PM) — Tạo dự thảo hợp đồng để trình duyệt';
      const submitBtn = document.getElementById('btn-submit-create-contract');
      if (submitBtn) submitBtn.innerHTML = '<i class="fa-solid fa-file-circle-plus"></i> Khởi Tạo Dự Thảo';
    }

    // Xử lý chuyển đổi loại hợp đồng (DRAFT vs BOOKING)
    function handleContractTypeChange(val) {
      const bookingRow = document.getElementById('booking-fields-row');
      if (!bookingRow) return;
      if (val === 'BOOKING') {
        bookingRow.style.display = 'block';
        const expInput = document.getElementById('contract-reservation-expires-at');
        if (expInput && !expInput.value) {
          const now = new Date();
          now.setDate(now.getDate() + 7);
          const yyyy = now.getFullYear();
          const mm = String(now.getMonth() + 1).padStart(2, '0');
          const dd = String(now.getDate()).padStart(2, '0');
          expInput.value = `${yyyy}-${mm}-${dd}`;
        }
        const rent = parseFloat(document.getElementById('contract-rent')?.value) || 0;
        const bookingDepInput = document.getElementById('contract-booking-deposit');
        if (bookingDepInput && (!bookingDepInput.value || bookingDepInput.value === '0') && rent > 0) {
          bookingDepInput.value = Math.round(rent * 0.5);
        }
      } else {
        bookingRow.style.display = 'none';
        moClearFieldError('contract-booking-deposit', 'err-contract-booking-deposit');
        moClearFieldError('contract-reservation-expires-at', 'err-contract-reservation-expires-at');
      }
    }
    window.handleContractTypeChange = handleContractTypeChange;

    // Nhận diện Khách thuê: Tự động phát hiện nhu cầu tòa nhà & mặt bằng từ CRM Lead
    async function handleContractTenantChange(tenantId, presetBuildingId = null, presetUnitId = null) {
      moClearFieldError('contract-tenant-select', 'err-contract-tenant');
      if (!tenantId) return;

      const tenant = (window.tenantsList || []).find(t => String(t.id) === String(tenantId));
      const companyName = (tenant?.company_name || '').toLowerCase();

      // Nếu khách thuê là Thảo Nguyễn hoặc kịch bản The Nexus Tower
      if (presetBuildingId) {
        const bSelect = document.getElementById('contract-building-select');
        if (bSelect) {
          bSelect.value = presetBuildingId;
          await handleContractBuildingChange(presetBuildingId, presetUnitId);
        }
      } else if (companyName.includes('thảo nguyễn') || companyName.includes('thao nguyen') || companyName.includes('nguyễn thảo')) {
        const nexus = BUILDINGS_DATA.find(b => (b.code || '').toUpperCase().includes('NEX') || (b.name || '').toLowerCase().includes('nexus'));
        if (nexus) {
          const bSelect = document.getElementById('contract-building-select');
          if (bSelect) {
            bSelect.value = nexus.id;
            await handleContractBuildingChange(nexus.id, 'NEX-0501');
          }
        }
      }
    }

    // Helper tự động lấy mã hợp đồng kế tiếp từ CSDL theo tòa nhà (tương tự quản lý nhân sự)
    async function fetchNextContractCode(buildingId, inputId = 'contract-code-input') {
      const input = document.getElementById(inputId);
      if (!input) return;
      input.value = 'Đang tạo mã từ CSDL...';
      try {
        const url = buildingId
          ? `/api/v1/admin/contracts/next-code?building_id=${encodeURIComponent(buildingId)}`
          : `/api/v1/admin/contracts/next-code`;
        const res = await fetch(url, {
          method: 'GET',
          headers: getAuthHeaders()
        });
        const json = await res.json();
        if (res.ok && json.data && json.data.next_code) {
          input.value = json.data.next_code;
        } else {
          input.value = `HD-2026-${Date.now().toString().slice(-4)}`;
        }
      } catch (e) {
        input.value = `HD-2026-${Date.now().toString().slice(-4)}`;
      }
    }

    window.selectedContractUnits = [];

    function toggleUnitCheckbox(unitId) {
      const chk = document.getElementById(`unit-chk-${unitId}`);
      if (chk) {
        chk.checked = !chk.checked;
        const row = document.getElementById(`unit-row-${unitId}`);
        if (row) row.style.borderColor = chk.checked ? '#ea580c' : '#e2e8f0';
        updateSelectedUnitsFromCheckboxes();
      }
    }

    function handleUnitCheckboxChange(e) {
      if (e) e.stopPropagation();
      const chk = e.target;
      if (chk) {
        const row = document.getElementById(`unit-row-${chk.value}`);
        if (row) row.style.borderColor = chk.checked ? '#ea580c' : '#e2e8f0';
      }
      updateSelectedUnitsFromCheckboxes();
    }

    // Cho phép Sales điều chỉnh đơn giá thuê đàm phán hoặc phí DV của từng sàn riêng biệt
    function handleUnitCustomPriceChange(uid) {
      const chk = document.getElementById(`unit-chk-${uid}`);
      if (!chk) return;
      const area = parseFloat(chk.dataset.area) || 0;
      const rentInput = document.getElementById(`unit-rent-input-${uid}`);
      const feeInput = document.getElementById(`unit-fee-input-${uid}`);
      const rent = rentInput ? (parseFloat(rentInput.value) || 0) : (parseFloat(chk.dataset.rent) || 0);
      const fee = feeInput ? (parseFloat(feeInput.value) || 0) : (parseFloat(chk.dataset.fee) || 0);

      const totalValEl = document.getElementById(`unit-total-val-${uid}`);
      if (totalValEl) totalValEl.innerText = Math.round(area * rent).toLocaleString('vi-VN') + ' đ/tháng';

      const feeValEl = document.getElementById(`unit-fee-val-${uid}`);
      if (feeValEl) feeValEl.innerText = '+ DV: ' + Math.round(area * fee).toLocaleString('vi-VN') + ' đ';

      // Khi người dùng sửa đơn giá thì tự động check chọn sàn đó luôn nếu chưa check
      if (!chk.checked) {
        chk.checked = true;
        const row = document.getElementById(`unit-row-${uid}`);
        if (row) row.style.borderColor = '#ea580c';
      }

      updateSelectedUnitsFromCheckboxes();
    }

    function updateSelectedUnitsFromCheckboxes() {
      const chks = Array.from(document.querySelectorAll('#contract-units-container input[type="checkbox"]:checked'));
      window.selectedContractUnits = chks.map(c => {
        const uid = c.value;
        const rentInput = document.getElementById(`unit-rent-input-${uid}`);
        const feeInput = document.getElementById(`unit-fee-input-${uid}`);
        const rentVal = rentInput ? (parseFloat(rentInput.value) || 0) : (parseFloat(c.dataset.rent) || 0);
        const feeVal = feeInput ? (parseFloat(feeInput.value) || 0) : (parseFloat(c.dataset.fee) || 0);
        return {
          id: uid,
          code: c.dataset.code || '',
          area: parseFloat(c.dataset.area) || 0,
          rent: rentVal,
          fee: feeVal
        };
      });

      const badgeEl = document.getElementById('selected-units-badge');
      const count = window.selectedContractUnits.length;
      let totalArea = 0;
      let totalRent = 0;
      let totalFee = 0;

      window.selectedContractUnits.forEach(u => {
        totalArea += u.area;
        totalRent += Math.round(u.area * u.rent);
        totalFee += Math.round(u.area * u.fee);
      });

      if (badgeEl) {
        badgeEl.innerHTML = `Đã chọn: <strong>${count}</strong> mặt bằng (<strong>${totalArea.toLocaleString('vi-VN')}</strong> m²)`;
        if (count > 0) {
          badgeEl.style.background = '#dcfce7';
          badgeEl.style.color = '#15803d';
          badgeEl.style.borderColor = '#86efac';
        } else {
          badgeEl.style.background = '#e0f2fe';
          badgeEl.style.color = '#0284c7';
          badgeEl.style.borderColor = '#bae6fd';
        }
      }

      const areaInput = document.getElementById('contract-unit-area');
      if (areaInput) areaInput.value = count > 0 ? totalArea : '';

      const totalRentInput = document.getElementById('contract-rent');
      if (totalRentInput) totalRentInput.value = count > 0 ? totalRent : '';

      const totalFeeInput = document.getElementById('contract-service-fee');
      if (totalFeeInput) totalFeeInput.value = count > 0 ? totalFee : '';

      const uSelect = document.getElementById('contract-unit-select');
      if (uSelect) uSelect.value = count > 0 ? window.selectedContractUnits[0].id : '';

      if (count > 0) {
        moClearFieldError('contract-units-container', 'err-contract-units');
        const container = document.getElementById('contract-units-container');
        if (container) container.style.borderColor = '#cbd5e1';
      }

      recalculateContractFinancials();
    }

    // Khi thay đổi Tòa nhà: Tự động cấp Mã hợp đồng từ CSDL & Tải danh sách Mặt bằng trống (hỗ trợ chọn nhiều mặt bằng)
    async function handleContractBuildingChange(buildingId, autoSelectUnitCode = null, preselectedUnits = []) {
      moClearFieldError('contract-building-select', 'err-contract-building');
      const container = document.getElementById('contract-units-container');
      const uSelect = document.getElementById('contract-unit-select');
      const badgeEl = document.getElementById('selected-units-badge');

      window.selectedContractUnits = [];

      if (!buildingId) {
        if (container) container.innerHTML = '<div style="text-align:center;color:#94a3b8;font-size:12px;padding:16px;"><i class="fa-solid fa-arrow-up"></i> Vui lòng chọn Tòa nhà văn phòng trước để tải danh sách mặt bằng trống.</div>';
        if (badgeEl) badgeEl.innerText = 'Đã chọn: 0 mặt bằng (0 m²)';
        resetContractFinancials();
        const codeInput = document.getElementById('contract-code-input');
        if (codeInput && !document.getElementById('contract-edit-id')?.value) codeInput.value = '';
        return;
      }

      // Tự động cấp Mã hợp đồng duy nhất từ CSDL theo tòa nhà (chỉ đọc, không cho sửa tay khi tạo mới)
      if (!document.getElementById('contract-edit-id')?.value) {
        await fetchNextContractCode(buildingId, 'contract-code-input');
      }

      if (container) container.innerHTML = '<div style="text-align:center;color:#64748b;font-size:12px;padding:16px;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách mặt bằng khả dụng...</div>';

      try {
        const res = await fetch(`/api/v1/portal/units?building_id=${buildingId}&status=AVAILABLE`, {
          method: 'GET',
          headers: getAuthHeaders()
        });
        const json = await res.json();
        let units = json.data?.data || json.data || [];
        currentBuildingUnits = units;

        // Nếu đang sửa hợp đồng và có preselectedUnits, nạp thêm các phòng đã thuộc hợp đồng này
        const preselectedIds = (Array.isArray(preselectedUnits) ? preselectedUnits : []).map(p => String(typeof p === 'object' ? p.id : p));
        if (preselectedIds.length > 0) {
          for (const uid of preselectedIds) {
            if (!units.some(u => String(u.id) === String(uid))) {
              try {
                const uRes = await fetch(`/api/v1/portal/units/${uid}`, { headers: getAuthHeaders() });
                if (uRes.ok) {
                  const uJson = await uRes.json();
                  if (uJson.data) units.push(uJson.data);
                }
              } catch(e) {}
            }
          }
        }

        if (units.length === 0) {
          if (container) container.innerHTML = '<div style="text-align:center;color:#94a3b8;font-size:12px;padding:16px;">(Tòa nhà hiện không có mặt bằng trống khả dụng)</div>';
          if (badgeEl) badgeEl.innerText = 'Đã chọn: 0 mặt bằng (0 m²)';
          resetContractFinancials();
          return;
        }

        if (container) {
          container.innerHTML = units.map(u => {
            const area = parseFloat(u.area_sqm) || 0;
            const defaultFee = window.LEASING_CONFIG?.defaultServiceFeeSqm || 150000;
            let rent = parseFloat(u.base_rental_price) || 0;
            let fee = parseFloat(u.service_fee_sqm || u.building?.default_service_fee_per_sqm || defaultFee);
            if ((u.unit_code || '').includes('NEX-0501')) {
              fee = defaultFee;
            }

            const foundPre = Array.isArray(preselectedUnits) ? preselectedUnits.find(p => String(typeof p === 'object' ? p.id : p) === String(u.id)) : null;
            const isChecked = (autoSelectUnitCode && (u.unit_code === autoSelectUnitCode || (u.unit_code || '').includes(autoSelectUnitCode))) || (foundPre !== undefined && foundPre !== null);

            if (foundPre && typeof foundPre === 'object') {
              if (foundPre.rent > 0) rent = foundPre.rent;
              if (foundPre.fee > 0) fee = foundPre.fee;
            }

            return `
              <div class="unit-check-row" id="unit-row-${u.id}" style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:#ffffff;border:1px solid ${isChecked ? '#ea580c' : '#e2e8f0'};border-radius:8px;margin-bottom:8px;cursor:pointer;transition:all 0.15s;gap:16px;" onclick="toggleUnitCheckbox('${u.id}')">
                <div style="display:flex;align-items:center;gap:12px;min-width:240px;">
                  <input type="checkbox" id="unit-chk-${u.id}" value="${u.id}" data-code="${escapeHtml(u.unit_code || '')}" data-area="${area}" data-rent="${rent}" data-fee="${fee}" ${isChecked ? 'checked' : ''} style="width:18px;height:18px;accent-color:#ea580c;cursor:pointer;" onchange="handleUnitCheckboxChange(event)" onclick="event.stopPropagation()">
                  <div>
                    <div style="font-weight:700;font-size:13.5px;color:#0f172a;">
                      Phòng ${escapeHtml(u.unit_code || '')} <span style="font-weight:500;color:#64748b;font-size:12px;">(${escapeHtml(u.name || ('Tầng ' + (u.floor_number || '')))})</span>
                    </div>
                    <div style="font-size:11.5px;color:#475569;margin-top:1px;">
                      Diện tích thực tế: <strong style="color:#0f172a;">${area.toLocaleString('vi-VN')} m²</strong>
                    </div>
                  </div>
                </div>

                <!-- Ô nhập đơn giá đàm phán & Phí DV riêng cho sàn này -->
                <div style="display:flex;align-items:center;gap:14px;" onclick="event.stopPropagation()">
                  <div>
                    <label style="font-size:10.5px;color:#64748b;display:block;margin-bottom:2px;font-weight:600;">Đơn giá thuê (VNĐ/m²)</label>
                    <input type="number" id="unit-rent-input-${u.id}" value="${rent}" step="1000" class="filament-input-sm" style="width:145px;height:32px;font-size:12.5px;font-weight:700;color:#ea580c;padding:2px 10px;background:#fff;" oninput="handleUnitCustomPriceChange('${u.id}')" title="Nhập đơn giá đàm phán riêng cho sàn này">
                  </div>
                  <div>
                    <label style="font-size:10.5px;color:#64748b;display:block;margin-bottom:2px;font-weight:600;">Phí DV (VNĐ/m²)</label>
                    <input type="number" id="unit-fee-input-${u.id}" value="${fee}" step="1000" class="filament-input-sm" style="width:130px;height:32px;font-size:12.5px;font-weight:600;color:#0284c7;padding:2px 10px;background:#fff;" oninput="handleUnitCustomPriceChange('${u.id}')" title="Nhập phí dịch vụ riêng cho sàn này">
                  </div>
                </div>

                <!-- Thành tiền riêng của sàn này -->
                <div style="text-align:right;min-width:180px;">
                  <div style="font-size:11px;color:#64748b;">Tiền thuê sàn:</div>
                  <div id="unit-total-val-${u.id}" style="font-size:13px;font-weight:800;color:#0f172a;">${Math.round(area * rent).toLocaleString('vi-VN')} đ/tháng</div>
                  <div id="unit-fee-val-${u.id}" style="font-size:11px;color:#059669;font-weight:600;">+ DV: ${Math.round(area * fee).toLocaleString('vi-VN')} đ</div>
                </div>
              </div>
            `;
          }).join('');
        }

        // Đồng bộ danh sách chọn và tài chính ban đầu
        updateSelectedUnitsFromCheckboxes();

      } catch (err) {
        if (container) container.innerHTML = '<div style="text-align:center;color:#ef4444;font-size:12px;padding:16px;">(Lỗi kết nối tải mặt bằng)</div>';
      }
    }

    // Tự động tính toán chi phí thuê, phí DV, cọc bảo đảm & tổng giá trị hợp đồng (cộng dồn từ từng sàn)
    function recalculateContractFinancials() {
      const area = parseFloat(document.getElementById('contract-unit-area')?.value) || 0;
      const monthlyRent = parseFloat(document.getElementById('contract-rent')?.value) || 0;
      const monthlyFee = parseFloat(document.getElementById('contract-service-fee')?.value) || 0;
      const totalMonthlyPreVat = monthlyRent + monthlyFee;

      // Tính thuế VAT theo cấu hình hệ thống (config/leasing.php)
      const vatPolicy = document.getElementById('contract-vat-policy')?.value || 'EXCLUSIVE';
      const vatRate = window.LEASING_CONFIG?.vatRate ?? 0.10;
      const depositMonths = window.LEASING_CONFIG?.depositMonths ?? 3;

      let vatAmount = 0;
      let totalMonthlyWithVat = totalMonthlyPreVat;
      if (vatPolicy === 'EXCLUSIVE') {
        vatAmount = Math.round(totalMonthlyPreVat * vatRate);
        totalMonthlyWithVat = totalMonthlyPreVat + vatAmount;
      } else {
        vatAmount = Math.round(totalMonthlyPreVat - (totalMonthlyPreVat / (1 + vatRate)));
        totalMonthlyWithVat = totalMonthlyPreVat;
      }

      // Công thức cọc theo cấu hình chuẩn ngành (config/leasing.php): (Tiền thuê + Phí dịch vụ) x số tháng cọc
      const depositCalc = Math.round(totalMonthlyPreVat * depositMonths);

      const depositInput = document.getElementById('contract-deposit');
      const vatAmountInput = document.getElementById('contract-vat-amount');
      const totalWithVatInput = document.getElementById('contract-total-with-vat');

      if (depositInput) depositInput.value = depositCalc || '';
      if (vatAmountInput) vatAmountInput.value = vatAmount > 0 ? vatAmount.toLocaleString('vi-VN') + ' đ' : '0 đ';
      if (totalWithVatInput) totalWithVatInput.value = totalMonthlyWithVat > 0 ? totalMonthlyWithVat.toLocaleString('vi-VN') + ' đ/tháng' : '0 đ/tháng';

      // Tính tổng giá trị hợp đồng (TCV)
      const startDateVal = document.getElementById('contract-start-date')?.value;
      const endDateVal = document.getElementById('contract-end-date')?.value;
      let months = 24;
      if (startDateVal && endDateVal) {
        const d1 = new Date(startDateVal);
        const d2 = new Date(endDateVal);
        if (d2 > d1) {
          months = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24 * 30.4375)));
        }
      }
      const totalContractValue = totalMonthlyWithVat * months;

      const card = document.getElementById('contract-financial-card');
      const breakdown = document.getElementById('contract-financial-breakdown');

      if (card && breakdown && area > 0 && monthlyRent > 0) {
        card.style.display = 'block';

        const unitsListHtml = (window.selectedContractUnits || []).map(u => {
          const roomRent = Math.round(u.area * u.rent);
          const roomFee = Math.round(u.area * u.fee);
          return `
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 10px;background:#ffffff;border:1px solid #dcfce7;border-radius:4px;margin-bottom:4px;font-size:12px;">
              <div>
                <strong>Phòng ${escapeHtml(u.code)}</strong>: <strong>${u.area.toLocaleString('vi-VN')} m²</strong> 
                <span style="color:#64748b;margin-left:6px;">(Giá: <strong>${u.rent.toLocaleString('vi-VN')} đ/m²</strong> | Phí DV: <strong>${u.fee.toLocaleString('vi-VN')} đ/m²</strong>)</span>
              </div>
              <div style="font-weight:700;color:#ea580c;">
                ${roomRent.toLocaleString('vi-VN')} đ/tháng <span style="font-weight:500;color:#0284c7;font-size:11px;">(+ DV: ${roomFee.toLocaleString('vi-VN')} đ)</span>
              </div>
            </div>
          `;
        }).join('');

        breakdown.innerHTML = `
          <div style="margin-bottom:10px;">
            <div style="font-size:11.5px;font-weight:700;color:#166534;margin-bottom:6px;text-transform:uppercase;">
              <i class="fa-solid fa-list-check"></i> Chi tiết từng sàn đã chọn (${window.selectedContractUnits.length} mặt bằng — tổng ${area.toLocaleString('vi-VN')} m²):
            </div>
            ${unitsListHtml}
          </div>
          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));gap:10px;margin-bottom:8px;padding-top:8px;border-top:1px dashed #bbf7d0;">
            <div>
              <div style="color:#64748b;font-size:11px;font-weight:600;">TỔNG TIỀN THUÊ & PHÍ DV</div>
              <div style="font-weight:800;color:#0f172a;font-size:13.5px;">${totalMonthlyPreVat.toLocaleString('vi-VN')} đ/tháng</div>
              <div style="font-size:11px;color:#475569;">Thuê: ${monthlyRent.toLocaleString('vi-VN')} đ + DV: ${monthlyFee.toLocaleString('vi-VN')} đ</div>
            </div>
            <div>
              <div style="color:#64748b;font-size:11px;font-weight:600;">TỔNG PHẢI THU / THÁNG (GỒM VAT)</div>
              <div style="font-weight:800;color:#1d4ed8;font-size:14px;">${totalMonthlyWithVat.toLocaleString('vi-VN')} đ/tháng</div>
              <div style="font-size:11px;color:#475569;">Tiền thuế VAT: ${vatAmount.toLocaleString('vi-VN')} đ/tháng</div>
            </div>
            <div>
              <div style="color:#64748b;font-size:11px;font-weight:600;">TIỀN CỌC BẢO ĐẢM (${depositMonths} THÁNG)</div>
              <div style="font-weight:800;color:#047857;font-size:14px;">${depositCalc.toLocaleString('vi-VN')} VNĐ</div>
              <div style="font-size:10.5px;color:#16a34a;font-weight:600;">Chuẩn quy định BĐS thương mại</div>
            </div>
            <div>
              <div style="color:#64748b;font-size:11px;font-weight:600;">TỔNG GIÁ TRỊ HỢP ĐỒNG (${months} THÁNG)</div>
              <div style="font-weight:800;color:#0f172a;font-size:14px;">${totalContractValue.toLocaleString('vi-VN')} VNĐ</div>
            </div>
          </div>
          <div style="margin-top:6px;padding-top:6px;border-top:1px dashed #bbf7d0;font-size:11.5px;color:#15803d;display:flex;align-items:center;gap:6px;">
            <i class="fa-solid fa-circle-check"></i> Toàn bộ mặt bằng đã chọn khả dụng. Hệ thống tự động giữ chỗ độc quyền và chuẩn bị dữ liệu xuất hóa đơn cho Kế toán.
          </div>
        `;
      } else if (card) {
        card.style.display = 'none';
      }
    }

    function resetContractFinancials() {
      const card = document.getElementById('contract-financial-card');
      if (card) card.style.display = 'none';
      ['contract-unit-area', 'contract-unit-rent-price', 'contract-unit-service-fee', 'contract-rent', 'contract-service-fee', 'contract-deposit', 'contract-vat-amount', 'contract-total-with-vat'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
      });
    }

    // Tự động cập nhật tiền cọc nếu người dùng chỉnh sửa tiền thuê hoặc phí dịch vụ trực tiếp
    function calculateCustomDeposit() {
      const rent = parseFloat(document.getElementById('contract-rent')?.value) || 0;
      const fee = parseFloat(document.getElementById('contract-service-fee')?.value) || 0;
      if (rent > 0 || fee > 0) {
        const depositMonths = window.LEASING_CONFIG?.depositMonths ?? 3;
        const deposit = (rent + fee) * depositMonths;
        const depositInput = document.getElementById('contract-deposit');
        if (depositInput) depositInput.value = deposit;
      }
      recalculateContractFinancials();
    }

    // Khi thay đổi ngày bắt đầu thuê: Tự động đề xuất ngày kết thúc hợp đồng tròn 2 năm
    function handleContractStartDateChange(val) {
      moClearFieldError('contract-start-date', 'err-contract-start-date');
      if (!val) return;
      const startDate = new Date(val);
      if (isNaN(startDate.getTime())) return;
      const endDate = new Date(startDate);
      endDate.setFullYear(endDate.getFullYear() + 2);
      endDate.setDate(endDate.getDate() - 1);
      const yyyy = endDate.getFullYear();
      const mm = String(endDate.getMonth() + 1).padStart(2, '0');
      const dd = String(endDate.getDate()).padStart(2, '0');
      const endInput = document.getElementById('contract-end-date');
      if (endInput) endInput.value = `${yyyy}-${mm}-${dd}`;
      recalculateContractFinancials();
    }

    let _isSubmittingCreateContract = false;
    async function submitCreateContract(e) {
      if (e) e.preventDefault();
      if (_isSubmittingCreateContract) {
        console.warn('Bỏ qua submit hợp đồng do thao tác trước đó chưa kết thúc.');
        return;
      }
      _isSubmittingCreateContract = true;

      moClearFieldError('contract-tenant-select', 'err-contract-tenant');
      moClearFieldError('contract-building-select', 'err-contract-building');
      moClearFieldError('contract-units-container', 'err-contract-units');
      moClearFieldError('contract-code-input', 'err-contract-code');
      moClearFieldError('contract-start-date', 'err-contract-start-date');
      moClearFieldError('contract-end-date', 'err-contract-end-date');
      moClearFieldError('contract-rent', 'err-contract-rent');
      moClearFieldError('contract-service-fee', 'err-contract-service-fee');
      moClearFieldError('contract-deposit', 'err-contract-deposit');
      moClearFieldError('contract-booking-deposit', 'err-contract-booking-deposit');
      moClearFieldError('contract-reservation-expires', 'err-contract-reservation-expires');
      moClearFieldError('contract-handover-date', 'err-contract-handover-date');
      moClearFieldError('contract-billing-cycle', 'err-contract-billing-cycle');
      moClearFieldError('contract-payment-day', 'err-contract-payment-day');

      const editId = document.getElementById('contract-edit-id')?.value;
      const isEdit = !!editId;
      const contractType = document.getElementById('contract-type-select')?.value || 'DRAFT';
      const tenantId = document.getElementById('contract-tenant-select')?.value;
      const buildingId = document.getElementById('contract-building-select')?.value;

      const contractCode = document.getElementById('contract-code-input')?.value.trim();
      const startDate = document.getElementById('contract-start-date')?.value;
      const endDate = document.getElementById('contract-end-date')?.value;
      const handoverDate = document.getElementById('contract-handover-date')?.value || null;
      const rentStr = document.getElementById('contract-rent')?.value?.trim();
      const feeStr = document.getElementById('contract-service-fee')?.value?.trim();
      const depositStr = document.getElementById('contract-deposit')?.value?.trim();
      const cycleStr = document.getElementById('contract-billing-cycle')?.value?.trim();
      const payDayStr = document.getElementById('contract-payment-day')?.value?.trim();
      const notes = document.getElementById('contract-notes')?.value.trim() || null;

      let hasError = false;

      if (!tenantId) {
        moSetFieldError('contract-tenant-select', 'err-contract-tenant', 'Vui lòng chọn khách thuê doanh nghiệp ký hợp đồng.');
        hasError = true;
      }

      if (!buildingId) {
        moSetFieldError('contract-building-select', 'err-contract-building', 'Vui lòng chọn tòa nhà văn phòng cho thuê.');
        if (!hasError) { document.getElementById('contract-building-select')?.focus(); hasError = true; }
      }

      // Kiểm tra BẮT BUỘC phải chọn ít nhất một mặt bằng
      if (!window.selectedContractUnits || window.selectedContractUnits.length === 0) {
        moSetFieldError('contract-units-container', 'err-contract-units', 'Vui lòng chọn ít nhất một mặt bằng cho thuê.');
        const container = document.getElementById('contract-units-container');
        if (container) {
          container.style.borderColor = '#ef4444';
          container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        hasError = true;
      }

      if (!startDate) {
        moSetFieldError('contract-start-date', 'err-contract-start-date', 'Vui lòng chọn ngày bắt đầu hợp đồng.');
        if (!hasError) { document.getElementById('contract-start-date')?.focus(); hasError = true; }
      }

      if (!endDate) {
        moSetFieldError('contract-end-date', 'err-contract-end-date', 'Vui lòng chọn ngày kết thúc hợp đồng.');
        if (!hasError) { document.getElementById('contract-end-date')?.focus(); hasError = true; }
      } else if (startDate && new Date(endDate) <= new Date(startDate)) {
        moSetFieldError('contract-end-date', 'err-contract-end-date', 'Ngày kết thúc thuê phải sau ngày bắt đầu.');
        if (!hasError) { document.getElementById('contract-end-date')?.focus(); hasError = true; }
      }

      const rentAmount = rentStr ? parseFloat(rentStr) : 0;
      if (rentStr && (isNaN(rentAmount) || rentAmount < 0)) {
        moSetFieldError('contract-rent', 'err-contract-rent', 'Tiền thuê sàn phải là số không âm.');
        if (!hasError) { document.getElementById('contract-rent')?.focus(); hasError = true; }
      }

      const serviceFee = feeStr ? parseFloat(feeStr) : 0;
      if (feeStr && (isNaN(serviceFee) || serviceFee < 0)) {
        moSetFieldError('contract-service-fee', 'err-contract-service-fee', 'Phí dịch vụ phải là số không âm.');
        if (!hasError) { document.getElementById('contract-service-fee')?.focus(); hasError = true; }
      }

      const depositAmount = depositStr ? parseFloat(depositStr) : 0;
      if (depositStr && (isNaN(depositAmount) || depositAmount < 0)) {
        moSetFieldError('contract-deposit', 'err-contract-deposit', 'Tiền cọc bảo đảm phải là số không âm.');
        if (!hasError) { document.getElementById('contract-deposit')?.focus(); hasError = true; }
      }

      const billingCycle = cycleStr ? parseInt(cycleStr) : 1;
      if (cycleStr && (isNaN(billingCycle) || billingCycle < 1)) {
        moSetFieldError('contract-billing-cycle', 'err-contract-billing-cycle', 'Kỳ thanh toán tối thiểu 1 tháng.');
        if (!hasError) { document.getElementById('contract-billing-cycle')?.focus(); hasError = true; }
      }

      const paymentDueDay = payDayStr ? parseInt(payDayStr) : 5;
      if (payDayStr && (isNaN(paymentDueDay) || paymentDueDay < 1 || paymentDueDay > 28)) {
        moSetFieldError('contract-payment-day', 'err-contract-payment-day', 'Hạn đóng tiền hợp lệ từ ngày 1 đến ngày 28.');
        if (!hasError) { document.getElementById('contract-payment-day')?.focus(); hasError = true; }
      }

      // Kiểm tra riêng cho loại hợp đồng Đặt cọc giữ chỗ (BOOKING)
      let bookingDeposit = null;
      let reservationExpires = null;
      if (contractType === 'BOOKING') {
        const bDepositStr = document.getElementById('contract-booking-deposit')?.value?.trim();
        bookingDeposit = bDepositStr ? parseFloat(bDepositStr) : 0;
        if (!bDepositStr || isNaN(bookingDeposit) || bookingDeposit <= 0) {
          moSetFieldError('contract-booking-deposit', 'err-contract-booking-deposit', 'Vui lòng nhập số tiền cọc giữ chỗ hợp lệ (> 0 VNĐ).');
          if (!hasError) { document.getElementById('contract-booking-deposit')?.focus(); hasError = true; }
        }

        reservationExpires = document.getElementById('contract-reservation-expires')?.value?.trim();
        if (!reservationExpires) {
          moSetFieldError('contract-reservation-expires', 'err-contract-reservation-expires', 'Vui lòng chọn thời hạn giữ chỗ mặt bằng.');
          if (!hasError) { document.getElementById('contract-reservation-expires')?.focus(); hasError = true; }
        } else if (new Date(reservationExpires) <= new Date()) {
          moSetFieldError('contract-reservation-expires', 'err-contract-reservation-expires', 'Hạn chót giữ chỗ phải lớn hơn thời điểm hiện tại.');
          if (!hasError) { document.getElementById('contract-reservation-expires')?.focus(); hasError = true; }
        }
      }

      if (hasError) {
        moToast('Vui lòng kiểm tra lại các trường thông tin bắt buộc còn thiếu hoặc chưa hợp lệ.', 'warning', 'Chưa hoàn tất thông tin');
        const firstErr = document.querySelector('#modal-create-contract .input-error, #modal-create-contract .is-invalid')
          || document.getElementById('contract-tenant-select')
          || document.getElementById('contract-units-container');
        if (firstErr) {
          firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
          if (typeof firstErr.focus === 'function') firstErr.focus();
        }
        _isSubmittingCreateContract = false;
        return;
      }

      const vatPolicy = document.getElementById('contract-vat-policy')?.value || 'EXCLUSIVE';
      const vatPolicyLabel = vatPolicy === 'EXCLUSIVE' ? 'Chưa gồm VAT (Cộng 10%)' : 'Đã gồm VAT 10%';
      const vatAmountStr = document.getElementById('contract-vat-amount')?.value || '0 đ';
      const totalWithVatStr = document.getElementById('contract-total-with-vat')?.value || '';

      let finalNotes = notes || '';
      const vatNote = `[Thuế GTGT: ${vatPolicyLabel} | VAT: ${vatAmountStr} | Tổng thanh toán kỳ: ${totalWithVatStr}]`;
      if (finalNotes) {
        finalNotes = finalNotes + ' • ' + vatNote;
      } else {
        finalNotes = vatNote;
      }

      const payload = {
        lead_id: document.getElementById('contract-lead-id')?.value || undefined,
        tenant_id: tenantId,
        building_id: buildingId,
        contract_number: contractCode || undefined,
        contract_code: contractCode || undefined,
        start_date: startDate,
        end_date: endDate,
        handover_date: handoverDate,
        deposit_amount: depositAmount,
        booking_deposit_amount: contractType === 'BOOKING' ? (bookingDeposit || 0) : undefined,
        reservation_expires_at: contractType === 'BOOKING' ? reservationExpires : undefined,
        rent_amount: rentAmount,
        service_fee_amount: serviceFee,
        billing_cycle_months: billingCycle,
        payment_cycle_months: billingCycle,
        payment_due_day: paymentDueDay,
        notes: finalNotes,
        units: (window.selectedContractUnits || []).map(u => ({
          unit_id: u.id,
          leased_area_sqm: u.area,
          agreed_rental_price_per_sqm: u.rent,
          agreed_service_fee_per_sqm: u.fee
        }))
      };

      const endpoint = isEdit ? `/api/v1/admin/contracts/${editId}` : (contractType === 'BOOKING' ? '/api/v1/admin/contracts/reserve' : '/api/v1/admin/contracts');
      const method = isEdit ? 'PUT' : 'POST';

      const btn = document.getElementById('btn-submit-create-contract');
      const originalHtml = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> ${isEdit ? 'Đang lưu thay đổi...' : 'Đang tạo hợp đồng...'}`;
      }

      try {
        const res = await fetch(endpoint, {
          method: method,
          headers: getAuthHeaders(),
          body: JSON.stringify(payload)
        });

        const json = await res.json();
        if (res.ok) {
          const createdContract = json.data;
          const newContractId = createdContract?.id || editId;

          // Nếu có chọn file đính kèm / chứng từ cọc lúc tạo mới
          const attachInput = document.getElementById('contract-create-attachments');
          if (attachInput && attachInput.files && attachInput.files.length > 0 && newContractId) {
            try {
              const uploadData = new FormData();
              for (let i = 0; i < attachInput.files.length; i++) {
                uploadData.append('files[]', attachInput.files[i]);
              }
              const docType = (contractType === 'BOOKING') ? 'PAYMENT_RECEIPT' : 'SIGNED_CONTRACT_SCAN';
              uploadData.append('document_type', docType);

              await fetch(`/api/v1/admin/contracts/${newContractId}/upload-files`, {
                method: 'POST',
                headers: getAuthHeaders(true),
                body: uploadData
              });
            } catch (uploadErr) {
              console.warn('Lỗi tải file đính kèm hợp đồng:', uploadErr);
            }
          }

          const typeLabel = isEdit ? 'Bản dự thảo hợp đồng' : (contractType === 'BOOKING' ? 'Hợp đồng đặt cọc giữ chỗ (BOOKING)' : 'Dự thảo hợp đồng thuê');
          moToast(`${isEdit ? 'Cập nhật' : 'Khởi tạo'} ${typeLabel} thành công!`, 'success');
          closeCreateContractModal();
          document.getElementById('form-create-contract')?.reset();
          loadContractsList();
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          if (json.errors) {
            moMapServerErrors(json.errors, {
              tenant_id: ['contract-tenant-select', 'err-contract-tenant'],
              building_id: ['contract-building-select', 'err-contract-building'],
              contract_number: ['contract-code-input', 'err-contract-code'],
              contract_code: ['contract-code-input', 'err-contract-code'],
              start_date: ['contract-start-date', 'err-contract-start-date'],
              end_date: ['contract-end-date', 'err-contract-end-date'],
              rent_amount: ['contract-rent', 'err-contract-rent'],
              deposit_amount: ['contract-deposit', 'err-contract-deposit'],
              booking_deposit_amount: ['contract-booking-deposit', 'err-contract-booking-deposit'],
              reservation_expires_at: ['contract-reservation-expires', 'err-contract-reservation-expires'],
              units: ['contract-units-container', 'err-contract-units']
            });
          }
          moToast(json.message || 'Lỗi lưu hợp đồng. Vui lòng kiểm tra lại thông tin.', 'error');
        }
      } catch (err) {
        moToast('Lỗi kết nối máy chủ API: ' + (err.message || 'Lỗi mạng'), 'error');
      } finally {
        _isSubmittingCreateContract = false;
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalHtml;
        }
      }
    }
    window.submitCreateContract = submitCreateContract;

    // Mở Modal chỉnh sửa hợp đồng nháp (DRAFT/RESERVED)
    async function openEditContractModal(contractId) {
      const modal = document.getElementById('modal-create-contract');
      if (!modal) return;
      document.getElementById('form-create-contract')?.reset();

      const titleEl = document.getElementById('modal-contract-title');
      if (titleEl) titleEl.innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Cập Nhật Hợp Đồng Thuê Văn Phòng (Dự Thảo)';
      const subtitleEl = document.getElementById('modal-contract-subtitle');
      if (subtitleEl) subtitleEl.innerHTML = 'Chỉnh sửa thông số diện tích, đơn giá, thời hạn và mặt bằng của bản dự thảo';
      const submitBtn = document.getElementById('btn-submit-create-contract');
      if (submitBtn) submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Lưu Thay Đổi Dự Thảo';

      document.getElementById('contract-edit-id').value = contractId;

      try {
        const res = await fetch(`/api/v1/admin/contracts/${contractId}`, {
          method: 'GET',
          headers: getAuthHeaders()
        });
        const json = await res.json();
        if (!res.ok) {
          moToast(json.message || 'Không thể tải thông tin hợp đồng.', 'error');
          return;
        }
        const contract = json.data;
        if (contract.status !== 'DRAFT' && contract.status !== 'RESERVED') {
          moToast('Tuyệt đối cấm sửa hợp đồng đã được phê duyệt hoặc có hiệu lực pháp lý.', 'warning');
          return;
        }

        // 1. Tải danh sách khách thuê
        await loadTenantsListForContracts();
        const tSelect = document.getElementById('contract-tenant-select');
        if (tSelect) {
          tSelect.innerHTML = '<option value="">-- Chọn Khách Thuê Doanh Nghiệp --</option>' +
            (window.tenantsList || []).map(t => `<option value="${t.id}">${escapeHtml(t.company_name)} (MST: ${escapeHtml(t.tax_code || '---')})</option>`).join('');
          tSelect.value = contract.tenant_id;
        }

        // 2. Tải danh sách tòa nhà
        const bSelect = document.getElementById('contract-building-select');
        let formBuildings = (typeof BUILDINGS_DATA !== 'undefined' && Array.isArray(BUILDINGS_DATA)) ? [...BUILDINGS_DATA] : [];
        if (isContractSalesRole() || formBuildings.length === 0) {
          try {
            const bRes = await fetch('/api/v1/admin/buildings?per_page=100', { headers: getAuthHeaders() });
            if (bRes.ok) {
              const bJson = await bRes.json();
              const apiBuildings = bJson.data?.data || bJson.data || [];
              if (apiBuildings.length > 0) {
                formBuildings = apiBuildings;
                window.BUILDINGS_DATA = formBuildings;
              }
            }
          } catch(e) {}
        }
        if (bSelect) {
          bSelect.innerHTML = '<option value="">-- Chọn Tòa Nhà Văn Phòng --</option>' +
            formBuildings.map(b => `<option value="${b.id}">${escapeHtml(b.name)}</option>`).join('');
          bSelect.value = contract.building_id;
        }

        const isReserved = contract.status === 'RESERVED';
        const typeSelect = document.getElementById('contract-type-select');
        if (typeSelect) {
          typeSelect.value = isReserved ? 'BOOKING' : 'DRAFT';
          handleContractTypeChange(typeSelect.value);
        }

        if (isReserved) {
          const bDepositInput = document.getElementById('contract-booking-deposit');
          if (bDepositInput) bDepositInput.value = contract.booking_deposit_amount || '';
          const rExpiresInput = document.getElementById('contract-reservation-expires');
          if (rExpiresInput && contract.reservation_expires_at) {
            rExpiresInput.value = contract.reservation_expires_at.replace(' ', 'T').substring(0, 16);
          }
        }

        document.getElementById('contract-code-input').value = contract.contract_number || contract.contract_code || '';
        document.getElementById('contract-start-date').value = (contract.start_date || '').split('T')[0];
        document.getElementById('contract-end-date').value = (contract.end_date || '').split('T')[0];
        document.getElementById('contract-handover-date').value = (contract.handover_date || contract.start_date || '').split('T')[0];
        document.getElementById('contract-billing-cycle').value = contract.payment_cycle_months || 1;
        document.getElementById('contract-payment-day').value = contract.payment_due_day || 5;
        document.getElementById('contract-notes').value = contract.notes || contract.termination_note || '';

        // Mặt bằng đã chọn kèm đơn giá đàm phán đã lưu
        const preselectedUnits = (contract.contract_units || contract.contractUnits || []).map(cu => ({
          id: String(cu.unit_id || cu.unit?.id || cu.id),
          rent: parseFloat(cu.agreed_rental_price_per_sqm || 0),
          fee: parseFloat(cu.agreed_service_fee_per_sqm || 0)
        }));
        await handleContractBuildingChange(contract.building_id, null, preselectedUnits);

        modal.style.display = 'flex';
      } catch (err) {
        moToast('Không thể kết nối máy chủ để tải chi tiết hợp đồng.', 'error');
      }
    }

    // 4. Mở Modal giữ chỗ sàn: POST /api/v1/admin/contracts/reserve
    async function openReserveContractModal() {
      const modal = document.getElementById('modal-reserve-contract');
      if (!modal) return;
      document.getElementById('form-reserve-contract')?.reset();

      const tSelect = document.getElementById('reserve-tenant-select');
      const bSelect = document.getElementById('reserve-building-select');

      const list = await loadTenantsListForContracts();

      tSelect.innerHTML = '<option value="">-- Chọn Khách Thuê Đặt Cọc Giữ Chỗ --</option>' +
        (list || []).map(t => `<option value="${t.id}">${escapeHtml(t.company_name)}</option>`).join('');

      let reserveBuildings = (typeof BUILDINGS_DATA !== 'undefined' && Array.isArray(BUILDINGS_DATA)) ? [...BUILDINGS_DATA] : [];
      if (isContractSalesRole() || reserveBuildings.length === 0) {
        try {
          const res = await fetch('/api/v1/admin/buildings?per_page=100', {
            method: 'GET',
            headers: getAuthHeaders()
          });
          if (res.ok) {
            const json = await res.json();
            const apiBuildings = json.data?.data || json.data || [];
            if (apiBuildings.length > 0) {
              reserveBuildings = apiBuildings;
              window.BUILDINGS_DATA = reserveBuildings;
            }
          }
        } catch (e) {}
      }

      bSelect.innerHTML = '<option value="">-- Chọn Tòa Nhà --</option>' +
        reserveBuildings.map(b => `<option value="${b.id}">${escapeHtml(b.name)}</option>`).join('');

      modal.style.display = 'flex';
    }

    function closeReserveContractModal() {
      const modal = document.getElementById('modal-reserve-contract');
      if (modal) modal.style.display = 'none';
    }

    async function submitReserveContract(e) {
      if (e) e.preventDefault();
      const payload = {
        tenant_id: document.getElementById('reserve-tenant-select').value,
        building_id: document.getElementById('reserve-building-select').value,
        deposit_amount: parseFloat(document.getElementById('reserve-deposit').value) || 0,
        reservation_expiry_date: document.getElementById('reserve-expiry-date').value,
        notes: document.getElementById('reserve-notes').value.trim() || null
      };

      if (!payload.tenant_id || !payload.building_id || !payload.reservation_expiry_date) {
        moToast('Vui lòng chọn Khách thuê, Tòa nhà và Ngày hết hạn giữ chỗ.', 'warning');
        return;
      }

      await moWrapActionWithBusyState('btn-submit-reserve-contract', 'Đang tạo giữ chỗ...', async () => {
        try {
          const res = await fetch('/api/v1/admin/contracts/reserve', {
            method: 'POST',
            headers: getAuthHeaders(),
            body: JSON.stringify(payload)
          });

          const json = await res.json();
          if (res.ok) {
            moToast('Tạo hợp đồng giữ chỗ sàn (RESERVED) thành công!', 'success');
            closeReserveContractModal();
            loadContractsList();
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          } else {
            moToast('Lỗi giữ chỗ: ' + (json.message || ''), 'error');
          }
        } catch (err) {
          moToast('Lỗi kết nối API giữ chỗ: ' + (err.message || 'Lỗi mạng'), 'error');
        }
      });
    }

    // 5. Xem chi tiết hợp đồng, danh sách sàn và file scan: GET /api/v1/admin/contracts/{id}
    async function openContractDetailModal(contractId) {
      const modal = document.getElementById('modal-contract-detail');
      if (!modal) return;
      modal.style.display = 'flex';

      const container = document.getElementById('contract-detail-content');
      container.innerHTML = '<div style="text-align:center;padding:40px;color:#94a3b8;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải thông số hợp đồng từ API...</div>';

      try {
        const res = await fetch(`/api/v1/admin/contracts/${contractId}`, {
          method: 'GET',
          headers: getAuthHeaders()
        });

        const json = await res.json();
        if (!res.ok) {
          container.innerHTML = `<div style="color:#ef4444;text-align:center;">Lỗi: ${escapeHtml(json.message || 'Không tìm thấy hợp đồng')}</div>`;
          return;
        }

        currentViewingContract = json.data;
        renderContractDetailView(currentViewingContract);
      } catch (err) {
        container.innerHTML = '<div style="color:#ef4444;text-align:center;">Lỗi kết nối máy chủ API.</div>';
      }
    }

    function closeContractDetailModal() {
      const modal = document.getElementById('modal-contract-detail');
      if (modal) modal.style.display = 'none';
      currentViewingContract = null;
    }

    function renderContractDetailView(c) {
      const container = document.getElementById('contract-detail-content');
      if (!container) return;

      const printBtn = document.getElementById('btn-detail-print-contract');
      if (printBtn) {
        printBtn.href = `/admin/contracts/${c.id}/print`;
      }

      const units = c.units || [];
      const files = c.files || [];
      const contractCode = c.contract_code || c.contract_number || '---';
      const rentDisplay = c.formatted_monthly_rent || '---';
      const depositDisplay = c.formatted_deposit_amount || '0 đ';

      container.innerHTML = `
        <div class="bms-modal-two-col" style="display:grid;grid-template-columns:1.2fr 1fr;gap:20px;">
          <!-- Cột trái: Điều khoản tài chính & Pháp lý -->
          <div style="background:#f8fafc;padding:16px;border-radius:8px;border:1px solid #e2e8f0;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <div>
                <span style="font-family:monospace;font-weight:700;color:var(--mo-primary);font-size:15px;">${escapeHtml(contractCode)}</span>
                <div style="font-size:13px;color:#64748b;">Tạo ngày: ${escapeHtml(new Date(c.created_at).toLocaleDateString('vi-VN'))}</div>
              </div>
              <div>${getContractStatusBadge(c.status)}</div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;color:#334155;">
              <div><strong>Khách thuê:</strong> <span style="font-weight:700;color:#0f172a;">${escapeHtml(c.tenant?.company_name || '---')}</span></div>
              <div><strong>Mã số thuế:</strong> ${escapeHtml(c.tenant?.tax_code || '---')}</div>
              <div><strong>Tòa nhà:</strong> <span style="font-weight:600;color:#0284c7;">${escapeHtml(c.building?.name || '---')}</span></div>
              <hr style="border:none;border-top:1px dashed #cbd5e1;margin:8px 0;">
              <div><strong>Thời hạn thuê:</strong> ${escapeHtml(c.formatted_period || '')}</div>
              <div><strong>Tổng diện tích thuê:</strong> ${Number(c.total_leased_area_sqm || 0).toLocaleString('vi-VN')} m²</div>
              <div><strong>Tiền thuê mặt bằng:</strong> <span style="font-weight:700;color:#ea580c;">${rentDisplay}</span></div>
              <div><strong>Tiền đặt cọc bảo đảm:</strong> <span style="font-weight:700;color:#16a34a;">${depositDisplay}</span></div>
              <div><strong>Kỳ thanh toán:</strong> ${c.payment_cycle_months || c.billing_cycle_months || 1} tháng/lần (Hạn ngày ${c.payment_due_day || 5} hàng kỳ)</div>
            </div>

            <div style="margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0;display:flex;gap:8px;justify-content:flex-end;align-items:center;">
              <a href="/admin/contracts/${c.id}/print" target="_blank" class="btn-mo-outline" style="padding:6px 12px;font-size:12px;color:#dc2626;border-color:#fca5a5;text-decoration:none;display:inline-flex;align-items:center;gap:4px;" title="Xuất PDF / In Bản Thảo">
                <i class="fa-solid fa-file-pdf"></i> Xuất PDF
              </a>
              ${(!isContractAccountantRole() && (c.status === 'DRAFT' || c.status === 'RESERVED')) ? `
                <button class="btn-mo-outline" style="padding:6px 12px;font-size:12px;color:#0284c7;border-color:#bae6fd;" onclick="closeContractDetailModal();openEditContractModal('${c.id}')" title="Chỉnh sửa dự thảo">
                  <i class="fa-solid fa-pen-to-square"></i> Sửa Dự Thảo
                </button>
              ` : ''}
              ${(!isContractAccountantRole() && (c.status === 'DRAFT' || c.status === 'RESERVED')) ? (
                isContractSalesRole() ? `
                  <div style="background:#fef3c7;color:#d97706;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:600;border:1px solid #fde68a;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fa-solid fa-clock"></i> Chờ Ban Quản Lý (PM) duyệt ký
                  </div>
                ` : `
                  <button class="btn-mo-primary" style="background:#16a34a;border-color:#16a34a;padding:6px 14px;font-size:12px;" onclick="signContract('${c.id}', '${escapeHtml(c.contract_code || c.contract_number || '')}', '${escapeHtml(c.tenant?.company_name || '')}')">
                    <i class="fa-solid fa-file-signature"></i> Ký Duyệt Kích Hoạt
                  </button>
                `
              ) : ''}
              ${(!isContractSalesRole() && !isContractAccountantRole()) ? `
                <button class="btn-mo-outline" style="padding:6px 12px;font-size:12px;" onclick="openAttachUnitModal('${c.id}', '${c.building_id}')">
                  <i class="fa-solid fa-plus"></i> Gán Sàn Mặt Bằng
                </button>
              ` : ''}
            </div>
          </div>

          <!-- Cột phải: Danh sách Sàn gán & File scan -->
          <div>
            <!-- Danh sách sàn gắn trong hợp đồng -->
            <div style="margin-bottom:16px;">
              <h4 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:8px;">
                <i class="fa-solid fa-layer-group"></i> Sàn Mặt Bằng Thuê (${units.length})
              </h4>
              <div style="background:#fff;border:1px solid #e2e8f0;border-radius:6px;max-height:160px;overflow-y:auto;">
                ${units.length === 0 ? '<div style="padding:16px;text-align:center;color:#94a3b8;font-size:12px;">Chưa gán mặt bằng nào vào hợp đồng.</div>' : `
                  <table class="mo-table" style="font-size:12px;">
                    <thead><tr><th>Mã sàn</th><th>Tầng</th><th>Diện tích</th><th>Thao tác</th></tr></thead>
                    <tbody>
                      ${units.map(u => `
                        <tr>
                          <td><strong>${escapeHtml(u.unit_code)}</strong></td>
                          <td>Tầng ${escapeHtml(String(u.floor_number ?? '---'))}</td>
                          <td>${(u.area_sqm ?? u.area) ? `${Number(u.area_sqm ?? u.area).toLocaleString('vi-VN')} m²` : '---'}</td>
                          <td>
                            ${(c.status === 'DRAFT' && !isContractSalesRole() && !isContractAccountantRole()) ? `
                              <button class="btn-mo-outline" style="padding:2px 6px;font-size:11px;color:#ef4444;" onclick="detachUnitFromContract('${c.id}', '${u.id}', '${escapeHtml(u.unit_code)}')" title="Gỡ sàn">
                                <i class="fa-solid fa-xmark"></i>
                              </button>
                            ` : (c.status === 'DRAFT' ? '<span style="color:#64748b;font-size:11px;">Đã gán</span>' : '<span style="color:#94a3b8;font-size:11px;">Đã khóa</span>')}
                          </td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>
                `}
              </div>
            </div>

            <!-- Danh sách tài liệu scan hợp đồng (Supabase Storage) -->
            <div>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                <h4 style="font-size:14px;font-weight:700;color:#0f172a;margin:0;">
                  <i class="fa-solid fa-file-contract"></i> File Scan & Chứng Từ Ký Kết
                </h4>
                ${(!isContractAccountantRole() && (c.status === 'DRAFT' || c.status === 'RESERVED' || !isContractSalesRole())) ? `
                  <button class="btn-mo-orange" style="padding:3px 8px;font-size:11px;" onclick="openUploadContractScanModal('${c.id}')">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload File
                  </button>
                ` : ''}
              </div>

              <div style="background:#fff;border:1px solid #e2e8f0;border-radius:6px;max-height:160px;overflow-y:auto;">
                ${files.length === 0 ? '<div style="padding:16px;text-align:center;color:#94a3b8;font-size:12px;">Chưa có tài liệu scan đính kèm.</div>' : `
                  <div style="padding:8px;display:flex;flex-direction:column;gap:6px;">
                    ${files.map(f => `
                      <div style="display:flex;justify-content:space-between;align-items:center;background:#f8fafc;padding:6px 10px;border-radius:4px;border:1px solid #e2e8f0;">
                        <span style="font-size:12px;color:#334155;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:220px;">
                          <i class="fa-solid fa-file-pdf" style="color:#ef4444;"></i> ${escapeHtml(f.file_name || 'HopDongScan.pdf')}
                        </span>
                        <button class="btn-mo-outline" style="padding:2px 8px;font-size:11px;color:#0284c7;" onclick="downloadContractScanFile('${c.id}', '${f.id}')">
                          <i class="fa-solid fa-download"></i> Tải Ký Số
                        </button>
                      </div>
                    `).join('')}
                  </div>
                `}
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // 6. Ký duyệt & Kích hoạt hợp đồng: POST /api/v1/admin/contracts/{id}/sign
    async function signContract(contractId, contractCode = '', tenantCompanyName = '') {
      if (isContractSalesRole()) {
        showMoToast('warning', 'Từ chối quyền hạn', 'Chuyên viên Sales không có thẩm quyền ký duyệt hợp đồng. Ký duyệt thuộc thẩm quyền của Ban Quản Lý (PM) hoặc Quản trị viên.');
        return;
      }

      const contract = (typeof CONTRACTS_DATA !== 'undefined' && Array.isArray(CONTRACTS_DATA))
        ? CONTRACTS_DATA.find(c => String(c.id) === String(contractId))
        : (currentViewingContract && String(currentViewingContract.id) === String(contractId) ? currentViewingContract : null);
      const code = contractCode || (contract ? (contract.contract_code || contract.contract_number) : '') || `ID: ${contractId}`;
      const tenant = tenantCompanyName || contract?.tenant?.company_name || '';
      const targetLabel = tenant ? `${code} — ${tenant}` : code;

      if (typeof moConfirmAction === 'function') {
        let issuedCreds = null;
        moConfirmAction({
          title: 'Xác Nhận Ký Duyệt Hợp Đồng',
          targetName: targetLabel,
          message: 'Xác nhận KÝ DUYỆT hợp đồng này? Hệ thống sẽ tự động kích hoạt trạng thái ACTIVE, chuyển trạng thái sàn sang LEASED và cấp tài khoản Portal cho khách thuê.',
          note: 'Lưu ý: Sau khi ký duyệt, hợp đồng sẽ chính thức có hiệu lực pháp lý và không thể chỉnh sửa thông tin căn bản.',
          confirmText: 'Ký Duyệt & Kích Hoạt',
          cancelText: 'Hủy bỏ',
          type: 'success',
          icon: 'fa-solid fa-file-signature',
          btnIcon: 'fa-solid fa-file-signature',
          action: async () => {
            const res = await fetch(`/api/v1/admin/contracts/${contractId}/sign`, {
              method: 'POST',
              headers: getAuthHeaders()
            });

            const json = await res.json();
            if (!res.ok) {
              throw new Error(json.message || 'Không thể ký hợp đồng.');
            }
            issuedCreds = json.data?.tenant_credential_issued || null;
            return json.message || 'Ký duyệt và kích hoạt hợp đồng thành công!';
          },
          onSuccess: () => {
            try {
              loadContractsList();
              if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
            } catch (e) {}
            if (currentViewingContract && String(currentViewingContract.id) === String(contractId)) {
              try {
                openContractDetailModal(contractId);
              } catch (e) {}
            }
            if (issuedCreds && issuedCreds.password) {
              showTenantCredentialModal(issuedCreds);
            }
          }
        });
        return;
      }

      if (!confirm('Xác nhận KÝ DUYỆT hợp đồng này? Hệ thống sẽ tự động kích hoạt trạng thái ACTIVE, chuyển trạng thái sàn sang LEASED và cấp tài khoản Portal cho khách thuê.')) return;

      try {
        const res = await fetch(`/api/v1/admin/contracts/${contractId}/sign`, {
          method: 'POST',
          headers: getAuthHeaders()
        });

        const json = await res.json();
        if (res.ok) {
          const creds = json.data?.tenant_credential_issued;
          if (creds && creds.password) {
            showTenantCredentialModal(creds);
          } else {
            moToast('Ký duyệt và kích hoạt hợp đồng thành công!', 'success');
          }
          loadContractsList();
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          if (currentViewingContract && currentViewingContract.id === contractId) {
            openContractDetailModal(contractId);
          }
        } else {
          moToast('Không thể ký hợp đồng: ' + (json.message || ''), 'error');
        }
      } catch (err) {
        moToast('Lỗi kết nối API khi ký hợp đồng.', 'error');
      }
    }

    function showTenantCredentialModal(creds) {
      const modal = document.getElementById('modal-tenant-credential');
      if (!modal) return;
      const compEl = document.getElementById('cred-company-name');
      const codeEl = document.getElementById('cred-tenant-code');
      const emailEl = document.getElementById('cred-email');
      const passEl = document.getElementById('cred-password');

      if (compEl) compEl.innerText = creds.company_name || 'Khách thuê';
      if (codeEl) codeEl.innerText = creds.tenant_code || '---';
      if (emailEl) emailEl.innerText = creds.login_email || creds.billing_email || '---';
      if (passEl) passEl.innerText = creds.password || '---';

      modal.style.display = 'flex';
    }

    function closeTenantCredentialModal() {
      const modal = document.getElementById('modal-tenant-credential');
      if (modal) modal.style.display = 'none';
    }

    function copyTenantPassword() {
      const pass = document.getElementById('cred-password')?.innerText;
      if (pass) {
        navigator.clipboard.writeText(pass).then(() => {
          moToast('Đã sao chép mật khẩu khách thuê: ' + pass, 'success');
        }).catch(() => {
          moNotify.fromAlert('Mật khẩu khách thuê: ' + pass);
        });
      }
    }

    window.closeTenantCredentialModal = closeTenantCredentialModal;
    window.copyTenantPassword = copyTenantPassword;

    // 7. Gán mặt bằng vào hợp đồng: POST /api/v1/admin/contracts/{id}/units
    let currentAttachContractId = null;
    async function openAttachUnitModal(contractId, buildingId) {
      if (isContractSalesRole()) {
        showMoToast('warning', 'Từ chối quyền hạn', 'Chuyên viên Sales không có quyền gán thêm mặt bằng sau khi đã lập hợp đồng. Vui lòng liên hệ PM phụ trách.');
        return;
      }
      currentAttachContractId = contractId;
      const modal = document.getElementById('modal-attach-unit');
      if (!modal) return;
      const uSelect = document.getElementById('attach-unit-select');
      uSelect.innerHTML = '<option value="">Đang tải danh sách mặt bằng trống...</option>';
      modal.style.display = 'flex';

      try {
        const res = await fetch(`/api/v1/portal/units?building_id=${buildingId}&status=AVAILABLE`, {
          method: 'GET',
          headers: getAuthHeaders()
        });
        const json = await res.json();
        const units = json.data?.data || json.data || [];
        uSelect.innerHTML = '<option value="">-- Chọn Sàn Mặt Bằng Đang Trống --</option>' +
          units.map(u => `<option value="${u.id}">${escapeHtml(u.unit_code)} - Tầng ${escapeHtml(u.floor_number || '?')} (${u.area} m² - $${u.rent_price_per_sqm || 0}/m²)</option>`).join('');
      } catch (e) {
        uSelect.innerHTML = '<option value="">Lỗi tải danh sách mặt bằng</option>';
      }
    }

    function closeAttachUnitModal() {
      const modal = document.getElementById('modal-attach-unit');
      if (modal) modal.style.display = 'none';
      currentAttachContractId = null;
    }

    async function submitAttachUnit() {
      if (!currentAttachContractId) return;
      const unitId = document.getElementById('attach-unit-select').value;
      const rentalPrice = parseFloat(document.getElementById('attach-unit-price').value) || undefined;

      if (!unitId) {
        moNotify.fromAlert('Vui lòng chọn mặt bằng cần gán.');
        return;
      }

      try {
        const res = await fetch(`/api/v1/admin/contracts/${currentAttachContractId}/units`, {
          method: 'POST',
          headers: getAuthHeaders(),
          body: JSON.stringify({
            unit_id: unitId,
            rent_price_per_sqm: rentalPrice
          })
        });

        const json = await res.json();
        if (res.ok) {
          moNotify.fromAlert('Gán mặt bằng vào hợp đồng thành công!');
          closeAttachUnitModal();
          openContractDetailModal(currentAttachContractId);
          loadContractsList();
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          moNotify.fromAlert('Lỗi gán mặt bằng: ' + (json.message || ''));
        }
      } catch (err) {
        moNotify.fromAlert('Lỗi kết nối khi gán mặt bằng.');
      }
    }

    // 8. Gỡ mặt bằng khỏi hợp đồng: DELETE /api/v1/admin/contracts/{id}/units/{unitId}
    async function detachUnitFromContract(contractId, unitId, unitCode = '') {
      if (isContractSalesRole()) {
        showMoToast('warning', 'Từ chối quyền hạn', 'Chuyên viên Sales không có quyền gỡ mặt bằng khỏi hợp đồng.');
        return;
      }

      if (typeof moConfirmAction === 'function') {
        moConfirmAction({
          title: 'Xác Nhận Gỡ Mặt Bằng',
          targetName: unitCode ? `Mặt bằng: ${unitCode}` : `Sàn ID: ${unitId}`,
          message: 'Bạn có chắc chắn muốn gỡ mặt bằng này khỏi hợp đồng?',
          note: 'Mặt bằng sau khi gỡ sẽ được trả về danh sách mặt bằng khả dụng của tòa nhà.',
          confirmText: 'Gỡ Mặt Bằng',
          cancelText: 'Hủy bỏ',
          type: 'danger',
          action: async () => {
            const res = await fetch(`/api/v1/admin/contracts/${contractId}/units/${unitId}`, {
              method: 'DELETE',
              headers: getAuthHeaders()
            });

            const json = await res.json();
            if (!res.ok) {
              throw new Error(json.message || 'Không thể gỡ mặt bằng.');
            }
            return json.message || 'Đã gỡ mặt bằng khỏi hợp đồng thành công.';
          },
          onSuccess: () => {
            openContractDetailModal(contractId);
            loadContractsList();
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          }
        });
        return;
      }

      if (!confirm('Gỡ mặt bằng này khỏi hợp đồng?')) return;

      try {
        const res = await fetch(`/api/v1/admin/contracts/${contractId}/units/${unitId}`, {
          method: 'DELETE',
          headers: getAuthHeaders()
        });

        const json = await res.json();
        if (res.ok) {
          openContractDetailModal(contractId);
          loadContractsList();
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          moToast('Không thể gỡ mặt bằng: ' + (json.message || ''), 'error');
        }
      } catch (e) {
        moToast('Lỗi kết nối khi gỡ mặt bằng.', 'error');
      }
    }

    // 9. Lập phụ lục gia hạn hợp đồng: POST /api/v1/admin/contracts/{id}/renew
    let currentRenewContractId = null;
    function openRenewContractModal(contractId, code, currentEndDate) {
      if (isContractSalesRole()) {
        showMoToast('warning', 'Từ chối quyền hạn', 'Chuyên viên Sales không có thẩm quyền gia hạn hợp đồng.');
        return;
      }
      currentRenewContractId = contractId;
      const modal = document.getElementById('modal-renew-contract');
      if (!modal) return;
      const renewCodeEl = document.getElementById('renew-contract-code');
      if (renewCodeEl) renewCodeEl.innerText = code;
      const renewDateEl = document.getElementById('renew-current-end-date');
      if (renewDateEl) renewDateEl.innerText = currentEndDate;
      modal.style.display = 'flex';
    }

    function closeRenewContractModal() {
      const modal = document.getElementById('modal-renew-contract');
      if (modal) modal.style.display = 'none';
      currentRenewContractId = null;
    }

    async function submitRenewContract() {
      if (!currentRenewContractId) return;
      const newEndDate = document.getElementById('renew-new-end-date').value;
      const newRent = parseFloat(document.getElementById('renew-new-rent').value) || undefined;
      const reason = document.getElementById('renew-notes').value.trim() || null;

      if (!newEndDate) {
        moToast('Vui lòng chọn ngày kết thúc thuê mới sau gia hạn.', 'warning');
        return;
      }

      await moWrapActionWithBusyState('btn-submit-renew-contract', 'Đang xử lý gia hạn...', async () => {
        try {
          const res = await fetch(`/api/v1/admin/contracts/${currentRenewContractId}/renew`, {
            method: 'POST',
            headers: getAuthHeaders(),
            body: JSON.stringify({
              new_end_date: newEndDate,
              new_rent_amount: newRent,
              notes: reason
            })
          });

          const json = await res.json();
          if (res.ok) {
            moToast('Lập phụ lục gia hạn hợp đồng thành công!', 'success');
            closeRenewContractModal();
            loadContractsList();
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          } else {
            moToast('Lỗi gia hạn: ' + (json.message || ''), 'error');
          }
        } catch (e) {
          moToast('Lỗi kết nối khi gia hạn hợp đồng: ' + (e.message || 'Lỗi mạng'), 'error');
        }
      });
    }

    // 10. Thanh lý hợp đồng & Trả phòng: POST /api/v1/admin/contracts/{id}/terminate
    let currentTerminateContractId = null;
    let currentTerminateDepositHeld = 0;

    function openContractHandoverModal(contractId, code) {
      if (isContractSalesRole()) {
        showMoToast('warning', 'Từ chối quyền hạn', 'Chuyên viên Sales không có thẩm quyền lập biên bản bàn giao.');
        return;
      }
      const modal = document.getElementById('modal-contract-handover');
      if (!modal) return;
      const idEl = document.getElementById('handover-contract-id');
      if (idEl) idEl.value = contractId;
      const codeEl = document.getElementById('handover-contract-code');
      if (codeEl) codeEl.value = code;
      const dateEl = document.getElementById('handover-actual-date');
      if (dateEl && !dateEl.value) dateEl.value = new Date().toISOString().slice(0, 10);
      const fileEl = document.getElementById('handover-file-input');
      if (fileEl) fileEl.value = '';
      modal.style.display = 'flex';
    }

    function recalcTerminateRefundAmount() {
      const penaltyEl = document.getElementById('terminate-penalty-amount');
      const refundEl = document.getElementById('terminate-refund-amount');
      if (!penaltyEl || !refundEl) return;
      const penalty = Math.max(0, parseFloat(penaltyEl.value) || 0);
      refundEl.value = Math.max(0, currentTerminateDepositHeld - penalty);
    }

    function openTerminateContractModal(contractId, code, depositAmount) {
      if (isContractSalesRole()) {
        showMoToast('warning', 'Từ chối quyền hạn', 'Chuyên viên Sales không có thẩm quyền thanh lý hợp đồng.');
        return;
      }
      currentTerminateContractId = contractId;
      currentTerminateDepositHeld = Number(depositAmount) || 0;
      const modal = document.getElementById('modal-terminate-contract');
      if (!modal) return;
      const termCodeEl = document.getElementById('terminate-contract-code');
      if (termCodeEl) termCodeEl.innerText = code;
      const termDepositEl = document.getElementById('terminate-deposit-held');
      if (termDepositEl) termDepositEl.innerText = `${currentTerminateDepositHeld.toLocaleString('vi-VN')} đ`;
      const dateEl = document.getElementById('terminate-date');
      if (dateEl) dateEl.value = new Date().toISOString().slice(0, 10);
      const penaltyEl = document.getElementById('terminate-penalty-amount');
      if (penaltyEl) penaltyEl.value = 0;
      const refundEl = document.getElementById('terminate-refund-amount');
      if (refundEl) refundEl.value = currentTerminateDepositHeld;
      const releaseEl = document.getElementById('terminate-release-status');
      if (releaseEl) releaseEl.value = 'AVAILABLE';
      modal.style.display = 'flex';
    }

    function closeTerminateContractModal() {
      const modal = document.getElementById('modal-terminate-contract');
      if (modal) modal.style.display = 'none';
      currentTerminateContractId = null;
      currentTerminateDepositHeld = 0;
    }

    async function submitTerminateContract() {
      if (!currentTerminateContractId) return;
      const terminationDate = document.getElementById('terminate-date')?.value;
      const refund = parseFloat(document.getElementById('terminate-refund-amount')?.value) || 0;
      const penalty = parseFloat(document.getElementById('terminate-penalty-amount')?.value) || 0;
      const reason = document.getElementById('terminate-reason')?.value?.trim() || '';
      const releaseStatus = document.getElementById('terminate-release-status')?.value || 'AVAILABLE';

      if (!terminationDate) {
        moToast('Vui lòng chọn ngày thanh lý hợp đồng.', 'warning');
        return;
      }
      if (!reason) {
        moToast('Vui lòng nhập lý do thanh lý và hiện trạng bàn giao.', 'warning');
        return;
      }

      await moWrapActionWithBusyState('btn-submit-terminate-contract', 'Đang thanh lý hợp đồng...', async () => {
        try {
          const res = await fetch(`/api/v1/admin/contracts/${currentTerminateContractId}/terminate`, {
            method: 'POST',
            headers: getAuthHeaders(),
            body: JSON.stringify({
              terminated_at: terminationDate,
              refund_deposit_amount: refund,
              penalty_deposit_amount: penalty,
              termination_note: reason,
              release_unit_status: releaseStatus
            })
          });

          const json = await res.json();
          if (res.ok) {
            moToast('Thanh lý hợp đồng thành công! Mặt bằng đã được giải phóng.', 'success');
            closeTerminateContractModal();
            loadContractsList();
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          } else {
            moToast('Lỗi thanh lý: ' + (json.message || ''), 'error');
          }
        } catch (e) {
          moToast('Lỗi kết nối khi thanh lý hợp đồng: ' + (e.message || 'Lỗi mạng'), 'error');
        }
      });
    }

    // 11. Tải lên file scan hợp đồng: POST /api/v1/admin/contracts/{id}/upload-files
    let currentUploadContractId = null;
    function openUploadContractScanModal(contractId) {
      currentUploadContractId = contractId;
      const modal = document.getElementById('modal-upload-contract-scan');
      if (!modal) return;
      document.getElementById('form-upload-contract-scan')?.reset();
      modal.style.display = 'flex';
    }

    function closeUploadContractScanModal() {
      const modal = document.getElementById('modal-upload-contract-scan');
      if (modal) modal.style.display = 'none';
      currentUploadContractId = null;
    }

    async function submitUploadContractScan(e) {
      if (e) e.preventDefault();
      if (!currentUploadContractId) return;

      const fileInput = document.getElementById('contract-scan-file-input');
      if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        moNotify.fromAlert('Vui lòng chọn file scan hợp đồng (PDF, tối đa 20MB).');
        return;
      }

      const formData = new FormData();
      for (let i = 0; i < fileInput.files.length; i++) {
        formData.append('files[]', fileInput.files[i]);
      }

      try {
        const res = await fetch(`/api/v1/admin/contracts/${currentUploadContractId}/upload-files`, {
          method: 'POST',
          headers: getAuthHeaders(true),
          body: formData
        });

        const json = await res.json();
        if (res.ok) {
          moToast('Tải lên tài liệu chứng từ hợp đồng thành công!', 'success');
          closeUploadContractScanModal();
          openContractDetailModal(currentUploadContractId);
        } else {
          moToast('Lỗi tải file: ' + (json.message || ''), 'error');
        }
      } catch (err) {
        moNotify.fromAlert('Lỗi kết nối tải file scan.');
      }
    }

    // 12. Tải link ký số file scan hợp đồng: GET /api/v1/admin/contracts/{id}/files/{fileId}/download
    async function downloadContractScanFile(contractId, fileId) {
      try {
        const res = await fetch(`/api/v1/admin/contracts/${contractId}/files/${fileId}/download`, {
          method: 'GET',
          headers: getAuthHeaders()
        });

        const json = await res.json();
        if (res.ok && json.data?.download_url) {
          window.open(json.data.download_url, '_blank');
        } else {
          moNotify.fromAlert('Không thể lấy link tải file scan: ' + (json.message || ''));
        }
      } catch (e) {
        moNotify.fromAlert('Lỗi kết nối tải file.');
      }
    }

    // 13. Xóa hợp đồng nháp: DELETE /api/v1/admin/contracts/{id}
    async function deleteContract(contractId, contractCode = '', tenantCompanyName = '') {
      const contract = (typeof CONTRACTS_DATA !== 'undefined' && Array.isArray(CONTRACTS_DATA))
        ? CONTRACTS_DATA.find(c => String(c.id) === String(contractId))
        : (currentViewingContract && String(currentViewingContract.id) === String(contractId) ? currentViewingContract : null);
      const code = contractCode || (contract ? (contract.contract_code || contract.contract_number) : '') || `ID: ${contractId}`;
      const tenant = tenantCompanyName || contract?.tenant?.company_name || '';
      const targetLabel = tenant ? `${code} — ${tenant}` : code;

      if (typeof moConfirmAction === 'function') {
        moConfirmAction({
          title: 'Xác Nhận Xóa Bản Hợp Đồng',
          targetName: targetLabel,
          message: 'Bạn có chắc chắn muốn xóa bản hợp đồng dự thảo này khỏi hệ thống? Thao tác này không thể hoàn tác.',
          note: 'Chỉ các hợp đồng ở trạng thái DRAFT hoặc RESERVED mới có thể bị xóa hoàn toàn khỏi hệ thống.',
          confirmText: 'Xóa Hợp Đồng',
          cancelText: 'Hủy bỏ',
          type: 'danger',
          action: async () => {
            const res = await fetch(`/api/v1/admin/contracts/${contractId}`, {
              method: 'DELETE',
              headers: getAuthHeaders()
            });

            const json = await res.json();
            if (!res.ok) {
              throw new Error(json.message || 'Lỗi khi xóa hợp đồng.');
            }
            return (json.message || 'Đã xóa bản dự thảo hợp đồng thành công.').replace(/bản nháp|hợp đồng nháp/gi, 'bản dự thảo');
          },
          onSuccess: () => {
            loadContractsList();
            if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
          }
        });
        return;
      }

      if (!confirm('Bạn có chắc chắn muốn xóa bản hợp đồng dự thảo này khỏi hệ thống? Thao tác này không thể hoàn tác.')) return;

      try {
        const res = await fetch(`/api/v1/admin/contracts/${contractId}`, {
          method: 'DELETE',
          headers: getAuthHeaders()
        });

        const json = await res.json();
        if (res.ok) {
          moToast('Xóa bản dự thảo hợp đồng thành công.', 'success');
          loadContractsList();
          if (typeof moNotify !== 'undefined' && typeof moNotify.refreshSidebar === 'function') moNotify.refreshSidebar();
        } else {
          moToast(json.message || 'Lỗi khi xóa hợp đồng.', 'error');
        }
      } catch (e) {
        moToast('Lỗi kết nối máy chủ khi xóa hợp đồng.', 'error');
      }
    }

    // 14. Phân hệ Khách thuê Portal (Tenant Workspace): GET /api/v1/tenant/contracts & profile
    async function loadTenantWorkspaceContracts() {
      const container = document.getElementById('tenant-workspace-contracts-container');
      if (!container) return;

      container.innerHTML = '<div style="text-align:center;padding:30px;color:#94a3b8;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải hợp đồng của doanh nghiệp bạn từ API...</div>';

      try {
        const authUserStr = localStorage.getItem('auth_user');
        let authUser = null;
        try { if (authUserStr) authUser = JSON.parse(authUserStr); } catch (e) {}

        const headers = getAuthHeaders();
        if (authUser?.id) {
          headers['X-Tenant-Id'] = authUser.id;
        }

        const res = await fetch('/api/v1/tenant/contracts', {
          method: 'GET',
          headers: headers
        });

        if (res.status === 401) {
          container.innerHTML = '<div style="text-align:center;color:#64748b;padding:32px;"><i class="fa-regular fa-building" style="font-size:26px;display:block;margin-bottom:8px;color:#94a3b8;"></i>Chưa có hợp đồng thuê nào được kích hoạt cho tài khoản này.</div>';
          return;
        }

        const json = await res.json();
        const contracts = json.data?.data || json.data || [];
        if (contracts.length === 0) {
          container.innerHTML = '<div style="text-align:center;color:#94a3b8;padding:32px;">Doanh nghiệp của bạn hiện chưa có hợp đồng thuê nào trong hệ thống.</div>';
          return;
        }

        container.innerHTML = contracts.map(c => {
          const contractCode = c.contract_code || c.contract_number || '---';
          const rentDisplay = c.formatted_monthly_rent || '---';
          return `
          <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <div>
                <span style="font-size:12px;color:#64748b;">Mã Hợp Đồng:</span>
                <strong style="color:var(--mo-primary);font-size:16px;font-family:monospace;margin-left:6px;">${escapeHtml(contractCode)}</strong>
              </div>
              <div>${getContractStatusBadge(c.status)}</div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:14px;background:#f8fafc;padding:14px;border-radius:8px;font-size:13px;">
              <div><strong>Tòa nhà:</strong> ${escapeHtml(c.building?.name || '---')}</div>
              <div><strong>Thời hạn:</strong> ${escapeHtml(c.formatted_period || '')}</div>
              <div><strong>Tiền thuê:</strong> <span style="color:#ea580c;font-weight:700;">${escapeHtml(rentDisplay)}</span></div>
            </div>
            <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;">
              <span style="font-size:12px;color:#64748b;">
                Sàn thuê: ${(c.units || []).map(u => `<strong>${escapeHtml(u.unit_code)}</strong> (${escapeHtml(u.formatted_area || '')})`).join(', ') || `${Number(c.total_leased_area_sqm || 0).toLocaleString('vi-VN')} m²`}
              </span>
              <button class="btn-mo-primary" style="padding:6px 14px;font-size:12px;" onclick="openTenantContractDetail('${c.id}')">
                <i class="fa-solid fa-file-contract"></i> Xem Chi Tiết Điều Khoản & File Scan
              </button>
            </div>
          </div>
        `}).join('');
      } catch (err) {
        container.innerHTML = '<div style="color:#ef4444;text-align:center;padding:20px;">Lỗi kết nối tải hợp đồng khách thuê.</div>';
      }
    }

    // Xem chi tiết hợp đồng từ phía Cổng Khách Thuê: GET /api/v1/tenant/contracts/{id}
    async function openTenantContractDetail(contractId) {
      const modal = document.getElementById('modal-contract-detail');
      if (!modal) return;
      modal.style.display = 'flex';

      const container = document.getElementById('contract-detail-content');
      container.innerHTML = '<div style="text-align:center;padding:40px;color:#94a3b8;"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải chi tiết hợp đồng...</div>';

      try {
        const res = await fetch(`/api/v1/tenant/contracts/${contractId}`, {
          method: 'GET',
          headers: getAuthHeaders()
        });
        const json = await res.json();
        if (res.ok) {
          renderContractDetailView(json.data);
        } else {
          container.innerHTML = `<div style="color:#ef4444;text-align:center;">Lỗi: ${escapeHtml(json.message || '')}</div>`;
        }
      } catch (e) {
        container.innerHTML = '<div style="color:#ef4444;text-align:center;">Lỗi kết nối API hợp đồng khách thuê.</div>';
      }
    }

    function doContractSearch() {
      const inp = document.getElementById('contract-search-input');
      handleContractSearch(inp ? inp.value : '');
    }

    function handleContractSearch(val) {
      currentContractSearch = val.trim();
      loadContractsList();
    }

    function handleContractStatusFilter(status) {
      currentContractStatus = status;
      const sel = document.getElementById('contract-status-select');
      if (sel && sel.value !== status) sel.value = status;
      document.querySelectorAll('.contract-status-btn').forEach(b => {
        b.classList.remove('active');
        if (b.getAttribute('data-status') === status) b.classList.add('active');
      });
      loadContractsList();
    }

    function resetContractFilters() {
      const inp = document.getElementById('contract-search-input');
      if (inp) inp.value = '';
      const clrBtn = document.getElementById('btn-clear-contract-search');
      if (clrBtn) clrBtn.style.display = 'none';
      const sel = document.getElementById('contract-status-select');
      if (sel) sel.value = 'ALL';
      currentContractSearch = '';
      currentContractStatus = 'ALL';
      document.querySelectorAll('.contract-status-btn').forEach(b => {
        b.classList.remove('active');
        if (b.getAttribute('data-status') === 'ALL') b.classList.add('active');
      });
      loadContractsList();
    }

    window.handleContractStatusFilter = handleContractStatusFilter;
    window.resetContractFilters = resetContractFilters;

    document.addEventListener('DOMContentLoaded', function () {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('open_create') === '1' || urlParams.get('create_contract') === '1') {
        const pTenant = urlParams.get('tenant_id');
        const pBuilding = urlParams.get('building_id');
        const pUnit = urlParams.get('unit_id');
        const pLead = urlParams.get('lead_id');
        setTimeout(() => {
          openCreateContractModal(pTenant, pBuilding, pUnit, pLead);
        }, 300);
      }
    });
