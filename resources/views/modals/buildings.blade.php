@php
  $modalProvinces = $provinces ?? \App\Models\Province::orderBy('name')->get();
@endphp

<!-- MODAL 1: TẠO TÒA NHÀ MỚI (POST /api/v1/admin/buildings) - BỐ CỤC PHÂN TAB GỌN ĐẸP -->
<div id="modal-create-building" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog--bld">
    <div class="mo-modal-head--bld">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-building"></i> Thêm Tòa Nhà Văn Phòng Mới Vào Hệ Thống</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--20" onclick="closeCreateBuildingModal()">&times;</button>
    </div>
    <form id="form-create-building" novalidate onsubmit="submitCreateBuilding(event)" class="bld-form">
      <!-- TAB NAVIGATION STRIP -->
      <div class="bld-tabs-strip">
        <button type="button" id="tab-btn-create-bld-1" onclick="switchBuildingModalTab('create', 1)" class="bld-tab-btn is-active">
          <i class="fa-solid fa-map-location-dot mo-icon-sky"></i> Thông Tin & Địa Giới
        </button>
        <button type="button" id="tab-btn-create-bld-2" onclick="switchBuildingModalTab('create', 2)" class="bld-tab-btn">
          <i class="fa-solid fa-sliders bld-tab-icon--yellow"></i> Thông Số Kỹ Thuật
        </button>
        <button type="button" id="tab-btn-create-bld-3" onclick="switchBuildingModalTab('create', 3)" class="bld-tab-btn">
          <i class="fa-solid fa-file-invoice-dollar mo-icon-emerald"></i> Chính Sách & Biểu Phí
        </button>
        <button type="button" id="tab-btn-create-bld-4" onclick="switchBuildingModalTab('create', 4)" class="bld-tab-btn">
          <i class="fa-solid fa-images bld-tab-icon--pink"></i> Hình Ảnh <span class="mo-req">*</span>
        </button>
      </div>

      <!-- TAB PANE 1: THÔNG TIN TÒA NHÀ & ĐỊA GIỚI HÀNH CHÍNH -->
      <div id="tab-pane-create-bld-1" class="bld-tab-pane">
        <div class="bld-card">
          <div class="bld-grid-3">
            <div class="form-field bld-span-2">
              <label class="bld-label">Tên Tòa Nhà <span class="mo-req">*</span></label>
              <input type="text" id="build-name" required class="filament-input-sm bld-input" placeholder="VD: Landmark 81 Tower, Bitexco Financial..." oninput="moClearFieldError('build-name', 'err-build-name')" onblur="validateBuildingField('create', 'name')">
              <div class="field-error-slot" id="err-build-name"></div>
            </div>
            <div class="form-field bld-span-1">
              <label class="bld-label">Mã Tòa Nhà (Tự sinh)</label>
              <input type="text" id="build-code" class="filament-input-sm bld-input" placeholder="VD: BLD-001" oninput="moClearFieldError('build-code', 'err-build-code')" onblur="validateBuildingField('create', 'code')">
              <div class="field-error-slot" id="err-build-code"></div>
            </div>
          </div>

          <div class="bld-grid-2">
            <div class="form-field">
              <label class="bld-label">Phân Hạng Tòa Nhà <span class="mo-req">*</span></label>
              <select id="build-grade" required class="filament-input-sm bld-input" onchange="moClearFieldError('build-grade', 'err-build-grade'); validateBuildingField('create', 'grade');">
                <option value="" selected>-- Chọn phân hạng * --</option>
                <option value="A">Hạng A (Cao cấp)</option>
                <option value="B">Hạng B (Tiêu chuẩn)</option>
                <option value="C">Hạng C (Giá rẻ)</option>
              </select>
              <div class="field-error-slot" id="err-build-grade"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Hướng Chính Diện Tòa Nhà</label>
              <select id="build-direction" class="filament-input-sm bld-input">
                <option value="" selected>-- Chọn hướng tòa nhà (tùy chọn) --</option>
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
              <select id="build-province" required class="filament-input-sm bld-input" onchange="onBuildingProvinceChange2Tier(this, 'create'); moClearFieldError('build-province', 'err-build-province'); validateBuildingField('create', 'province');">
                <option value="" selected>-- Chọn Tỉnh / Thành Phố * --</option>
                @foreach($modalProvinces as $p)
                  <option value="{{ $p->code }}" data-name="{{ $p->name }}">{{ $p->name }}</option>
                @endforeach
              </select>
              <div class="field-error-slot" id="err-build-province"></div>
            </div>
            <div class="form-field bld-ward-field">
              <label class="bld-label">Phường / Xã Mới (Sau sáp nhập) <span class="mo-req">*</span></label>
              <div class="bld-ward-input-wrap">
                <input type="text" id="build-ward-search" class="filament-input-sm bld-ward-search-input" placeholder="-- Vui lòng chọn Tỉnh / TP trước --" autocomplete="off" onclick="toggleWardDropdown('create')" oninput="onWardSearchInput(this.value, 'create')">
                <span onclick="toggleWardDropdown('create')" class="bld-ward-chevron">
                  <i class="fa-solid fa-chevron-down" id="build-ward-chevron"></i>
                </span>
                <div id="build-ward-dropdown" class="bld-ward-dropdown" style="display:none;">
                  <!-- Dropdown options rendered by JS -->
                </div>
              </div>
              <!-- Hidden lưu giá trị ward và district ngầm tự động -->
              <input type="hidden" id="build-ward-select" name="ward_select">
              <input type="hidden" id="build-ward" name="ward">
              <input type="hidden" id="build-district" name="district">
              <div class="field-error-slot" id="err-build-ward"></div>
              <div class="field-error-slot" id="err-build-district" style="display:none;"></div>
            </div>
          </div>

          <div class="form-field">
            <label class="bld-label">Địa Chỉ Chi Tiết (Số nhà, tên đường) <span class="mo-req">*</span></label>
            <input type="text" id="build-address" required class="filament-input-sm bld-input" placeholder="VD: Số 720A Điện Biên Phủ, Phường 22" oninput="moClearFieldError('build-address', 'err-build-address')" onblur="validateBuildingField('create', 'address')">
            <div class="field-error-slot" id="err-build-address"></div>
          </div>

          <div class="form-field">
            <label class="bld-label">Mô Tả & Giới Thiệu Tòa Nhà</label>
            <textarea id="build-description" class="filament-input-sm bld-textarea" rows="2" placeholder="VD: Tòa nhà văn phòng cao cấp chuẩn Hạng A tọa lạc tại vị trí đắc địa trung tâm tài chính, view sông thoáng đãng..." oninput="moClearFieldError('build-description', 'err-build-description')"></textarea>
            <div class="field-error-slot" id="err-build-description"></div>
          </div>
        </div>
      </div>

      <!-- TAB PANE 2: THÔNG SỐ KỸ THUẬT & GIỜ VẬN HÀNH -->
      <div id="tab-pane-create-bld-2" class="bld-tab-pane" style="display:none;">
        <div class="bld-card bld-card--padded">
          <div class="bld-grid-3-wide">
            <div class="form-field">
              <label class="bld-label">Số Tầng Nổi <span class="mo-req">*</span></label>
              <input type="number" id="build-floors" required min="1" class="filament-input-sm bld-input" placeholder="VD: 15 (Số tầng nổi)" oninput="moSanitizeNumeric(this); moClearFieldError('build-floors', 'err-build-floors');" onblur="validateBuildingField('create', 'floors')">
              <div class="field-error-slot" id="err-build-floors"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Số Tầng Hầm</label>
              <input type="number" id="build-basements" min="0" class="filament-input-sm bld-input" placeholder="VD: 2 (Nhập 0 nếu không có)" oninput="moSanitizeNumeric(this); moClearFieldError('build-basements', 'err-build-basements');" onblur="validateBuildingField('create', 'basements')">
              <div class="field-error-slot" id="err-build-basements"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Tổng DT Sàn Khả Dụng (m²) <span class="mo-req">*</span></label>
              <input type="number" step="0.1" min="0" id="build-net-area" required class="filament-input-sm bld-input" placeholder="VD: 12000 (Tổng DT sàn khả dụng m²)" oninput="moSanitizeDecimal(this); moClearFieldError('build-net-area', 'err-build-net-area');" onblur="validateBuildingField('create', 'net-area')">
              <div class="field-error-slot" id="err-build-net-area"></div>
            </div>
          </div>

          <div class="bld-grid-2">
            <div class="form-field">
              <label class="bld-label">Chiều Cao Trần Tiêu Chuẩn (m)</label>
              <input type="number" step="0.05" min="1" id="build-ceiling-height" class="filament-input-sm bld-input" placeholder="VD: 2.70 (Chiều cao trần chuẩn m)" oninput="moSanitizeDecimal(this); moClearFieldError('build-ceiling-height', 'err-build-ceiling-height');" onblur="validateBuildingField('create', 'ceiling-height')">
              <div class="field-error-slot" id="err-build-ceiling-height"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Số Lượng Thang Máy</label>
              <input type="number" id="build-elevators" min="0" class="filament-input-sm bld-input" placeholder="VD: 4 (Nhập 0 nếu không có)" oninput="moSanitizeNumeric(this); moClearFieldError('build-elevators', 'err-build-elevators');" onblur="validateBuildingField('create', 'elevators')">
              <div class="field-error-slot" id="err-build-elevators"></div>
            </div>
          </div>

          <div class="bld-grid-2">
            <div class="form-field">
              <label class="bld-label">Hệ Thống Điều Hòa Không Khí</label>
              <input type="text" id="build-air-conditioner" class="filament-input-sm bld-input" placeholder="VD: Hệ thống điều hòa trung tâm VRV Daikin, Chiller...">
              <div class="field-error-slot"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Máy Phát Điện Dự Phòng</label>
              <input type="text" id="build-backup-generator" class="filament-input-sm bld-input" placeholder="VD: Máy phát điện Cummins 100% công suất 24/7...">
              <div class="field-error-slot"></div>
            </div>
          </div>

          <div class="form-field">
            <label class="bld-label">Giờ Làm Việc Tiêu Chuẩn</label>
            <input type="text" id="build-working-hours" class="filament-input-sm bld-input" placeholder="VD: Thứ 2 - 6: 08:00 - 18:00, Thứ 7: 08:00 - 12:00">
            <div class="field-error-slot"></div>
          </div>
        </div>
      </div>

      <!-- TAB PANE 3: CHÍNH SÁCH THUÊ & BIỂU PHÍ DỊCH VỤ -->
      <div id="tab-pane-create-bld-3" class="bld-tab-pane" style="display:none;">
        <div class="bld-card bld-card--padded">
          <div class="bld-grid-3-policy">
            <div class="form-field">
              <label class="bld-label">Phí Ngoài Giờ (VNĐ/h)</label>
              <input type="number" step="1000" id="build-overtime-fee" min="0" class="filament-input-sm bld-input" placeholder="VD: 50000 (0 = Miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('build-overtime-fee', 'err-build-overtime-fee');">
              <div class="field-error-slot" id="err-build-overtime-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Đặt Cọc (tháng)</label>
              <input type="number" id="build-deposit-term" min="1" class="filament-input-sm bld-input" placeholder="VD: 3 (Số tháng đặt cọc)" oninput="moSanitizeNumeric(this); moClearFieldError('build-deposit-term', 'err-build-deposit-term');" onblur="validateBuildingField('create', 'deposit-term')">
              <div class="field-error-slot" id="err-build-deposit-term"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Kỳ TT (tháng/lần)</label>
              <input type="number" id="build-payment-term" min="1" class="filament-input-sm bld-input" placeholder="VD: 3 (Số tháng kỳ thanh toán)" oninput="moSanitizeNumeric(this); moClearFieldError('build-payment-term', 'err-build-payment-term');" onblur="validateBuildingField('create', 'payment-term')">
              <div class="field-error-slot" id="err-build-payment-term"></div>
            </div>
          </div>

          <div class="bld-grid-2-fee">
            <div class="form-field">
              <label class="bld-label">Khoảng Giá Thuê (Min - Max)</label>
              <input type="text" disabled class="filament-input-sm bld-input--readonly-italic" placeholder="Tự động cập nhật theo mặt bằng" title="Tự động cập nhật theo mặt bằng">
              <div class="field-error-slot"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Phí Quản Lý Dịch Vụ (VNĐ/m²) <span class="mo-req">*</span></label>
              <input type="number" step="1000" min="0" id="build-service-fee" required class="filament-input-sm bld-input" placeholder="VD: 60000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('build-service-fee', 'err-build-service-fee');" onblur="validateBuildingField('create', 'service-fee')">
              <div class="field-error-slot" id="err-build-service-fee"></div>
            </div>
          </div>

          <div class="bld-grid-4">
            <div class="form-field">
              <label class="bld-label">Điện (đ/kWh) <span class="mo-req">*</span></label>
              <input type="number" step="100" min="0" id="build-electric-fee" required class="filament-input-sm bld-input" placeholder="VD: 4500 (Nhập 0 nếu theo giá NN)" oninput="moSanitizeNumeric(this); moClearFieldError('build-electric-fee', 'err-build-electric-fee');" onblur="validateBuildingField('create', 'electric-fee')">
              <div class="field-error-slot" id="err-build-electric-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Nước (đ/m³) <span class="mo-req">*</span></label>
              <input type="number" step="500" min="0" id="build-water-fee" required class="filament-input-sm bld-input" placeholder="VD: 25000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('build-water-fee', 'err-build-water-fee');" onblur="validateBuildingField('create', 'water-fee')">
              <div class="field-error-slot" id="err-build-water-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Xe Máy (đ/tháng)</label>
              <input type="number" step="5000" min="0" id="build-motor-fee" class="filament-input-sm bld-input" placeholder="VD: 150000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('build-motor-fee', 'err-build-motor-fee');">
              <div class="field-error-slot" id="err-build-motor-fee"></div>
            </div>
            <div class="form-field">
              <label class="bld-label">Ô Tô (đ/tháng)</label>
              <input type="number" step="50000" min="0" id="build-car-fee" class="filament-input-sm bld-input" placeholder="VD: 2000000 (Nhập 0 nếu miễn phí)" oninput="moSanitizeNumeric(this); moClearFieldError('build-car-fee', 'err-build-car-fee');">
              <div class="field-error-slot" id="err-build-car-fee"></div>
            </div>
          </div>

          <div class="form-field">
            <label class="bld-label">Trạng Thái Hiển Thị</label>
            <label class="bld-publish-label">
              <input type="checkbox" id="build-published" checked class="bld-publish-checkbox">
              <span><i class="fa-solid fa-globe mo-icon-sky"></i> Hiển thị công khai trên Cổng Portal chào thuê khách hàng</span>
            </label>
            <div class="field-error-slot"></div>
          </div>
        </div>
      </div>

      <!-- TAB PANE 4: HÌNH ẢNH TÒA NHÀ (BẮT BUỘC) -->
      <div id="tab-pane-create-bld-4" class="bld-tab-pane" style="display:none;">
        <div class="bld-card bld-card--media">
          <!-- Dropzone button -->
          <div class="bld-dropzone" onclick="document.getElementById('create-build-images-input').click()" ondragover="event.preventDefault();this.style.borderColor='var(--mo-primary)';" ondragleave="this.style.borderColor='#cbd5e1';" ondrop="handleCreateBuildingDrop(event)">
            <input type="file" id="create-build-images-input" accept="image/png,image/jpeg,image/webp,image/jpg" multiple style="display:none;" onchange="handleCreateBuildingImagesSelect(this); moClearFieldError('create-build-images-input', 'err-build-images');">
            <i class="fa-solid fa-cloud-arrow-up bld-dropzone-icon"></i>
            <span class="bld-dropzone-title">Nhấn vào đây hoặc kéo thả ảnh để tải lên (PNG, JPG, WEBP)</span>
            <span class="bld-dropzone-req"><i class="fa-solid fa-circle-exclamation"></i> Bắt buộc tải lên ít nhất 1 ảnh đại diện cho tòa nhà (Tối đa 5MB/ảnh)</span>
          </div>
          <div class="field-error-slot bld-error-center" id="err-build-images"></div>

          <!-- Preview Grid -->
          <div class="bld-preview-scroll">
            <div id="create-build-images-preview" class="bld-images-grid-4">
              <div id="create-build-images-empty" class="bld-images-empty">
                <i class="fa-regular fa-images bld-images-empty-icon"></i>
                Chưa có ảnh nào được chọn. Nhấn nút phía trên để tải lên hình ảnh tòa nhà.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- THANH NÚT ĐIỀU KHIỂN DƯỚI CÙNG -->
      <div class="bld-footer">
        <button type="button" class="btn-mo-outline bld-footer-cancel" onclick="closeCreateBuildingModal()">Hủy</button>
        <button type="submit" id="btn-submit-create-building" class="btn-mo-orange bld-footer-save"><i class="fa-solid fa-save"></i> Lưu</button>
      </div>
    </form>
  </div>
