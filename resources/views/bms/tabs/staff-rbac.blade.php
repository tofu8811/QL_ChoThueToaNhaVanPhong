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

            <!-- SUBPANEL 1: QUẢN TRỊ VIÊN (ADMINS) -->
            <div id="subpanel-staff-admins" class="staff-subpanel">
              <div class="filament-card bms-staff-card">
                <div class="bms-staff-toolbar">
                  <div class="bms-staff-filters">
                    <div class="bms-staff-search-wrap">
                      <i class="fa-solid fa-magnifying-glass bms-staff-search-icon"></i>
                      <input type="text" id="filter-admin-keyword" placeholder="Tìm theo tên, email, SĐT..." class="form-control bms-staff-search-input" oninput="toggleSearchClearBtn(this)" onkeyup="if(event.key==='Enter') loadStaffAdmins(1)">
                      <button type="button" class="bms-search-clear-btn" id="btn-clear-filter-admin" onclick="handleClearSearchInput('filter-admin-keyword', () => loadStaffAdmins(1))" title="Xóa tìm kiếm">
                        <i class="fa-solid fa-xmark"></i>
                      </button>
                    </div>
                    <select id="filter-admin-status" class="form-control bms-staff-select bms-staff-select--w150" onchange="loadStaffAdmins(1)">
                      <option value="">-- Trạng thái --</option>
                      <option value="ACTIVE">Hoạt động</option>
                      <option value="LOCKED">Đã khóa</option>
                      <option value="PENDING">Chờ duyệt</option>
                    </select>
                    <button class="btn-mo-primary bms-staff-filter-btn" onclick="loadStaffAdmins(1)">
                      <i class="fa-solid fa-filter"></i> Lọc
                    </button>
                    <button type="button" class="btn-mo-outline bms-staff-reset-btn" onclick="resetStaffAdminFilters()" title="Đặt lại bộ lọc">
                      <i class="fa-solid fa-rotate-left"></i> Đặt lại
                    </button>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-add-btn" onclick="openCreateAdminModal()">
                      <i class="fa-solid fa-user-plus"></i> Thêm Admin Mới
                    </button>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="filament-table">
                    <thead>
                      <tr>
                        <th>Họ Và Tên</th>
                        <th>Email / Tài Khoản</th>
                        <th>Số Điện Thoại</th>
                        <th>Cấp Bậc</th>
                        <th>Trạng Thái</th>
                        <th>Ngày Tạo</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-staff-admins">
                      @forelse($serverStaff['admins'] ?? [] as $a)
                        @php
                          $isSuper = (bool)($a->is_super_admin ?? false);
                          $statusClass = ($a->status === 'ACTIVE') ? 'success' : (($a->status === 'LOCKED') ? 'danger' : 'warning');
                          $statusText = ($a->status === 'ACTIVE') ? 'Hoạt động' : (($a->status === 'LOCKED') ? 'Đã khóa' : 'Chờ kích hoạt');
                          $createdDate = $a->created_at ? $a->created_at->format('d/m/Y') : '---';
                        @endphp
                        <tr>
                          <td>
                            <div class="bms-staff-user-cell">
                              <div class="bms-staff-avatar {{ $isSuper ? 'bms-staff-avatar--super' : '' }}">
                                AD
                              </div>
                              <div>
                                <strong class="bms-staff-name-strong">{{ str_ireplace('Super Admin', 'Admin', $a->full_name ?? $a->name ?? '---') }}</strong>
                              </div>
                            </div>
                          </td>
                          <td><span class="bms-staff-email-mono">{{ $a->email }}</span></td>
                          <td>{{ $a->phone ?? '---' }}</td>
                          <td>
                            @if($isSuper)
                              <span class="staff-badge-super"><i class="fa-solid fa-crown"></i> Admin</span>
                            @else
                              <span class="staff-badge-admin">Admin</span>
                            @endif
                          </td>
                          <td><span class="badge-filament {{ $statusClass }}">{{ $statusText }}</span></td>
                          <td><span class="bms-staff-date">{{ $createdDate }}</span></td>
                          <td class="bms-staff-actions-td">
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="viewStaffAdmin('{{ $a->id }}')" title="Xem chi tiết">
                              <i class="fa-regular fa-eye"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="openEditAdminModal('{{ $a->id }}')" title="Chỉnh sửa">
                              <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--warn" onclick="resetStaffPassword('admin', '{{ $a->id }}', '{{ addslashes($a->full_name ?? $a->name ?? '') }}', '{{ addslashes($a->email ?? '') }}')" title="Cấp lại mật khẩu & gửi email">
                              <i class="fa-solid fa-key"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--danger" onclick="deleteStaffAdmin('{{ $a->id }}', '{{ addslashes($a->full_name ?? $a->name ?? '') }}')" title="Xóa mềm">
                              <i class="fa-regular fa-trash-can"></i>
                            </button>
                          </td>
                        </tr>
                      @empty
                        <tr><td colspan="7" class="bms-staff-empty-td">Không tìm thấy tài khoản Quản trị viên nào phù hợp.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <div id="pagination-staff-admins" class="bms-staff-pagination">
                  <span class="bms-staff-page-info">Trang <strong>1</strong> / <strong>1</strong> (Tổng số: {{ count($serverStaff['admins'] ?? []) ?: 2 }})</span>
                  <div class="bms-staff-page-btns">
                    <button class="btn-mo-outline bms-staff-page-btn" disabled><i class="fa-solid fa-chevron-left"></i> Trước</button>
                    <button class="btn-mo-outline bms-staff-page-btn" disabled>Sau <i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- SUBPANEL 2: NHÂN VIÊN SALES -->
            <div id="subpanel-staff-sales" class="staff-subpanel" style="display:none;">
              <div class="filament-card bms-staff-card">
                <div class="bms-staff-toolbar">
                  <div class="bms-staff-filters">
                    <div class="bms-staff-search-wrap">
                      <i class="fa-solid fa-magnifying-glass bms-staff-search-icon"></i>
                      <input type="text" id="filter-sale-keyword" placeholder="Mã NV, tên, email, SĐT..." class="form-control bms-staff-search-input" oninput="toggleSearchClearBtn(this)" onkeyup="if(event.key==='Enter') loadStaffSales(1)">
                      <button type="button" class="bms-search-clear-btn" id="btn-clear-filter-sale" onclick="handleClearSearchInput('filter-sale-keyword', () => loadStaffSales(1))" title="Xóa tìm kiếm">
                        <i class="fa-solid fa-xmark"></i>
                      </button>
                    </div>
                    <select id="filter-sale-status" class="form-control bms-staff-select bms-staff-select--w150" onchange="loadStaffSales(1)">
                      <option value="">-- Trạng thái --</option>
                      <option value="ACTIVE">Hoạt động</option>
                      <option value="LOCKED">Đã khóa</option>
                      <option value="PENDING">Chờ duyệt</option>
                    </select>
                    <button class="btn-mo-primary bms-staff-filter-btn" onclick="loadStaffSales(1)">
                      <i class="fa-solid fa-filter"></i> Lọc
                    </button>
                    <button type="button" class="btn-mo-outline bms-staff-reset-btn" onclick="resetStaffSaleFilters()" title="Đặt lại bộ lọc">
                      <i class="fa-solid fa-rotate-left"></i> Đặt lại
                    </button>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-add-btn" onclick="openCreateSaleModal()">
                      <i class="fa-solid fa-user-plus"></i> Thêm Nhân Viên Sales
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
                        <th>Tòa Nhà Phụ Trách</th>
                        <th>Hạn Mức Leads</th>
                        <th>Hoa Hồng</th>
                        <th>Trạng Thái</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-staff-sales">
                      @forelse($serverStaff['sales'] ?? [] as $s)
                        @php
                          $blds = $s->buildings ?? collect();
                          $statusClass = ($s->status === 'ACTIVE') ? 'success' : 'danger';
                          $statusText = ($s->status === 'ACTIVE') ? 'Hoạt động' : 'Tạm khóa';
                        @endphp
                        <tr>
                          <td class="bms-staff-nowrap"><span class="bms-staff-code-pill bms-staff-code-pill--sales">{{ $s->employee_code ?? ('SL-' . substr($s->id, 0, 4)) }}</span></td>
                          <td class="bms-staff-nowrap"><strong>{{ $s->full_name ?? $s->name ?? '---' }}</strong></td>
                          <td>
                            <div class="bms-staff-email-link">{{ $s->email }}</div>
                            <div class="bms-staff-phone-sub">{{ $s->phone ?? '---' }}</div>
                          </td>
                          <td>
                            <div class="bms-staff-bld-list">
                              @if(count($blds) > 0)
                                @foreach($blds->take(2) as $b)
                                  <span class="bms-staff-bld-tag bms-staff-bld-tag--sales">{{ $b->name }}</span>
                                @endforeach
                                @if(count($blds) > 2)
                                  <span class="bms-staff-bld-more">+{{ count($blds) - 2 }} tòa</span>
                                @endif
                              @else
                                <span class="bms-staff-unassigned">Chưa phân công</span>
                              @endif
                            </div>
                          </td>
                          <td class="bms-staff-nowrap">
                            <span class="bms-staff-leads-val">{{ $s->active_leads_count ?? 1 }}</span> / <span class="bms-staff-leads-max">{{ $s->max_concurrent_leads ?? 20 }} leads</span>
                          </td>
                          <td class="bms-staff-nowrap"><span class="bms-staff-commission">{{ $s->commission_rate ? $s->commission_rate . '%' : '---' }}</span></td>
                          <td class="bms-staff-nowrap"><span class="badge-filament {{ $statusClass }}">{{ $statusText }}</span></td>
                          <td class="bms-staff-actions-td">
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="viewStaffSale('{{ $s->id }}')" title="Xem chi tiết & KPI">
                              <i class="fa-regular fa-eye"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="openEditSaleModal('{{ $s->id }}')" title="Chỉnh sửa">
                              <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--warn" onclick="resetStaffPassword('sales', '{{ $s->id }}', '{{ addslashes($s->full_name ?? $s->name ?? '') }}', '{{ addslashes($s->email ?? '') }}')" title="Cấp lại mật khẩu & gửi email">
                              <i class="fa-solid fa-key"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--danger" onclick="deleteStaffSale('{{ $s->id }}', '{{ addslashes($s->full_name ?? $s->name ?? '') }}')" title="Xóa mềm">
                              <i class="fa-regular fa-trash-can"></i>
                            </button>
                          </td>
                        </tr>
                      @empty
                        <tr><td colspan="8" class="bms-staff-empty-td">Chưa có dữ liệu nhân viên Sales nào.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <div id="pagination-staff-sales" class="bms-staff-pagination">
                  <span class="bms-staff-page-info">Trang <strong>1</strong> / <strong>1</strong> (Tổng số: {{ count($serverStaff['sales'] ?? []) ?: 3 }})</span>
                  <div class="bms-staff-page-btns">
                    <button class="btn-mo-outline bms-staff-page-btn" disabled><i class="fa-solid fa-chevron-left"></i> Trước</button>
                    <button class="btn-mo-outline bms-staff-page-btn" disabled>Sau <i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- SUBPANEL 3: BAN QUẢN LÝ (PM) -->
            <div id="subpanel-staff-pm" class="staff-subpanel" style="display:none;">
              <div class="filament-card bms-staff-card">
                <div class="bms-staff-toolbar">
                  <div class="bms-staff-filters">
                    <div class="bms-staff-search-wrap">
                      <i class="fa-solid fa-magnifying-glass bms-staff-search-icon"></i>
                      <input type="text" id="filter-pm-keyword" placeholder="Mã BQL, tên, email, hotline..." class="form-control bms-staff-search-input" oninput="toggleSearchClearBtn(this)" onkeyup="if(event.key==='Enter') loadStaffPm(1)">
                      <button type="button" class="bms-search-clear-btn" id="btn-clear-filter-pm" onclick="handleClearSearchInput('filter-pm-keyword', () => loadStaffPm(1))" title="Xóa tìm kiếm">
                        <i class="fa-solid fa-xmark"></i>
                      </button>
                    </div>
                    <select id="filter-pm-department" class="form-control bms-staff-select bms-staff-select--w170" onchange="loadStaffPm(1)">
                      <option value="">-- Bộ phận chuyên trách --</option>
                      <option value="TECHNICAL">Kỹ thuật tòa nhà</option>
                      <option value="SECURITY">An ninh & Bảo vệ</option>
                      <option value="CLEANING">Vệ sinh & Cảnh quan</option>
                      <option value="CUSTOMER_CARE">Chăm sóc khách thuê</option>
                    </select>
                    <select id="filter-pm-status" class="form-control bms-staff-select bms-staff-select--w140" onchange="loadStaffPm(1)">
                      <option value="">-- Trạng thái --</option>
                      <option value="ACTIVE">Hoạt động</option>
                      <option value="LOCKED">Đã khóa</option>
                      <option value="PENDING">Chờ duyệt</option>
                    </select>
                    <button class="btn-mo-primary bms-staff-filter-btn" onclick="loadStaffPm(1)">
                      <i class="fa-solid fa-filter"></i> Lọc
                    </button>
                    <button type="button" class="btn-mo-outline bms-staff-reset-btn" onclick="resetStaffPmFilters()" title="Đặt lại bộ lọc">
                      <i class="fa-solid fa-rotate-left"></i> Đặt lại
                    </button>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-add-btn" onclick="openCreatePmModal()">
                      <i class="fa-solid fa-user-plus"></i> Thêm Nhân Sự BQL
                    </button>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="filament-table">
                    <thead>
                      <tr>
                        <th>Mã NV</th>
                        <th>Họ Và Tên</th>
                        <th>Hotline Khẩn Cấp</th>
                        <th>Bộ Phận Chuyên Trách</th>
                        <th>Tòa Nhà Quản Lý</th>
                        <th>Trạng Thái</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-staff-pm">
                      @forelse($serverStaff['pm'] ?? [] as $p)
                        @php
                          $blds = $p->buildings ?? collect();
                          $statusClass = ($p->status === 'ACTIVE') ? 'success' : 'danger';
                          $deptLabels = [
                            'TECHNICAL' => 'Kỹ thuật & Cơ điện',
                            'SECURITY' => 'An ninh & Bảo vệ',
                            'CLEANING' => 'Vệ sinh & Cảnh quan',
                            'CUSTOMER_CARE' => 'CSKH Tòa Nhà',
                          ];
                          $deptText = $deptLabels[$p->department ?? ''] ?? ($p->department ?? 'Vận hành');
                        @endphp
                        <tr>
                          <td class="bms-staff-nowrap"><span class="bms-staff-code-pill bms-staff-code-pill--pm">{{ $p->employee_code ?? ('PM-' . substr($p->id, 0, 4)) }}</span></td>
                          <td class="bms-staff-nowrap">
                            <strong>{{ $p->full_name ?? $p->name ?? '---' }}</strong>
                            <div class="bms-staff-phone-sub">{{ $p->email }}</div>
                          </td>
                          <td class="bms-staff-nowrap">
                            <span class="bms-staff-hotline"><i class="fa-solid fa-phone-volume"></i> {{ $p->emergency_hotline ?? $p->phone ?? '---' }}</span>
                          </td>
                          <td class="bms-staff-nowrap"><span class="bms-staff-dept-pill">{{ $deptText }}</span></td>
                          <td>
                            <div class="bms-staff-bld-list">
                              @if(count($blds) > 0)
                                @foreach($blds->take(2) as $b)
                                  <span class="bms-staff-bld-tag bms-staff-bld-tag--pm">{{ $b->name }}</span>
                                @endforeach
                                @if(count($blds) > 2)
                                  <span class="bms-staff-bld-more">+{{ count($blds) - 2 }} tòa</span>
                                @endif
                              @else
                                <span class="bms-staff-unassigned">Chưa phân công</span>
                              @endif
                            </div>
                          </td>
                          <td class="bms-staff-nowrap"><span class="badge-filament {{ $statusClass }}">{{ ($p->status === 'ACTIVE') ? 'Hoạt động' : 'Tạm khóa' }}</span></td>
                          <td class="bms-staff-actions-td">
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="viewStaffPm('{{ $p->id }}')" title="Xem chi tiết">
                              <i class="fa-regular fa-eye"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="openEditPmModal('{{ $p->id }}')" title="Chỉnh sửa">
                              <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--warn" onclick="resetStaffPassword('pm', '{{ $p->id }}', '{{ addslashes($p->full_name ?? $p->name ?? '') }}', '{{ addslashes($p->email ?? '') }}')" title="Cấp lại mật khẩu & gửi email">
                              <i class="fa-solid fa-key"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--danger" onclick="deleteStaffPm('{{ $p->id }}', '{{ addslashes($p->full_name ?? $p->name ?? '') }}')" title="Xóa mềm">
                              <i class="fa-regular fa-trash-can"></i>
                            </button>
                          </td>
                        </tr>
                      @empty
                        <tr><td colspan="7" class="bms-staff-empty-td">Chưa có dữ liệu nhân sự Ban Quản lý nào.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <div id="pagination-staff-pm" class="bms-staff-pagination">
                  <span class="bms-staff-page-info">Trang <strong>1</strong> / <strong>1</strong> (Tổng số: {{ count($serverStaff['pm'] ?? []) ?: 3 }})</span>
                  <div class="bms-staff-page-btns">
                    <button class="btn-mo-outline bms-staff-page-btn" disabled><i class="fa-solid fa-chevron-left"></i> Trước</button>
                    <button class="btn-mo-outline bms-staff-page-btn" disabled>Sau <i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
              </div>
            </div>

            <!-- SUBPANEL 4: KẾ TOÁN (ACCOUNTANTS) -->
            <div id="subpanel-staff-accountants" class="staff-subpanel" style="display:none;">
              <div class="filament-card bms-staff-card">
                <div class="bms-staff-toolbar">
                  <div class="bms-staff-filters">
                    <div class="bms-staff-search-wrap">
                      <i class="fa-solid fa-magnifying-glass bms-staff-search-icon"></i>
                      <input type="text" id="filter-acc-keyword" placeholder="Mã KT, tên, email, SĐT..." class="form-control bms-staff-search-input" oninput="toggleSearchClearBtn(this)" onkeyup="if(event.key==='Enter') loadStaffAccountants(1)">
                      <button type="button" class="bms-search-clear-btn" id="btn-clear-filter-acc" onclick="handleClearSearchInput('filter-acc-keyword', () => loadStaffAccountants(1))" title="Xóa tìm kiếm">
                        <i class="fa-solid fa-xmark"></i>
                      </button>
                    </div>
                    <select id="filter-acc-adjustment" class="form-control bms-staff-select bms-staff-select--w170" onchange="loadStaffAccountants(1)">
                      <option value="">-- Quyền duyệt cước --</option>
                      <option value="1">Có quyền duyệt</option>
                      <option value="0">Không có quyền duyệt</option>
                    </select>
                    <select id="filter-acc-status" class="form-control bms-staff-select bms-staff-select--w140" onchange="loadStaffAccountants(1)">
                      <option value="">-- Trạng thái --</option>
                      <option value="ACTIVE">Hoạt động</option>
                      <option value="LOCKED">Đã khóa</option>
                      <option value="PENDING">Chờ duyệt</option>
                    </select>
                    <button class="btn-mo-primary bms-staff-filter-btn" onclick="loadStaffAccountants(1)">
                      <i class="fa-solid fa-filter"></i> Lọc
                    </button>
                    <button type="button" class="btn-mo-outline bms-staff-reset-btn" onclick="resetStaffAccFilters()" title="Đặt lại bộ lọc">
                      <i class="fa-solid fa-rotate-left"></i> Đặt lại
                    </button>
                  </div>
                  <div>
                    <button class="btn-mo-orange bms-staff-add-btn" onclick="openCreateAccountantModal()">
                      <i class="fa-solid fa-user-plus"></i> Thêm Kế Toán Mới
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
                        <th>Quyền Duyệt Điều Chỉnh</th>
                        <th>Tòa Nhà Theo Dõi Công Nợ</th>
                        <th>Trạng Thái</th>
                        <th class="bms-th-right">Hành Động</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-staff-accountants">
                      @forelse($serverStaff['accountants'] ?? [] as $a)
                        @php
                          $blds = $a->buildings ?? collect();
                          $statusClass = ($a->status === 'ACTIVE') ? 'success' : 'danger';
                          $canAdjust = (bool)($a->can_approve_adjustment ?? false);
                        @endphp
                        <tr>
                          <td class="bms-staff-nowrap"><span class="bms-staff-code-pill bms-staff-code-pill--acc">{{ $a->employee_code ?? ('ACC-' . substr($a->id, 0, 4)) }}</span></td>
                          <td class="bms-staff-nowrap"><strong>{{ $a->full_name ?? $a->name ?? '---' }}</strong></td>
                          <td>
                            <div class="bms-staff-email-link">{{ $a->email }}</div>
                            <div class="bms-staff-phone-sub">{{ $a->phone ?? '---' }}</div>
                          </td>
                          <td class="bms-staff-nowrap">
                            @if($canAdjust)
                              <span class="bms-staff-adjust-yes"><i class="fa-solid fa-check"></i> Được phép</span>
                            @else
                              <span class="bms-staff-adjust-no">Không</span>
                            @endif
                          </td>
                          <td>
                            <div class="bms-staff-bld-list">
                              @if(count($blds) > 0)
                                @foreach($blds->take(2) as $b)
                                  <span class="bms-staff-bld-tag bms-staff-bld-tag--acc">{{ $b->name }}</span>
                                @endforeach
                                @if(count($blds) > 2)
                                  <span class="bms-staff-bld-more">+{{ count($blds) - 2 }} tòa</span>
                                @endif
                              @else
                                <span class="bms-staff-unassigned">Chưa phân công</span>
                              @endif
                            </div>
                          </td>
                          <td class="bms-staff-nowrap"><span class="badge-filament {{ $statusClass }}">{{ ($a->status === 'ACTIVE') ? 'Hoạt động' : 'Tạm khóa' }}</span></td>
                          <td class="bms-staff-actions-td">
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="viewStaffAccountant('{{ $a->id }}')" title="Xem chi tiết">
                              <i class="fa-regular fa-eye"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn" onclick="openEditAccountantModal('{{ $a->id }}')" title="Chỉnh sửa">
                              <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--warn" onclick="resetStaffPassword('accountant', '{{ $a->id }}', '{{ addslashes($a->full_name ?? $a->name ?? '') }}', '{{ addslashes($a->email ?? '') }}')" title="Cấp lại mật khẩu & gửi email">
                              <i class="fa-solid fa-key"></i>
                            </button>
                            <button class="btn-mo-outline bms-staff-act-btn bms-staff-act-btn--danger" onclick="deleteStaffAccountant('{{ $a->id }}', '{{ addslashes($a->full_name ?? $a->name ?? '') }}')" title="Xóa mềm">
                              <i class="fa-regular fa-trash-can"></i>
                            </button>
                          </td>
                        </tr>
                      @empty
                        <tr><td colspan="7" class="bms-staff-empty-td">Chưa có dữ liệu nhân viên Kế toán nào.</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <div id="pagination-staff-accountants" class="bms-staff-pagination">
                  <span class="bms-staff-page-info">Trang <strong>1</strong> / <strong>1</strong> (Tổng số: {{ count($serverStaff['accountants'] ?? []) ?: 2 }})</span>
                  <div class="bms-staff-page-btns">
                    <button class="btn-mo-outline bms-staff-page-btn" disabled><i class="fa-solid fa-chevron-left"></i> Trước</button>
                    <button class="btn-mo-outline bms-staff-page-btn" disabled>Sau <i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
              </div>
            </div>

          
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
</div>
