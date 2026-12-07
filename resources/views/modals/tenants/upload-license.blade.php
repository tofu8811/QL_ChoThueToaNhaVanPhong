<!-- MODAL 3: UPLOAD GIẤY PHÉP ĐKKD LÊN SUPABASE (POST /api/v1/admin/tenants/{id}/upload-license) -->
<div id="modal-upload-license" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--sm">
    <div class="mo-modal-head mo-modal-head--compact">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-cloud-arrow-up"></i> Tải Lên Giấy Phép Kinh Doanh</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeUploadLicenseModal()">&times;</button>
    </div>
    <form id="form-upload-license" onsubmit="submitUploadLicense(event)" class="mo-modal-body--18">
      <p class="lead-modal-desc--lg">
        Tải lên tài liệu scan GPKD / Giấy phép thành lập cho: <strong id="upload-license-company-name" class="lead-modal-strong"></strong>
      </p>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Chọn Tập Tin (PDF, PNG, JPG, tối đa 10MB)</label>
        <input type="file" id="license-file-input" accept=".pdf,.png,.jpg,.jpeg" required class="mo-input-file-dashed">
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeUploadLicenseModal()">Hủy</button>
        <button type="submit" class="btn-mo-orange"><i class="fa-solid fa-upload"></i> Upload Supabase Storage</button>
      </div>
    </form>
  </div>
</div>

