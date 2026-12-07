<!-- TAB: QUẢN TRỊ NHÂN SỰ & PHÂN QUYỀN -->
          <div id="tab-admin-staff" class="filament-tab-pane" style="display:none;">
            <div class="filament-card bms-staff-card">
              <div class="bms-staff-head-row">
                <div>
                  <h3 class="bms-staff-title">
                    <i class="fa-solid fa-users-gear bms-kpi-number--blue"></i> Quản Trị Danh Mục Nhân Sự & Phân Quyền
                  </h3>
                  <p class="bms-staff-subtitle">
                    Quản lý danh sách tài khoản và phân công nhiệm vụ: Quản trị viên, Nhân viên Sales và Ban Quản lý (PM).
                  </p>
                </div>
                <div>
                  <button class="btn-mo-outline bms-staff-refresh-btn" onclick="reloadCurrentStaffTab()">
                    <i class="fa-solid fa-rotate"></i> Làm Mới Dữ Liệu
                  </button>
                </div>
              </div>

              <!-- Thanh chuyển đổi 4 nhóm nhân sự (Sub-tabs) -->
              <div class="staff-subtab-bar bms-staff-subtab-bar">
                <button class="staff-subtab-btn active" id="btn-subtab-admins" onclick="switchStaffSubTab('admins', this)">
                  <i class="fa-solid fa-shield-halved bms-staff-subtab-icon--red"></i> Quản Trị Viên (Admins)
                  <span class="badge-pill" id="badge-count-admins">{{ count($serverStaff['admins'] ?? []) ?: 2 }}</span>
                </button>
                <button class="staff-subtab-btn" id="btn-subtab-sales" onclick="switchStaffSubTab('sales', this)">
                  <i class="fa-solid fa-user-tie bms-staff-subtab-icon--blue"></i> Nhân Viên Sales
                  <span class="badge-pill" id="badge-count-sales">{{ count($serverStaff['sales'] ?? []) ?: 3 }}</span>
                </button>
                <button class="staff-subtab-btn" id="btn-subtab-pm" onclick="switchStaffSubTab('pm', this)">
                  <i class="fa-solid fa-helmet-safety bms-staff-subtab-icon--amber"></i> Ban Quản Lý (PM)
                  <span class="badge-pill" id="badge-count-pm">{{ count($serverStaff['pm'] ?? []) ?: 3 }}</span>
                </button>
                <button class="staff-subtab-btn" id="btn-subtab-accountants" style="display:none;" onclick="switchStaffSubTab('accountants', this)">
                  <i class="fa-solid fa-calculator bms-staff-subtab-icon--emerald"></i> Kế Toán
                  <span class="badge-pill" id="badge-count-accountants">{{ count($serverStaff['accountants'] ?? []) ?: 2 }}</span>
                </button>

                <button class="staff-subtab-btn" id="btn-subtab-assignments" onclick="switchStaffSubTab('assignments', this)">
                  <i class="fa-solid fa-building-user bms-staff-subtab-icon--indigo"></i> Phân Công Theo Tòa Nhà
                  <span class="badge-pill" id="badge-count-assignments"><i class="fa-solid fa-building bms-staff-badge-icon"></i></span>
                </button>

              </div>
            </div>

  @include('bms.tabs.staff-rbac.panel-admins')
  @include('bms.tabs.staff-rbac.panel-sales')
  @include('bms.tabs.staff-rbac.panel-pm')
  @include('bms.tabs.staff-rbac.panel-accountants')
  @include('bms.tabs.staff-rbac.panel-assignments')
</div>
