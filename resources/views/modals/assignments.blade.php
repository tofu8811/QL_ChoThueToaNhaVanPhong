<!-- ==========================================================================
     MODULE 5: BUILDING ASSIGNMENT MODALS (ENDPOINTS 92 - 98)
     ========================================================================== -->

<!-- MODAL CHÍNH: PHÂN CÔNG NHÂN SỰ PHỤ TRÁCH TÒA NHÀ (API 92 - 98) -->
<div id="modal-building-assignments" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-content mo-modal-dialog--xl">
    <!-- Header Modal -->
    <div class="mo-modal-head--dark-navy">
      <div>
        <div class="mba-head-title-row">
          <span class="mba-head-tag">PHÂN CÔNG VẬN HÀNH</span>
          <h3 class="mba-head-h3">
            <i class="fa-solid fa-users-gear mba-head-icon"></i> Phân Công Đội Ngũ Nhân Sự Phụ Trách
          </h3>
        </div>
        <p class="mba-head-sub">
          Tòa nhà: <strong id="mba-bld-name" class="mba-bld-name">---</strong> • Mã cao ốc: <span id="mba-bld-code" class="mba-bld-code">---</span>
        </p>
      </div>
      <button type="button" class="mo-modal-close-btn--circle" onclick="closeModal('modal-building-assignments')">&times;</button>
    </div>

    <!-- Body Modal -->
    <div class="mo-modal-body--24">
      <!-- Tab Navigation bên trong Modal -->
      <div class="mba-tabs-bar">
        <button type="button" id="mba-tab-btn-sales" class="mba-tab-btn mba-tab-btn-styled active" onclick="switchMbaTab('sales')">
          <i class="fa-solid fa-user-tie"></i> 1. Sales Nhận Lead
          <span id="mba-badge-sales" class="mba-tab-badge mba-tab-badge--active">0</span>
        </button>
        <button type="button" id="mba-tab-btn-pm" class="mba-tab-btn mba-tab-btn-styled" onclick="switchMbaTab('pm')">
          <i class="fa-solid fa-helmet-safety"></i> 2. Ban Quản Lý (PM)
          <span id="mba-badge-pm" class="mba-tab-badge">0</span>
        </button>
        <button type="button" id="mba-tab-btn-acc" class="mba-tab-btn mba-tab-btn-styled" onclick="switchMbaTab('acc')">
          <i class="fa-solid fa-calculator"></i> 3. Kế Toán Công Nợ
          <span id="mba-badge-acc" class="mba-tab-badge">0</span>
        </button>
      </div>

      <!-- TAB PANEL 1: SALES NHẬN LEAD -->
      <div id="mba-panel-sales" class="mba-panel">
        <div class="mba-banner mba-banner--sales">
          <div>
            <h4 class="mba-banner-title mba-banner-title--sales">Gán Thêm Nhân Viên Sales Vào Tòa Nhà</h4>
            <p class="mba-banner-sub mba-banner-sub--sales">Sales được gán sẽ có quyền xem tòa nhà này và tự động nhận Lead khách có nhu cầu thuê.</p>
          </div>
          <button type="button" class="btn-mo-primary mba-action-btn mba-action-btn--sales" onclick="openAssignBuildingSalesModal()">
            <i class="fa-solid fa-user-plus"></i> + Thêm Nhân Viên Sales
          </button>
        </div>

        <div class="table-responsive mba-table-wrap">
          <table class="mo-table mba-table">
            <thead>
              <tr>
                <th>Mã Sales</th>
                <th>Họ Và Tên</th>
                <th>Email / Điện Thoại</th>
                <th>Hạn Mức Lead</th>
                <th>Trạng Thái</th>
                <th>Thời Điểm Gán</th>
                <th class="mba-th-right">Thao Tác</th>
              </tr>
            </thead>
            <tbody id="mba-tbody-sales">
              <tr><td colspan="7" class="mba-table-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang nạp danh sách Sales phụ trách...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB PANEL 2: BAN QUẢN LÝ (PM) -->
      <div id="mba-panel-pm" class="mba-panel" style="display:none;">
        <div class="mba-banner mba-banner--pm">
          <div>
            <h4 id="mba-title-pm" class="mba-banner-title mba-banner-title--pm">Gán Ban Quản Lý (PM) Vào Tòa Nhà</h4>
            <p id="mba-sub-pm" class="mba-banner-sub mba-banner-sub--pm">Nhân viên BQL phụ trách trực tiếp xử lý sự cố kỹ thuật, phê duyệt thi công và nghiệm thu bảo trì.</p>
          </div>
          <button type="button" id="mba-btn-add-pm" class="btn-mo-orange mba-action-btn mba-action-btn--pm" onclick="openAssignPmModal()">
            <i class="fa-solid fa-helmet-safety"></i> + Thêm Nhân Sự BQL
          </button>
        </div>

        <div class="table-responsive mba-table-wrap">
          <table class="mo-table mba-table">
            <thead>
              <tr>
                <th>Mã PM</th>
                <th>Họ Và Tên</th>
                <th>Hotline Khẩn Cấp</th>
                <th>Bộ Phận</th>
                <th>Trạng Thái</th>
                <th>Thời Điểm Gán</th>
                <th id="mba-th-pm-action" class="mba-th-right">Thao Tác</th>
              </tr>
            </thead>
            <tbody id="mba-tbody-pm">
              <tr><td colspan="7" class="mba-table-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang nạp danh sách BQL phụ trách...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB PANEL 3: KẾ TOÁN CÔNG NỢ -->
      <div id="mba-panel-acc" class="mba-panel" style="display:none;">
        <div class="mba-banner mba-banner--acc">
          <div>
            <h4 id="mba-title-acc" class="mba-banner-title mba-banner-title--acc">Gán Kế Toán Theo Dõi Công Nợ</h4>
            <p id="mba-sub-acc" class="mba-banner-sub mba-banner-sub--acc">Kế toán phụ trách lập phiếu thu (Debit Note), gửi thông báo thanh toán và đối soát tiền thuê hàng tháng.</p>
          </div>
          <button type="button" id="mba-btn-add-acc" class="btn-mo-primary mba-action-btn mba-action-btn--acc" onclick="openAssignAccountantModal()">
            <i class="fa-solid fa-calculator"></i> + Thêm Kế Toán Phụ Trách
          </button>
        </div>

        <div class="table-responsive mba-table-wrap">
          <table class="mo-table mba-table">
            <thead>
              <tr>
                <th>Mã Kế Toán</th>
                <th>Họ Và Tên</th>
                <th>Email / Điện Thoại</th>
                <th>Quyền Duyệt Điều Chỉnh</th>
                <th>Trạng Thái</th>
                <th>Thời Điểm Gán</th>
                <th id="mba-th-acc-action" class="mba-th-right">Thao Tác</th>
              </tr>
            </thead>
            <tbody id="mba-tbody-acc">
              <tr><td colspan="7" class="mba-table-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang nạp danh sách Kế toán phụ trách...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Footer Modal -->
    <div class="mo-modal-foot-bar">
      <span class="mo-modal-foot-note">
        <i class="fa-solid fa-shield-halved mo-modal-foot-note-icon"></i> Phân công nhân sự chịu trách nhiệm trực tiếp theo từng tòa nhà văn phòng.
      </span>
      <button type="button" class="btn-mo-outline mo-modal-foot-close" onclick="closeModal('modal-building-assignments')">
        Đóng Cửa Sổ
      </button>
    </div>
  </div>
