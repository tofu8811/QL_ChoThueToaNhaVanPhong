<!-- MODAL 3: CHI TIẾT HỢP ĐỒNG (GET /api/v1/admin/contracts/{id}) -->
<div id="modal-contract-detail" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--920">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-file-contract"></i> Hồ Sơ Hợp Đồng Thuê & Tài Liệu Ký Kết</h3>
      <div class="contract-detail-actions">
        <a id="btn-detail-print-contract" href="#" target="_blank" class="btn-mo-outline contract-print-btn" title="Mở trang in và xuất PDF">
          <i class="fa-solid fa-file-pdf"></i> Xuất PDF
        </a>
        <button type="button" class="mo-modal-close-btn mo-modal-close-btn--20" onclick="closeContractDetailModal()">&times;</button>
      </div>
    </div>
    <div id="contract-detail-content" class="mo-modal-body--scroll"></div>
  </div>
</div>

