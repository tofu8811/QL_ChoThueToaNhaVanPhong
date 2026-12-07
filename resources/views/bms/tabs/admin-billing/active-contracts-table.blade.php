  <!-- Bảng 3: Hợp Đồng Đang Hiệu Lực & Chu Kỳ Thu -->
  <div class="filament-card bms-card-mt20">
    <div class="bms-card-head">
      <div>
        <h3 class="bms-ab-card-h3">
          <i class="fa-solid fa-file-signature bms-kpi-number--blue"></i> Hợp Đồng Đang Khai Thác &amp; Chu Kỳ Thanh Toán
        </h3>
        <p class="bms-ab-card-p">Danh sách hợp đồng đang hiệu lực hoặc sắp hết hạn làm căn cứ tính doanh thu thuê hàng tháng.</p>
      </div>
      <span class="bms-ab-count-label">Đang hiện: <strong id="admin-contracts-billing-count" class="bms-ab-count-val">{{ count($activeFinancialContracts ?? []) }}</strong> hợp đồng</span>
    </div>

    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Hợp Đồng</th>
            <th>Doanh Nghiệp Thuê</th>
            <th>Tòa Nhà &amp; Sàn Thuê</th>
            <th>Thời Hạn Thuê</th>
            <th>Chu Kỳ Thu</th>
            <th class="bms-th-right">Giá Thuê / Tháng</th>
            <th class="bms-th-right">Tiền Cọc</th>
          </tr>
        </thead>
        <tbody id="admin-billing-contracts-tbody">
          @forelse($activeFinancialContracts ?? [] as $ct)
            @php
              $ctBldId = (string) ($ct->building_id ?? '');
              $unitCodes = $ct->units->pluck('unit_code')->filter()->implode(', ');
              $ctStatusVal = $ct->status?->value ?? (string) $ct->status;
              $ctBadgeClass = $ctStatusVal === 'EXPIRING_SOON' ? 'warning' : 'success';
              $ctStatusText = $ctStatusVal === 'EXPIRING_SOON' ? 'Sắp hết hạn' : 'Đang hiệu lực';
            @endphp
            <tr class="admin-billing-ct-row" data-building-id="{{ $ctBldId }}">
              <td>
                <strong class="bms-ab-code-mono">{{ $ct->contract_code }}</strong>
                <div class="bms-ab-ct-badge-wrap"><span class="mo-badge {{ $ctBadgeClass }}">{{ $ctStatusText }}</span></div>
              </td>
              <td>
                <strong class="bms-ab-bld-name">{{ $ct->tenant?->company_name ?? 'Khách thuê' }}</strong>
                @if($ct->tenant?->tax_code)
                  <div class="bms-ab-sub-sm">MST: {{ $ct->tenant->tax_code }}</div>
                @endif
              </td>
              <td>
                <div class="bms-ab-ct-bld">{{ $ct->building?->name ?? 'Tòa nhà' }}</div>
                <div class="bms-ab-sub-sm">{{ $unitCodes ?: 'Chưa gán sàn' }} ({{ number_format((float) ($ct->total_leased_area_sqm ?? 0), 0, ',', '.') }} m²)</div>
              </td>
              <td class="bms-ab-ct-period">{{ $ct->formatted_period ?: '---' }}</td>
              <td class="bms-ab-ct-period">
                <strong>{{ $ct->payment_cycle_months ?? 1 }} tháng/lần</strong>
                <div class="bms-ab-sub-xs">Hạn ngày {{ $ct->payment_due_day ?? 5 }}</div>
              </td>
              <td class="bms-ab-ct-rent">{{ $ct->formatted_monthly_rent }}</td>
              <td class="bms-ab-ct-dep">{{ $ct->formatted_deposit_amount }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="bms-ab-empty-td">Chưa có hợp đồng đang hiệu lực.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div id="admin-ct-pagination" class="bms-ab-pagination" style="display:none;"></div>
  </div>
</div>

