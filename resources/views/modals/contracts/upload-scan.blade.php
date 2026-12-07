<!-- MODAL 7: UPLOAD SCAN HỢP ĐỒNG (POST /api/v1/admin/contracts/{id}/upload-files) -->
<div id="modal-upload-contract-scan" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--450">
    <div class="mo-modal-head mo-modal-head--compact">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-cloud-arrow-up"></i> Tải Lên Bản Scan Hợp Đồng Đã Ký</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeUploadContractScanModal()">&times;</button>
    </div>
    <form id="form-upload-contract-scan" onsubmit="submitUploadContractScan(event)" class="mo-modal-body--18">
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Chọn File Scan Hợp Đồng (PDF, PNG, JPG, tối đa 20MB)</label>
        <input type="file" id="contract-scan-file-input" accept=".pdf,.png,.jpg,.jpeg" multiple required class="mo-input-file-dashed">
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeUploadContractScanModal()">Hủy</button>
        <button type="submit" class="btn-mo-orange"><i class="fa-solid fa-upload"></i> Upload Supabase Storage</button>
      </div>
    </form>
  </div>
</div>

