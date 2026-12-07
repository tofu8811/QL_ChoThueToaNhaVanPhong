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

