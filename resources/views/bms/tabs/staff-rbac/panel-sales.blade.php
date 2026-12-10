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

