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

