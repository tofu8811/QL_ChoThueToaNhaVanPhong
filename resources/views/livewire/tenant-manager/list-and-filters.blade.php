    <!-- Header & Action Bar -->
    <div class="filament-page-header lw-tm-header">
        <div>
            <div class="filament-breadcrumbs lw-tm-breadcrumbs">
                Quản Trị Doanh Nghiệp / Danh Sách Khách Thuê
            </div>
            <h1 class="filament-page-title lw-tm-title">
                <i class="fa-solid fa-building-user"></i> Quản Lý Hồ Sơ Khách Thuê Doanh Nghiệp
            </h1>
        </div>
        <div>
            <button wire:click="openCreateModal" class="btn-mo-orange lw-tm-add-btn">
                <i class="fa-solid fa-plus"></i> Thêm Khách Thuê Mới
            </button>
        </div>
    </div>

    <!-- Flash Alert -->
    @if ($flashMessage)
        @php
            $flashVariant = $flashType === 'success' ? 'lw-tm-flash--success' : ($flashType === 'warning' ? 'lw-tm-flash--warning' : 'lw-tm-flash--error');
        @endphp
        <div class="lw-tm-flash {{ $flashVariant }}">
            <div class="lw-tm-flash-body">
                <i class="fa-solid {{ $flashType === 'success' ? 'fa-circle-check' : ($flashType === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-exclamation') }}"></i>
                <span>{{ $flashMessage }}</span>
            </div>
            <button wire:click="$set('flashMessage', null)" class="lw-tm-flash-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="filament-card lw-tm-filter-card">
        <div class="lw-tm-filter-grid">
            <div>
                <label class="lw-tm-filter-label">Tìm kiếm khách thuê:</label>
                <div class="lw-tm-search-row">
                    <div class="lw-tm-search-box">
                        <i class="fa-solid fa-magnifying-glass lw-tm-search-icon"></i>
                        <input type="text" wire:model="searchKeyword" wire:keydown.enter="$refresh" placeholder="Nhập Tên công ty, MST, Mã khách, Người đại diện..." class="lw-tm-search-input">
                        @if(!empty($searchKeyword))
                            <button type="button" wire:click="$set('searchKeyword', '')" class="lw-tm-search-clear" title="Xóa tìm kiếm">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        @endif
                    </div>
                    <button type="button" wire:click="$refresh" class="lw-tm-search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                    </button>
                </div>
            </div>

            <div>
                <label class="lw-tm-filter-label">Trạng thái tài khoản:</label>
                <select wire:model.live="selectedStatus" class="lw-tm-select">
                    <option value="all">Tất cả trạng thái</option>
                    <option value="ACTIVE">ACTIVE (Đang hoạt động)</option>
                    <option value="LOCKED">LOCKED (Bị khóa / Vô hiệu hóa)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tenants Table -->
    <div class="filament-card lw-tm-table-card">
        <div class="lw-tm-table-scroll">
            <table class="mo-table lw-tm-table">
                <thead>
                    <tr class="lw-tm-thead-tr">
                        <th class="lw-tm-th">Mã Khách</th>
                        <th class="lw-tm-th">Tên Doanh Nghiệp</th>
                        <th class="lw-tm-th">Mã Số Thuế</th>
                        <th class="lw-tm-th">Đại Diện Pháp Luật</th>
                        <th class="lw-tm-th">Liên Hệ & Hóa Đơn</th>
                        <th class="lw-tm-th">Số HĐ Thuê</th>
                        <th class="lw-tm-th">Trạng Thái</th>
                        <th class="lw-tm-th lw-tm-th--right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $t)
                        <tr class="lw-tm-tr">
                            <td class="lw-tm-td">
                                <strong class="lw-tm-code">{{ $t->tenant_code }}</strong>
                            </td>
                            <td class="lw-tm-td">
                                <div class="lw-tm-company">{{ $t->company_name }}</div>
                                <div class="lw-tm-addr">
                                    <i class="fa-solid fa-location-dot"></i> {{ $t->headquarter_address }}
                                </div>
                            </td>
                            <td class="lw-tm-td">
                                <span class="lw-tm-tax">{{ $t->tax_code }}</span>
                            </td>
                            <td class="lw-tm-td">
                                <div>{{ $t->representative_name }}</div>
                                <div class="lw-tm-sub">{{ $t->representative_position ?? 'Đại diện' }}</div>
                            </td>
                            <td class="lw-tm-td lw-tm-td--contact">
                                <div><i class="fa-regular fa-envelope lw-tm-contact-icon"></i> {{ $t->login_email }}</div>
                                <div class="lw-tm-phone-row"><i class="fa-solid fa-phone lw-tm-phone-icon"></i> {{ $t->contact_phone }}</div>
                            </td>
                            <td class="lw-tm-td lw-tm-td--center">
                                <span class="lw-tm-contracts-pill">
                                    {{ $t->contracts_count }} HĐ
                                </span>
                            </td>
                            <td class="lw-tm-td">
                                <span class="badge-filament {{ $t->status === 'ACTIVE' ? 'success' : 'danger' }} lw-tm-status-badge">
                                    {{ $t->status === 'ACTIVE' ? 'Hoạt động' : 'Bị khóa' }}
                                </span>
                            </td>
                            <td class="lw-tm-td lw-tm-td--right">
                                <div class="lw-tm-actions">
                                    <button wire:click="openDetailModal('{{ $t->id }}')" class="btn-mo-outline lw-tm-act-btn" title="Xem hồ sơ & Giấy phép ĐKKD">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if(!empty($t->business_license_private_path) && $t->business_license_private_path !== 'licenses/default.pdf')
                                        <button type="button" disabled class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--license" style="opacity:0.55;cursor:not-allowed;" title="Tính năng tải Giấy phép ĐKKD đang tạm khóa">
                                            <i class="fa-solid fa-file-shield"></i>
                                        </button>
                                    @endif
                                    <button wire:click="openEditModal('{{ $t->id }}')" class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--edit" title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button wire:click="openResetModal('{{ $t->id }}')" class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--reset" title="Cấp lại mật khẩu tạm thời">
                                        <i class="fa-solid fa-key"></i>
                                    </button>
                                    @if($t->status === 'ACTIVE')
                                        <button wire:click="deactivateTenant('{{ $t->id }}')" 
                                            wire:confirm="Bạn có chắc chắn muốn vô hiệu hóa khách thuê này? Hành động này sẽ bị chặn nếu còn hợp đồng hoặc công nợ chưa giải quyết."
                                            class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--lock" title="Khóa tài khoản">
                                            <i class="fa-solid fa-lock"></i>
                                        </button>
                                    @else
                                        <button wire:click="activateTenant('{{ $t->id }}')" class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--unlock" title="Mở khóa tài khoản">
                                            <i class="fa-solid fa-lock-open"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="lw-tm-empty-td">
                                <i class="fa-solid fa-building-circle-xmark lw-tm-empty-icon"></i>
                                <span class="lw-tm-empty-text">Không có dữ liệu khách thuê phù hợp.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tenants->hasPages())
            <div class="lw-tm-pagination">
                {{ $tenants->links() }}
            </div>
        @endif
    </div>

