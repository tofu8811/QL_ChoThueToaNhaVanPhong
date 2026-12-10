<!-- Nút chuông & Trung tâm Thông báo Vận hành Đồng bộ (Shared Component cho cả 5 Roles) -->
@php
  $notifItems = $notifications ?? [];
  $unreadCount = isset($notificationUnreadCount)
      ? (int) $notificationUnreadCount
      : count(array_filter($notifItems, fn ($item) => empty($item['is_read'])));
@endphp
<div class="bms-notif-wrapper" id="bms-notif-wrapper">
  <button type="button" class="bms-notif-btn" onclick="toggleBmsNotificationDropdown(event)" title="Xem thông báo & việc cần xử lý">
    <i class="fa-regular fa-bell"></i>
    <span class="bms-notif-dot" id="bms-notif-dot" style="{{ $unreadCount > 0 ? '' : 'display:none;' }}"></span>
  </button>

  <!-- Dropdown danh sách thông báo đồng bộ từ NotificationService / API /api/v1/notifications -->
  <div id="bms-notif-dropdown" class="bms-notif-dropdown" style="display:none;">
    <div class="bms-notif-header">
      <div class="bms-notif-header-left">
        <strong class="bms-notif-title" id="bms-notif-title">Thông báo vận hành</strong>
        <span id="bms-notif-count-badge" class="bms-notif-count-badge {{ $unreadCount > 0 ? 'has-unread' : '' }}">
          {{ $unreadCount > 0 ? "{$unreadCount} việc cần chú ý" : 'Đã xem hết' }}
        </span>
      </div>
      <button type="button" class="bms-notif-mark-all-btn" onclick="markAllBmsNotificationsRead()">Đã xem</button>
    </div>

    <div id="bms-notif-list-container" class="bms-notif-list">
      @forelse($notifItems as $notif)
        @php
          $nKey = $notif['id'] ?? '';
          $nUrl = $notif['action_url'] ?? '';
          $nTab = $notif['target_tab'] ?? '';
          $nNav = $notif['nav_id'] ?? '';
          $isRead = !empty($notif['is_read']);
        @endphp
        <div onclick="moNotify ? moNotify.markRead('{{ e($nKey) }}', '{{ e($nUrl) }}', '{{ e($nTab) }}', '{{ e($nNav) }}') : handleBmsNotificationClick('{{ e($nTab) }}', '{{ e($nNav) }}')"
          class="bms-notif-item {{ $isRead ? 'is-read' : '' }}">
          <div class="bms-notif-item-icon" style="background:{{ $notif['icon_bg'] ?? '#e2e8f0' }};color:{{ $notif['icon_color'] ?? '#334155' }};">
            <i class="{{ $notif['icon'] ?? 'fa-solid fa-bell' }}"></i>
          </div>
          <div class="bms-notif-item-body">
            <div class="bms-notif-item-meta">
              <span class="bms-notif-item-badge" style="{{ $notif['badge_style'] ?? '' }}">{{ $notif['badge_text'] ?? 'THÔNG BÁO' }}</span>
              <span class="bms-notif-item-time">{{ $notif['created_at_human'] ?? '' }}</span>
            </div>
            <div class="bms-notif-item-title">{{ $notif['title'] ?? '' }}</div>
            <div class="bms-notif-item-sub">{{ $notif['subtitle'] ?? '' }}</div>
          </div>
        </div>
      @empty
        <div class="bms-notif-empty">
          <i class="fa-regular fa-circle-check bms-notif-empty-icon"></i>
          Không có cảnh báo hoặc công việc tồn đọng.
        </div>
      @endforelse
    </div>
  </div>
</div>
