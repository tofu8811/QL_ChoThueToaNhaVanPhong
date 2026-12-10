  <!-- Realtime Notification Banner khi có Lead mới tự động phân bổ -->
  @if($realtimeNotification)
    <div class="lw-crm-rt-banner">
      <div class="lw-crm-rt-left">
        <div class="lw-crm-rt-icon">
          <i class="fa-solid fa-bell"></i>
        </div>
        <div>
          <div class="lw-crm-rt-title">{{ $realtimeNotification }}</div>
          <div class="lw-crm-rt-sub">
            <i class="fa-solid fa-bolt lw-crm-rt-bolt"></i> Phân bổ tức thì qua giải thuật Least-Active-Leads. Hãy liên hệ khách theo chuẩn SLA 24h!
          </div>
        </div>
      </div>
      <button type="button" wire:click="$set('realtimeNotification', null)" class="lw-crm-rt-ack">
        <i class="fa-solid fa-check"></i> Đã xem
      </button>
    </div>
  @endif

  <!-- Header Bar -->
  <div class="filament-page-header lw-crm-header">
    <div>
      <div class="filament-breadcrumbs">Phân hệ Kinh doanh / Tiếp nhận & Quản trị Lead</div>
      <h1 class="filament-page-title lw-crm-title">Quản Lý Phễu Bán Hàng & Chăm Sóc Khách Hàng (CRM)</h1>
    </div>

    <div class="lw-crm-header-actions">
      <!-- Toggle Chế độ xem: Kanban vs Table -->
      <div class="lw-crm-view-toggle">
        <button type="button" wire:click="setViewMode('kanban')" class="lw-crm-toggle-btn {{ $viewMode === 'kanban' ? 'is-active' : '' }}">
          <i class="fa-solid fa-table-columns"></i> Kanban Phễu
        </button>
        <button type="button" wire:click="setViewMode('table')" class="lw-crm-toggle-btn {{ $viewMode === 'table' ? 'is-active' : '' }}">
          <i class="fa-solid fa-list-ul"></i> Danh Sách Bảng
        </button>
      </div>

      <button type="button" class="btn-mo-orange" wire:click="openCreateLead">
        <i class="fa-solid fa-user-plus"></i> Nhập Lead Thủ Công
      </button>
    </div>
  </div>

  <!-- Flash Messages -->
  @if($flashSuccess)
    <div class="lw-crm-flash lw-crm-flash--success">
      <div><i class="fa-solid fa-circle-check lw-crm-flash-icon"></i> {{ $flashSuccess }}</div>
      <button type="button" wire:click="clearFlash" class="lw-crm-flash-close"><i class="fa-solid fa-xmark"></i></button>
    </div>
  @endif

  @if($flashError)
    <div class="lw-crm-flash lw-crm-flash--error">
      <div><i class="fa-solid fa-circle-exclamation lw-crm-flash-icon"></i> {{ $flashError }}</div>
      <button type="button" wire:click="clearFlash" class="lw-crm-flash-close"><i class="fa-solid fa-xmark"></i></button>
    </div>
  @endif

  <!-- Bộ lọc Reactive -->
  <div class="filament-card lw-crm-filter-card">
    <div class="lw-crm-filter-grid {{ $viewMode === 'table' ? 'lw-crm-filter-grid--table' : '' }}">
      <!-- Tìm kiếm từ khóa -->
      <div class="lw-crm-search-row">
        <div class="lw-crm-search-box">
          <i class="fa-solid fa-magnifying-glass lw-crm-search-icon"></i>
          <input type="text" wire:model="searchKeyword" wire:keydown.enter="$refresh" placeholder="Tìm theo tên khách, công ty, SĐT..." class="lw-crm-search-input">
          @if(!empty($searchKeyword))
            <button type="button" wire:click="$set('searchKeyword', '')" class="lw-crm-search-clear" title="Xóa tìm kiếm">
              <i class="fa-solid fa-xmark"></i>
            </button>
          @endif
        </div>
        <button type="button" wire:click="$refresh" class="lw-crm-search-btn">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>

      <!-- Lọc theo Tòa nhà -->
      <div>
        <select wire:model.live="selectedBuildingId" class="lw-crm-select">
          <option value="all">-- Tất cả Tòa nhà --</option>
          @foreach($buildings as $b)
            <option value="{{ $b->id }}">{{ $b->name }}</option>
          @endforeach
        </select>
      </div>

      <!-- Lọc theo Trạng thái (chỉ hiện khi xem Bảng) -->
      @if($viewMode === 'table')
        <div>
          <select wire:model.live="selectedStatus" class="lw-crm-select">
            <option value="all">-- Tất cả trạng thái --</option>
            <option value="NEW">Mới tiếp nhận</option>
            <option value="PENDING_ASSIGN">Chờ phân bổ</option>
            <option value="NEGOTIATING">Đang đàm phán</option>
            <option value="WON">Chốt thành công</option>
            <option value="LOST">Thất bại</option>
          </select>
        </div>
      @endif

      <!-- Thống kê nhanh -->
      <div class="lw-crm-stats-row">
        <span class="badge-filament info lw-crm-stat-badge">
          <i class="fa-solid fa-users"></i> Đang chăm sóc: <strong>{{ $totalActiveLeads }}</strong>
        </span>
        <span class="badge-filament success lw-crm-stat-badge">
          <i class="fa-solid fa-handshake"></i> Đã chốt: <strong>{{ $totalWonLeads }}</strong>
        </span>
      </div>
    </div>
  </div>

  <!-- CHẾ ĐỘ 1: KANBAN PIPELINE -->
  @if($viewMode === 'kanban')
    <div class="bms-kanban-grid">
      @foreach($kanbanColumns as $colKey => $col)
        <div class="lw-crm-col">
          <!-- Cột Header -->
          <div class="lw-crm-col-head">
            <span>{{ $col['title'] }}</span>
            <span class="badge-filament {{ $col['badge'] }}">{{ $col['leads']->count() }}</span>
          </div>

          <!-- Danh sách Card Lead trong cột -->
          <div class="lw-crm-col-body">
            @forelse($col['leads'] as $l)
              <div class="lw-crm-card" wire:key="lead-card-{{ $l->id }}">
                <div class="lw-crm-card-top">
                  <div class="lw-crm-card-name" wire:click="openDetail('{{ $l->id }}')">
                    <span>{{ $l->company_name ?: $l->contact_full_name }}</span>
                    @if($l->converted_tenant_id)
                      <span class="badge-filament success lw-crm-partner-badge" title="Doanh nghiệp đối tác đã có hồ sơ trong hệ thống">
                        <i class="fa-solid fa-handshake"></i> Đối tác
                      </span>
                    @endif
                  </div>
                  <span class="badge-filament {{ is_object($l->status) ? $l->status->badgeColor() : 'info' }} lw-crm-card-status">
                    {{ is_object($l->status) ? $l->status->label() : $l->status }}
                  </span>
                </div>

                <div class="lw-crm-card-contact">
                  <i class="fa-regular fa-user lw-crm-card-contact-icon"></i> {{ $l->contact_full_name }} ({{ $l->phone }})
                </div>

                <div class="lw-crm-card-bld">
                  <i class="fa-regular fa-building lw-crm-card-bld-icon"></i> {{ $l->building?->name ?? 'Tòa nhà văn phòng' }} - <strong>{{ number_format($l->desired_area_sqm ?? 0) }} m²</strong>
                </div>

                <!-- Sales phụ trách & SLA -->
                <div class="lw-crm-card-meta">
                  <div>
                    <i class="fa-solid fa-headset lw-crm-card-sales-icon"></i>
                    {{ $l->assignedSales?->full_name ?? 'Chưa gán Sales' }}
                  </div>
                  <div>
                    {{ $l->created_at->format('d/m') }}
                  </div>
                </div>

                <!-- Nút thao tác nhanh trên Card -->
                <div class="lw-crm-card-actions">
                  <button type="button" class="btn-mo-outline lw-crm-card-btn lw-crm-card-btn--detail" wire:click="openDetail('{{ $l->id }}')">
                    <i class="fa-solid fa-eye"></i> Chi tiết
                  </button>

                  @if($l->status !== \App\Enums\LeadStatus::WON)
                    @if($l->status === \App\Enums\LeadStatus::NEW)
                      <button type="button" class="btn-mo-orange lw-crm-card-btn" wire:click="updateStatus('{{ $l->id }}', 'NEGOTIATING')" title="Bắt đầu chăm sóc / Đàm phán">
                        <i class="fa-solid fa-phone"></i>
                      </button>
                    @endif

                    <button type="button" class="btn-mo-outline lw-crm-card-btn" wire:click="openAssign('{{ $l->id }}')" title="Gán / Chuyển Sales">
                      <i class="fa-solid fa-user-gear"></i>
                    </button>

                    @if($l->converted_tenant_id)
                      <button type="button" class="btn-mo-primary lw-crm-card-btn lw-crm-card-btn--emerald" wire:click="openCreateContractFromLead('{{ $l->id }}')" title="Lập HĐ dự thảo ngay (Đối tác)">
                        <i class="fa-solid fa-file-signature"></i>
                      </button>
                    @else
                      <button type="button" class="btn-mo-primary lw-crm-card-btn" wire:click="openConvert('{{ $l->id }}')" title="Chốt hợp đồng / Chuyển Tenant">
                        <i class="fa-solid fa-award"></i>
                      </button>
                    @endif

                    <button type="button" class="lw-crm-card-btn--lost" wire:click="updateStatus('{{ $l->id }}', 'LOST')" title="Đóng Thất bại">
                      <i class="fa-solid fa-ban"></i>
                    </button>
                  @endif
                </div>
              </div>
            @empty
              <div class="lw-crm-col-empty">
                Không có lead nào trong giai đoạn này
              </div>
            @endforelse
          </div>
        </div>
      @endforeach
    </div>
  @endif

  <!-- CHẾ ĐỘ 2: BẢNG DANH SÁCH (TABLE VIEW) -->
  @if($viewMode === 'table')
    <div class="filament-card">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Ngày Gửi</th>
            <th>Khách Hàng / SĐT</th>
            <th>Doanh Nghiệp</th>
            <th>Tòa Nhà Quan Tâm</th>
            <th>DT Dự Kiến</th>
            <th>Sales Phụ Trách</th>
            <th>Giai Đoạn Pipeline</th>
            <th class="bms-th-right">Hành Động</th>
          </tr>
        </thead>
        <tbody>
          @forelse($paginatedLeads as $lead)
            <tr wire:key="lead-row-{{ $lead->id }}">
              <td class="lw-crm-td-date">
                {{ $lead->created_at->format('d/m/Y H:i') }}
              </td>
              <td>
                <div class="lw-crm-td-name" wire:click="openDetail('{{ $lead->id }}')">
                  {{ $lead->contact_full_name }}
                </div>
                <div class="lw-crm-td-phone">
                  <i class="fa-solid fa-phone lw-crm-td-phone-icon"></i> {{ $lead->phone }}
                </div>
              </td>
              <td>
                <div class="lw-crm-td-company">
                  <span>{{ $lead->company_name ?: '---' }}</span>
                  @if($lead->converted_tenant_id)
                    <span class="badge-filament success lw-crm-partner-badge" title="Doanh nghiệp đối tác đã có hồ sơ trong hệ thống">
                      <i class="fa-solid fa-handshake"></i> Đối tác
                    </span>
                  @endif
                </div>
              </td>
              <td>
                <span class="lw-crm-td-bld">
                  {{ $lead->building?->name ?? '---' }}
                </span>
              </td>
              <td>{{ $lead->desired_area_sqm ? number_format($lead->desired_area_sqm, 0) . ' m²' : '---' }}</td>
              <td>
                <span class="lw-crm-td-sales">
                  {{ $lead->assignedSales?->full_name ?? 'Chưa phân bổ' }}
                </span>
              </td>
              <td>
                <span class="badge-filament {{ is_object($lead->status) ? $lead->status->badgeColor() : 'info' }}">
                  {{ is_object($lead->status) ? $lead->status->label() : $lead->status }}
                </span>
              </td>
              <td class="bms-td-right">
                <div class="lw-crm-td-actions">
                  <button type="button" class="btn-mo-outline lw-crm-tbl-btn" wire:click="openDetail('{{ $lead->id }}')">
                    <i class="fa-solid fa-eye"></i> Xem
                  </button>
                  <button type="button" class="btn-mo-outline lw-crm-tbl-btn" wire:click="openAssign('{{ $lead->id }}')">
                    <i class="fa-solid fa-user-gear"></i> Gán
                  </button>
                  @if($lead->status !== \App\Enums\LeadStatus::WON)
                    @if($lead->converted_tenant_id)
                      <button type="button" class="btn-mo-primary lw-crm-tbl-btn lw-crm-card-btn--emerald" wire:click="openCreateContractFromLead('{{ $lead->id }}')" title="Lập HĐ dự thảo ngay (Đối tác)">
                        <i class="fa-solid fa-file-signature"></i> Lập HĐ
                      </button>
                    @else
                      <button type="button" class="btn-mo-orange lw-crm-tbl-btn" wire:click="openConvert('{{ $lead->id }}')">
                        <i class="fa-solid fa-award"></i> Chốt HĐ
                      </button>
                    @endif
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="lw-crm-tbl-empty">
                <i class="fa-solid fa-inbox lw-crm-tbl-empty-icon"></i>
                Không tìm thấy khách hàng tiềm năng nào phù hợp với bộ lọc.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <!-- Phân trang Maison Office -->
      <div class="lw-crm-pagination">
        {{ $paginatedLeads->links() }}
      </div>
    </div>
  @endif

  <!-- DRAWER / MODAL: HỒ SƠ CHI TIẾT LEAD & ACTIVITY TIMELINE -->
  @if($showDetailDrawer && $selectedLead)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--detail">
        <div class="mo-modal-head">
          <div>
            <span class="badge-filament {{ is_object($selectedLead->status) ? $selectedLead->status->badgeColor() : 'info' }} lw-crm-detail-badge">
              {{ is_object($selectedLead->status) ? $selectedLead->status->label() : $selectedLead->status }}
            </span>
            @if($selectedLead->converted_tenant_id)
              <span class="badge-filament success lw-crm-detail-partner" title="Doanh nghiệp đối tác đã có hồ sơ trong hệ thống">
                <i class="fa-solid fa-handshake"></i> Đối tác
              </span>
            @endif
            <h3 class="lw-crm-detail-title">
              {{ $selectedLead->contact_full_name }} {{ $selectedLead->company_name ? " - " . $selectedLead->company_name : "" }}
            </h3>
          </div>
          <i class="fa-solid fa-xmark lw-crm-modal-close" wire:click="closeDetail"></i>
        </div>

        <div class="mo-modal-body lw-crm-detail-body">
          <!-- Thông tin tổng quan Grid -->
          <div class="lw-crm-detail-grid">
            <div>
              <div class="lw-crm-detail-lbl">Số điện thoại</div>
              <div class="lw-crm-val--primary-lg">{{ $selectedLead->phone }}</div>
            </div>
            <div>
              <div class="lw-crm-detail-lbl">Email</div>
              <div class="lw-crm-val--email">{{ $selectedLead->email }}</div>
            </div>
            <div>
              <div class="lw-crm-detail-lbl">Nguồn tiếp nhận</div>
              <div class="lw-crm-val--orange">{{ $selectedLead->lead_source }}</div>
            </div>
            <div>
              <div class="lw-crm-detail-lbl">Tòa nhà quan tâm</div>
              <div class="lw-crm-val--primary">{{ $selectedLead->building?->name ?? 'Chưa xác định' }}</div>
            </div>
            <div>
              <div class="lw-crm-detail-lbl">Diện tích cần thuê</div>
              <div class="lw-crm-val--sky">{{ $selectedLead->desired_area_sqm ? number_format($selectedLead->desired_area_sqm, 0) . ' m²' : 'Chưa rõ' }}</div>
            </div>
            <div>
              <div class="lw-crm-detail-lbl">Sales phụ trách</div>
              <div class="lw-crm-val--green">{{ $selectedLead->assignedSales?->full_name ?? 'Chưa phân bổ' }}</div>
            </div>
          </div>

          @php
            $relatedLeads = \App\Models\Lead::where('phone', $selectedLead->phone)
                ->where('id', '!=', $selectedLead->id)
                ->with('building')
                ->latest()
                ->get();
          @endphp

          @if($relatedLeads->isNotEmpty())
            <div class="lw-crm-related-box">
              <div class="lw-crm-related-title">
                <i class="fa-solid fa-layer-group"></i> Yêu cầu khác của khách hàng này ({{ $relatedLeads->count() }}):
              </div>
              <div class="lw-crm-related-list">
                @foreach($relatedLeads as $rel)
                  <div class="lw-crm-related-item">
                    <div>
                      <strong>{{ $rel->building?->name ?? 'Tư vấn chung' }}</strong>
                      @if($rel->desired_area_sqm)
                        <span class="lw-crm-related-area"> • {{ number_format($rel->desired_area_sqm, 0) }} m²</span>
                      @endif
                    </div>
                    <div>
                      <span class="badge-filament {{ is_object($rel->status) ? $rel->status->badgeColor() : 'info' }} lw-crm-related-badge">
                        {{ is_object($rel->status) ? $rel->status->label() : $rel->status }}
                      </span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

          @if($selectedLead->customer_note)
            <div class="lw-crm-note-box">
              <strong><i class="fa-solid fa-message"></i> Ghi chú của khách:</strong> {{ $selectedLead->customer_note }}
            </div>
          @endif

          <!-- Thao tác thay đổi trạng thái -->
          <div class="lw-crm-status-bar">
            <span class="lw-crm-status-lbl">Cập nhật tiến trình:</span>
            <button type="button" class="btn-mo-outline lw-crm-status-btn" wire:click="updateStatus('{{ $selectedLead->id }}', 'NEW')">
              Mới tiếp nhận
            </button>
            <button type="button" class="btn-mo-outline lw-crm-status-btn" wire:click="updateStatus('{{ $selectedLead->id }}', 'NEGOTIATING')">
              Đang đàm phán
            </button>
            @if($selectedLead->converted_tenant_id)
              <button type="button" class="btn-mo-primary lw-crm-status-btn--emerald" wire:click="openCreateContractFromLead('{{ $selectedLead->id }}')">
                <i class="fa-solid fa-file-signature"></i> Lập HĐ dự thảo (Đối tác)
              </button>
            @else
              <button type="button" class="btn-mo-primary lw-crm-status-btn" wire:click="openConvert('{{ $selectedLead->id }}')">
                <i class="fa-solid fa-award"></i> Chốt hợp đồng (WON)
              </button>
            @endif
            <button type="button" class="lw-crm-status-btn--lost" wire:click="updateStatus('{{ $selectedLead->id }}', 'LOST')">
              <i class="fa-solid fa-ban"></i> Đóng thất bại (LOST)
            </button>
          </div>

          <!-- DÒNG THỜI GIAN CHĂM SÓC (ACTIVITY TIMELINE) -->
          <div class="lw-crm-timeline-wrap">
            <h4 class="lw-crm-timeline-h4">
              <i class="fa-solid fa-timeline"></i> Lịch Sử Tương Tác & Chăm Sóc (Timeline)
            </h4>

            <!-- Form ghi nhật ký mới -->
            <form wire:submit.prevent="addActivity" class="lw-crm-act-form">
              <div class="lw-crm-act-grid">
                <div>
                  <label class="lw-crm-act-lbl">Hình thức</label>
                  <select wire:model.defer="newActivityType" class="lw-crm-act-input">
                    <option value="CALL">Cuộc gọi điện</option>
                    <option value="SITE_TOUR">Dẫn xem sàn (Site tour)</option>
                    <option value="EMAIL">Gửi Email / Báo giá</option>
                    <option value="MEETING">Gặp mặt trực tiếp</option>
                    <option value="NOTE">Ghi chú nội bộ</option>
                  </select>
                </div>
                <div>
                  <label class="lw-crm-act-lbl">Tiêu đề tóm tắt *</label>
                  <input type="text" wire:model.defer="newActivityTitle" placeholder="Ví dụ: Gọi trao đổi ngân sách..." class="lw-crm-act-input">
                </div>
                <div>
                  <label class="lw-crm-act-lbl">Thời gian</label>
                  <input type="datetime-local" wire:model.defer="newActivityEventAt" class="lw-crm-act-input">
                </div>
                <div>
                  <button type="submit" class="btn-mo-orange lw-crm-act-submit">
                    <i class="fa-solid fa-plus"></i> Lưu
                  </button>
                </div>
              </div>
              <div class="lw-crm-act-note-wrap">
                <textarea wire:model.defer="newActivityContent" rows="2" placeholder="Chi tiết nội dung trao đổi, phản hồi của khách hàng..." class="lw-crm-act-textarea"></textarea>
              </div>
            </form>

            <!-- Danh sách các tương tác Timeline -->
            <div class="lw-crm-timeline-list">
              @forelse($selectedLead->activities as $act)
                @php
                  $iconMap = [
                    'CALL' => 'fa-phone',
                    'SITE_TOUR' => 'fa-person-walking-luggage',
                    'EMAIL' => 'fa-envelope',
                    'MEETING' => 'fa-handshake',
                    'NOTE' => 'fa-note-sticky',
                    'QUOTATION_SENT' => 'fa-file-pdf',
                  ];
                  $icon = $iconMap[$act->activity_type] ?? 'fa-circle-dot';
                @endphp
                <div class="lw-crm-timeline-item" wire:key="act-{{ $act->id }}">
                  <div class="lw-crm-timeline-dot">
                    <i class="fa-solid {{ $icon }}"></i>
                  </div>
                  <div>
                    <div class="lw-crm-timeline-head">
                      <strong class="lw-crm-timeline-title">{{ $act->title }}</strong>
                      <span class="lw-crm-timeline-time">{{ $act->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($act->content)
                      <div class="lw-crm-timeline-content">
                        {{ $act->content }}
                      </div>
                    @endif
                    <div class="lw-crm-timeline-author">
                      Thực hiện bởi: <strong>{{ $act->sales?->full_name ?? 'Hệ thống tự động' }}</strong>
                    </div>
                  </div>
                </div>
              @empty
                <div class="lw-crm-timeline-empty">Chưa có tương tác nào được ghi nhận cho khách hàng này.</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif

