<!-- MODAL 2: SỬA TÒA NHÀ (PUT /api/v1/admin/buildings/{id}) - BỐ CỤC PHÂN TAB GỌN ĐẸP -->
<div id="modal-edit-building" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog--bld">
    <div class="mo-modal-head--bld">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-pen-to-square"></i> Cập Nhật Thông Số Quản Trị Tòa Nhà</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--20" onclick="closeEditBuildingModal()">&times;</button>
    </div>
    <form id="form-edit-building" novalidate onsubmit="submitEditBuilding(event)" class="bld-form">
      <!-- TAB NAVIGATION STRIP -->
      <div class="bld-tabs-strip">
        <button type="button" id="tab-btn-edit-bld-1" onclick="switchBuildingModalTab('edit', 1)" class="bld-tab-btn is-active">
          <i class="fa-solid fa-map-location-dot mo-icon-sky"></i> Thông Tin & Địa Giới
        </button>
        <button type="button" id="tab-btn-edit-bld-2" onclick="switchBuildingModalTab('edit', 2)" class="bld-tab-btn">
          <i class="fa-solid fa-sliders bld-tab-icon--yellow"></i> Thông Số Kỹ Thuật
        </button>
        <button type="button" id="tab-btn-edit-bld-3" onclick="switchBuildingModalTab('edit', 3)" class="bld-tab-btn">
          <i class="fa-solid fa-file-invoice-dollar mo-icon-emerald"></i> Chính Sách & Biểu Phí
        </button>
        <button type="button" id="tab-btn-edit-bld-4" onclick="switchBuildingModalTab('edit', 4)" class="bld-tab-btn">
          <i class="fa-solid fa-images bld-tab-icon--pink"></i> Hình Ảnh <span class="mo-req">*</span>
        </button>
      </div>

      <!-- TAB PANE 1: THÔNG TIN TÒA NHÀ & ĐỊA GIỚI HÀNH CHÍNH -->
      <div id="tab-pane-edit-bld-1" class="bld-tab-pane">
        <div class="bld-card">
          <div class="bld-grid-3">
            <div class="form-field bld-span-2">
              <label class="bld-label">Tên Tòa Nhà <span class="mo-req">*</span></label>
              <input type="text" id="edit-build-name" required class="filament-input-sm bld-input" placeholder="VD: Landmark 81 Tower..." oninput="moClearFieldError('edit-build-name', 'err-edit-build-name')" onblur="validateBuildingField('edit', 'name')">
              <div class="field-error-slot" id="err-edit-build-name"></div>
            </div>
            <div class="form-field bld-span-1">
              <label class="bld-label">Mã Tòa Nhà</label>
              <input type="text" id="edit-build-code" class="filament-input-sm bld-input" placeholder="VD: BLD-001" oninput="moClearFieldError('edit-build-code', 'err-edit-build-code')" onblur="validateBuildingField('edit', 'code')">
              <div class="field-error-slot" id="err-edit-build-code"></div>
            </div>
          </div>

          <div class="bld-grid-2">
            <div class="form-field">
              <label class="bld-label">Phân Hạng Tòa Nhà <span class="mo-req">*</span></label>
              <select id="edit-build-grade" required class="filament-input-sm bld-input" onchange="moClearFieldError('edit-build-grade', 'err-edit-build-grade'); validateBuildingField('edit', 'grade');">
                <option value="">-- Chọn phân hạng * --</option>
                <option value="A">Hạng A (Cao cấp)</option>
                <option value="B">Hạng B (Tiêu chuẩn)</option>
                <option value="C">Hạng C (Giá rẻ)</option>
              </select>
              <div class="field-error-slot" id="err-edit-build-grade"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Hướng Chính Diện Tòa Nhà</label>
              <select id="edit-build-direction" class="filament-input-sm bld-input">
                <option value="">-- Chọn hướng tòa nhà --</option>
                <option value="Đông">Đông (East)</option>
                <option value="Tây">Tây (West)</option>
                <option value="Nam">Nam (South)</option>
                <option value="Bắc">Bắc (North)</option>
                <option value="Đông Nam">Đông Nam (Southeast)</option>
                <option value="Đông Bắc">Đông Bắc (Northeast)</option>
                <option value="Tây Nam">Tây Nam (Southwest)</option>
                <option value="Tây Bắc">Tây Bắc (Northwest)</option>
              </select>
              <div class="field-error-slot"></div>
            </div>
          </div>

          <div class="bld-grid-2-ward">
            <div class="form-field">
              <label class="bld-label">Tỉnh / Thành Phố <span class="mo-req">*</span></label>
              <select id="edit-build-province" required class="filament-input-sm bld-input" onchange="onBuildingProvinceChange2Tier(this, 'edit'); moClearFieldError('edit-build-province', 'err-edit-build-province'); validateBuildingField('edit', 'province');">
                @foreach($modalProvinces as $p)
                  <option value="{{ $p->code }}" data-name="{{ $p->name }}">{{ $p->name }}</option>
                @endforeach
              </select>
              <div class="field-error-slot" id="err-edit-build-province"></div>
            </div>
            <div class="form-field bld-ward-field">
              <label class="bld-label">Phường / Xã Mới (Sau sáp nhập) <span class="mo-req">*</span></label>
              <div class="bld-ward-input-wrap">
                <input type="text" id="edit-build-ward-search" class="filament-input-sm bld-ward-search-input" placeholder="-- Đang nạp danh sách... --" autocomplete="off" onclick="toggleWardDropdown('edit')" oninput="onWardSearchInput(this.value, 'edit')">
                <span onclick="toggleWardDropdown('edit')" class="bld-ward-chevron">
                  <i class="fa-solid fa-chevron-down" id="edit-build-ward-chevron"></i>
                </span>
                <div id="edit-build-ward-dropdown" class="bld-ward-dropdown" style="display:none;">
                  <!-- Dropdown options rendered by JS -->
                </div>
              </div>
              <!-- Hidden lưu giá trị ward và district ngầm tự động -->
              <input type="hidden" id="edit-build-ward-select" name="ward_select">
              <input type="hidden" id="edit-build-ward" name="ward">
              <input type="hidden" id="edit-build-district" name="district">
              <div class="field-error-slot" id="err-edit-build-ward"></div>
              <div class="field-error-slot" id="err-edit-build-district" style="display:none;"></div>
            </div>
          </div>

          <div class="form-field">
            <label class="bld-label">Địa Chỉ Chi Tiết (Số nhà, tên đường) <span class="mo-req">*</span></label>
            <input type="text" id="edit-build-address" required class="filament-input-sm bld-input" placeholder="VD: Số 720A Điện Biên Phủ, Phường 22" oninput="moClearFieldError('edit-build-address', 'err-edit-build-address')" onblur="validateBuildingField('edit', 'address')">
            <div class="field-error-slot" id="err-edit-build-address"></div>
          </div>

          <div class="form-field">
            <label class="bld-label">Mô Tả & Giới Thiệu Tòa Nhà</label>
            <textarea id="edit-build-description" class="filament-input-sm bld-textarea" rows="2" placeholder="VD: Tòa nhà văn phòng cao cấp chuẩn Hạng A với vị trí đắc địa ngay trung tâm tài chính..." oninput="moClearFieldError('edit-build-description', 'err-edit-build-description')"></textarea>
            <div class="field-error-slot" id="err-edit-build-description"></div>
          </div>
        </div>
      </div>

      <!-- TAB PANE 2: THÔNG SỐ KỸ THUẬT & GIỜ VẬN HÀNH -->
      <div id="tab-pane-edit-bld-2" class="bld-tab-pane" style="display:none;">
        <div class="bld-card bld-card--padded">
          <div class="bld-grid-3-wide">
            <div class="form-field">
              <label class="bld-label">Số Tầng Nổi <span class="mo-req">*</span></label>
              <input type="number" id="edit-build-floors" required min="1" class="filament-input-sm bld-input" placeholder="VD: 15 (Số tầng nổi)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-floors', 'err-edit-build-floors');" onblur="validateBuildingField('edit', 'floors')">
              <div class="field-error-slot" id="err-edit-build-floors"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Số Tầng Hầm</label>
              <input type="number" id="edit-build-basements" min="0" class="filament-input-sm bld-input" placeholder="VD: 2 (Nhập 0 nếu không có)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-basements', 'err-build-basements');" onblur="validateBuildingField('edit', 'basements')">
              <div class="field-error-slot" id="err-edit-build-basements"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Tổng DT Sàn (m²) <span class="mo-req">*</span></label>
              <input type="number" step="0.1" min="0" id="edit-build-net-area" required class="filament-input-sm bld-input" placeholder="VD: 12000 (Tổng DT sàn khả dụng m²)" oninput="moSanitizeDecimal(this); moClearFieldError('edit-build-net-area', 'err-edit-build-net-area');" onblur="validateBuildingField('edit', 'net-area')">
              <div class="field-error-slot" id="err-edit-build-net-area"></div>
            </div>
          </div>

          <div class="bld-grid-2">
            <div class="form-field">
              <label class="bld-label">Chiều Cao Trần (m)</label>
              <input type="number" step="0.05" min="1" id="edit-build-ceiling-height" class="filament-input-sm bld-input" placeholder="VD: 2.70 (Chiều cao trần chuẩn m)" oninput="moSanitizeDecimal(this); moClearFieldError('edit-build-ceiling-height', 'err-edit-build-ceiling-height');" onblur="validateBuildingField('edit', 'ceiling-height')">
              <div class="field-error-slot" id="err-edit-build-ceiling-height"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Số Lượng Thang Máy</label>
              <input type="number" id="edit-build-elevators" min="0" class="filament-input-sm bld-input" placeholder="VD: 4 (Nhập 0 nếu không có)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-elevators', 'err-edit-build-elevators');" onblur="validateBuildingField('edit', 'elevators')">
              <div class="field-error-slot" id="err-edit-build-elevators"></div>
            </div>
          </div>

          <div class="bld-grid-2">
            <div class="form-field">
              <label class="bld-label">Hệ Thống Điều Hòa</label>
              <input type="text" id="edit-build-air-conditioner" class="filament-input-sm bld-input" placeholder="VD: Hệ thống điều hòa trung tâm VRV Daikin, Chiller...">
              <div class="field-error-slot"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Máy Phát Điện Dự Phòng</label>
              <input type="text" id="edit-build-backup-generator" class="filament-input-sm bld-input" placeholder="VD: Máy phát điện Cummins 100% công suất 24/7...">
              <div class="field-error-slot"></div>
            </div>
          </div>

          <div class="form-field">
            <label class="bld-label">Giờ Làm Việc Tiêu Chuẩn</label>
            <input type="text" id="edit-build-working-hours" class="filament-input-sm bld-input" placeholder="VD: Thứ 2 - 6: 08:00 - 18:00, Thứ 7: 08:00 - 12:00">
            <div class="field-error-slot"></div>
          </div>
        </div>
      </div>

      <!-- TAB PANE 3: CHÍNH SÁCH THUÊ & BIỂU PHÍ DỊCH VỤ -->
      <div id="tab-pane-edit-bld-3" class="bld-tab-pane" style="display:none;">
        <div class="bld-card bld-card--padded">
          <div class="bld-grid-3-policy">
            <div class="form-field">
              <label class="bld-label">Ngoài Giờ (đ/h)</label>
              <input type="number" step="1000" id="edit-build-overtime-fee" min="0" class="filament-input-sm bld-input" placeholder="VD: 50000 (0 = Free)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-overtime-fee', 'err-edit-build-overtime-fee');">
              <div class="field-error-slot" id="err-edit-build-overtime-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Cọc (tháng)</label>
              <input type="number" id="edit-build-deposit-term" min="1" class="filament-input-sm bld-input" placeholder="VD: 3 (Số tháng đặt cọc)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-deposit-term', 'err-edit-build-deposit-term');" onblur="validateBuildingField('edit', 'deposit-term')">
              <div class="field-error-slot" id="err-edit-build-deposit-term"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Kỳ TT (tháng)</label>
              <input type="number" id="edit-build-payment-term" min="1" class="filament-input-sm bld-input" placeholder="VD: 3 (Số tháng kỳ thanh toán)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-payment-term', 'err-edit-build-payment-term');" onblur="validateBuildingField('edit', 'payment-term')">
              <div class="field-error-slot" id="err-edit-build-payment-term"></div>
            </div>
          </div>

          <div class="bld-grid-2-fee">
            <div class="form-field">
              <label class="bld-label">Khoảng Giá Thuê (Min - Max)</label>
              <input type="text" id="edit-build-price-range" class="filament-input-sm bld-input--readonly-sky" disabled placeholder="Tự động cập nhật theo mặt bằng" title="Khoảng giá được tính tự động từ danh sách mặt bằng">
              <div class="field-error-slot"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Phí QL (đ/m²) <span class="mo-req">*</span></label>
              <input type="number" step="1000" min="0" id="edit-build-service-fee" required class="filament-input-sm bld-input" placeholder="VD: 60000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-service-fee', 'err-edit-build-service-fee');" onblur="validateBuildingField('edit', 'service-fee')">
              <div class="field-error-slot" id="err-edit-build-service-fee"></div>
            </div>
          </div>

          <div class="bld-grid-4">
            <div class="form-field">
              <label class="bld-label">Điện (đ/kWh) <span class="mo-req">*</span></label>
              <input type="number" step="100" min="0" id="edit-build-electric-fee" required class="filament-input-sm bld-input" placeholder="VD: 4500 (Nhập 0 nếu theo giá NN)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-electric-fee', 'err-edit-build-electric-fee');" onblur="validateBuildingField('edit', 'electric-fee')">
              <div class="field-error-slot" id="err-edit-build-electric-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Nước (đ/m³) <span class="mo-req">*</span></label>
              <input type="number" step="500" min="0" id="edit-build-water-fee" required class="filament-input-sm bld-input" placeholder="VD: 25000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-water-fee', 'err-edit-build-water-fee');" onblur="validateBuildingField('edit', 'water-fee')">
              <div class="field-error-slot" id="err-edit-build-water-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Xe Máy (đ/tháng)</label>
              <input type="number" step="5000" min="0" id="edit-build-motor-fee" class="filament-input-sm bld-input" placeholder="VD: 150000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-motor-fee', 'err-edit-build-motor-fee');">
              <div class="field-error-slot" id="err-edit-build-motor-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Ô Tô (đ/tháng)</label>
              <input type="number" step="50000" min="0" id="edit-build-car-fee" class="filament-input-sm bld-input" placeholder="VD: 2000000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('edit-build-car-fee', 'err-edit-build-car-fee');">
              <div class="field-error-slot" id="err-edit-build-car-fee"></div>
            </div>
          </div>

          <div class="form-field">
            <label class="bld-label">Trạng Thái Hiển Thị</label>
            <label class="bld-publish-label">
              <input type="checkbox" id="edit-build-published" class="bld-publish-checkbox">
              <span>Hiển thị công khai trên Cổng Portal chào thuê khách hàng</span>
            </label>
            <div class="field-error-slot"></div>
          </div>
        </div>
      </div>

      <!-- TAB PANE 4: HÌNH ẢNH TÒA NHÀ (QUẢN LÝ ALBUM & TẢI ẢNH) -->
      <div id="tab-pane-edit-bld-4" class="bld-tab-pane" style="display:none;">
        <div class="bld-card bld-card--media">
          <!-- Top bar with quick upload -->
          <div class="bld-edit-media-bar">
            <div class="bld-edit-media-title">
              <i class="fa-solid fa-photo-film mo-icon-sky"></i> Thư viện ảnh (<span id="edit-bld-images-count">0</span> ảnh) - <span class="bld-edit-media-req">Bắt buộc tối thiểu 1 ảnh</span>
            </div>
            <div>
              <input type="file" id="edit-build-images-input" accept="image/png,image/jpeg,image/webp,image/jpg" multiple style="display:none;" onchange="handleEditUploadBuildingImages(this)">
              <button type="button" class="btn-mo-orange bld-edit-media-btn" onclick="document.getElementById('edit-build-images-input').click()">
                <i class="fa-solid fa-cloud-arrow-up"></i> Tải Thêm Ảnh
              </button>
            </div>
          </div>
          <div class="field-error-slot bld-error-center" id="err-edit-build-images"></div>

          <!-- Existing Images Grid -->
          <div class="bld-preview-scroll">
            <div id="edit-build-images-grid" class="bld-images-grid-4">
              <div class="bld-images-empty">
                <i class="fa-solid fa-spinner fa-spin bld-images-loading-icon"></i>
                Đang tải thư viện ảnh...
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- THANH NÚT ĐIỀU KHIỂN DƯỚI CÙNG -->
      <div class="bld-footer">
        <button type="button" class="btn-mo-outline bld-footer-cancel" onclick="closeEditBuildingModal()">Hủy</button>
        <button type="submit" id="btn-submit-edit-building" class="btn-mo-primary bld-footer-save"><i class="fa-solid fa-save"></i> Lưu</button>
      </div>
    </form>
  </div>
</div>

