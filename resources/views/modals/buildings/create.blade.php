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