</div>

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

<!-- MODAL 3: QUẢN LÝ ALBUM ẢNH TÒA NHÀ (Supabase Storage) -->
<div id="modal-building-media" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--760">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-images"></i> Thư Viện Ảnh Tòa Nhà: <span id="media-building-name"></span></h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeBuildingMediaModal()">&times;</button>
    </div>
    <div class="bld-media-body">
      <!-- Form Upload ảnh mới -->
      <form id="form-upload-building-images" onsubmit="submitUploadBuildingImages(event)" class="bld-media-upload-form">
        <div class="bld-media-upload-left">
          <label for="building-images-input" class="btn-mo-outline bld-media-pick-btn">
            <i class="fa-solid fa-images"></i> Chọn Ảnh Tòa Nhà
            <input type="file" id="building-images-input" accept="image/*" multiple style="display:none;" onchange="handleBuildingImagesFileChange(this)">
          </label>
          <span id="building-images-file-status" class="bld-media-status">
            Hỗ trợ PNG, JPG, WebP (Tự động xem trước & tải lên ngay khi chọn)
          </span>
        </div>
        <button type="submit" id="btn-submit-building-images" class="btn-mo-orange bld-media-submit-btn">
          <i class="fa-solid fa-cloud-arrow-up"></i> Upload Supabase
        </button>
      </form>
      <!-- Grid hiển thị ảnh -->
      <div id="building-images-grid" class="bld-images-grid-4--gap12"></div>
    </div>
  </div>
