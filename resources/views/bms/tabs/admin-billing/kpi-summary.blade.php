<!-- ==========================================================================
     TAB BÁO CÁO DOANH THU & CÔNG NỢ TỔNG QUAN (DÀNH RIÊNG CHO ADMIN)
     - Chỉ hiển thị số liệu thật 100% từ DB: Contracts (ACTIVE/EXPIRING_SOON), Buildings, DebitNotes, DebitNoteDetails & PaymentTransactions.
     - Chế độ giám sát điều hành (Read-only).
     ========================================================================== -->
<div id="tab-admin-billing" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-ab-header">
    <div>
      <h1 class="filament-page-title bms-ab-title">Báo Cáo Doanh Thu &amp; Công Nợ Tổng Quan</h1>
      <p class="bms-ab-subtitle">Giám sát doanh thu hợp đồng thuê đang hiệu lực, tiền cọc đang giữ và tình hình thu hồi công nợ theo từng tòa nhà.</p>
    </div>
    <div class="bms-ab-header-actions">
      <button type="button" class="btn-mo-outline bms-ab-btn-white" onclick="window.location.reload()">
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
          <div class="bms-kpi-icon bms-kpi-icon--blue"><i class="fa-solid fa-sack-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--slate bms-kpi-number--sm">{{ number_format(($stats['active_mrr'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--blue">{{ $stats['active_contracts_count'] ?? 0 }} HĐ hiệu lực</span>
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
          <div class="bms-kpi-icon bms-ab-kpi-icon--slate"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--slate bms-kpi-number--sm">{{ number_format(($stats['billing_total'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-ab-kpi-pill--slate">{{ $stats['billing_total_count'] ?? 0 }} phiếu cước</span>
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
          <div class="bms-kpi-icon bms-kpi-icon--emerald"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--emerald bms-kpi-number--sm">{{ number_format(($stats['billing_paid'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--emerald">{{ $stats['billing_paid_count'] ?? 0 }} phiếu đã thu</span>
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
          @php $hasOverdue = ($stats['billing_overdue_count'] ?? 0) > 0; @endphp
          <div class="bms-kpi-icon {{ $hasOverdue ? 'bms-ab-kpi-icon--overdue' : 'bms-ab-kpi-icon--warn' }}"><i class="fa-solid fa-clock-rotate-left"></i></div>
        </div>
        <div class="bms-kpi-main">
          @php
            $uncollectedTotal = ($stats['billing_pending'] ?? 0) + ($stats['billing_overdue'] ?? 0);
          @endphp
          <span class="bms-kpi-number bms-kpi-number--sm {{ $hasOverdue ? 'bms-ab-kpi-number--overdue' : 'bms-ab-kpi-number--warn' }}">{{ number_format($uncollectedTotal / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill {{ $hasOverdue ? 'bms-ab-kpi-pill--overdue' : 'bms-ab-kpi-pill--warn' }}">{{ $stats['billing_overdue_count'] ?? 0 }} phiếu quá hạn</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span>Chờ thu: <strong>{{ number_format(($stats['billing_pending'] ?? 0) / 1000000, 1, ',', '.') }} Tr</strong></span>
        <span>Quá hạn: <strong class="bms-ab-overdue-val">{{ number_format(($stats['billing_overdue'] ?? 0) / 1000000, 1, ',', '.') }} Tr</strong></span>
      </div>
    </div>
  </div>

