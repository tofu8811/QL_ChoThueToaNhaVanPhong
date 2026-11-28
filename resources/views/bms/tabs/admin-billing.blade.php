<!-- ==========================================================================
     TAB BÁO CÁO DOANH THU & CÔNG NỢ TỔNG QUAN (DÀNH RIÊNG CHO ADMIN)
     - Chỉ hiển thị số liệu thật 100% từ DB: Contracts (ACTIVE/EXPIRING_SOON), Buildings, DebitNotes, DebitNoteDetails & PaymentTransactions.
     - Chế độ giám sát điều hành (Read-only).
     ========================================================================== -->
<div id="tab-admin-billing" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header" style="align-items:center;">
    <div>
      <h1 class="filament-page-title" style="font-size:23px;margin-bottom:4px;">Báo Cáo Doanh Thu &amp; Công Nợ Tổng Quan</h1>
      <p style="font-size:13.5px;color:#64748b;margin:0;">Giám sát doanh thu hợp đồng thuê đang hiệu lực, tiền cọc đang giữ và tình hình thu hồi công nợ theo từng tòa nhà.</p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
      <button type="button" class="btn-mo-outline" style="background:#fff;" onclick="window.location.reload()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
    </div>
  </div>

  <!-- 4 KPI Cards Doanh thu & Công nợ thật từ DB -->
  <div class="bms-kpi-grid">
    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">DOANH THU THUÊ / THÁNG</div>
          <div class="bms-kpi-icon" style="background:#eff6ff;color:#2563eb;"><i class="fa-solid fa-sack-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number" style="color:#0f172a;font-size:26px;">{{ number_format(($stats['active_mrr'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill" style="background:#eff6ff;color:#1d4ed8;">{{ $stats['active_contracts_count'] ?? 0 }} HĐ hiệu lực</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span>Tiền cọc đang giữ:</span>
        <strong>{{ number_format(($stats['active_deposit_total'] ?? 0) / 1000000, 1, ',', '.') }} Tr</strong>
      </div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">TỔNG PHẢI THU CÔNG NỢ</div>
          <div class="bms-kpi-icon" style="background:#f8fafc;color:#334155;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number" style="color:#0f172a;font-size:26px;">{{ number_format(($stats['billing_total'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill" style="background:#f1f5f9;color:#334155;">{{ $stats['billing_total_count'] ?? 0 }} phiếu cước</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span>Nguồn số liệu:</span>
        <strong>Debit Notes toàn hệ thống</strong>
      </div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">ĐÃ THU &amp; HOÀN TẤT</div>
          <div class="bms-kpi-icon" style="background:#ecfdf5;color:#10b981;"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number" style="color:#10b981;font-size:26px;">{{ number_format(($stats['billing_paid'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill" style="background:#ecfdf5;color:#047857;">{{ $stats['billing_paid_count'] ?? 0 }} phiếu đã thu</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span>Tỷ lệ thu hồi:</span>
        <strong>{{ $stats['billing_paid_pct'] ?? 0 }}% tổng phải thu</strong>
      </div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">CHỜ THU &amp; QUÁ HẠN</div>
          <div class="bms-kpi-icon" style="background:{{ ($stats['billing_overdue_count'] ?? 0) > 0 ? '#fef2f2' : '#fef3c7' }};color:{{ ($stats['billing_overdue_count'] ?? 0) > 0 ? '#ef4444' : '#d97706' }};"><i class="fa-solid fa-clock-rotate-left"></i></div>
        </div>
        <div class="bms-kpi-main">
          @php
            $uncollectedTotal = ($stats['billing_pending'] ?? 0) + ($stats['billing_overdue'] ?? 0);
          @endphp
          <span class="bms-kpi-number" style="color:{{ ($stats['billing_overdue_count'] ?? 0) > 0 ? '#ef4444' : '#d97706' }};font-size:26px;">{{ number_format($uncollectedTotal / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill" style="background:{{ ($stats['billing_overdue_count'] ?? 0) > 0 ? '#fef2f2' : '#fef3c7' }};color:{{ ($stats['billing_overdue_count'] ?? 0) > 0 ? '#b91c1c' : '#b45309' }};">{{ $stats['billing_overdue_count'] ?? 0 }} phiếu quá hạn</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span>Chờ thu: <strong>{{ number_format(($stats['billing_pending'] ?? 0) / 1000000, 1, ',', '.') }} Tr</strong></span>
        <span>Quá hạn: <strong style="color:#dc2626;">{{ number_format(($stats['billing_overdue'] ?? 0) / 1000000, 1, ',', '.') }} Tr</strong></span>
      </div>
    </div>
  </div>

  <!-- Bảng 1: Tổng hợp Doanh thu & Công nợ theo Tòa nhà -->
  <div class="filament-card" style="margin-top:20px;">
    <div class="bms-card-head" style="flex-wrap:wrap;gap:12px;">
      <div>
        <h3 style="font-size:16px;font-weight:700;color:#0f172a;margin:0;display:flex;align-items:center;gap:8px;">
          <i class="fa-solid fa-building-columns" style="color:#2563eb;"></i> Tổng Hợp Doanh Thu &amp; Công Nợ Theo Tòa Nhà
        </h3>
        <p style="font-size:12.5px;color:#64748b;margin:3px 0 0 0;">Nhấn vào một tòa nhà để lọc danh sách phiếu báo cước và hợp đồng tương ứng bên dưới.</p>
      </div>
    </div>

    <!-- Thanh tìm kiếm chuẩn Quản lý mặt bằng (Kéo dài + nút Tìm kiếm + Đặt lại) -->
    <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
      <div style="display:flex;gap:10px;align-items:center;flex:1;min-width:280px;">
        <div style="position:relative;flex:1;display:flex;align-items:center;">
          <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;color:#94a3b8;font-size:13px;pointer-events:none;"></i>
          <input type="text" id="billing-building-summary-search" class="filament-input-sm" placeholder="Tìm theo tên tòa nhà, quận..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); doAdminBuildingSummarySearch(); }" style="width:100%;padding-left:34px;padding-right:32px;height:38px;font-size:13px;border-radius:6px;">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-bld-summary-search" onclick="handleClearSearchInput('billing-building-summary-search', () => doAdminBuildingSummarySearch())" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary" onclick="doAdminBuildingSummarySearch()" style="background:#2563eb;height:38px;padding:0 16px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;white-space:nowrap;border:none;border-radius:6px;cursor:pointer;">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <button type="button" class="btn-mo-outline" onclick="clearAdminBuildingSummarySearch()" style="height:38px;padding:0 14px;font-size:12.5px;font-weight:600;display:inline-flex;align-items:center;gap:6px;border-radius:6px;cursor:pointer;background:#fff;" title="Đặt lại tìm kiếm & hiển thị toàn bộ tòa nhà">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
        <span style="font-size:13px;color:#64748b;margin-left:4px;white-space:nowrap;">Tổng cộng: <strong id="admin-bld-summary-visible-count" style="color:#0f172a;">{{ count($buildingRevenueSummary ?? []) }}</strong> tòa nhà</span>
      </div>
    </div>

    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Tòa Nhà</th>
            <th style="text-align:center;">HĐ Hiệu Lực</th>
            <th style="text-align:right;white-space:nowrap;">Giá Trị Thuê / Tháng</th>
            <th style="text-align:right;white-space:nowrap;">Tiền Cọc Đang Giữ</th>
            <th style="text-align:right;white-space:nowrap;">Tổng Phải Thu (DN)</th>
            <th style="text-align:right;white-space:nowrap;">Đã Thu</th>
            <th style="text-align:right;white-space:nowrap;">Còn Nợ</th>
            <th style="min-width:140px;">Tỷ Lệ Thu Hồi</th>
          </tr>
        </thead>
        <tbody id="admin-bld-summary-tbody">
          @forelse($buildingRevenueSummary ?? [] as $bRow)
            <tr class="admin-billing-bld-row" data-building-search="{{ mb_strtolower(($bRow['building_name'] ?? '') . ' ' . ($bRow['district'] ?? '')) }}" style="cursor:pointer;" onclick="selectAdminBillingBuilding('{{ $bRow['building_id'] }}')" title="Nhấn để lọc chi tiết của {{ $bRow['building_name'] }}">
              <td>
                <strong style="color:#0f172a;">{{ $bRow['building_name'] }}</strong>
                @if(!empty($bRow['district']))
                  <div style="font-size:11.5px;color:#64748b;">{{ $bRow['district'] }}</div>
                @endif
              </td>
              <td style="text-align:center;white-space:nowrap;">
                <span class="mo-badge info">{{ $bRow['active_contracts_count'] }} HĐ</span>
              </td>
              <td style="text-align:right;font-weight:700;color:#0f172a;white-space:nowrap;">{{ number_format($bRow['monthly_rent_total'], 0, ',', '.') }} đ</td>
              <td style="text-align:right;color:#475569;white-space:nowrap;">{{ number_format($bRow['deposit_held_total'], 0, ',', '.') }} đ</td>
              <td style="text-align:right;font-weight:700;color:#1d4ed8;white-space:nowrap;">
                {{ number_format($bRow['billed_total'], 0, ',', '.') }} đ
                <div style="font-size:11px;font-weight:500;color:#64748b;">{{ $bRow['debit_notes_count'] }} phiếu</div>
              </td>
              <td style="text-align:right;font-weight:700;color:#059669;white-space:nowrap;">{{ number_format($bRow['paid_total'], 0, ',', '.') }} đ</td>
              <td style="text-align:right;font-weight:700;color:{{ $bRow['remaining_total'] > 0 ? '#d97706' : '#64748b' }};white-space:nowrap;">
                {{ number_format($bRow['remaining_total'], 0, ',', '.') }} đ
                @if($bRow['overdue_count'] > 0)
                  <div style="font-size:11px;font-weight:600;color:#dc2626;">{{ $bRow['overdue_count'] }} quá hạn</div>
                @endif
              </td>
              <td>
                @php
                  $pct = (float) ($bRow['collection_pct'] ?? 0);
                  $barClr = $pct >= 80 ? '#10b981' : ($pct >= 40 ? '#2563eb' : '#f59e0b');
                @endphp
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="flex:1;height:7px;background:#e2e8f0;border-radius:999px;overflow:hidden;">
                    <div style="width:{{ min(100, max(0, $pct)) }}%;height:100%;background:{{ $barClr }};border-radius:999px;"></div>
                  </div>
                  <span style="font-size:12px;font-weight:700;color:#0f172a;min-width:42px;text-align:right;">{{ number_format($pct, 1, ',', '.') }}%</span>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;padding:28px;color:#64748b;">Chưa có dữ liệu doanh thu hoặc công nợ phát sinh theo tòa nhà.</td>
            </tr>
          @endforelse
          <tr id="admin-bld-summary-empty-row" style="display:none;">
            <td colspan="8" style="text-align:center;padding:24px;color:#64748b;">Không tìm thấy tòa nhà phù hợp với từ khóa tìm kiếm.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div id="admin-bld-summary-pagination" style="display:none;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:12px 18px;border-top:1px solid #e2e8f0;background:#f8fafc;"></div>
  </div>

  <!-- Thanh lọc chung cho Phiếu báo cước & Hợp đồng -->
  <div class="filament-card" style="margin-top:20px;padding:14px 18px;">
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;">
      <div style="display:flex;gap:10px;align-items:center;flex:1;min-width:280px;">
        <div style="position:relative;flex:1;display:flex;align-items:center;">
          <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;color:#94a3b8;font-size:13px;pointer-events:none;"></i>
          <input type="text" id="billing-search-input" class="filament-input-sm" placeholder="Tìm theo Mã phiếu, Mã HĐ, Khách thuê, Tòa nhà..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); filterAdminBillingRows(true); }" style="width:100%;padding-left:34px;padding-right:32px;height:38px;font-size:13px;border-radius:6px;">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-billing-search" onclick="handleClearSearchInput('billing-search-input', () => filterAdminBillingRows(true))" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary" onclick="filterAdminBillingRows(true)" style="background:#2563eb;height:38px;padding:0 16px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;white-space:nowrap;border:none;border-radius:6px;cursor:pointer;">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <select id="billing-building-filter" class="filament-input-sm" onchange="filterAdminBillingRows(true)" style="height:38px;font-size:13px;border-radius:6px;min-width:200px;cursor:pointer;">
          <option value="ALL">-- Tất cả tòa nhà --</option>
          @foreach($buildingRevenueSummary ?? [] as $bRow)
            <option value="{{ $bRow['building_id'] }}">{{ $bRow['building_name'] }}</option>
          @endforeach
        </select>
        <select id="billing-status-filter" class="filament-input-sm" onchange="filterAdminBillingRows(true)" style="height:38px;font-size:13px;border-radius:6px;min-width:170px;cursor:pointer;">
          <option value="ALL">-- Tất cả trạng thái DN --</option>
          <option value="PAID">Đã thanh toán</option>
          <option value="PENDING">Chờ thanh toán</option>
          <option value="OVERDUE">Quá hạn</option>
        </select>
        <button type="button" class="btn-mo-outline" onclick="resetAdminBillingFilters()" style="height:38px;padding:0 14px;font-size:12.5px;font-weight:600;border-radius:6px;background:#fff;">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
      </div>
    </div>
  </div>

  <!-- Bảng 2: Giám Sát Phiếu Báo Cước (Debit Notes) -->
  <div class="filament-card" style="margin-top:16px;">
    <div class="bms-card-head">
      <div>
        <h3 style="font-size:16px;font-weight:700;color:#0f172a;margin:0;display:flex;align-items:center;gap:8px;">
          <i class="fa-solid fa-receipt" style="color:#059669;"></i> Giám Sát Phiếu Báo Cước (Debit Notes)
        </h3>
        <p style="font-size:12.5px;color:#64748b;margin:3px 0 0 0;">Dữ liệu phát hành và thanh toán thực tế theo từng phiếu báo cước. Admin xem chi tiết dòng phí &amp; lịch sử giao dịch ở chế độ giám sát.</p>
      </div>
      <span style="font-size:12.5px;color:#64748b;">Đang hiện: <strong id="admin-billing-visible-count" style="color:#0f172a;">{{ count($adminDebitNotes ?? []) }}</strong> phiếu</span>
    </div>

    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Phiếu Cước</th>
            <th>Doanh Nghiệp &amp; Tòa Nhà</th>
            <th>Kỳ Cước &amp; Hạn Đóng</th>
            <th style="text-align:right;">Trước VAT / VAT</th>
            <th style="text-align:right;">Tổng Phải Thu</th>
            <th style="text-align:right;">Đã Thu / Còn Nợ</th>
            <th>Trạng Thái</th>
            <th style="text-align:right;">Chi Tiết</th>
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
                <strong style="font-family:monospace;color:#1d4ed8;">{{ $dn->debit_note_code }}</strong>
                <div style="font-size:11px;color:#64748b;">{{ $noteTypeLabel }}</div>
              </td>
              <td>
                <strong style="color:#0f172a;">{{ $tenantName }}</strong>
                <div style="font-size:11.5px;color:#64748b;">{{ $bldName }}@if($contractNo) • <span style="font-family:monospace;">{{ $contractNo }}</span>@endif</div>
              </td>
              <td>
                <span class="mo-badge secondary">{{ $period }}</span>
                <div style="font-size:11.5px;color:#64748b;margin-top:3px;">Hạn: {{ $dueDateStr }}</div>
              </td>
              <td style="text-align:right;font-size:12.5px;color:#475569;">
                <div>{{ number_format($subTotal, 0, ',', '.') }} đ</div>
                <div style="font-size:11px;color:#94a3b8;">VAT: {{ number_format($vatAmount, 0, ',', '.') }} đ</div>
              </td>
              <td style="text-align:right;font-weight:800;color:#0f172a;">
                {{ number_format($totalAmount, 0, ',', '.') }} đ
              </td>
              <td style="text-align:right;font-size:12.5px;">
                <div style="color:#059669;font-weight:700;">Thu: {{ number_format($paidAmount, 0, ',', '.') }} đ</div>
                <div style="color:{{ $remainingAmount > 0 ? '#d97706' : '#94a3b8' }};font-size:11.5px;">Nợ: {{ number_format($remainingAmount, 0, ',', '.') }} đ</div>
              </td>
              <td>
                <span class="mo-badge {{ $stBadge }}">{{ $stLabel }}</span>
              </td>
              <td style="text-align:right;">
                <button type="button" class="btn-mo-outline" style="padding:4px 10px;font-size:12px;" onclick='openAdminDebitDetailModal(@json($detailPayload))'>
                  <i class="fa-regular fa-eye"></i> Chi tiết
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;padding:30px;color:#64748b;">Chưa có phiếu báo cước nào trong hệ thống.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div id="admin-dn-pagination" style="display:none;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:12px 18px;border-top:1px solid #e2e8f0;background:#f8fafc;"></div>
  </div>

  <!-- Bảng 3: Hợp Đồng Đang Hiệu Lực & Chu Kỳ Thu -->
  <div class="filament-card" style="margin-top:20px;">
    <div class="bms-card-head">
      <div>
        <h3 style="font-size:16px;font-weight:700;color:#0f172a;margin:0;display:flex;align-items:center;gap:8px;">
          <i class="fa-solid fa-file-signature" style="color:#2563eb;"></i> Hợp Đồng Đang Khai Thác &amp; Chu Kỳ Thanh Toán
        </h3>
        <p style="font-size:12.5px;color:#64748b;margin:3px 0 0 0;">Danh sách hợp đồng đang hiệu lực hoặc sắp hết hạn làm căn cứ tính doanh thu thuê hàng tháng.</p>
      </div>
      <span style="font-size:12.5px;color:#64748b;">Đang hiện: <strong id="admin-contracts-billing-count" style="color:#0f172a;">{{ count($activeFinancialContracts ?? []) }}</strong> hợp đồng</span>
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
            <th style="text-align:right;">Giá Thuê / Tháng</th>
            <th style="text-align:right;">Tiền Cọc</th>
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
                <strong style="font-family:monospace;color:#1d4ed8;">{{ $ct->contract_code }}</strong>
                <div style="margin-top:3px;"><span class="mo-badge {{ $ctBadgeClass }}">{{ $ctStatusText }}</span></div>
              </td>
              <td>
                <strong style="color:#0f172a;">{{ $ct->tenant?->company_name ?? 'Khách thuê' }}</strong>
                @if($ct->tenant?->tax_code)
                  <div style="font-size:11.5px;color:#64748b;">MST: {{ $ct->tenant->tax_code }}</div>
                @endif
              </td>
              <td>
                <div style="font-weight:600;color:#0f172a;">{{ $ct->building?->name ?? 'Tòa nhà' }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $unitCodes ?: 'Chưa gán sàn' }} ({{ number_format((float) ($ct->total_leased_area_sqm ?? 0), 0, ',', '.') }} m²)</div>
              </td>
              <td style="font-size:12.5px;color:#475569;">{{ $ct->formatted_period ?: '---' }}</td>
              <td style="font-size:12.5px;color:#475569;">
                <strong>{{ $ct->payment_cycle_months ?? 1 }} tháng/lần</strong>
                <div style="font-size:11px;color:#64748b;">Hạn ngày {{ $ct->payment_due_day ?? 5 }}</div>
              </td>
              <td style="text-align:right;font-weight:700;color:#ea580c;">{{ $ct->formatted_monthly_rent }}</td>
              <td style="text-align:right;color:#0f172a;font-weight:600;">{{ $ct->formatted_deposit_amount }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;padding:28px;color:#64748b;">Chưa có hợp đồng đang hiệu lực.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div id="admin-ct-pagination" style="display:none;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:12px 18px;border-top:1px solid #e2e8f0;background:#f8fafc;"></div>
  </div>
</div>

<!-- MODAL READ-ONLY: CHI TIẾT PHIẾU BÁO CƯỚC (DỮ LIỆU THẬT TỪ DB) -->
<div id="modal-admin-debit-detail" class="mo-modal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.65);backdrop-filter:blur(3px);z-index:9999;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this) closeAdminDebitDetailModal()">
  <div style="background:#ffffff;border-radius:12px;max-width:720px;width:100%;max-height:90vh;overflow-y:auto;padding:20px 24px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);border:1px solid #cbd5e1;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;padding-bottom:14px;border-bottom:1px solid #e2e8f0;margin-bottom:16px;">
      <div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
          <h3 id="adm-dn-code" style="margin:0;font-size:18px;font-weight:800;color:#0f172a;font-family:monospace;">DN-0000</h3>
          <span id="adm-dn-status-badge" class="mo-badge warning">---</span>
        </div>
        <p id="adm-dn-subtitle" style="margin:4px 0 0 0;font-size:13px;color:#64748b;">---</p>
      </div>
      <button type="button" onclick="closeAdminDebitDetailModal()" style="background:#f1f5f9;border:none;width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:18px;color:#475569;">&times;</button>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:12.5px;">
      <div><span style="color:#64748b;">Loại phiếu:</span><br><strong id="adm-dn-type">---</strong></div>
      <div><span style="color:#64748b;">Hợp đồng căn cứ:</span><br><strong id="adm-dn-contract" style="font-family:monospace;">---</strong></div>
      <div><span style="color:#64748b;">Ngày phát hành:</span><br><strong id="adm-dn-issue-date">---</strong></div>
      <div><span style="color:#64748b;">Hạn thanh toán:</span><br><strong id="adm-dn-due-date">---</strong></div>
    </div>

    <h4 style="font-size:13.5px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Chi tiết các khoản cước (Debit Note Details)</h4>
    <div class="table-responsive" style="border:1px solid #e2e8f0;border-radius:8px;margin-bottom:16px;">
      <table class="mo-table" style="margin:0;">
        <thead>
          <tr>
            <th>Hạng mục</th>
            <th>Diễn giải</th>
            <th style="text-align:right;">SL</th>
            <th style="text-align:right;">Đơn giá</th>
            <th style="text-align:right;">Thành tiền</th>
          </tr>
        </thead>
        <tbody id="adm-dn-details-body"></tbody>
      </table>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;">
      <div><span style="color:#475569;">Trước VAT:</span><br><strong id="adm-dn-sub">0 đ</strong></div>
      <div><span style="color:#475569;">Thuế VAT (<span id="adm-dn-vat-pct">10</span>%):</span><br><strong id="adm-dn-vat">0 đ</strong></div>
      <div><span style="color:#1e3a8a;">Tổng phải thu:</span><br><strong id="adm-dn-total" style="color:#1d4ed8;">0 đ</strong></div>
      <div><span style="color:#047857;">Đã thu / Còn nợ:</span><br><strong id="adm-dn-paid-rem" style="color:#059669;">0 đ</strong></div>
    </div>

    <h4 style="font-size:13.5px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Lịch sử giao dịch thanh toán (Payment Transactions)</h4>
    <div id="adm-dn-payments-box" style="font-size:12.5px;color:#64748b;"></div>

    <div style="display:flex;justify-content:flex-end;margin-top:18px;padding-top:12px;border-top:1px solid #e2e8f0;">
      <button type="button" class="btn-mo-outline" onclick="closeAdminDebitDetailModal()">Đóng</button>
    </div>
  </div>
</div>

<script>
  const ADMIN_BILLING_PAGE_STATE = {
    bld: { page: 1, perPage: 5 },
    dn: { page: 1, perPage: 5 },
    ct: { page: 1, perPage: 5 },
  };

  function paginateAdminBillingRows(matchedRows, stateKey, containerId, unitLabel) {
    const state = ADMIN_BILLING_PAGE_STATE[stateKey];
    const container = document.getElementById(containerId);
    const total = matchedRows.length;
    const totalPages = Math.max(1, Math.ceil(total / state.perPage));
    if (state.page > totalPages) state.page = totalPages;
    if (state.page < 1) state.page = 1;

    const startIdx = (state.page - 1) * state.perPage;
    const endIdx = startIdx + state.perPage;

    matchedRows.forEach((row, idx) => {
      row.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
    });

    if (!container) return;
    if (total === 0) {
      container.style.display = 'none';
      container.innerHTML = '';
      return;
    }

    const from = startIdx + 1;
    const to = Math.min(endIdx, total);
    let pageButtons = '';
    for (let p = 1; p <= totalPages; p++) {
      const isActive = p === state.page;
      pageButtons += `<button type="button" onclick="goAdminBillingPage('${stateKey}', ${p})" style="min-width:30px;height:30px;padding:0 8px;border-radius:6px;border:1px solid ${isActive ? '#2563eb' : '#cbd5e1'};background:${isActive ? '#2563eb' : '#fff'};color:${isActive ? '#fff' : '#334155'};font-size:12.5px;font-weight:700;cursor:pointer;">${p}</button>`;
    }

    container.style.display = 'flex';
    container.innerHTML = `
      <span style="font-size:12.5px;color:#64748b;">Hiển thị <strong style="color:#0f172a;">${from}–${to}</strong> / <strong style="color:#0f172a;">${total}</strong> ${unitLabel}</span>
      <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
        <button type="button" onclick="goAdminBillingPage('${stateKey}', ${state.page - 1})" ${state.page <= 1 ? 'disabled' : ''} style="height:30px;padding:0 10px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:${state.page <= 1 ? '#94a3b8' : '#334155'};font-size:12px;font-weight:600;cursor:${state.page <= 1 ? 'not-allowed' : 'pointer'};">Trước</button>
        ${pageButtons}
        <button type="button" onclick="goAdminBillingPage('${stateKey}', ${state.page + 1})" ${state.page >= totalPages ? 'disabled' : ''} style="height:30px;padding:0 10px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:${state.page >= totalPages ? '#94a3b8' : '#334155'};font-size:12px;font-weight:600;cursor:${state.page >= totalPages ? 'not-allowed' : 'pointer'};">Sau</button>
      </div>
    `;
  }

  function goAdminBillingPage(stateKey, pageNum) {
    if (!ADMIN_BILLING_PAGE_STATE[stateKey]) return;
    ADMIN_BILLING_PAGE_STATE[stateKey].page = pageNum;
    if (stateKey === 'bld') {
      filterAdminBuildingSummary(false);
    } else {
      filterAdminBillingRows(false);
    }
  }

  function doAdminBuildingSummarySearch() {
    filterAdminBuildingSummary(true);
  }

  function filterAdminBuildingSummary(resetPage = true) {
    if (resetPage) ADMIN_BILLING_PAGE_STATE.bld.page = 1;
    const inp = document.getElementById('billing-building-summary-search');
    if (typeof toggleSearchClearBtn === 'function' && inp) {
      toggleSearchClearBtn(inp, 'btn-clear-bld-summary-search');
    }
    const kw = (inp?.value || '').trim().toLowerCase();

    const matched = [];
    document.querySelectorAll('.admin-billing-bld-row').forEach(row => {
      const hay = (row.getAttribute('data-building-search') || row.innerText || '').toLowerCase();
      if (!kw || hay.includes(kw)) {
        matched.push(row);
      } else {
        row.style.display = 'none';
      }
    });

    const countEl = document.getElementById('admin-bld-summary-visible-count');
    if (countEl) countEl.textContent = String(matched.length);

    const emptyRow = document.getElementById('admin-bld-summary-empty-row');
    if (emptyRow) emptyRow.style.display = (matched.length === 0 && document.querySelectorAll('.admin-billing-bld-row').length > 0) ? '' : 'none';

    paginateAdminBillingRows(matched, 'bld', 'admin-bld-summary-pagination', 'tòa nhà');
  }

  function clearAdminBuildingSummarySearch() {
    const inp = document.getElementById('billing-building-summary-search');
    if (inp) inp.value = '';
    filterAdminBuildingSummary(true);
  }

  function selectAdminBillingBuilding(buildingId) {
    const bldSelect = document.getElementById('billing-building-filter');
    if (bldSelect) {
      bldSelect.value = buildingId || 'ALL';
      filterAdminBillingRows(true);
      const target = document.getElementById('billing-search-input');
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  function resetAdminBillingFilters() {
    const inp = document.getElementById('billing-search-input');
    const bld = document.getElementById('billing-building-filter');
    const st = document.getElementById('billing-status-filter');
    if (inp) inp.value = '';
    if (bld) bld.value = 'ALL';
    if (st) st.value = 'ALL';
    filterAdminBillingRows(true);
  }

  function filterAdminBillingRows(resetPage = true) {
    if (resetPage) {
      ADMIN_BILLING_PAGE_STATE.dn.page = 1;
      ADMIN_BILLING_PAGE_STATE.ct.page = 1;
    }
    const kw = (document.getElementById('billing-search-input')?.value || '').trim().toLowerCase();
    const bld = document.getElementById('billing-building-filter')?.value || 'ALL';
    const st = document.getElementById('billing-status-filter')?.value || 'ALL';

    const dnMatched = [];
    document.querySelectorAll('.admin-billing-dn-row').forEach(row => {
      const rowBld = row.getAttribute('data-building-id') || '';
      const rowSt = row.getAttribute('data-status-group') || '';
      const matchKw = !kw || row.innerText.toLowerCase().includes(kw);
      const matchBld = bld === 'ALL' || rowBld === bld;
      const matchSt = st === 'ALL' || rowSt === st;
      if (matchKw && matchBld && matchSt) {
        dnMatched.push(row);
      } else {
        row.style.display = 'none';
      }
    });
    const dnCountEl = document.getElementById('admin-billing-visible-count');
    if (dnCountEl) dnCountEl.textContent = String(dnMatched.length);
    paginateAdminBillingRows(dnMatched, 'dn', 'admin-dn-pagination', 'phiếu cước');

    const ctMatched = [];
    document.querySelectorAll('.admin-billing-ct-row').forEach(row => {
      const rowBld = row.getAttribute('data-building-id') || '';
      const matchKw = !kw || row.innerText.toLowerCase().includes(kw);
      const matchBld = bld === 'ALL' || rowBld === bld;
      if (matchKw && matchBld) {
        ctMatched.push(row);
      } else {
        row.style.display = 'none';
      }
    });
    const ctCountEl = document.getElementById('admin-contracts-billing-count');
    if (ctCountEl) ctCountEl.textContent = String(ctMatched.length);
    paginateAdminBillingRows(ctMatched, 'ct', 'admin-ct-pagination', 'hợp đồng');
  }

  document.addEventListener('DOMContentLoaded', () => {
    filterAdminBuildingSummary(true);
    filterAdminBillingRows(true);
  });

  function openAdminDebitDetailModal(payload) {
    const modal = document.getElementById('modal-admin-debit-detail');
    if (!modal || !payload) return;

    document.getElementById('adm-dn-code').textContent = payload.code || 'DN';
    const badge = document.getElementById('adm-dn-status-badge');
    badge.className = 'mo-badge ' + (payload.status_badge || 'warning');
    badge.textContent = payload.status_label || '---';

    document.getElementById('adm-dn-subtitle').textContent =
      (payload.tenant || '') + ' • ' + (payload.building || '') + ' • Kỳ ' + (payload.period || '---');
    document.getElementById('adm-dn-type').textContent = payload.note_type || '---';
    document.getElementById('adm-dn-contract').textContent = payload.contract_number || '---';
    document.getElementById('adm-dn-issue-date').textContent = payload.issue_date || '---';
    document.getElementById('adm-dn-due-date').textContent = payload.due_date || '---';
    document.getElementById('adm-dn-sub').textContent = payload.sub_total || '0 đ';
    document.getElementById('adm-dn-vat-pct').textContent = String(payload.vat_percent ?? 10);
    document.getElementById('adm-dn-vat').textContent = payload.vat_amount || '0 đ';
    document.getElementById('adm-dn-total').textContent = payload.total_amount || '0 đ';
    document.getElementById('adm-dn-paid-rem').textContent =
      (payload.paid_amount || '0 đ') + ' / Nợ: ' + (payload.remaining_amount || '0 đ');

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const detailsBody = document.getElementById('adm-dn-details-body');
    const details = Array.isArray(payload.details) ? payload.details : [];
    if (details.length === 0) {
      detailsBody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:16px;color:#64748b;">Phiếu này chưa có dòng chi tiết cấu thành trong bảng debitnote_detail.</td></tr>';
    } else {
      detailsBody.innerHTML = details.map(d => `
        <tr>
          <td><span class="mo-badge secondary">${esc(d.category)}</span></td>
          <td>${esc(d.description)}</td>
          <td style="text-align:right;">${esc(d.qty)}</td>
          <td style="text-align:right;">${esc(d.unit_price)}</td>
          <td style="text-align:right;font-weight:700;">${esc(d.amount)}</td>
        </tr>
      `).join('');
    }

    const payBox = document.getElementById('adm-dn-payments-box');
    const payments = Array.isArray(payload.payments) ? payload.payments : [];
    if (payments.length === 0) {
      payBox.innerHTML = '<div style="padding:10px 12px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:8px;">Chưa có giao dịch thanh toán nào được ghi nhận cho phiếu cước này.</div>';
    } else {
      payBox.innerHTML = payments.map(p => `
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:6px;background:#fff;">
          <div>
            <strong style="font-family:monospace;color:#0f172a;">${esc(p.code)}</strong>
            <span style="margin-left:6px;color:#475569;">(${esc(p.method)} • Mã NH: ${esc(p.bank_ref)})</span>
            <div style="font-size:11.5px;color:#64748b;">Thời gian: ${esc(p.paid_at)}</div>
          </div>
          <div style="text-align:right;">
            <strong style="color:#059669;">${esc(p.amount)}</strong>
            <div style="font-size:11px;color:#475569;">${esc(p.status)}</div>
          </div>
        </div>
      `).join('');
    }

    modal.style.display = 'flex';
  }

  function closeAdminDebitDetailModal() {
    const modal = document.getElementById('modal-admin-debit-detail');
    if (modal) modal.style.display = 'none';
  }
</script>