</div>

<!-- MODAL 4: QUẢN LÝ CÁC SÀN MẶT BẰNG (UNITS) -->
<div id="modal-manage-units" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--1200">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-layer-group"></i> Quản Lý Mặt Bằng & Diện Tích Cắt Thuê: <span id="units-modal-building-name"></span></h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeManageBuildingUnitsModal()">&times;</button>
    </div>
    <div class="bld-units-body">
      <!-- Form thêm sàn mới nhanh -->
      <form id="form-create-unit" onsubmit="submitCreateUnit(event)" class="unit-create-box">
        <div class="unit-create-head">
          <div class="unit-create-title"><i class="fa-solid fa-plus-circle"></i> Tạo Thêm Sàn Mặt Bằng Mới</div>
          <div id="units-modal-building-stats" class="unit-create-stats"></div>
        </div>
        <div class="unit-create-grid">
          <div class="form-field unit-field-min0">
            <div class="unit-code-label-row">
              <label class="unit-field-label-plain">Mã Sàn <span class="mo-req">*</span></label>
              <button type="button" onclick="autoGenerateUnitCode()" class="unit-auto-btn" title="Bấm để tự động sinh mã sàn mới theo tầng">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Tự sinh
              </button>
            </div>
            <input type="text" id="new-unit-code" placeholder="VD: L12-01" class="filament-input-sm unit-input-sm" required>
          </div>
          <div class="form-field unit-field-min0">
            <label class="unit-field-label">Tầng <span class="unit-req-inline">*</span></label>
            <input type="number" id="new-unit-floor" placeholder="VD: 1" class="filament-input-sm unit-input-sm" required onkeydown="handleFloorKeyDown(event)" oninput="handleUnitFloorChange(this)" onblur="handleFloorBlur(this)">
          </div>
          <div class="form-field unit-field-min0">
            <label class="unit-field-label">Diện Tích (m²) <span class="unit-req-inline">*</span></label>
            <input type="number" step="0.1" id="new-unit-area" placeholder="VD: 250" class="filament-input-sm unit-input-sm" required>
          </div>
          <div class="form-field unit-field-min0">
            <label class="unit-field-label">Giá Thuê (VNĐ/m²) <span class="unit-req-inline">*</span></label>
            <input type="number" step="1000" id="new-unit-price" placeholder="VD: 650000" class="filament-input-sm unit-input-sm" required>
          </div>
          <div class="form-field unit-field-min0">
            <label class="unit-field-label">Phí DV (VNĐ/m²)</label>
            <input type="number" step="1000" id="new-unit-service-fee" placeholder="VD: 120000" class="filament-input-sm unit-input-sm">
          </div>
          <div class="form-field unit-field-min0">
            <label class="unit-field-label">Hiện Trạng</label>
            <select id="new-unit-handover" class="filament-input-sm unit-select-sm">
              <option value="BASIC" selected>Cơ bản (BASIC)</option>
              <option value="RAW">Thô (RAW)</option>
              <option value="FULL_FURNISHED">Full nội thất</option>
            </select>
          </div>
          <div class="unit-submit-col">
            <button type="submit" id="btn-submit-create-unit" class="btn-mo-orange unit-submit-btn">
              <i class="fa-solid fa-plus"></i> Thêm Sàn
            </button>
          </div>
        </div>
      </form>

      <!-- Bảng danh sách sàn -->
      <table class="mo-table unit-table">
        <thead>
          <tr>
            <th>Mã Sàn</th>
            <th>Vị Trí Tầng</th>
            <th>Diện Tích</th>
            <th>Đơn Giá Thuê</th>
            <th>Hiện Trạng</th>
            <th>Trạng Thái</th>
            <th class="unit-table-th-right">Thao Tác</th>
          </tr>
        </thead>
        <tbody id="building-units-tbody">
          <!-- Rendered via JS -->
        </tbody>
      </table>

      <!-- Phân trang danh sách sàn mặt bằng trong modal -->
      <div id="building-units-pagination" class="unit-pagination-bar">
        <!-- Dynamic pagination rendered by renderBuildingUnitsPagination() -->
      </div>
    </div>
  </div>
