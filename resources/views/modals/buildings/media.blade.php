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

