  <!-- MODAL: TẠO LEAD THỦ CÔNG (HOTLINE / OFFLINE) -->
  @if($showCreateModal)
    <div class="mo-modal show lw-crm-modal-show">
      <div class="mo-modal-box lw-crm-modal-box--create">
        <div class="mo-modal-head">
          <h3 class="lw-crm-modal-h3--create">
            <i class="fa-solid fa-user-plus"></i> Nhập Hồ Sơ Lead Trực Tiếp (Hotline / Offline)
          </h3>
          <i class="fa-solid fa-xmark lw-crm-modal-close--sm" wire:click="$set('showCreateModal', false)"></i>
        </div>
        <div class="mo-modal-body">
          <form wire:submit.prevent="submitCreateManual">
            <div class="lw-crm-form-grid-2">
              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Họ tên khách hàng *</label>
                <input type="text" wire:model.defer="manualContactName" placeholder="Trần Quốc Bảo" class="lw-crm-input">
                @error('manualContactName') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Số điện thoại *</label>
                <input type="tel" wire:model.defer="manualPhone" placeholder="0912 345 678" class="lw-crm-input">
                @error('manualPhone') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Email liên hệ *</label>
                <input type="email" wire:model.defer="manualEmail" placeholder="bao@alpha.vn" class="lw-crm-input">
                @error('manualEmail') <span class="lw-crm-err lw-crm-err--sm">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Tên công ty / Doanh nghiệp</label>
                <input type="text" wire:model.defer="manualCompanyName" placeholder="Công ty CP Alpha" class="lw-crm-input">
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Tòa nhà quan tâm</label>
                <select wire:model.defer="manualBuildingId" class="lw-crm-input">
                  <option value="">-- Chọn tòa nhà --</option>
                  @foreach($buildings as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Diện tích dự kiến (m²)</label>
                <input type="number" wire:model.defer="manualAreaSqm" placeholder="250" class="lw-crm-input">
              </div>
            </div>

            <div class="lw-crm-field-mb20">
              <label class="lw-crm-field-lbl lw-crm-field-lbl--sm">Ghi chú yêu cầu của khách</label>
              <textarea wire:model.defer="manualNote" rows="3" placeholder="Yêu cầu tầng cao, hướng, ngân sách..." class="lw-crm-input"></textarea>
            </div>

            <div class="lw-crm-modal-actions">
              <button type="button" class="btn-mo-outline" wire:click="$set('showCreateModal', false)">Hủy</button>
              <button type="submit" class="btn-mo-orange">
                <i class="fa-solid fa-plus"></i> Lưu Khách Tiềm Năng
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
