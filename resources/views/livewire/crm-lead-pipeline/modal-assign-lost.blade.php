  <!-- MODAL: ĐÓNG THẤT BẠI (LOST) -->
  @if($showLostModal)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--sm">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--danger">
            <i class="fa-solid fa-triangle-exclamation"></i> Xác Nhận Đóng Thất Bại (LOST)
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showLostModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <p class="lw-crm-modal-desc">
            Quy định nghiệp vụ bắt buộc chuyên viên phải giải trình lý do từ chối để đối soát dữ liệu bán hàng.
          </p>
          <form wire:submit.prevent="confirmLost">
            <div class="lw-crm-field-mb14">
              <label class="lw-crm-field-lbl">Danh mục lý do *</label>
              <select wire:model.defer="lostCategory" class="lw-crm-input">
                <option value="">-- Chọn danh mục lý do --</option>
                <option value="Giá thuê vượt ngân sách">Giá thuê vượt ngân sách dự kiến</option>
                <option value="Vị trí không phù hợp">Vị trí địa lý không phù hợp</option>
                <option value="Không ưng mặt bằng/hướng">Không ưng kết cấu mặt bằng / Hướng phong thủy</option>
                <option value="Đã chọn tòa nhà khác">Đã ký hợp đồng thuê tòa nhà khác</option>
                <option value="Tạm hoãn kế hoạch mở rộng">Tạm hoãn kế hoạch mở rộng văn phòng</option>
                <option value="Khách không nghe máy/Spam">Khách không nghe máy nhiều lần / Số ảo</option>
              </select>
              @error('lostCategory') <span class="lw-crm-err">{{ $message }}</span> @enderror
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl">Chi tiết lý do thất bại *</label>
              <textarea wire:model.defer="lostDetail" rows="3" placeholder="Ghi chú cụ thể lý do khách từ chối để rút kinh nghiệm..." class="lw-crm-input"></textarea>
              @error('lostDetail') <span class="lw-crm-err">{{ $message }}</span> @enderror
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showLostModal', false)">Hủy Bỏ</button>
              <button type="submit" class="lw-crm-btn-lost">
                <i class="fa-solid fa-ban"></i> Đóng Thất Bại
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- MODAL: ĐIỀU PHỐI / GÁN SALES (ASSIGN) -->
  @if($showAssignModal && $assignLead)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--sm">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--primary">
            <i class="fa-solid fa-user-gear"></i> Bàn Giao / Điều Phối Nhân Viên Sales
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showAssignModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <p class="lw-crm-modal-desc lw-crm-modal-desc--sm">
            Bàn giao khách <strong>{{ $assignLead->contact_full_name }}</strong> (Hiện tại: <em>{{ $assignLead->assignedSales?->full_name ?? 'Chưa có' }}</em>).
          </p>

          <form wire:submit.prevent="submitAssign">
            <div class="lw-crm-field-mb14">
              <label class="lw-crm-field-lbl">Chọn nhân viên kinh doanh tiếp nhận *</label>
              <select wire:model.defer="targetSalesId" class="lw-crm-input">
                <option value="">-- Chọn Sales phụ trách --</option>
                @foreach($salesList as $s)
                  <option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->employee_code }} - Tối đa {{ $s->max_concurrent_leads }} leads)</option>
                @endforeach
              </select>
              @error('targetSalesId') <span class="lw-crm-err">{{ $message }}</span> @enderror
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl">Ghi chú bàn giao</label>
              <textarea wire:model.defer="assignNote" rows="3" placeholder="Ghi chú dặn dò cho Sales mới tiếp quản..." class="lw-crm-input"></textarea>
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showAssignModal', false)">Hủy</button>
              <button type="submit" class="btn-mo-orange">
                <i class="fa-solid fa-check"></i> Xác Nhận Gán Sales
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

