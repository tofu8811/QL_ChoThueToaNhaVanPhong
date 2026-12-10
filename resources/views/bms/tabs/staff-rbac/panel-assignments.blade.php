<!-- SUBPANEL 5: PHÂN CÔNG TÒA NHÀ -->
            <div id="subpanel-staff-assignments" class="staff-subpanel" style="display:none;">
              <!-- Card chọn tòa nhà -->
              <div class="filament-card bms-staff-assign-picker-card">
                <div class="bms-staff-assign-picker-row">
                  <div class="bms-staff-assign-left">
                    <div class="bms-staff-assign-icon-box">
                      <i class="fa-solid fa-city"></i>
                    </div>
                    <div class="bms-staff-assign-select-col">
                      <label class="bms-staff-assign-label">
                        Chọn Tòa Nhà Để Phân Công Nhân Sự
                      </label>
                      <div id="assignment-building-picker" class="bms-staff-assign-picker">
                        <select id="select-assignment-building" style="display:none;" onchange="onBuildingAssignmentChange(this.value)">
                          <option value="">-- Đang tải danh sách tòa nhà... --</option>
                        </select>
                        <button type="button" id="assignment-building-trigger" class="bms-staff-assign-trigger" onclick="toggleAssignmentBuildingDropdown(event)">
                          <span id="assignment-building-trigger-label" class="bms-staff-assign-trigger-lbl">-- Đang tải danh sách tòa nhà... --</span>
                          <i id="assignment-building-chevron" class="fa-solid fa-chevron-down bms-staff-assign-chevron"></i>
                        </button>
                        <div id="assignment-building-dropdown" class="bms-staff-assign-dropdown" style="display:none;">
                          <div class="bms-staff-assign-dd-head">
                            <div class="bms-staff-assign-dd-search-wrap">
                              <i class="fa-solid fa-magnifying-glass bms-staff-assign-dd-search-icon"></i>
                              <input type="text" id="assignment-building-search" class="bms-staff-assign-dd-search-input" placeholder="Gõ tên, mã tòa nhà hoặc quận để tìm..." autocomplete="off" oninput="filterAssignmentBuildingOptions(this.value)" onclick="event.stopPropagation()" onkeydown="if(event.key==='Escape'){closeAssignmentBuildingDropdown();}">
                            </div>
                          </div>
                          <div id="assignment-building-options" class="bms-staff-assign-dd-options"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="bms-staff-assign-reload-wrap">
                    <button class="btn-mo-outline bms-staff-assign-reload-btn" onclick="reloadBuildingAssignments()">
                      <i class="fa-solid fa-rotate"></i> Tải Lại Phân Công
                    </button>
                  </div>
                </div>

                <!-- Box tóm tắt thông tin tòa nhà -->
                <div id="box-assignment-building-info" class="bms-staff-assign-info-box" style="display:none;">
                  <div><strong>Mã tòa nhà:</strong> <span id="info-bld-code" class="bms-staff-email-mono">---</span></div>
                  <div><strong>Tên tòa nhà:</strong> <span id="info-bld-name" class="bms-staff-assign-info-name">---</span></div>
                  <div><strong>Địa chỉ:</strong> <span id="info-bld-address">---</span></div>
                  <div><strong>Hạng:</strong> <span id="info-bld-grade" class="badge-filament info">---</span></div>
                </div>
              </div>

              <!-- KHỐI 1: SALES PHỤ TRÁCH TÒA NHÀ -->
              <div class="filament-card bms-staff-card--lg">
                <div class="bms-staff-toolbar">
                  <div>
                    <h4 class="bms-staff-assign-h4 bms-staff-assign-h4--sales">
                      <i class="fa-solid fa-user-tie bms-kpi-number--blue"></i> 1. Đội Ngũ Sales Phụ Trách Kinh Doanh & Tiếp Nhận Lead
                    </h4>
                    <p class="bms-staff-assign-p">Nhân viên Sales phụ trách tiếp nhận Leads khách thuê có nhu cầu tại tòa nhà này.</p>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-assign-btn" onclick="openAssignBuildingSalesModal()">
                      <i class="fa-solid fa-user-plus"></i> Phân Công Sales Vào Tòa Nhà
                    </button>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="filament-table">
                    <thead>
                      <tr>
                        <th>Mã NV</th>
                        <th>Họ Và Tên</th>
                        <th>Email / Điện Thoại</th>
                        <th>Hạn Mức Leads</th>
                        <th>Trạng Thái</th>
                        <th>Thời Điểm Phân Công</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-building-assigned-sales">
                      <tr><td colspan="7" class="bms-staff-empty-td">Vui lòng chọn tòa nhà để xem danh sách Sales phụ trách.</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- KHỐI 2: BAN QUẢN LÝ TÒA NHÀ -->
              <div class="filament-card bms-staff-card--lg">
                <div class="bms-staff-toolbar">
                  <div>
                    <h4 class="bms-staff-assign-h4 bms-staff-assign-h4--pm">
                      <i class="fa-solid fa-helmet-safety bms-staff-subtab-icon--amber"></i> 2. Ban Quản Lý & Kỹ Thuật Tòa Nhà (Property Managers)
                    </h4>
                    <p class="bms-staff-assign-p">Đội ngũ kỹ thuật, an ninh trực tiếp tiếp nhận và xử lý sự cố bảo trì tại tòa nhà.</p>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-assign-btn bms-staff-assign-btn--pm" onclick="openAssignPmModal()">
                      <i class="fa-solid fa-user-shield"></i> Gán Ban Quản Lý Vào Tòa Nhà
                    </button>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="filament-table">
                    <thead>
                      <tr>
                        <th>Mã BQL</th>
                        <th>Họ Và Tên</th>
                        <th>Hotline Khẩn Cấp</th>
                        <th>Bộ Phận Chuyên Trách</th>
                        <th>Trạng Thái</th>
                        <th>Thời Điểm Phân Công</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-building-assigned-pm">
                      <tr><td colspan="7" class="bms-staff-empty-td">Vui lòng chọn tòa nhà để xem danh sách BQL phụ trách.</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- KHỐI 3: KẾ TOÁN CÔNG NỢ TÒA NHÀ -->
              <div class="filament-card bms-staff-card--lg">
                <div class="bms-staff-toolbar">
                  <div>
                    <h4 class="bms-staff-assign-h4 bms-staff-assign-h4--acc">
                      <i class="fa-solid fa-calculator bms-staff-subtab-icon--emerald"></i> 3. Bộ Phận Kế Toán Phụ Trách Công Nợ & Thu Cước
                    </h4>
                    <p class="bms-staff-assign-p">Kế toán phụ trách lập phiếu thu cước, xuất Debit Note và theo dõi công nợ khách thuê.</p>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-assign-btn bms-staff-assign-btn--acc" onclick="openAssignAccountantModal()">
                      <i class="fa-solid fa-file-invoice-dollar"></i> Gán Kế Toán Vào Tòa Nhà
                    </button>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="filament-table">
                    <thead>
                      <tr>
                        <th>Mã KT</th>
                        <th>Họ Và Tên</th>
                        <th>Email / Điện Thoại</th>
                        <th>Quyền Duyệt Điều Chỉnh</th>
                        <th>Trạng Thái</th>
                        <th>Thời Điểm Phân Công</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-building-assigned-accountants">
                      <tr><td colspan="7" class="bms-staff-empty-td">Vui lòng chọn tòa nhà để xem danh sách Kế toán phụ trách.</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>
