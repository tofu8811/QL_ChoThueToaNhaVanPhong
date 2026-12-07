  <!-- Bảng 2: Giám Sát Phiếu Báo Cước (Debit Notes) -->
  <div class="filament-card bms-ab-card-mt16">
    <div class="bms-card-head">
      <div>
        <h3 class="bms-ab-card-h3">
          <i class="fa-solid fa-receipt bms-kpi-number--emerald"></i> Giám Sát Phiếu Báo Cước (Debit Notes)
        </h3>
        <p class="bms-ab-card-p">Dữ liệu phát hành và thanh toán thực tế theo từng phiếu báo cước. Admin xem chi tiết dòng phí &amp; lịch sử giao dịch ở chế độ giám sát.</p>
      </div>
      <span class="bms-ab-count-label">Đang hiện: <strong id="admin-billing-visible-count" class="bms-ab-count-val">{{ count($adminDebitNotes ?? []) }}</strong> phiếu</span>
    </div>

    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Phiếu Cước</th>
            <th>Doanh Nghiệp &amp; Tòa Nhà</th>
            <th>Kỳ Cước &amp; Hạn Đóng</th>
            <th class="bms-th-right">Trước VAT / VAT</th>
            <th class="bms-th-right">Tổng Phải Thu</th>
            <th class="bms-th-right">Đã Thu / Còn Nợ</th>
            <th>Trạng Thái</th>
            <th class="bms-th-right">Chi Tiết</th>
          </tr>
        </thead>
        <tbody id="admin-billing-tbody">
          @forelse($adminDebitNotes ?? [] as $dn)
            @php
              $stRaw = $dn->status_value;
              $stGroup = $dn->status_filter_group;
              $stBadge = $dn->status_badge_class;
              $stLabel = $dn->status_label;

              $tenantName = $dn->tenant?->company_name ?? 'Khách thuê';
              $bldName = $dn->building?->name ?? 'Tòa nhà';
              $bldId = (string) ($dn->building_id ?? '');
              $contractNo = $dn->contract?->contract_number;
              $period = ($dn->billing_month && $dn->billing_year)
                  ? str_pad((string) $dn->billing_month, 2, '0', STR_PAD_LEFT) . '/' . $dn->billing_year
                  : ($dn->created_at ? $dn->created_at->format('m/Y') : '---');
              $dueDateStr = $dn->due_date ? $dn->due_date->format('d/m/Y') : '---';

              $subTotal = (float) ($dn->sub_total_amount ?? 0);
              $vatAmount = (float) $dn->vat_amount;
              $totalAmount = (float) ($dn->total_amount ?? 0);
              $paidAmount = (float) ($dn->paid_amount ?? 0);
              $remainingAmount = (float) $dn->remaining_debt_amount;

              $noteTypeMap = [
                  'REGULAR' => 'Cước định kỳ',
                  'DEPOSIT' => 'Đặt cọc',
                  'SETTLEMENT' => 'Quyết toán',
                  'ADJUSTMENT' => 'Điều chỉnh',
              ];
              $noteTypeLabel = $noteTypeMap[$dn->note_type ?? 'REGULAR'] ?? ($dn->note_type ?? 'Định kỳ');

              $detailPayload = [
                  'code' => $dn->debit_note_code ?? 'DN',
                  'note_type' => $noteTypeLabel,
                  'tenant' => $tenantName,
                  'building' => $bldName,
                  'contract_number' => $contractNo ?? '---',
                  'period' => $period,
                  'issue_date' => $dn->issue_date ? $dn->issue_date->format('d/m/Y') : '---',
                  'due_date' => $dueDateStr,
                  'status_label' => $stLabel,
                  'status_badge' => $stBadge,
                  'sub_total' => number_format($subTotal, 0, ',', '.') . ' đ',
                  'vat_percent' => (float) ($dn->vat_percent ?? 10),
                  'vat_amount' => number_format($vatAmount, 0, ',', '.') . ' đ',
                  'total_amount' => number_format($totalAmount, 0, ',', '.') . ' đ',
                  'paid_amount' => number_format($paidAmount, 0, ',', '.') . ' đ',
                  'remaining_amount' => number_format($remainingAmount, 0, ',', '.') . ' đ',
                  'details' => $dn->details->map(fn ($item) => [
                      'category' => $item->item_category ?? $item->item_type ?? 'KHÁC',
                      'description' => $item->description ?? 'Khoản thu phí',
                      'qty' => rtrim(rtrim(number_format((float) ($item->quantity ?? 1), 2, ',', '.'), '0'), ',') . ($item->unit_name ? ' ' . $item->unit_name : ''),
                      'unit_price' => number_format((float) ($item->unit_price ?? 0), 0, ',', '.') . ' đ',
                      'amount' => number_format((float) ($item->line_amount ?? $item->amount ?? 0), 0, ',', '.') . ' đ',
                  ])->values()->toArray(),
                  'payments' => $dn->payments->map(fn ($p) => [
                      'code' => $p->transaction_code ?? 'TXN',
                      'method' => $p->payment_method ?? 'BANK_TRANSFER',
                      'bank_ref' => $p->bank_reference_number ?? '---',
                      'amount' => number_format((float) ($p->amount_paid ?? 0), 0, ',', '.') . ' đ',
                      'paid_at' => $p->paid_at ? $p->paid_at->format('d/m/Y H:i') : '---',
                      'status' => $p->verification_status ?? 'PENDING',
                  ])->values()->toArray(),
              ];
            @endphp
            <tr class="admin-billing-dn-row" data-building-id="{{ $bldId }}" data-status-group="{{ $stGroup }}">
              <td>
                <strong class="bms-ab-code-mono">{{ $dn->debit_note_code }}</strong>
                <div class="bms-ab-sub-xs">{{ $noteTypeLabel }}</div>
              </td>
              <td>
                <strong class="bms-ab-bld-name">{{ $tenantName }}</strong>
                <div class="bms-ab-sub-sm">{{ $bldName }}@if($contractNo) • <span class="bms-dash-alert-meta--mono">{{ $contractNo }}</span>@endif</div>
              </td>
              <td>
                <span class="mo-badge secondary">{{ $period }}</span>
                <div class="bms-ab-due-sub">Hạn: {{ $dueDateStr }}</div>
              </td>
              <td class="bms-ab-vat-col">
                <div>{{ number_format($subTotal, 0, ',', '.') }} đ</div>
                <div class="bms-ab-vat-sub">VAT: {{ number_format($vatAmount, 0, ',', '.') }} đ</div>
              </td>
              <td class="bms-ab-total-col">
                {{ number_format($totalAmount, 0, ',', '.') }} đ
              </td>
              <td class="bms-ab-paid-rem-col">
                <div class="bms-ab-paid-line">Thu: {{ number_format($paidAmount, 0, ',', '.') }} đ</div>
                <div class="bms-ab-rem-line {{ $remainingAmount > 0 ? 'bms-ab-rem-line--debt' : '' }}">Nợ: {{ number_format($remainingAmount, 0, ',', '.') }} đ</div>
              </td>
              <td>
                <span class="mo-badge {{ $stBadge }}">{{ $stLabel }}</span>
              </td>
              <td class="bms-td-right">
                <button type="button" class="btn-mo-outline bms-ab-detail-btn" onclick='openAdminDebitDetailModal(@json($detailPayload))'>
                  <i class="fa-regular fa-eye"></i> Chi tiết
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="bms-ab-empty-td bms-ab-empty-td--lg">Chưa có phiếu báo cước nào trong hệ thống.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div id="admin-dn-pagination" class="bms-ab-pagination" style="display:none;"></div>
  </div>

