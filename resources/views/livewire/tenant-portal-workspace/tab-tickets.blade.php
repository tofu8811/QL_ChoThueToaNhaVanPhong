        <!-- TAB 3: YÊU CẦU HỖ TRỢ KỸ THUẬT & ĐĂNG KÝ THI CÔNG NGOÀI GIỜ -->
            <div class="filament-page-header lw-tp-page-head lw-tp-page-head--wrap">
                <div>
                    <div class="filament-breadcrumbs lw-tm-breadcrumbs">Cổng khách thuê / Dịch vụ & CSKH</div>
                    <h1 class="filament-page-title lw-tm-title">
                        <i class="fa-solid fa-headset"></i> Yêu Cầu Hỗ Trợ, Sửa Chữa & Đăng Ký Thi Công
                    </h1>
                    <p class="lw-tp-tk-sub">
                        Báo cáo sự cố kỹ thuật (điện, nước, điều hòa, vệ sinh) hoặc nộp đơn xin đăng ký thi công nội thất ngoài giờ; theo dõi tiến độ xử lý và đánh giá chất lượng dịch vụ CSAT.
                    </p>
                </div>
                <div class="lw-tp-tk-head-actions">
                    <button wire:click="$refresh" type="button" class="btn-mo-outline lw-tp-tk-btn-refresh">
                        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
                    </button>
                    <button type="button" class="btn-mo-outline lw-tp-tk-btn-afterhours" onclick="openTenantAfterHoursModal()">
                        <i class="fa-solid fa-clock"></i> Đăng ký thi công ngoài giờ
                    </button>
                    <button type="button" class="btn-mo-primary lw-tp-tk-btn-create" onclick="openTenantTicketModal()">
                        <i class="fa-solid fa-plus"></i> Tạo Ticket kỹ thuật
                    </button>
                </div>
            </div>

            <!-- 4 Thẻ KPI thống kê Ticket -->
            <div class="filament-widgets-grid lw-tp-stats-grid lw-tp-stats-grid--tickets">
                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Tổng số yêu cầu</div>
                    <div class="lw-tp-kpi-val">{{ $totalTicketsCount }} <span class="lw-tp-kpi-unit">phiếu</span></div>
                    <div class="lw-tp-kpi-foot"><i class="fa-solid fa-receipt"></i> Tất cả các kỳ</div>
                </div>

                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Sự cố kỹ thuật</div>
                    @php
                        $maintCount = $tenantTickets->filter(function($t) {
                            $c = is_object($t->category) ? ($t->category->value ?? $t->category) : $t->category;
                            return in_array($c, ['MAINTENANCE', 'REPAIR', 'SECURITY_CLEANING']);
                        })->count();
                    @endphp
                    <div class="lw-tp-kpi-val lw-tp-kpi-val--blue">{{ $maintCount }} <span class="lw-tp-kpi-unit">sự cố</span></div>
                    <div class="lw-tp-kpi-foot lw-tp-kpi-foot--blue"><i class="fa-solid fa-wrench"></i> Điện, nước, HVAC</div>
                </div>

                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Đăng ký thi công</div>
                    @php
                        $constCount = $tenantTickets->filter(function($t) {
                            $c = is_object($t->category) ? ($t->category->value ?? $t->category) : $t->category;
                            return in_array($c, ['OVERTIME_CONSTRUCTION', 'CONSTRUCTION']);
                        })->count();
                    @endphp
                    <div class="lw-tp-kpi-val lw-tp-kpi-val--amber">{{ $constCount }} <span class="lw-tp-kpi-unit">đơn</span></div>
                    <div class="lw-tp-kpi-foot lw-tp-kpi-foot--amber"><i class="fa-solid fa-hammer"></i> Ngoài giờ & Nội thất</div>
                </div>

                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Đang xử lý / Chờ nghiệm thu</div>
                    <div class="lw-tp-kpi-val lw-tp-kpi-val--purple">{{ $openTicketsCount }} <span class="lw-tp-kpi-unit">phiếu</span></div>
                    <div class="lw-tp-kpi-foot lw-tp-kpi-foot--purple"><i class="fa-solid fa-clock-rotate-left"></i> BQL đang giải quyết</div>
                </div>
            </div>

            <!-- Bộ lọc & Tìm kiếm Ticket với nút X bo tròn -->
            <div class="filament-card lw-tm-filter-card">
                <div class="lw-tp-tk-filter-row">
                    <div class="lw-tp-tk-search-group">
                        <div class="lw-tp-tk-search-box">
                            <i class="fa-solid fa-magnifying-glass lw-tm-search-icon"></i>
                            <input type="text" wire:model="ticketSearchKeyword" wire:keydown.enter="$refresh" placeholder="Tìm theo mã ticket, tiêu đề, mô tả sự cố..." class="lw-tm-search-input">
                            @if(!empty($ticketSearchKeyword))
                                <button type="button" wire:click="clearTicketSearch" class="lw-tm-search-clear" title="Xóa tìm kiếm">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            @endif
                        </div>
                        <button type="button" wire:click="$refresh" class="lw-tm-search-btn">
                            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                        </button>
                    </div>

                    <div class="lw-tp-tk-selects">
                        <select wire:model.live="ticketCategory" class="lw-tp-tk-select">
                            <option value="ALL">Tất cả Phân Loại</option>
                            <option value="MAINTENANCE">Sự cố kỹ thuật / Bảo trì</option>
                            <option value="OVERTIME_CONSTRUCTION">Đăng ký thi công ngoài giờ</option>
                            <option value="SECURITY_CLEANING">An ninh / Vệ sinh</option>
                            <option value="SERVICE_COMPLAINT">Khiếu nại dịch vụ</option>
                        </select>

                        <select wire:model.live="ticketStatus" class="lw-tp-tk-select">
                            <option value="ALL">Tất cả Trạng Thái</option>
                            <option value="NEW">Mới tiếp nhận</option>
                            <option value="OPEN">BQL đã mở phiếu</option>
                            <option value="IN_PROGRESS">Đang xử lý</option>
                            <option value="WAITING_CONFIRMATION">Chờ nghiệm thu</option>
                            <option value="RESOLVED">Đã khắc phục</option>
                            <option value="COMPLETED">Khách đã nghiệm thu</option>
                            <option value="CLOSED">Hoàn tất / Đã đóng</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Bảng danh sách Ticket -->
            <div class="filament-card lw-tp-card">
                <div class="lw-tm-table-scroll">
                    <table class="mo-table lw-tm-table">
                        <thead>
                            <tr class="lw-tm-thead-tr">
                                <th class="lw-tm-th">Mã Ticket</th>
                                <th class="lw-tm-th">Phân Loại</th>
                                <th class="lw-tm-th">Tiêu Đề / Nội Dung</th>
                                <th class="lw-tm-th">Vị Trí & Tòa Nhà</th>
                                <th class="lw-tm-th">Thời Gian Gửi</th>
                                <th class="lw-tm-th">Mức Ưu Tiên</th>
                                <th class="lw-tm-th">Tiến Độ Xử Lý</th>
                                <th class="lw-tm-th lw-tm-th--right">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenantTickets as $tk)
                                @php
                                    $stRaw = is_object($tk->status) ? ($tk->status->value ?? 'NEW') : $tk->status;
                                    $catRaw = is_object($tk->category) ? ($tk->category->value ?? 'MAINTENANCE') : $tk->category;
                                    $priRaw = is_object($tk->priority) ? ($tk->priority->value ?? 'NORMAL') : $tk->priority;

                                    $catName = match($catRaw) {
                                        'OVERTIME_CONSTRUCTION' => 'Thi công ngoài giờ',
                                        'SECURITY_CLEANING' => 'An ninh & Vệ sinh',
                                        'SERVICE_COMPLAINT' => 'Khiếu nại dịch vụ',
                                        default => 'Sự cố kỹ thuật',
                                    };

                                    $catBadge = match($catRaw) {
                                        'OVERTIME_CONSTRUCTION' => 'warning',
                                        'SECURITY_CLEANING' => 'info',
                                        'SERVICE_COMPLAINT' => 'danger',
                                        default => 'primary',
                                    };

                                    $stName = match($stRaw) {
                                        'NEW' => 'Mới tiếp nhận',
                                        'OPEN' => 'BQL đã mở',
                                        'IN_PROGRESS' => 'Đang xử lý',
                                        'ON_HOLD' => 'Tạm hoãn',
                                        'WAITING_CONFIRMATION', 'RESOLVED' => 'Chờ nghiệm thu',
                                        'COMPLETED' => 'Đã nghiệm thu',
                                        'CLOSED' => 'Đã đóng',
                                        default => $stRaw,
                                    };

                                    $stBadge = match($stRaw) {
                                        'NEW' => 'badge-filament info',
                                        'OPEN', 'IN_PROGRESS' => 'badge-filament warning',
                                        'WAITING_CONFIRMATION', 'RESOLVED' => 'badge-filament purple',
                                        'COMPLETED', 'CLOSED' => 'badge-filament success',
                                        default => 'badge-filament secondary',
                                    };

                                    $priClass = match($priRaw) {
                                        'URGENT' => 'lw-tp-pri-badge--urgent',
                                        'HIGH' => 'lw-tp-pri-badge--high',
                                        default => 'lw-tp-pri-badge--default',
                                    };
                                @endphp
                                <tr class="lw-tm-tr">
                                    <td class="lw-tm-td">
                                        <strong class="lw-tp-tk-code" onclick="openTicketDetail('{{ $tk->id }}')">
                                            {{ $tk->ticket_code ?: '#TK-' . substr($tk->id, 0, 8) }}
                                        </strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="badge-filament {{ $catBadge }}">{{ $catName }}</span>
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-title-td">
                                        <div class="lw-tp-tk-title" title="{{ $tk->title }}">
                                            {{ $tk->title }}
                                        </div>
                                        <div class="lw-tp-tk-desc">
                                            {{ $tk->description }}
                                        </div>
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-loc-td">
                                        <div><i class="fa-solid fa-building lw-tp-tk-loc-icon"></i> {{ $tk->building?->name ?? 'Tòa nhà văn phòng' }}</div>
                                        @if($tk->unit)
                                            <div class="lw-tm-sub">Mặt bằng: <strong>{{ $tk->unit->unit_code }}</strong> (Tầng {{ $tk->unit->floor_number }})</div>
                                        @endif
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-time-td">
                                        {{ $tk->created_at ? $tk->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') : 'Vừa xong' }}
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="lw-tp-pri-badge {{ $priClass }}">
                                            {{ $priRaw }}
                                        </span>
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="{{ $stBadge }} lw-tp-tk-status-badge">{{ $stName }}</span>
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-actions-td">
                                        <button type="button" class="btn-mo-primary lw-tp-tk-act-btn" onclick="openTicketDetail('{{ $tk->id }}')">
                                            <i class="fa-solid fa-eye"></i> Chi tiết
                                        </button>
                                        @if(in_array($stRaw, ['WAITING_CONFIRMATION', 'RESOLVED']))
                                            <button type="button" class="btn-mo-orange lw-tp-tk-act-btn lw-tp-tk-act-btn--ml" onclick="openConfirmTicketModal('{{ $tk->id }}')">
                                                <i class="fa-solid fa-check"></i> Nghiệm thu
                                            </button>
                                        @endif
                                        @if(in_array($stRaw, ['COMPLETED', 'CLOSED']))
                                            <button type="button" class="btn-mo-outline lw-tp-tk-act-btn lw-tp-tk-act-btn--ml lw-tp-tk-act-btn--rate" onclick="openRateTicketModal('{{ $tk->id }}')">
                                                <i class="fa-solid fa-star"></i> Đánh giá CSAT
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="lw-tp-tk-empty-td">
                                        <div class="lw-tp-tk-empty-circle">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div class="lw-tp-tk-empty-title">Hiện tại không có yêu cầu sự cố nào!</div>
                                        <p class="lw-tp-tk-empty-desc">Văn phòng của bạn đang vận hành ổn định. Nếu gặp bất kỳ sự cố kỹ thuật hoặc cần đăng ký thi công, hãy gửi yêu cầu ngay.</p>
                                        <div class="lw-tp-tk-empty-actions">
                                            <button type="button" class="btn-mo-primary lw-tp-tk-empty-btn-create" onclick="openTenantTicketModal()">
                                                <i class="fa-solid fa-plus"></i> Tạo Ticket kỹ thuật
                                            </button>
                                            <button type="button" class="btn-mo-outline lw-tp-tk-empty-btn-after" onclick="openTenantAfterHoursModal()">
                                                <i class="fa-solid fa-clock"></i> Đăng ký thi công ngoài giờ
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