</div>

<!-- MODAL 5: QUẢN LÝ ALBUM ẢNH MẶT BẰNG (Unit Images - Supabase / Local Storage) -->
<div id="modal-unit-media" class="mo-modal mo-modal-overlay mo-modal-overlay--unit-media" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--760-shadow">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-camera"></i> Thư Viện Ảnh & Sơ Đồ Mặt Bằng: <span id="media-unit-code"></span></h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeUnitMediaModal()">&times;</button>
    </div>
    <div class="bld-media-body">
      <!-- Form Upload ảnh mới cho sàn -->
      <form id="form-upload-unit-images" onsubmit="submitUploadUnitImages(event)" class="bld-media-upload-form">
        <div class="bld-media-upload-left">
          <label for="unit-images-input" class="btn-mo-outline bld-media-pick-btn">
            <i class="fa-solid fa-images"></i> Chọn Ảnh Sàn
            <input type="file" id="unit-images-input" accept="image/*" multiple style="display:none;" onchange="handleUnitImagesFileChange(this)">
          </label>
          <span id="unit-images-file-status" class="bld-media-status">
            Hỗ trợ JPG, PNG, WebP (Tự động xem trước & tải lên ngay khi chọn)
          </span>
        </div>
        <button type="submit" id="btn-submit-unit-images" class="btn-mo-orange bld-media-submit-btn">
          <i class="fa-solid fa-cloud-arrow-up"></i> Upload Ảnh Sàn
        </button>
      </form>
      <!-- Grid hiển thị ảnh mặt bằng -->
      <div id="unit-images-grid" class="bld-images-grid-3"></div>
    </div>
  </div>
</div>
