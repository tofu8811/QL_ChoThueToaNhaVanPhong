  <!-- HÀNG 1: 4 THẺ KPI TRỤ CỘT TOÀN HỆ THỐNG (TÀI SẢN - HỢP ĐỒNG - DOANH THU - VẬN HÀNH) -->
  <div class="bms-kpi-grid">
    <!-- KPI 1: Quy mô tòa nhà & mặt bằng -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else { switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); }">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title" id="dashboard-card1-title">QUY MÔ TÀI SẢN & SÀN</div>
          <div class="bms-kpi-icon bms-kpi-icon--blue">
            <i class="fa-solid fa-city"></i>
          </div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--blue" id="dashboard-total-blds">{{ $totalBlds }}</span>
          <span id="dashboard-total-blds-sub" class="bms-kpi-unit-sub">tòa nhà</span>
          <span class="bms-kpi-pill bms-kpi-pill--blue" id="dashboard-total-units-sub">{{ $totalU }} mặt bằng</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span id="dashboard-card1-foot-label">{{ $isPmView ? 'Tổng diện tích sàn (GFA):' : 'Tổng diện tích quản lý:' }}</span>
        <strong id="dashboard-card1-foot-val">{{ number_format($stats['total_leasable_area'] ?? 428430, 0, ',', '.') }} m²</strong>
      </div>
    </div>

    <!-- KPI 2: Khách thuê doanh nghiệp (Admin) / Tổng diện tích cho thuê NLA (PM) -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.tenants') }}'; } else { switchFilamentTab('tab-admin-tenants', document.getElementById('nav-item-tenants')); }">
      <div class="kpi-admin-content bms-kpi-content-col">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">KHÁCH THUÊ DOANH NGHIỆP</div>
            <div class="bms-kpi-icon bms-kpi-icon--blue">
              <i class="fa-solid fa-building-user"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--blue">{{ sprintf('%02d', $stats['total_tenants'] ?? 0) }}</span>
            <span class="bms-kpi-unit-sub">doanh nghiệp</span>
            <span class="bms-kpi-pill bms-kpi-pill--blue">{{ $stats['active_contracts_count'] ?? count($recentContracts ?? []) }} HĐ hiệu lực</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Diện tích đang khai thác:</span>
          <strong>{{ number_format($rentedArea, 0, ',', '.') }} m²</strong>
        </div>
      </div>
      <div class="kpi-pm-content bms-kpi-content-col" style="display:none;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TỔNG DIỆN TÍCH CHO THUÊ (NLA)</div>
            <div class="bms-kpi-icon bms-kpi-icon--blue">
              <i class="fa-solid fa-cube"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--blue bms-kpi-number--sm" id="pm-kpi-nla-area">{{ number_format($nlaArea, 0, ',', '.') }}</span>
            <span class="bms-kpi-unit-sub">m²</span>
            <span class="bms-kpi-pill bms-kpi-pill--blue">Khả dụng cho thuê</span>
          </div>
        </div>
        <div class="bms-kpi-foot bms-kpi-foot--sm">
          <span>Đã khai thác:</span>
          <strong id="pm-kpi-exploiting-area">{{ number_format($rentedArea, 0, ',', '.') }} m²</strong>
          <span class="bms-kpi-foot-sep">|</span>
          <span>Còn trống:</span>
          <strong id="pm-kpi-vacant-area" class="bms-kpi-vacant-val">{{ number_format($availArea, 0, ',', '.') }} m²</strong>
        </div>
      </div>
    </div>

    <!-- KPI 3: Doanh thu & Công nợ kỳ (Admin) / Tỷ lệ lấp đầy theo diện tích (PM theo chuẩn Office Leasing) -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.billing') }}'; } else if(window.currentUiRole==='admin'||window.currentUiRole==='super_admin'){ switchFilamentTab('tab-admin-billing', document.getElementById('nav-item-billing')); } else { switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); }">
      <div class="kpi-admin-content bms-kpi-content-col">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">DOANH THU & CÔNG NỢ KỲ</div>
            <div class="bms-kpi-icon bms-kpi-icon--blue">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--blue bms-kpi-number--md">{{ number_format(($stats['billing_total'] ?? 888387500) / 1000000, 1, ',', '.') }} Tr</span>
            <span class="bms-kpi-pill bms-kpi-pill--blue">Đã thu {{ $stats['billing_paid_pct'] ?? 50.2 }}%</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Đã đối soát:</span>
          <strong>{{ number_format(($stats['billing_paid'] ?? 445720000) / 1000000, 1, ',', '.') }} Tr ({{ count($recentDebitNotes ?? []) }} phiếu)</strong>
        </div>
      </div>
      <div class="kpi-pm-content bms-kpi-content-col" style="display:none;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TỶ LỆ LẤP ĐẦY THEO DIỆN TÍCH</div>
            <div class="bms-kpi-icon bms-kpi-icon--emerald">
              <i class="fa-solid fa-arrow-trend-up"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--emerald" id="pm-kpi-occupancy-rate">{{ number_format($rentedPctArea, 1, ',', '.') }}%</span>
            <span class="bms-kpi-pill bms-kpi-pill--emerald">+4,2% so tháng trước</span>
          </div>
        </div>
        <div class="bms-kpi-foot bms-kpi-foot--sm">
          <span>Theo số sàn:</span>
          <strong id="pm-kpi-floors-ratio">{{ $rentedU }}/{{ $totalU }} sàn</strong>
          <span class="bms-kpi-floors-pct">({{ round(($rentedU / max(1, $totalU)) * 100, 1) }}%)</span>
        </div>
      </div>
    </div>

    <!-- KPI 4: Leads CRM & Tư vấn (Admin) / Ticket bảo trì đang mở (PM) -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.tickets') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.leads') }}'; } else { switchFilamentTab('tab-sales-leads', document.getElementById('nav-item-leads')); }">
      <div class="kpi-admin-content bms-kpi-content-col">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">LEADS CRM &amp; TƯ VẤN</div>
            <div class="bms-kpi-icon bms-kpi-icon--amber">
              <i class="fa-solid fa-filter-circle-dollar"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--amber">{{ sprintf('%02d', $stats['total_leads'] ?? 0) }}</span>
            <span class="bms-kpi-unit-sub">yêu cầu thuê</span>
            <span class="bms-kpi-pill bms-kpi-pill--amber">{{ $stats['pending_leads'] ?? 0 }} chờ phân bổ</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Mặt bằng sẵn sàng:</span>
          <strong>{{ $availU }} sàn ({{ number_format($availArea, 0, ',', '.') }} m²)</strong>
        </div>
      </div>
      <div class="kpi-pm-content bms-kpi-content-col" style="display:none;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TICKET BẢO TRÌ ĐANG MỞ</div>
            <div class="bms-kpi-icon bms-kpi-icon--rose">
              <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--rose">{{ sprintf('%02d', $stats['open_tickets'] ?? 0) }}</span>
            <span class="bms-kpi-unit-sub">phiếu sự cố</span>
            <span class="bms-kpi-pill bms-kpi-pill--rose">Xử lý trong ngày</span>
          </div>
        </div>
        <div class="bms-kpi-foot bms-kpi-foot--sm">
          <span>Mặt bằng cần chú ý:</span>
          <strong>{{ $expU }} sàn ({{ number_format($expArea, 0, ',', '.') }} m²)</strong>
        </div>
      </div>
    </div>
  </div>

