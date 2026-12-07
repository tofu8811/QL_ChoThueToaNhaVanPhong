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
