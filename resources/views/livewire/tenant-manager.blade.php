<div>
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
                                        <button wire:click="downloadTenantLicense('{{ $t->id }}')" class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--license" title="Xem/Tải Giấy phép ĐKKD">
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

    <!-- MODAL 1: TẠO MỚI / CHỈNH SỬA HỒ SƠ KHÁCH THUÊ -->
    @if($showFormModal)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box">
                <div class="lw-tm-modal-head">
                    <h3 class="lw-tm-modal-title">
                        <i class="fa-solid fa-building"></i> {{ $isEditing ? 'Cập Nhật Hồ Sơ Khách Thuê' : 'Thêm Mới Hồ Sơ Khách Thuê Doanh Nghiệp' }}
                    </h3>
                    <button wire:click="closeFormModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-tm-modal-body">
                    <div class="lw-tm-form-grid">
                        <div>
                            <label class="lw-tm-label">Mã Khách Thuê:</label>
                            <input type="text" wire:model="tenant_code" {{ $isEditing ? 'readonly' : '' }}
                                class="lw-tm-input {{ $isEditing ? 'lw-tm-input--readonly' : '' }}">
                        </div>
                        <div>
                            <label class="lw-tm-label">Mã Số Thuế (MST): <span class="lw-tm-star">*</span></label>
                            <input type="text" wire:model="tax_code" placeholder="VD: 0303885555" class="lw-tm-input">
                            @error('tax_code') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Tên Công Ty / Doanh Nghiệp: <span class="lw-tm-star">*</span></label>
                        <input type="text" wire:model="company_name" placeholder="VD: CÔNG TY CỔ PHẦN CÔNG NGHỆ VNG" class="lw-tm-input">
                        @error('company_name') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="lw-tm-form-grid">
                        <div>
                            <label class="lw-tm-label">Người Đại Diện Pháp Luật: <span class="lw-tm-star">*</span></label>
                            <input type="text" wire:model="representative_name" placeholder="VD: Lê Hồng Minh" class="lw-tm-input">
                            @error('representative_name') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="lw-tm-label">Chức Vụ Đại Diện:</label>
                            <input type="text" wire:model="representative_position" placeholder="VD: Tổng Giám Đốc" class="lw-tm-input">
                        </div>
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Địa Chỉ Trụ Sở ĐKKD: <span class="lw-tm-star">*</span></label>
                        <input type="text" wire:model="headquarter_address" placeholder="VD: Tòa nhà Z06, Đường 13, KCX Tân Thuận, Quận 7, TP.HCM" class="lw-tm-input">
                        @error('headquarter_address') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="lw-tm-form-grid">
                        <div>
                            <label class="lw-tm-label">Email Đăng Nhập Portal: <span class="lw-tm-star">*</span></label>
                            <input type="email" wire:model="login_email" placeholder="contact@vng.com.vn" class="lw-tm-input">
                            @error('login_email') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="lw-tm-label">Email Nhận Thông Báo Cước: <span class="lw-tm-star">*</span></label>
                            <input type="email" wire:model="billing_email" placeholder="accounting@vng.com.vn" class="lw-tm-input">
                            @error('billing_email') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="lw-tm-form-grid">
                        <div>
                            <label class="lw-tm-label">Số Điện Thoại Liên Hệ: <span class="lw-tm-star">*</span></label>
                            <input type="text" wire:model="contact_phone" placeholder="0909123456" class="lw-tm-input">
                            @error('contact_phone') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                        @if(!$isEditing)
                            <div>
                                <div class="lw-tm-pwd-head">
                                    <label class="lw-tm-label lw-tm-label--inline">Mật Khẩu Khởi Tạo:</label>
                                    <button type="button" wire:click="$set('password', '{{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }}')" class="btn-mo-outline lw-tm-pwd-default-btn">
                                        <i class="fa-solid fa-key"></i> Mặc định
                                    </button>
                                </div>
                                <input type="text" wire:model="password" class="lw-tm-input lw-tm-input--mono">
                                @error('password') <span class="lw-tm-err">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>

                    <div class="lw-tm-upload-box">
                        <label class="lw-tm-label">
                            <i class="fa-solid fa-file-shield lw-tm-license-icon"></i> Giấy Phép Đăng Ký Kinh Doanh (ĐKKD) - PDF hoặc Ảnh Scan (Tùy chọn):
                        </label>
                        <input type="file" wire:model="licenseFile" accept=".pdf,image/png,image/jpeg" class="lw-tm-file-input">
                        <div wire:loading wire:target="licenseFile" class="lw-tm-file-loading">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang tải file lên tạm thời...
                        </div>
                        @error('licenseFile') <span class="lw-tm-err lw-tm-err--block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="lw-tm-modal-foot">
                    <button wire:click="closeFormModal" type="button" class="btn-mo-outline lw-tm-modal-btn">Hủy Bỏ</button>
                    <button wire:click="saveTenant" type="button" class="btn-mo-orange lw-tm-modal-btn--save">
                        <i class="fa-solid fa-floppy-disk"></i> {{ $isEditing ? 'Lưu Thay Đổi' : 'Tạo Khách Thuê' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CHI TIẾT HỒ SƠ DOANH NGHIỆP & LỊCH SỬ HỢP ĐỒNG -->
    @if($showDetailModal && $selectedTenant)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-tm-modal-box--lg">
                <div class="lw-tm-modal-head">
                    <div>
                        <h3 class="lw-tm-modal-title">
                            {{ $selectedTenant->company_name }}
                        </h3>
                        <div class="lw-tm-modal-sub">Mã khách: {{ $selectedTenant->tenant_code }} | MST: {{ $selectedTenant->tax_code }}</div>
                    </div>
                    <button wire:click="closeDetailModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-tm-modal-body">
                    <div class="lw-tm-detail-info-box">
                        <div class="lw-tm-detail-grid">
                            <div><strong>Người đại diện:</strong> {{ $selectedTenant->representative_name }} ({{ $selectedTenant->representative_position }})</div>
                            <div><strong>Số điện thoại:</strong> {{ $selectedTenant->contact_phone }}</div>
                            <div><strong>Email đăng nhập:</strong> {{ $selectedTenant->login_email }}</div>
                            <div><strong>Email nhận cước:</strong> {{ $selectedTenant->billing_email }}</div>
                            <div class="lw-tm-detail-span2"><strong>Trụ sở:</strong> {{ $selectedTenant->headquarter_address }}</div>
                        </div>
                    </div>

                    <!-- Hồ sơ Giấy phép ĐKKD (Supabase Private Storage) -->
                    <div class="lw-tm-license-card">
                        <div class="lw-tm-license-head">
                            <div class="lw-tm-license-title-wrap">
                                <i class="fa-solid fa-file-shield lw-tm-license-shield"></i>
                                <span class="lw-tm-license-heading">Giấy Phép Đăng Ký Kinh Doanh (ĐKKD)</span>
                                @if(!empty($selectedTenant->business_license_private_path) && $selectedTenant->business_license_private_path !== 'licenses/default.pdf')
                                    <span class="lw-tm-license-pill lw-tm-license-pill--ok">
                                        <i class="fa-solid fa-circle-check"></i> Đã lưu trữ Private S3
                                    </span>
                                @else
                                    <span class="lw-tm-license-pill lw-tm-license-pill--missing">
                                        <i class="fa-solid fa-triangle-exclamation"></i> Chưa tải file scan
                                    </span>
                                @endif
                            </div>

                            @if(!empty($selectedTenant->business_license_private_path) && $selectedTenant->business_license_private_path !== 'licenses/default.pdf')
                                <button wire:click="downloadTenantLicense('{{ $selectedTenant->id }}')" type="button" class="btn-mo-orange lw-tm-license-btn">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem / Tải Giấy Phép (Signed URL 10 phút)
                                </button>
                            @endif
                        </div>

                        <!-- Form tải lên file ĐKKD mới -->
                        <div class="lw-tm-license-upload-row">
                            <div class="lw-tm-license-upload-col">
                                <label class="lw-tm-license-upload-lbl">
                                    Đính kèm / Thay thế Giấy phép ĐKKD (PDF, PNG, JPG - Tối đa 10MB):
                                </label>
                                <input type="file" wire:model="licenseFile" accept=".pdf,image/png,image/jpeg" class="lw-tm-file-input">
                                <div wire:loading wire:target="licenseFile" class="lw-tm-file-loading">
                                    <i class="fa-solid fa-spinner fa-spin"></i> Đang tải file lên tạm thời...
                                </div>
                                @error('licenseFile') <span class="lw-tm-err lw-tm-err--block">{{ $message }}</span> @enderror
                            </div>
                            @if($licenseFile)
                                <button wire:click="uploadDetailLicense" type="button" class="btn-mo-orange lw-tm-license-btn">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Lưu Vào Supabase Private
                                </button>
                            @endif
                        </div>
                    </div>

                    <h4 class="lw-tm-contracts-h4">Các Hợp Đồng Thuê Của Doanh Nghiệp:</h4>
                    <table class="lw-tm-contracts-table">
                        <thead>
                            <tr class="lw-tm-contracts-thead-tr">
                                <th class="lw-tm-contracts-cell">Số HĐ</th>
                                <th class="lw-tm-contracts-cell">Tòa Nhà</th>
                                <th class="lw-tm-contracts-cell">Diện Tích</th>
                                <th class="lw-tm-contracts-cell">Thời Hạn</th>
                                <th class="lw-tm-contracts-cell">Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedTenant->contracts as $c)
                                <tr class="lw-tm-contracts-tr">
                                    <td class="lw-tm-contracts-cell"><strong>{{ $c->contract_number }}</strong></td>
                                    <td class="lw-tm-contracts-cell">{{ $c->building?->name }}</td>
                                    <td class="lw-tm-contracts-cell">{{ number_format($c->total_leased_area_sqm, 0) }} m²</td>
                                    <td class="lw-tm-contracts-cell">{{ \Carbon\Carbon::parse($c->start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($c->end_date)->format('d/m/Y') }}</td>
                                    <td class="lw-tm-contracts-cell">
                                        <span class="badge-filament {{ $c->status === 'ACTIVE' ? 'success' : 'info' }}">{{ $c->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="lw-tm-contracts-empty">Khách thuê chưa ký hợp đồng nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="lw-tm-modal-foot">
                    <button wire:click="closeDetailModal" class="btn-mo-outline lw-tm-modal-btn">Đóng</button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL CẤP LẠI MẬT KHẨU TẠM THỜI CHO KHÁCH THUÊ (ADMIN-ASSISTED RESET) --}}
    @if($showResetModal && $resetTenant)
        <div class="lw-tm-modal-backdrop lw-tm-modal-backdrop--reset">
            <div class="lw-tm-modal-box lw-tm-modal-box--reset"
                 x-data="{
                    copiedMsg: false,
                    copyTemplate() {
                        const text = `Kính gửi Quý Khách thuê {{ $resetTenant->company_name }},\n\nBan Quản Lý Tòa Nhà đã cấp lại mật khẩu tạm thời cho tài khoản Cổng Khách Thuê của Quý khách:\n- Email đăng nhập: {{ $resetTenant->login_email }}\n- Mã khách thuê: {{ $resetTenant->tenant_code }}\n- Mật khẩu tạm thời mới: {{ $generatedNewPassword }}\n- Đường dẫn đăng nhập: {{ route('tenant-portal.page') }}\n\n(Lưu ý: Quý khách vui lòng đổi lại mật khẩu cá nhân ngay sau khi đăng nhập).\n\nTrân trọng,\nBan Quản Lý Tòa Nhà`;
                        navigator.clipboard.writeText(text).then(() => {
                            this.copiedMsg = true;
                            setTimeout(() => this.copiedMsg = false, 3000);
                        });
                    }
                 }">
                <div class="lw-tm-reset-head">
                    <div class="lw-tm-reset-head-left">
                        <span class="lw-tm-reset-icon-circle">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <div>
                            <h3 class="lw-tm-reset-title">Cấp Lại Mật Khẩu Tạm Thời Khách Thuê</h3>
                            <p class="lw-tm-reset-sub">Hỗ trợ khách quên mật khẩu hoặc đổi nhân sự phụ trách</p>
                        </div>
                    </div>
                    <button wire:click="closeResetModal" class="lw-tm-reset-close">&times;</button>
                </div>

                <div class="lw-tm-reset-body">
                    @if(empty($generatedNewPassword))
                        <div class="lw-tm-reset-confirm-text">
                            Bạn có chắc chắn muốn cấp lại mật khẩu tạm thời cho doanh nghiệp:
                            <strong class="lw-tm-reset-company">{{ $resetTenant->company_name }}</strong>
                            (Email: <code class="lw-tm-reset-email">{{ $resetTenant->login_email }}</code>)
                        </div>

                        <div class="lw-tm-reset-warn-box">
                            <i class="fa-solid fa-triangle-exclamation"></i> <strong>Quy trình xử lý an toàn:</strong>
                            <ul class="lw-tm-reset-warn-list">
                                <li>Hệ thống sẽ tự động cấp lại mật khẩu mặc định chuẩn bảo mật ({{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }}).</li>
                                <li>Thu hồi (Revoke) mọi phiên làm việc cũ của khách thuê.</li>
                                <li>Đẩy thông báo email mới vào hàng đợi Queue gửi tới khách.</li>
                                <li>Yêu cầu khách thuê đổi mật khẩu mới ở lần đăng nhập tiếp theo.</li>
                            </ul>
                        </div>

                        <div class="lw-tm-reset-foot">
                            <button type="button" wire:click="closeResetModal" class="btn-mo-outline lw-tm-reset-btn-cancel">Hủy bỏ</button>
                            <button type="button" wire:click="confirmResetPassword" class="btn-mo-primary lw-tm-reset-btn-confirm">
                                <i class="fa-solid fa-arrows-rotate"></i> Xác Nhận Cấp Mật Khẩu Mới
                            </button>
                        </div>
                    @else
                        <div class="lw-tm-reset-ok-box">
                            <i class="fa-solid fa-circle-check"></i> Đã cấp lại mật khẩu mới và kích hoạt gửi email thông báo qua Queue!
                        </div>

                        <div class="lw-tm-reset-pwd-card">
                            <div class="lw-tm-reset-pwd-lbl">Mật khẩu tạm thời mới (Chỉ hiển thị 1 lần):</div>
                            <div class="lw-tm-reset-pwd-row">
                                <span class="lw-tm-reset-pwd-val">
                                    {{ $generatedNewPassword }}
                                </span>
                            </div>
                        </div>

                        <div class="lw-tm-reset-done-foot">
                            <button type="button" @click="copyTemplate()" class="btn-mo-outline lw-tm-reset-copy-btn">
                                <span x-text="copiedMsg ? '✓ Đã sao chép tin nhắn!' : '📋 Sao chép tin nhắn Zalo/Email'"></span>
                            </button>
                            <button type="button" wire:click="closeResetModal" class="btn-mo-primary lw-tm-reset-close-btn">
                                Đã Lưu & Đóng
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
