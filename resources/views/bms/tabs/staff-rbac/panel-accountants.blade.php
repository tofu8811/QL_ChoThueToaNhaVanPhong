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

          
