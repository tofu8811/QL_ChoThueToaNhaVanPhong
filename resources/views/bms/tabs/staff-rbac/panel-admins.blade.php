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

