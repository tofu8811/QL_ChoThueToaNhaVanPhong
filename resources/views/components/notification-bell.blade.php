<!-- Nút chuông & Trung tâm Thông báo Vận hành Đồng bộ (Shared Component cho cả 5 Roles) -->
@php
  $notifItems = $notifications ?? [];
  $unreadCount = isset($notificationUnreadCount)
      ? (int) $notificationUnreadCount
      : count(array_filter($notifItems, fn ($item) => empty($item['is_read'])));
@endphp
<div style="position:relative;" id="bms-notif-wrapper">
  <button type="button" class="bms-notif-btn" onclick="toggleBmsNotificationDropdown(event)" title="Xem thông báo & việc cần xử lý">
    <i class="fa-regular fa-bell"></i>
    <span class="bms-notif-dot" id="bms-notif-dot" style="{{ $unreadCount > 0 ? '' : 'display:none;' }}"></span>
  </button>

  <!-- Dropdown danh sách thông báo đồng bộ từ NotificationService / API /api/v1/notifications -->
  <div id="bms-notif-dropdown" style="display:none;position:absolute;top:calc(100% + 8px);right:0;width:360px;max-width:calc(100vw - 24px);background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 14px 34px rgba(15,23,42,0.15);z-index:1000;overflow:hidden;">
    <div style="padding:12px 16px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;background:#f8fafc;">
      <div style="display:flex;align-items:center;gap:8px;">
        <strong style="font-size:13.5px;color:#0f172a;" id="bms-notif-title">Thông báo vận hành</strong>
        <span id="bms-notif-count-badge" style="background:{{ $unreadCount > 0 ? '#eff6ff' : '#ecfdf5' }};color:{{ $unreadCount > 0 ? '#1d4ed8' : '#047857' }};font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;">
          {{ $unreadCount > 0 ? "{$unreadCount} việc cần chú ý" : 'Đã xem hết' }}
        </span>
      </div>
      <button type="button" onclick="markAllBmsNotificationsRead()" style="border:none;background:transparent;color:#2563eb;font-size:11.5px;font-weight:600;cursor:pointer;padding:0;">Đã xem</button>
    </div>

    <div id="bms-notif-list-container" style="max-height:340px;overflow-y:auto;">
      @forelse($notifItems as $notif)
        @php
          $nKey = $notif['id'] ?? '';
          $nUrl = $notif['action_url'] ?? '';
          $nTab = $notif['target_tab'] ?? '';
          $nNav = $notif['nav_id'] ?? '';
          $isRead = !empty($notif['is_read']);
        @endphp
        <div onclick="moNotify ? moNotify.markRead('{{ e($nKey) }}', '{{ e($nUrl) }}', '{{ e($nTab) }}', '{{ e($nNav) }}') : handleBmsNotificationClick('{{ e($nTab) }}', '{{ e($nNav) }}')"
          style="padding:12px 16px;border-bottom:1px solid #f1f5f9;display:flex;gap:12px;align-items:flex-start;cursor:pointer;background:{{ $isRead ? '#f8fafc' : '#ffffff' }};opacity:{{ $isRead ? '0.72' : '1' }};transition:background 0.15s;"
          onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='{{ $isRead ? '#f8fafc' : '#ffffff' }}'">
          <div style="width:34px;height:34px;border-radius:9px;background:{{ $notif['icon_bg'] ?? '#e2e8f0' }};color:{{ $notif['icon_color'] ?? '#334155' }};display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;margin-top:2px;">
            <i class="{{ $notif['icon'] ?? 'fa-solid fa-bell' }}"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="margin-bottom:3px;display:flex;align-items:center;justify-content:space-between;gap:6px;">
              <span style="font-size:10.5px;font-weight:700;padding:2px 7px;border-radius:5px;{{ $notif['badge_style'] ?? '' }}">{{ $notif['badge_text'] ?? 'THÔNG BÁO' }}</span>
              <span style="font-size:10.5px;color:#94a3b8;">{{ $notif['created_at_human'] ?? '' }}</span>
            </div>
            <div style="font-size:13px;font-weight:700;color:#0f172a;line-height:1.35;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $notif['title'] ?? '' }}</div>
            <div style="font-size:11.5px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $notif['subtitle'] ?? '' }}</div>
          </div>
        </div>
      @empty
        <div style="padding:28px 16px;text-align:center;color:#94a3b8;font-size:13px;">
          <i class="fa-regular fa-circle-check" style="font-size:22px;color:#10b981;display:block;margin-bottom:6px;"></i>
          Không có cảnh báo hoặc công việc tồn đọng.
        </div>
      @endforelse
    </div>
  </div>
</div>
