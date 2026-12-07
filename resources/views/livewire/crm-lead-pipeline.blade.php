<div wire:poll.3s>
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

  <!-- MODAL: ĐÓNG THẤT BẠI (LOST) -->
  @if($showLostModal)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--sm">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--danger">
            <i class="fa-solid fa-triangle-exclamation"></i> Xác Nhận Đóng Thất Bại (LOST)
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showLostModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <p class="lw-crm-modal-desc">
            Quy định nghiệp vụ bắt buộc chuyên viên phải giải trình lý do từ chối để đối soát dữ liệu bán hàng.
          </p>
          <form wire:submit.prevent="confirmLost">
            <div class="lw-crm-field-mb14">
              <label class="lw-crm-field-lbl">Danh mục lý do *</label>
              <select wire:model.defer="lostCategory" class="lw-crm-input">
                <option value="">-- Chọn danh mục lý do --</option>
                <option value="Giá thuê vượt ngân sách">Giá thuê vượt ngân sách dự kiến</option>
                <option value="Vị trí không phù hợp">Vị trí địa lý không phù hợp</option>
                <option value="Không ưng mặt bằng/hướng">Không ưng kết cấu mặt bằng / Hướng phong thủy</option>
                <option value="Đã chọn tòa nhà khác">Đã ký hợp đồng thuê tòa nhà khác</option>
                <option value="Tạm hoãn kế hoạch mở rộng">Tạm hoãn kế hoạch mở rộng văn phòng</option>
                <option value="Khách không nghe máy/Spam">Khách không nghe máy nhiều lần / Số ảo</option>
              </select>
              @error('lostCategory') <span class="lw-crm-err">{{ $message }}</span> @enderror
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl">Chi tiết lý do thất bại *</label>
              <textarea wire:model.defer="lostDetail" rows="3" placeholder="Ghi chú cụ thể lý do khách từ chối để rút kinh nghiệm..." class="lw-crm-input"></textarea>
              @error('lostDetail') <span class="lw-crm-err">{{ $message }}</span> @enderror
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showLostModal', false)">Hủy Bỏ</button>
              <button type="submit" class="lw-crm-btn-lost">
                <i class="fa-solid fa-ban"></i> Đóng Thất Bại
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- MODAL: ĐIỀU PHỐI / GÁN SALES (ASSIGN) -->
  @if($showAssignModal && $assignLead)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--sm">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--primary">
            <i class="fa-solid fa-user-gear"></i> Bàn Giao / Điều Phối Nhân Viên Sales
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showAssignModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <p class="lw-crm-modal-desc lw-crm-modal-desc--sm">
            Bàn giao khách <strong>{{ $assignLead->contact_full_name }}</strong> (Hiện tại: <em>{{ $assignLead->assignedSales?->full_name ?? 'Chưa có' }}</em>).
          </p>

          <form wire:submit.prevent="submitAssign">
            <div class="lw-crm-field-mb14">
              <label class="lw-crm-field-lbl">Chọn nhân viên kinh doanh tiếp nhận *</label>
              <select wire:model.defer="targetSalesId" class="lw-crm-input">
                <option value="">-- Chọn Sales phụ trách --</option>
                @foreach($salesList as $s)
                  <option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->employee_code }} - Tối đa {{ $s->max_concurrent_leads }} leads)</option>
                @endforeach
              </select>
              @error('targetSalesId') <span class="lw-crm-err">{{ $message }}</span> @enderror
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl">Ghi chú bàn giao</label>
              <textarea wire:model.defer="assignNote" rows="3" placeholder="Ghi chú dặn dò cho Sales mới tiếp quản..." class="lw-crm-input"></textarea>
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showAssignModal', false)">Hủy</button>
              <button type="submit" class="btn-mo-orange">
                <i class="fa-solid fa-check"></i> Xác Nhận Gán Sales
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- MODAL: CHUYỂN ĐỔI SANG KHÁCH THUÊ CHÍNH THỨC (CONVERT TO TENANT) -->
  @if($showConvertModal && $convertLead)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--md">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--green">
            <i class="fa-solid fa-award"></i> Chuyển Đổi Sang Khách Thuê Doanh Nghiệp (Tenant)
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showConvertModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <div class="lw-crm-convert-note">
            <div>Hệ thống sẽ tự động cấp mã định danh khách thuê <strong>TN-{{ date('Y') }}-XXXX</strong> và bảo vệ tính bất biến của hồ sơ đối soát hợp đồng.</div>
            <div class="lw-crm-convert-subnote"><i class="fa-solid fa-circle-info"></i> Lưu ý: Tài khoản Cổng Khách Thuê (Tenant Portal) sẽ được tự động kích hoạt và cấp phát khi Hợp đồng thuê chính thức được ký duyệt.</div>
          </div>

          <form wire:submit.prevent="submitConvert">
            <div class="lw-crm-form-grid-2">
              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Mã số thuế *</label>
                <input type="text" wire:model.defer="tenantTaxCode" placeholder="0312345678" class="lw-crm-input">
                @error('tenantTaxCode') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Tên công ty doanh nghiệp *</label>
                <input type="text" wire:model.defer="tenantCompanyName" placeholder="Công ty TNHH Giải Pháp Số" class="lw-crm-input">
                @error('tenantCompanyName') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Người đại diện pháp luật *</label>
                <input type="text" wire:model.defer="tenantRepName" class="lw-crm-input">
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Chức vụ đại diện</label>
                <input type="text" wire:model.defer="tenantRepPosition" class="lw-crm-input">
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Email liên hệ / Đăng nhập *</label>
                <input type="email" wire:model.defer="tenantEmail" class="lw-crm-input">
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Số điện thoại liên hệ *</label>
                <input type="tel" wire:model.defer="tenantPhone" class="lw-crm-input">
              </div>
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Địa chỉ trụ sở chính</label>
              <input type="text" wire:model.defer="tenantHeadquarter" placeholder="Tầng 12, Tòa nhà Bitexco..." class="lw-crm-input">
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showConvertModal', false)">Hủy</button>
              <button type="submit" class="btn-mo-orange lw-crm-btn-green">
                <i class="fa-solid fa-check"></i> Xác Nhận Chuyển Đổi Khách Thuê
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- MODAL: BÀN GIAO MẬT KHẨU KHỞI TẠO TENANT VỪA CHUYỂN ĐỔI -->
  @if($showConvertedCredentialModal && !empty($convertedCredential))
    <div class="mo-modal show lw-crm-modal-show lw-crm-modal-show--top">
      <div class="mo-modal-box lw-crm-modal-box--cred"
           x-data="{
              copiedMsg: false,
              copyTemplate() {
                  const text = `Kính gửi Quý Khách thuê {{ $convertedCredential['company_name'] ?? '' }},\n\nHồ sơ doanh nghiệp của Quý khách đã được thiết lập thành công trên Cổng Khách Thuê (Tenant Portal):\n- Email đăng nhập: {{ $convertedCredential['login_email'] ?? '' }}\n- Mã định danh: {{ $convertedCredential['tenant_code'] ?? '' }}\n- Mật khẩu khởi tạo: {{ $convertedCredential['password'] ?? '' }}\n- Link Cổng Khách Thuê: {{ route('tenant-portal.page') }}\n\n(Lưu ý bảo mật: Quý khách vui lòng đổi mật khẩu mới ngay trong lần đầu tiên đăng nhập).\n\nTrân trọng,\nPhòng Kinh Doanh`;
                  navigator.clipboard.writeText(text).then(() => {
                      this.copiedMsg = true;
                      setTimeout(() => this.copiedMsg = false, 3000);
                  });
              }
           }">
        <div class="lw-crm-cred-head">
          <div class="lw-crm-cred-head-left">
            <span class="lw-crm-cred-icon">
              <i class="fa-solid fa-key"></i>
            </span>
            <div>
              <h3 class="lw-crm-cred-title">Khởi Tạo Hồ Sơ Khách Thuê Thành Công</h3>
              <p class="lw-crm-cred-sub">Bàn giao tài khoản Tenant Portal cho khách</p>
            </div>
          </div>
          <button wire:click="closeConvertedCredentialModal" class="lw-crm-cred-close">&times;</button>
        </div>

        <div class="lw-crm-cred-body">
          <div class="lw-crm-cred-ok">
            <i class="fa-solid fa-circle-check"></i> Đã cấp mã định danh <strong>{{ $convertedCredential['tenant_code'] ?? '' }}</strong> cho doanh nghiệp <strong>{{ $convertedCredential['company_name'] ?? '' }}</strong>.
          </div>

          <div class="lw-crm-cred-card">
            <div class="lw-crm-cred-row">
              <span class="lw-crm-cred-lbl">Email đăng nhập:</span>
              <span class="lw-crm-cred-val">{{ $convertedCredential['login_email'] ?? '' }}</span>
            </div>

            <div class="lw-crm-cred-row lw-crm-cred-row--pwd">
              <span class="lw-crm-cred-pwd-lbl">Mật khẩu ban đầu:</span>
              <span class="lw-crm-cred-pwd-val">
                {{ $convertedCredential['password'] ?? '' }}
              </span>
            </div>
          </div>

          <div class="lw-crm-cred-warn">
            <i class="fa-solid fa-triangle-exclamation"></i> <strong>Lưu ý:</strong> Mật khẩu này chỉ hiển thị lần đầu tại đây. Khách sẽ đổi mật khẩu mới trong lần đăng nhập đầu tiên.
          </div>
        </div>

        <div class="lw-crm-cred-foot">
          <button type="button" @click="copyTemplate()" class="btn-mo-outline lw-crm-cred-copy">
            <span x-text="copiedMsg ? '✓ Đã sao chép tin nhắn!' : '📋 Sao Chép Tin Nhắn Bàn Giao'"></span>
          </button>
          <button type="button" wire:click="closeConvertedCredentialModal" class="btn-mo-primary lw-crm-cred-close-btn">
            Đã Lưu & Đóng
          </button>
        </div>
      </div>
    </div>
  @endif

  <!-- MODAL: TẠO LEAD THỦ CÔNG (HOTLINE / OFFLINE) -->
  @if($showCreateModal)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--create">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--create">
            <i class="fa-solid fa-user-plus"></i> Nhập Hồ Sơ Lead Trực Tiếp (Hotline / Offline)
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showCreateModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <form wire:submit.prevent="submitCreateManual">
            <div class="lw-crm-form-grid-2">
              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Họ tên khách hàng *</label>
                <input type="text" wire:model.defer="manualContactName" placeholder="Trần Quốc Bảo" class="lw-crm-input">
                @error('manualContactName') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Số điện thoại *</label>
                <input type="tel" wire:model.defer="manualPhone" placeholder="0912 345 678" class="lw-crm-input">
                @error('manualPhone') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Email liên hệ *</label>
                <input type="email" wire:model.defer="manualEmail" placeholder="bao@alpha.vn" class="lw-crm-input">
                @error('manualEmail') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Tên công ty / Doanh nghiệp</label>
                <input type="text" wire:model.defer="manualCompanyName" placeholder="Công ty CP Alpha" class="lw-crm-input">
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Tòa nhà quan tâm</label>
                <select wire:model.defer="manualBuildingId" class="lw-crm-input">
                  <option value="">-- Chọn tòa nhà --</option>
                  @foreach($buildings as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Diện tích dự kiến (m²)</label>
                <input type="number" wire:model.defer="manualAreaSqm" placeholder="250" class="lw-crm-input">
              </div>
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Ghi chú yêu cầu của khách</label>
              <textarea wire:model.defer="manualNote" rows="3" placeholder="Yêu cầu tầng cao, hướng, ngân sách..." class="lw-crm-input"></textarea>
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showCreateModal', false)">Hủy</button>
              <button type="submit" class="btn-mo-orange">
                <i class="fa-solid fa-plus"></i> Lưu Khách Tiềm Năng
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
</div>
