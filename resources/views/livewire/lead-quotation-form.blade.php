<div class="lead-form-wrap" x-data="{
    // Quản lý trạng thái lỗi Client-side (0ms delay, ZERO request server)
    clientErrors: {
        fullname: '',
        phone: '',
        email: '',
        tour: ''
    },

    // Quản lý cờ lỗi từ Server (bị hủy ngay khi người dùng chạm vào/chỉnh sửa trường đó)
    serverErrors: {
        fullname: @error('contact_full_name') true @else false @enderror,
        phone: @error('phone') true @else false @enderror,
        email: @error('email') true @else false @enderror,
        tour: @error('preferred_site_tour_at') true @else false @enderror
    },

    // Kiểm tra tính hợp lệ của từng trường
    validateFullname(val) {
        this.serverErrors.fullname = false;
        if (!val || val.trim().length < 2) {
            this.clientErrors.fullname = 'Vui lòng nhập họ và tên người liên hệ.';
            return false;
        }
        this.clientErrors.fullname = '';
        return true;
    },

    validatePhone(val) {
        this.serverErrors.phone = false;
        let clean = (val || '').replace(/[^0-9]/g, '');
        if (!clean) {
            this.clientErrors.phone = 'Vui lòng cung cấp số điện thoại hợp lệ.';
            return false;
        }
        // Chuẩn Việt Nam: bắt đầu bằng 0, độ dài 10 hoặc 11 chữ số (chấp nhận mọi đầu số di động và cố định)
        let regex = /^0[0-9]{9,10}$/;
        if (!regex.test(clean)) {
            this.clientErrors.phone = 'Vui lòng cung cấp số điện thoại hợp lệ.';
            return false;
        }
        this.clientErrors.phone = '';
        return true;
    },

    validateEmail(val) {
        this.serverErrors.email = false;
        if (!val || val.trim() === '') {
            this.clientErrors.email = 'Vui lòng cung cấp địa chỉ email hợp lệ.';
            return false;
        }
        let regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!regex.test(val.trim())) {
            this.clientErrors.email = 'Vui lòng cung cấp địa chỉ email hợp lệ.';
            return false;
        }
        this.clientErrors.email = '';
        return true;
    },

    validateTour(val) {
        this.serverErrors.tour = false;
        if (!val) {
            this.clientErrors.tour = '';
            return true;
        }
        let selectedTime = new Date(val).getTime();
        // Thời gian khảo sát phải cách thời điểm gửi form ít nhất 3 ngày (72 giờ)
        let minTime = Date.now() + (3 * 24 * 60 * 60 * 1000);
        if (selectedTime < minTime) {
            this.clientErrors.tour = 'Thời gian muốn khảo sát thực tế phải cách thời điểm gửi yêu cầu ít nhất 3 ngày.';
            return false;
        }
        this.clientErrors.tour = '';
        return true;
    },

    submitForm(e) {
        let valid = true;
        let fn = document.getElementById('lead-fullname')?.value || '';
        let ph = document.getElementById('lead-phone')?.value || '';
        let em = document.getElementById('lead-email')?.value || '';
        let tr = document.getElementById('lead-tour')?.value || '';

        if (!this.validateFullname(fn)) valid = false;
        if (!this.validatePhone(ph)) valid = false;
        if (!this.validateEmail(em)) valid = false;
        if (tr && !this.validateTour(tr)) valid = false;

        if (!valid) {
            return;
        }

        $wire.submit();
    }
}">
  @if($isSubmitted)
    <div class="lw-quote-result-wrap">
      <div class="lw-quote-result-icon {{ $resultType === 'success' ? 'lw-quote-result-icon--success' : 'lw-quote-result-icon--info' }}">
        <i class="fa-solid {{ $resultType === 'success' ? 'fa-circle-check' : 'fa-circle-info' }}"></i>
      </div>
      <h2 class="lw-quote-result-title">{{ $resultTitle }}</h2>
      <p class="lw-quote-result-msg">{{ $resultMessage }}</p>
      
      <div class="lw-quote-result-actions">
        <button type="button" wire:click="resetForm" class="btn-mo-orange lw-quote-result-btn">
          <i class="fa-solid fa-rotate-left"></i> Gửi Yêu Cầu Khác
        </button>
        <a href="{{ route('home') }}" class="btn-mo-outline lw-quote-result-btn">
          <i class="fa-solid fa-arrow-left"></i> Về Trang Chủ
        </a>
      </div>
    </div>
  @else
    <div class="lw-quote-header">
      <h1 class="lw-quote-h1">Đăng Ký Nhận Báo Giá & Đặt Lịch Khảo Sát</h1>
      <p class="lw-quote-subtitle">Điền thông tin nhu cầu doanh nghiệp. Chuyên viên tư vấn sẽ liên hệ và gửi hồ sơ báo giá trong vòng 30 phút.</p>
    </div>

    @if($isTenantLoggedIn)
      <div class="lw-quote-tenant-banner">
        <div class="lw-quote-tenant-icon">
          <i class="fa-solid fa-building-circle-check"></i>
        </div>
        <div class="lw-quote-tenant-text">
          Tài khoản doanh nghiệp: <span class="lw-quote-tenant-name">{{ $company_name }}</span>
        </div>
      </div>
    @endif

    <form @submit.prevent="submitForm($event)" novalidate>
      <div class="lead-form-grid">
        @include('livewire.lead-quotation-form.customer-fields')
        @include('livewire.lead-quotation-form.building-unit-selectors')
      </div>
    </form>
  @endif
  <script src="{{ asset('js/portal/lead-quotation.js') }}"></script>
</div>
