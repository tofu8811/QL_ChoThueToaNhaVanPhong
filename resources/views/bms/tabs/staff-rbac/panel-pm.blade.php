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

