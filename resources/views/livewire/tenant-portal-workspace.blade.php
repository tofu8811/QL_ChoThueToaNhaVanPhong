<div>
    @if(isset($rentedBuildings) && $rentedBuildings->isNotEmpty())
    <script>
      window.TENANT_RENTED_BUILDINGS = [
        @foreach($rentedBuildings as $bld)
          { id: "{{ $bld->id }}", name: "{{ $bld->name }}", district: "{{ $bld->district ?? 'TP.HCM' }}" },
        @endforeach
      ];
      if (typeof updateTenantBuildingDropdowns === 'function') {
        updateTenantBuildingDropdowns();
      }
    </script>
    @endif

    <!-- Tenant Portal Sub-Navigation Tabs -->
    <div class="lw-tp-nav-bar">
        <div class="lw-tp-nav-tabs">
            <button wire:click="switchTab('workspace')" 
                class="lw-tp-tab-btn {{ $activeTab === 'workspace' ? 'is-active' : '' }}">
                <i class="fa-solid fa-building-user"></i> Văn Phòng Của Tôi
            </button>
            <button wire:click="switchTab('bills')" 
                class="lw-tp-tab-btn {{ $activeTab === 'bills' ? 'is-active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Hóa Đơn & Đóng Phí
                @php
                    $pendingCount = $recentDebitNotes->filter(function($item) {
                        $st = is_object($item->status) ? ($item->status->value ?? 'ISSUED') : $item->status;
                        return in_array($st, ['ISSUED', 'PENDING', 'OVERDUE']);
                    })->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="lw-tp-badge-count lw-tp-badge-count--red">
                        {{ $pendingCount }}
                    </span>
                @endif
            </button>
            <button wire:click="switchTab('tickets')" 
                class="lw-tp-tab-btn {{ $activeTab === 'tickets' ? 'is-active' : '' }}">
                <i class="fa-solid fa-screwdriver-wrench"></i> Yêu Cầu Hỗ Trợ & Thi Công
                @if($openTicketsCount > 0)
                    <span class="lw-tp-badge-count lw-tp-badge-count--purple">
                        {{ $openTicketsCount }}
                    </span>
                @endif
            </button>
        </div>

        <div>
            <span class="lw-tp-account-info">
                Tài khoản: <strong class="lw-tp-account-name">{{ $tenant?->company_name ?? 'Khách thuê Doanh nghiệp' }}</strong>
            </span>
        </div>
    </div>

    @if(!$tenant)
        <div class="filament-card lw-tp-no-tenant">
            <i class="fa-solid fa-building-circle-exclamation lw-tp-no-tenant-icon"></i>
            Chưa có thông tin doanh nghiệp thuê được liên kết. Vui lòng đăng nhập vào Cổng Khách Thuê.
        </div>
    @else
        @if($activeTab === 'workspace')
            @include('livewire.tenant-portal-workspace.tab-office')
        @elseif($activeTab === 'bills')
            @include('livewire.tenant-portal-workspace.tab-billing')
        @elseif($activeTab === 'tickets')
            @include('livewire.tenant-portal-workspace.tab-tickets')
        @endif
    @endif
  @include('livewire.tenant-portal-workspace.modals')
</div>
