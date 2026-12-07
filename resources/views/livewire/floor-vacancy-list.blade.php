<div class="detail-floors-card">
  <div class="lw-fv-head">
    <h2 class="lw-fv-title">DANH SÁCH MẶT BẰNG</h2>
    @if($units->isNotEmpty())
      <div class="lw-fv-status-pill lw-fv-status-pill--avail">
        <span class="lw-fv-dot lw-fv-dot--avail"></span>
        <span>Sẵn sàng bàn giao</span>
      </div>
    @else
      <div class="lw-fv-status-pill lw-fv-status-pill--empty">
        <span class="lw-fv-dot lw-fv-dot--empty"></span>
        <span>Chưa có sàn trống</span>
      </div>
    @endif
  </div>

  <table class="mo-table">
    <thead>
      <tr>
        <th>Vị trí Tầng</th>
        <th>Diện tích trống</th>
        <th>Hiện trạng bàn giao</th>
        <th>Đơn giá thuê (VNĐ/m²)</th>
        <th>Thao tác</th>
      </tr>
    </thead>
    <tbody id="detail-floors-tbody">
      @forelse($units as $unit)
        @php
          $priceVnd = (float) ($unit->base_rental_price ?: 0);
          $handover = match($unit->handover_condition) {
              'RAW' => 'Trần sàn thô',
              'BASIC' => 'Hoàn thiện cơ bản',
              'FULL_FURNISHED' => 'Nội thất cao cấp',
              default => $unit->handover_condition ?: 'Hoàn thiện tiêu chuẩn'
          };
        @endphp
        <tr wire:key="unit-row-{{ $unit->id }}">
          <td><strong>Tầng {{ $unit->floor_number }} ({{ $unit->unit_code }})</strong></td>
          <td><strong class="lw-fv-area">{{ number_format($unit->area_sqm, 0) }} m²</strong></td>
          <td>{{ $handover }}</td>
          <td><strong class="lw-fv-price">{{ number_format($priceVnd, 0, ',', '.') }} đ / m²</strong></td>
          <td class="lw-fv-actions-td">
            <button wire:click="viewUnitDetail('{{ $unit->id }}')" type="button" class="btn-mo-outline lw-fv-btn-detail">
              <i class="fa-solid fa-circle-info"></i> Xem Chi Tiết
            </button>
            <a href="{{ route('quote.page', ['building_id' => $building?->id, 'unit_id' => $unit->id]) }}" class="btn-mo-orange lw-fv-btn-quote">
              Đăng ký xem sàn này
            </a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="lw-fv-empty-td">
            <i class="fa-regular fa-building lw-fv-empty-icon"></i>
            <div class="lw-fv-empty-title">Tòa nhà hiện chưa có mặt bằng trống khả dụng</div>
            <div class="lw-fv-empty-sub">Ban Quản lý đang cập nhật danh sách diện tích sàn. Bạn có thể bấm <strong>Nhận Báo Giá &amp; Đặt Lịch Khảo Sát</strong> để được tư vấn trực tiếp.</div>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <!-- MODAL XEM CHI TIẾT & SƠ ĐỒ MẶT BẰNG (PORTAL DETAIL) -->
  @if($showUnitModal && $selectedUnit)
    <div class="lw-fv-modal-backdrop">
      <div class="lw-fv-modal-box">
        <div class="lw-fv-modal-head">
          <h3 class="lw-fv-modal-title">
            <i class="fa-solid fa-layer-group"></i> Chi Tiết Mặt Bằng: {{ $selectedUnit->unit_code }} (Tầng {{ $selectedUnit->floor_number }})
          </h3>
          <button wire:click="closeUnitModal" type="button" class="lw-fv-modal-close">&times;</button>
        </div>
        <div class="lw-fv-modal-body">
          <div class="lw-fv-modal-grid">
            <div class="lw-fv-info-card">
              <div class="lw-fv-info-lbl">Tòa nhà:</div>
              <div class="lw-fv-info-bld">{{ $selectedUnit->building?->name ?? 'Tòa nhà văn phòng' }}</div>
              <div class="lw-fv-info-lbl lw-fv-info-lbl--mt">Diện tích thông thủy:</div>
              <div class="lw-fv-info-area">{{ number_format($selectedUnit->area_sqm, 1) }} m²</div>
            </div>
            <div class="lw-fv-info-card">
              <div class="lw-fv-info-lbl">Đơn giá chào thuê:</div>
              <div class="lw-fv-info-price">{{ number_format($selectedUnit->base_rental_price ?: 0, 0, ',', '.') }} đ / m²</div>
              <div class="lw-fv-info-lbl lw-fv-info-lbl--mt">Hiện trạng bàn giao:</div>
              <div class="lw-fv-info-cond">
                @if($selectedUnit->handover_condition === 'RAW') Trần sàn thô
                @elseif($selectedUnit->handover_condition === 'BASIC') Hoàn thiện cơ bản
                @elseif($selectedUnit->handover_condition === 'FULL_FURNISHED') Đầy đủ nội thất cao cấp
                @else {{ $selectedUnit->handover_condition ?: 'Hoàn thiện tiêu chuẩn' }}
                @endif
              </div>
            </div>
          </div>

          <!-- Album ảnh & Sơ đồ mặt bằng -->
          <div class="lw-fv-album-wrap">
            <div class="lw-fv-album-title">
              <i class="fa-solid fa-images"></i> Album Ảnh Thực Tế & Sơ Đồ Thiết Kế Mặt Bằng:
            </div>
            @if($selectedUnit->images && $selectedUnit->images->count() > 0)
              <div class="lw-fv-album-grid">
                @foreach($selectedUnit->images as $img)
                  <div class="lw-fv-album-card">
                    <img src="{{ $img->image_url }}" alt="Ảnh mặt bằng {{ $selectedUnit->unit_code }}" class="lw-fv-album-img">
                  </div>
                @endforeach
              </div>
            @elseif($selectedUnit->floor_plan_image_url)
              <div class="lw-fv-layout-wrap">
                <img src="{{ $selectedUnit->floor_plan_image_url }}" alt="Sơ đồ layout {{ $selectedUnit->unit_code }}" class="lw-fv-layout-img">
              </div>
            @else
              <div class="lw-fv-album-empty">
                <i class="fa-solid fa-image lw-fv-album-empty-icon"></i>
                Chưa có ảnh thực tế hoặc sơ đồ 2D cho mặt bằng này.
              </div>
            @endif
          </div>

          <div class="lw-fv-modal-foot">
            <button wire:click="closeUnitModal" type="button" class="btn-mo-outline lw-fv-modal-btn-close">Đóng</button>
            <a href="{{ route('quote.page', ['building_id' => $selectedUnit->building_id, 'unit_id' => $selectedUnit->id]) }}" class="btn-mo-orange lw-fv-modal-btn-quote">
              <i class="fa-solid fa-calendar-check"></i> Đăng Ký Khảo Sát Sàn Này
            </a>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>