</div>

<!-- ==========================================================================
     SUB-MODALS GÁN TỪNG NHÂN SỰ
     ========================================================================== -->

    <!-- MODAL GÁN SALES VÀO TÒA NHÀ (API 93) -->
    <div id="modal-assign-sales" class="mo-modal mo-modal-overlay--sub">
      <div class="mo-modal-content mo-modal-dialog--540">
        <div class="mo-modal-header mo-modal-head--gradient-blue">
          <div>
            <h3 class="mo-modal-title--lg">
              <i class="fa-solid fa-user-plus"></i> Phân Công Nhân Viên Sales Vào Tòa Nhà
            </h3>
            <span class="mo-modal-subtitle" id="assign-sales-modal-building-name">Tòa nhà: ---</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('modal-assign-sales')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22">
          <form id="form-assign-sales" onsubmit="handleAssignSalesSubmit(event)">
            <input type="hidden" id="assign-sales-building-id" value="">

            <div class="mo-form-group--xl">
              <label class="mo-form-label--13">
                Chọn nhân viên Sales để phân công <span class="mo-req">*</span>:
              </label>
              <div id="assign-sales-checkboxes-container" class="building-select-grid mba-checkbox-grid">
                <span class="mba-loading-text"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách Sales...</span>
              </div>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('modal-assign-sales')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-assign-sales" class="btn-mo-orange">
                <i class="fa-solid fa-check"></i> Xác Nhận Phân Công Sales
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- MODAL GÁN BAN QUẢN LÝ (PM) VÀO TÒA NHÀ (API 95) -->
    <div id="modal-assign-pm" class="mo-modal mo-modal-overlay--sub">
      <div class="mo-modal-content mo-modal-dialog--500">
        <div class="mo-modal-header mo-modal-head--gradient-amber">
          <div>
            <h3 class="mo-modal-title--lg">
              <i class="fa-solid fa-helmet-safety"></i> Gán Ban Quản Lý (PM) Vào Tòa Nhà
            </h3>
            <span class="mo-modal-subtitle" id="assign-pm-modal-building-name">Tòa nhà: ---</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('modal-assign-pm')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22">
          <form id="form-assign-pm" onsubmit="handleAssignPmSubmit(event)">
            <input type="hidden" id="assign-pm-building-id" value="">

            <div class="mo-form-group--xl">
              <label class="mo-form-label--13">
                Chọn nhân sự Ban Quản Lý <span class="mo-req">*</span>:
              </label>
              <select id="assign-pm-select" required class="form-control mo-select-control">
                <option value="">-- Đang tải danh sách PM... --</option>
              </select>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('modal-assign-pm')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-assign-pm" class="btn-mo-orange btn-assign-pm-submit">
                <i class="fa-solid fa-check"></i> Xác Nhận Gán BQL
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- MODAL GÁN KẾ TOÁN VÀO TÒA NHÀ (API 97) -->
    <div id="modal-assign-accountant" class="mo-modal mo-modal-overlay--sub">
      <div class="mo-modal-content mo-modal-dialog--540">
        <div class="mo-modal-header mo-modal-head--gradient-emerald">
          <div>
            <h3 class="mo-modal-title--lg">
              <i class="fa-solid fa-calculator"></i> Gán Kế Toán Phụ Trách Tòa Nhà
            </h3>
            <span class="mo-modal-subtitle" id="assign-acc-modal-building-name">Tòa nhà: ---</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('modal-assign-accountant')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22">
          <form id="form-assign-accountant" onsubmit="handleAssignAccountantSubmit(event)">
            <input type="hidden" id="assign-acc-building-id" value="">

            <div class="mo-form-group--xl">
              <label class="mo-form-label--13">
                Chọn nhân viên Kế toán phụ trách theo dõi công nợ <span class="mo-req">*</span>:
              </label>
              <div id="assign-acc-checkboxes-container" class="building-select-grid mba-checkbox-grid">
                <span class="mba-loading-text"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách Kế toán...</span>
              </div>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('modal-assign-accountant')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-assign-acc" class="btn-mo-orange btn-assign-acc-submit">
                <i class="fa-solid fa-check"></i> Xác Nhận Gán Kế Toán
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
