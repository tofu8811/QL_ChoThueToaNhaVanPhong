<!-- MODAL: XÁC NHẬN HÀNH ĐỘNG ĐA TRẠNG THÁI (STATEFUL ACTION CONFIRMATION MODAL) -->
<div id="modal-confirm-action" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--top" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--confirm">

    <!-- Nút X đóng góc trên phải (chỉ hiện khi ở CONFIRM hoặc FAILED) -->
    <button type="button" id="confirm-modal-close-x" class="confirm-modal-close-x" onclick="moCloseConfirmAction()">&times;</button>

    <!-- TRẠNG THÁI 1: CHỜ XÁC NHẬN (CONFIRM PROMPT) -->
    <div id="confirm-state-prompt" class="confirm-state-prompt">
      <!-- Dynamic Icon Badge -->
      <div id="confirm-modal-icon-badge" class="confirm-icon-badge confirm-icon-badge--danger">
        <i id="confirm-modal-icon" class="fa-solid fa-trash-can"></i>
      </div>

      <!-- Action Title -->
      <h3 id="confirm-modal-title" class="confirm-title">Xác Nhận Thao Tác</h3>

      <!-- Target Item Card (Pill) -->
      <div id="confirm-modal-target-wrap" class="confirm-target-wrap" style="display:none;">
        <span id="confirm-modal-target-text" class="confirm-target-text"></span>
      </div>

      <!-- Main Message -->
      <p id="confirm-modal-message" class="confirm-message"></p>

      <!-- Note / Warning Callout -->
      <div id="confirm-modal-note-wrap" class="confirm-note-wrap" style="display:none;">
        <i class="fa-solid fa-circle-info confirm-note-icon"></i>
        <span id="confirm-modal-note-text"></span>
      </div>

      <!-- Action Buttons -->
      <div class="confirm-actions-row">
        <button type="button" id="confirm-modal-btn-cancel" onclick="moCloseConfirmAction()" class="btn-mo-outline confirm-btn-cancel">Hủy bỏ</button>
        <button type="button" id="confirm-modal-btn-action" onclick="moExecuteConfirmAction()" class="confirm-btn-danger">
          <i id="confirm-modal-btn-icon" class="fa-solid fa-trash-can"></i>
          <span id="confirm-modal-btn-action-text">Xóa</span>
        </button>
      </div>
    </div>

    <!-- TRẠNG THÁI 2: ĐANG XỬ LÝ (PROCESSING) -->
    <div id="confirm-state-processing" class="confirm-state-processing" style="display:none;">
      <div class="mo-spinner confirm-spinner"></div>
      <h4 id="confirm-modal-processing-title" class="confirm-subtitle confirm-subtitle--dark">Đang xử lý yêu cầu...</h4>
      <p id="confirm-modal-processing-message" class="confirm-processing-message">Hệ thống đang kiểm tra ràng buộc và thực thi thao tác.<br>Vui lòng đợi trong giây lát.</p>
    </div>

    <!-- TRẠNG THÁI 3: THÀNH CÔNG (SUCCESS) -->
    <div id="confirm-state-success" class="confirm-state-success" style="display:none;">
      <div class="confirm-icon-badge confirm-icon-badge--success">
        <i class="fa-solid fa-check"></i>
      </div>
      <h4 class="confirm-subtitle confirm-subtitle--success">Thao tác thành công!</h4>
      <p id="confirm-modal-success-message" class="confirm-success-message"></p>
      
      <!-- Auto dismiss countdown bar -->
      <div class="confirm-progress-track">
        <div id="confirm-modal-success-progress" class="confirm-progress-fill"></div>
      </div>
      
      <button type="button" onclick="moDismissSuccessConfirmAction()" class="btn-mo-outline confirm-btn-dismiss">Đóng ngay</button>
    </div>

    <!-- TRẠNG THÁI 4: THẤT BẠI / VI PHẠM RÀNG BUỘC (FAILED) -->
    <div id="confirm-state-failed" class="confirm-state-failed" style="display:none;">
      <div class="confirm-icon-badge confirm-icon-badge--failed">
        <i class="fa-solid fa-triangle-exclamation"></i>
      </div>
      <h4 class="confirm-subtitle confirm-subtitle--failed">Không thể hoàn tất thao tác!</h4>
      
      <!-- Error Message Callout Box -->
      <div class="confirm-error-box">
        <div class="confirm-error-label">
          <i class="fa-solid fa-circle-exclamation"></i> Lý do từ hệ thống:
        </div>
        <div id="confirm-modal-failed-message" class="confirm-error-message"></div>
      </div>

      <div class="confirm-actions-row--flush">
        <button type="button" onclick="moCloseConfirmAction()" class="btn-mo-outline confirm-btn-cancel">Đóng</button>
        <button type="button" id="confirm-modal-btn-retry" onclick="moRetryConfirmAction()" class="confirm-btn-retry">
          <i class="fa-solid fa-rotate-right"></i> Thử lại
        </button>
      </div>
    </div>

  </div>
</div>
