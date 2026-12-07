  <!-- HÀNG 3: THEO DÕI TRỌNG ĐIỂM TỪ 3 PHÂN HỆ (MẶT BẰNG - CÔNG NỢ - LEADS CRM) -->
  <div>
    <div class="bms-dash-alerts-head">
      <div class="bms-dash-alerts-title-wrap">
        <h3 class="bms-dash-alerts-title">Theo Dõi Trọng Điểm: Mặt Bằng • Công Nợ • Leads CRM</h3>
      </div>
      <a href="{{ route('admin.buildings') }}" class="bms-dash-alerts-link">
        Xem tài nguyên mặt bằng <i class="fa-solid fa-chevron-right bms-dash-link-chevron"></i>
      </a>
    </div>

    <div class="bms-alerts-grid">
      <!-- Card 1: Mặt bằng trọng điểm (Từ bảng buildings/units) -->
      @php
        $topBld = !empty($buildingPerfs) ? $buildingPerfs[0] : null;
      @endphp
      <div class="bms-alert-card">
        <div>
          <div class="bms-dash-alert-top">
            <span class="bms-dash-alert-tag bms-dash-alert-tag--emerald">
              ● Tài nguyên mặt bằng
            </span>
            <span class="bms-dash-alert-meta">{{ $totalBlds }} tòa nhà</span>
          </div>
          <h4 class="bms-dash-alert-heading">{{ $topBld['name'] ?? 'Danh mục cao ốc văn phòng' }}</h4>
          <p class="bms-dash-alert-desc">
            @if($topBld)
              Đang khai thác: <strong>{{ $topBld['leased_units'] }}/{{ $topBld['total_units'] }} sàn</strong>
              • Tỷ lệ phủ {{ number_format($topBld['occupancy_pct'], 1) }}%
            @else
              Toàn hệ thống đang có {{ $availU }} mặt bằng trống sẵn sàng cho thuê.
            @endif
          </p>
        </div>
        <div class="bms-dash-alert-foot">
          <span class="bms-dash-alert-foot-lbl">Sàn trống toàn hệ thống: <strong class="bms-dash-alert-foot-val--emerald">{{ $availU }} sàn</strong></span>
          <a href="{{ route('admin.buildings') }}" class="btn-mo-outline bms-dash-alert-btn">
            Quản lý sàn
          </a>
        </div>
      </div>

      <!-- Card 2: Thông báo phí chờ thanh toán (Từ bảng debitnotes) -->
      <div class="bms-alert-card">
        <div>
          <div class="bms-dash-alert-top">
            <span class="bms-dash-alert-tag bms-dash-alert-tag--amber">
              ● Công nợ chờ thanh toán
            </span>
            <span class="bms-dash-alert-meta bms-dash-alert-meta--mono">{{ $pendingDebit?->debit_note_code ?? '---' }}</span>
          </div>
          <h4 class="bms-dash-alert-heading">{{ $pendingDebit?->tenant?->company_name ?? 'Không có công nợ tồn đọng' }}</h4>
          <p class="bms-dash-alert-desc">
            @if($pendingDebit)
              Cần thu: <strong class="bms-dash-alert-amt">{{ number_format($pendingDebit->total_amount ?? 0, 0, ',', '.') }} đ</strong>
              • Kỳ {{ $pendingDebit->billing_period ?? 'Hiện tại' }}
              • {{ $pendingDebit->building?->name ?? 'Tòa nhà' }}
            @else
              Tất cả các khoản phí kỳ này đã được thanh toán đối soát hoàn tất.
            @endif
          </p>
        </div>
        <div class="bms-dash-alert-foot">
          <span class="bms-dash-alert-foot-lbl">Hạn đóng: <strong class="bms-dash-alert-foot-val--amber">{{ $pendingDebit?->due_date ? \Carbon\Carbon::parse($pendingDebit->due_date)->format('d/m/Y') : 'Trong kỳ' }}</strong></span>
          <button type="button" class="bms-dash-alert-btn--soft-blue" onclick="if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.billing') }}'; } else { switchFilamentTab('tab-admin-billing', document.getElementById('nav-item-billing')); }">
            Xem công nợ
          </button>
        </div>
      </div>

      <!-- Card 3: Lead CRM cần điều phối (Từ bảng leads) -->
      @php
        $firstLead = ($leads ?? collect())->first();
      @endphp
      <div class="bms-alert-card">
        <div>
          <div class="bms-dash-alert-top">
            <span class="bms-dash-alert-tag bms-dash-alert-tag--blue">
              ● Leads CRM &amp; Tư vấn
            </span>
            <span class="bms-dash-alert-meta">{{ $stats['pending_leads'] ?? 0 }} chờ phân bổ</span>
          </div>
          <h4 class="bms-dash-alert-heading">{{ $firstLead?->company_name ?: ($firstLead?->contact_full_name ?? 'Chưa có Lead mới') }}</h4>
          <p class="bms-dash-alert-desc">
            @if($firstLead)
              Quan tâm: <strong>{{ $firstLead->building?->name ?? 'Tòa nhà văn phòng' }}</strong>
              • SĐT: {{ $firstLead->phone ?? '---' }}
            @else
              Hiện chưa có yêu cầu tư vấn mới chờ điều phối.
            @endif
          </p>
        </div>
        <div class="bms-dash-alert-foot">
          <span class="bms-dash-alert-foot-lbl">Tổng Leads: <strong class="bms-dash-alert-foot-val--blue">{{ $stats['total_leads'] ?? 0 }}</strong></span>
          <a href="{{ route('admin.leads') }}" class="btn-mo-outline bms-dash-alert-btn">
            Điều phối Leads
          </a>
        </div>
      </div>
    </div>
  </div>
