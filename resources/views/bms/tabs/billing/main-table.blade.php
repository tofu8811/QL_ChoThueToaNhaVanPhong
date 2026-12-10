<div id="tab-admin-billing" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Kế Toán, Nhập Chỉ Số Tiêu Thụ & Quản Lý Công Nợ Tòa Nhà</h1>
      <p class="bms-page-subtitle">Nhập chỉ số điện, nước, gửi xe hàng tháng để hệ thống tự động xuất thông báo phí (Debit Note); kiểm tra Ủy nhiệm chi và xác nhận thanh toán.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="window.location.reload()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <button class="btn-mo-primary bms-btn-emerald" onclick="openRecordUtilitiesModal()">
        <i class="fa-solid fa-calculator"></i> Nhập chỉ số điện, nước & gửi xe
      </button>
    </div>
  </div>

  <!-- 4 KPI Cards Công nợ vận hành -->
  <div class="bms-kpi-grid">
    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">TỔNG PHẢI THU KỲ HIỆN TẠI</div>
          <div class="bms-kpi-icon bms-kpi-icon--blue"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--slate">{{ number_format(($stats['billing_total'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--blue">Kỳ hiện tại</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Tổng số thông báo phí:</span><strong>{{ count($recentDebitNotes ?? []) }} hóa đơn</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">ĐÃ THU & KHỚP ỦY NHIỆM CHI</div>
          <div class="bms-kpi-icon bms-kpi-icon--emerald"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--emerald">{{ number_format(($stats['billing_paid'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--emerald">{{ $stats['billing_paid_count'] ?? 0 }} hóa đơn đã nộp</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Tỷ lệ thu hồi:</span><strong>{{ $stats['billing_paid_pct'] ?? 0 }}% tổng doanh thu</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">CÔNG NỢ CHỜ ĐỐI SOÁT</div>
          <div class="bms-kpi-icon bms-kpi-icon--amber"><i class="fa-solid fa-clock-rotate-left"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--amber">{{ number_format(($stats['billing_pending'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--amber">Chờ thanh toán / xác nhận</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Theo dõi kỳ thu:</span><strong>Hàng tháng</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">CÔNG NỢ QUÁ HẠN</div>
          <div class="bms-kpi-icon bms-kpi-icon--danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--danger">{{ number_format(($stats['billing_overdue'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--danger">{{ $stats['billing_overdue_count'] ?? 0 }} hóa đơn trễ</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Cảnh báo kế toán:</span><strong>Cần đôn đốc thanh toán</strong></div>
    </div>
  </div>

  <!-- Bảng Thông Báo Phí & Danh Sách Đối Soát UNC -->
  <div class="filament-card bms-card-mt20">
    <div class="bms-card-head">
      <div>
        <h3 class="bms-card-title-row">
          <i class="fa-solid fa-receipt mo-icon-emerald"></i> Danh Sách Thông Báo Phí Hàng Tháng & Chứng Từ UNC Đối Soát
        </h3>
        <p class="bms-card-sub-row">Kiểm tra ảnh chụp Ủy nhiệm chi khách hàng tải lên và cập nhật trạng thái thanh toán.</p>
      </div>
    </div>

    <div class="table-responsive">
    <table class="mo-table">
      <thead>
        <tr>
          <th>Mã Thông Báo Phí</th>
          <th>Doanh Nghiệp & Tòa Nhà</th>
          <th>Kỳ Cước</th>
          <th>Tiền Thuê & Dịch Vụ</th>
          <th>Điện + Nước + Xe</th>
          <th>Tổng Phải Thu (VAT)</th>
          <th>Ủy Nhiệm Chi (UNC)</th>
          <th>Trạng Thái Thanh Toán</th>
          <th class="bms-th-right">Thao Tác</th>
        </tr>
      </thead>
      <tbody id="tbody-admin-billing">
        @forelse($recentDebitNotes ?? [] as $dn)
          @php
            $stRaw = $dn->status?->value ?? (string) $dn->status;
            $stBadge = 'warning';
            $stLabel = 'Chờ thanh toán';
            if ($stRaw === 'PAID') { $stBadge = 'success'; $stLabel = 'Đã thanh toán'; }
            elseif ($stRaw === 'PARTIALLY_PAID') { $stBadge = 'purple'; $stLabel = 'Thanh toán một phần'; }
            elseif ($stRaw === 'OVERDUE') { $stBadge = 'danger'; $stLabel = 'Quá hạn'; }
            elseif ($stRaw === 'CANCELLED') { $stBadge = 'secondary'; $stLabel = 'Đã hủy'; }

            $tenantName = $dn->tenant->company_name ?? 'Khách thuê';
            $bldName = $dn->building->name ?? 'Tòa nhà';
            $period = $dn->billing_period ?? ($dn->created_at ? $dn->created_at->format('m/Y') : '11/2026');
            $rentAmount = $dn->rent_amount ?? ($dn->total_amount * 0.9);
            $utilAmount = $dn->service_fee ?? ($dn->total_amount - $rentAmount);
            $totalAmount = (float) ($dn->total_amount ?? 0);
            $uncFile = $dn->proof_payment_url ? basename($dn->proof_payment_url) : ($stRaw === 'PAID' ? 'UNC_XacNhan.pdf' : null);
          @endphp
          <tr>
            <td><strong class="billing-dn-code">{{ $dn->debit_note_code }}</strong></td>
            <td>
              <strong>{{ $tenantName }}</strong>
              <div class="bms-sub-text">{{ $bldName }}</div>
            </td>
            <td><span class="badge-filament info">{{ $period }}</span></td>
            <td>{{ number_format($rentAmount, 0, ',', '.') }} đ</td>
            <td>{{ number_format($utilAmount, 0, ',', '.') }} đ</td>
            <td><strong class="billing-dn-total {{ $stRaw === 'PAID' ? 'billing-dn-total--paid' : '' }}">{{ number_format($totalAmount, 0, ',', '.') }} đ</strong></td>
            <td>
              @if($uncFile)
                <button class="btn-mo-outline billing-unc-btn" onclick="openReconcileUncModal('{{ $dn->debit_note_code }}', '{{ addslashes($tenantName) }}', '{{ number_format($totalAmount, 0, ',', '.') }} đ', '{{ $uncFile }}', '{{ $stRaw }}')">
                  <i class="fa-solid fa-paperclip"></i> {{ $uncFile }}
                </button>
              @else
                <span class="billing-unc-none"><em>Chưa có UNC</em></span>
              @endif
            </td>
            <td>
              <span class="badge-filament {{ $stBadge }}" id="badge-dn-status-{{ $dn->debit_note_code }}">{{ $stLabel }}</span>
            </td>
            <td class="bms-td-right">
              @if($stRaw !== 'PAID')
                <button class="btn-mo-primary billing-reconcile-btn" onclick="openReconcileUncModal('{{ $dn->debit_note_code }}', '{{ addslashes($tenantName) }}', '{{ number_format($totalAmount, 0, ',', '.') }} đ', '{{ $uncFile ?? 'UNC_' . $dn->debit_note_code . '.png' }}', '{{ $stRaw }}')">
                  <i class="fa-solid fa-check-double"></i> Đối soát UNC
                </button>
              @else
                <span class="badge-filament success"><i class="fa-solid fa-check"></i> Đã hoàn tất</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="bms-empty-cell">
              <i class="fa-solid fa-file-invoice bms-empty-icon"></i>
              Chưa có thông báo phí nào trong hệ thống.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    </div>
  </div>
</div>

