<!-- TAB 3: LẬP BÁO GIÁ & THƯ NGỎ (QUOTATION / LOI) -->
<div id="tab-sales-quotes" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Lập Báo Giá & Thư Ngỏ Thuê Văn Phòng (Quotation / LOI)</h1>
      <p class="bms-page-subtitle">Chọn mặt bằng trống, tính toán chi phí thuê, phí dịch vụ, thời gian miễn phí thi công ban đầu và xuất file báo giá gửi khách hàng.</p>
    </div>
  </div>

  <div class="filament-card sales-quote-card">
    <h3 class="sales-quote-title">
      <i class="fa-solid fa-calculator sales-quote-title-icon"></i> Thiết Lập Thông Số Thư Ngỏ LOI & Báo Giá (100% VNĐ)
    </h3>
    <div class="bms-quotes-grid">
      <div class="form-field">
        <label class="mo-form-label--upper-block">Chọn Tòa Nhà Văn Phòng</label>
        <select id="calc-building" onchange="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
          @forelse($serverBuildings ?? [] as $b)
            <option value="{{ $b['minRentPrice'] ?? 600000 }}" data-name="{{ $b['name'] }}" data-district="{{ $b['district'] ?? 'Quận 1' }}" data-service="{{ $b['serviceFeeVnd'] ?? 120000 }}">{{ $b['name'] }} ({{ $b['priceVnd'] ?? number_format($b['minRentPrice'] ?? 600000, 0, ',', '.') . ' đ' }}/m²)</option>
          @empty
            <option value="1150000" data-name="Vietcombank Tower" data-district="Quận 1" data-service="140000">Vietcombank Tower (1.150.000 đ/m²)</option>
            <option value="1400000" data-name="Deutsches Haus" data-district="Quận 1" data-service="160000">Deutsches Haus (1.400.000 đ/m²)</option>
            <option value="680000" data-name="Lim Tower 3" data-district="Quận 1" data-service="120000">Lim Tower 3 (680.000 đ/m²)</option>
            <option value="530000" data-name="Pearl Plaza" data-district="Bình Thạnh" data-service="100000">Pearl Plaza (530.000 đ/m²)</option>
          @endforelse
        </select>
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Diện Tích Thuê (m²)</label>
        <input type="number" id="calc-area" value="200" min="20" oninput="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Phí Dịch Vụ Quản Lý (VNĐ/m²)</label>
        <input type="number" id="calc-service" value="120000" step="10000" min="0" oninput="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Miễn Phí Thi Công Ban Đầu</label>
        <select id="calc-fitout-days" class="filament-input mo-input-full">
          <option value="30" selected>30 ngày miễn phí</option>
          <option value="45">45 ngày miễn phí</option>
          <option value="60">60 ngày (Diện tích lớn)</option>
          <option value="15">15 ngày</option>
          <option value="0">Không áp dụng</option>
        </select>
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Tiền Đặt Cọc Hợp Đồng</label>
        <select id="calc-deposit-months" onchange="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
          <option value="3" selected>Đặt cọc 3 tháng</option>
          <option value="2">Đặt cọc 2 tháng</option>
          <option value="6">Đặt cọc 6 tháng</option>
        </select>
      </div>
    </div>

    <!-- Bảng Chi Tiết Dự Toán Ngân Sách Thuần VNĐ -->
    <div class="sales-quote-table-wrap">
      <table class="mo-table mba-table">
        <thead>
          <tr class="sales-quote-table-head-row">
            <th class="sales-quote-col-item">Hạng Mục Dự Toán Chi Phí</th>
            <th class="sales-quote-col-formula">Công Thức Tính Toán</th>
            <th class="sales-quote-col-total">Thành Tiền (VNĐ)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>1. Tiền thuê văn phòng cơ bản</strong></td>
            <td id="quote-row-rent-formula">{{ $defaultQuoteEstimate['rent_formula'] ?? '200 m² × 600.000 đ/m²' }}</td>
            <td class="bms-td-right"><strong class="sales-price-val" id="quote-row-rent-vnd">{{ $defaultQuoteEstimate['rent_vnd_formatted'] ?? '120.000.000 đ' }}</strong></td>
          </tr>
          <tr>
            <td><strong>2. Phí dịch vụ quản lý tòa nhà</strong></td>
            <td id="quote-row-service-formula">{{ $defaultQuoteEstimate['service_formula'] ?? '200 m² × 120.000 đ/m²' }}</td>
            <td class="bms-td-right"><strong id="quote-row-service-vnd">{{ $defaultQuoteEstimate['service_vnd_formatted'] ?? '24.000.000 đ' }}</strong></td>
          </tr>
          <tr>
            <td><strong>3. Thuế GTGT (VAT 10%)</strong></td>
            <td id="quote-row-vat-formula">{{ $defaultQuoteEstimate['vat_formula'] ?? '(Tiền thuê + Phí quản lý) × 10%' }}</td>
            <td class="bms-td-right" id="quote-row-vat-vnd">{{ $defaultQuoteEstimate['vat_vnd_formatted'] ?? '14.400.000 đ' }}</td>
          </tr>
          <tr class="sales-quote-total-row">
            <td>TỔNG CHI PHÍ THUÊ / THÁNG (GỒM VAT)</td>
            <td>Tiền thanh toán định kỳ hàng tháng</td>
            <td class="sales-quote-total-val" id="calc-total-vnd">{{ $defaultQuoteEstimate['total_vnd_formatted'] ?? '158.400.000 đ / tháng' }}</td>
          </tr>
          <tr class="sales-quote-deposit-row">
            <td><strong class="sales-quote-deposit-text">4. Tiền đặt cọc bảo đảm hợp đồng</strong></td>
            <td id="quote-row-deposit-formula">{{ $defaultQuoteEstimate['deposit_formula'] ?? '3 tháng tiền thuê cơ sở' }}</td>
            <td class="bms-td-right"><strong class="sales-quote-deposit-text" id="quote-row-deposit-vnd">{{ $defaultQuoteEstimate['deposit_vnd_formatted'] ?? '360.000.000 đ' }}</strong></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Banner Hành Động Xuất Báo Giá -->
    <div class="sales-quote-banner">
      <div class="sales-quote-banner-note">
        <i class="fa-solid fa-circle-check sales-quote-banner-icon"></i>
        Báo giá kèm điều khoản ưu đãi miễn phí thi công ban đầu, bảo vệ 24/7 và điều hòa trung tâm.
      </div>
      <div class="mo-modal-foot--10">
        <button class="btn-mo-primary bms-btn-primary" type="button" onclick="exportQuickQuoteCsv()">
          <i class="fa-solid fa-file-arrow-down"></i> Tải Bảng Báo Giá & Dự Toán (CSV)
        </button>
      </div>
    </div>
  </div>
</div>
