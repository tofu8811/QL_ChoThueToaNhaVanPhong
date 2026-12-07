    <!-- MODAL 3: GIA HẠN HỢP ĐỒNG (RENEW) -->
    @if($showRenewModal && $renewContract)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-cm-modal-box--sm">
                <div class="lw-tm-modal-head">
                    <h3 class="lw-cm-sm-title">
                        <i class="fa-solid fa-arrows-rotate"></i> Lập Phụ Lục Gia Hạn Hợp Đồng
                    </h3>
                    <button wire:click="closeRenewModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-cm-sm-body">
                    <p class="lw-cm-sm-desc">
                        Gia hạn hợp đồng số <strong>{{ $renewContract->contract_number }}</strong> của đối tác <strong>{{ $renewContract->tenant?->company_name }}</strong>.
                    </p>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Số HĐ Phụ Lục Mới:</label>
                        <input type="text" wire:model="renew_contract_number" class="lw-tm-input">
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Ngày Hết Hạn Chu Kỳ Mới: <span class="lw-tm-star">*</span></label>
                        <input type="date" wire:model="new_end_date" class="lw-tm-input">
                        @error('new_end_date') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="lw-cm-sm-foot">
                    <button wire:click="closeRenewModal" class="btn-mo-outline lw-cm-sm-btn">Hủy</button>
                    <button wire:click="confirmRenew" wire:loading.attr="disabled" class="btn-mo-primary lw-cm-sm-btn--save">
                        <span wire:loading.remove wire:target="confirmRenew">
                            <i class="fa-solid fa-check"></i> Xác Nhận Gia Hạn
                        </span>
                        <span wire:loading wire:target="confirmRenew">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: THANH LÝ HỢP ĐỒNG (TERMINATE) -->
    @if($showTerminateModal && $terminateContract)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-cm-modal-box--md">
                <div class="lw-tm-modal-head">
                    <h3 class="lw-cm-sm-title lw-cm-sm-title--danger">
                        <i class="fa-solid fa-file-excel"></i> Thanh Lý Hợp Đồng & Hoàn Trả Mặt Bằng
                    </h3>
                    <button wire:click="closeTerminateModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-cm-sm-body">
                    <div class="lw-cm-term-warn">
                        Hợp đồng: <strong>{{ $terminateContract->contract_number }}</strong>. Tổng cọc ban đầu: <strong>{{ number_format($maxDepositAllowed, 0, ',', '.') }} VNĐ</strong>.
                        Sau khi hoàn tất thanh lý, toàn bộ mặt bằng thuê sẽ được tự động giải phóng về trạng thái <strong>TRỐNG (AVAILABLE)</strong>.
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Ngày Thanh Lý Nghiệm Thu: <span class="lw-tm-star">*</span></label>
                        <input type="date" wire:model="terminated_at" class="lw-tm-input">
                    </div>

                    <div class="lw-cm-term-grid">
                        <div>
                            <label class="lw-tm-label">Tiền Cọc Hoàn Trả (VNĐ):</label>
                            <input type="number" wire:model="refund_deposit_amount" class="lw-tm-input">
                        </div>
                        <div>
                            <label class="lw-tm-label">Tiền Phạt / Khấu Trừ (VNĐ):</label>
                            <input type="number" wire:model="penalty_deposit_amount" class="lw-tm-input">
                        </div>
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Lý Do Thanh Lý & Ghi Chú: <span class="lw-tm-star">*</span></label>
                        <textarea wire:model="termination_note" rows="3" placeholder="Nhập lý do thanh lý, tình trạng bàn giao mặt bằng..." class="lw-tm-input"></textarea>
                        @error('termination_note') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="lw-cm-sm-foot">
                    <button wire:click="closeTerminateModal" class="btn-mo-outline lw-cm-sm-btn">Hủy</button>
                    <button wire:click="confirmTerminate" wire:loading.attr="disabled" class="btn-mo-primary lw-cm-sm-btn--danger">
                        <span wire:loading.remove wire:target="confirmTerminate">
                            <i class="fa-solid fa-triangle-exclamation"></i> Xác Nhận Thanh Lý
                        </span>
                        <span wire:loading wire:target="confirmTerminate">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL BÀN GIAO TÀI KHOẢN KHÁCH THUÊ LẦN ĐẦU (ONE-TIME CREDENTIAL REVEAL) --}}
    @if($showCredentialModal && !empty($issuedCredentials))
        <div class="lw-tm-modal-backdrop lw-cm-modal-backdrop--cred">
            <div class="lw-tm-modal-box lw-cm-modal-box--cred"
                 x-data="{
                    copied: false,
                    copiedPass: false,
                    copyTemplate() {
                        const text = `Kính gửi Quý Doanh nghiệp {{ $issuedCredentials['company_name'] ?? '' }},\n\nHợp đồng thuê văn phòng số {{ $issuedCredentials['contract_number'] ?? '' }} tại {{ $issuedCredentials['building_name'] ?? 'Tòa nhà' }} đã được ký duyệt chính thức.\n\nThông tin tài khoản Cổng Khách Thuê (Tenant Portal):\n- Đường dẫn đăng nhập: {{ route('tenant-portal.page') }}\n- Email đăng nhập: {{ $issuedCredentials['login_email'] ?? '' }}\n- Mã khách thuê: {{ $issuedCredentials['tenant_code'] ?? '' }}\n- Mật khẩu khởi tạo: {{ $issuedCredentials['password'] ?? '' }}\n\n(Lưu ý bảo mật: Quý khách vui lòng đổi mật khẩu mới ngay trong lần đầu tiên đăng nhập).\n\nTrân trọng,\nBan Quản Lý Tòa Nhà`;
                        navigator.clipboard.writeText(text).then(() => {
                            this.copied = true;
                            setTimeout(() => this.copied = false, 3000);
                        });
                    },
                    copyPasswordOnly() {
                        navigator.clipboard.writeText('{{ $issuedCredentials['password'] ?? '' }}').then(() => {
                            this.copiedPass = true;
                            setTimeout(() => this.copiedPass = false, 2500);
                        });
                    }
                 }">
                <div class="lw-cm-cred-head">
                    <div class="lw-tm-reset-head-left">
                        <span class="lw-cm-cred-icon">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <div>
                            <h3 class="lw-cm-cred-title">Hợp Đồng Đã Ký & Kích Hoạt Tài Khoản Khách Thuê</h3>
                            <p class="lw-crm-cred-sub">Bàn giao tài khoản Cổng Khách Thuê (Tenant Portal)</p>
                        </div>
                    </div>
                    <button wire:click="closeCredentialModal" class="lw-tm-reset-close">&times;</button>
                </div>

                <div class="lw-cm-cred-body">
                    <div class="lw-cm-cred-queue-box">
                        <i class="fa-solid fa-paper-plane lw-cm-cred-plane-icon"></i>
                        <div class="lw-cm-cred-queue-text">
                            Hệ thống đã tự động đẩy tác vụ gửi email bàn giao tài khoản vào <strong>Laravel Queue</strong> tới hòm thư:
                            <strong>{{ $issuedCredentials['login_email'] ?? '' }}</strong>
                            @if(!empty($issuedCredentials['billing_email']) && $issuedCredentials['billing_email'] !== $issuedCredentials['login_email'])
                                và CC: <strong>{{ $issuedCredentials['billing_email'] }}</strong>
                            @endif
                        </div>
                    </div>

                    <div class="lw-tm-reset-pwd-card">
                        <div class="lw-cm-cred-row">
                            <span class="lw-crm-cred-lbl">Doanh nghiệp:</span>
                            <span class="lw-crm-cred-val">{{ $issuedCredentials['company_name'] ?? '---' }}</span>
                        </div>

                        <div class="lw-cm-cred-row">
                            <span class="lw-crm-cred-lbl">Mã khách thuê:</span>
                            <span class="lw-cm-cred-code-pill">
                                {{ $issuedCredentials['tenant_code'] ?? '---' }}
                            </span>
                        </div>

                        <div class="lw-cm-cred-row">
                            <span class="lw-crm-cred-lbl">Email đăng nhập:</span>
                            <span class="lw-cm-cred-email">{{ $issuedCredentials['login_email'] ?? '---' }}</span>
                        </div>

                        <div class="lw-cm-cred-row lw-cm-cred-row--pwd">
                            <span class="lw-crm-cred-pwd-lbl">Mật khẩu cấp lần đầu:</span>
                            <div class="lw-cm-cred-pwd-row">
                                <span class="lw-cm-cred-pwd-val">
                                    {{ $issuedCredentials['password'] ?? '---' }}
                                </span>
                                <button type="button" @click="copyPasswordOnly()" class="lw-cm-cred-copy-pwd">
                                    <i :class="copiedPass ? 'fa-solid fa-check text-green-600' : 'fa-regular fa-copy'"></i>
                                    <span x-text="copiedPass ? 'Đã sao chép!' : 'Chép mật khẩu'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="lw-crm-cred-warn">
                        <i class="fa-solid fa-shield-halved"></i> <strong>Lưu ý an ninh:</strong> Mật khẩu này <strong>chỉ hiển thị 1 lần duy nhất</strong> tại màn hình này và đã được băm bảo mật trong CSDL. Khách thuê sẽ được hệ thống yêu cầu đổi mật khẩu mới ngay trong lần đầu đăng nhập.
                    </div>
                </div>

                <div class="lw-cm-cred-foot">
                    <button type="button" @click="copyTemplate()" class="btn-mo-outline lw-cm-cred-copy-tpl">
                        <i :class="copied ? 'fa-solid fa-check text-green-600' : 'fa-solid fa-clipboard-list'"></i>
                        <span x-text="copied ? '✓ Đã sao chép mẫu bàn giao Zalo/Email!' : '📋 Sao Chép Tin Nhắn Bàn Giao Mẫu'"></span>
                    </button>

                    <button type="button" wire:click="closeCredentialModal" class="btn-mo-primary lw-cm-cred-done-btn">
                        <i class="fa-solid fa-check"></i> Đã Lưu & Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>
    @endif
