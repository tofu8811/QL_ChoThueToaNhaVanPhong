/**
 * ==============================================================================
 * THƯ VIỆN THÔNG BÁO ĐỒNG BỘ TOÀN HỆ THỐNG (BMS & PORTAL NOTIFICATION ENGINE)
 * Thiết kế song hành với validation.js: 1 đầu mối duy nhất cho cả 5 vai trò
 * (Admin, Property Manager, Sales, Accountant, Tenant) & Public Portal.
 * ==============================================================================
 */
(function (window, document) {
  'use strict';

  function getEscaped(str) {
    if (typeof window.escapeHtml === 'function') return window.escapeHtml(str);
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getAuthToken() {
    if (typeof window.getSanctumToken === 'function') {
      const t = window.getSanctumToken();
      if (t) return t;
    }
    const stored = localStorage.getItem('auth_token');
    if (stored && stored.trim() !== '') return stored.trim();
    const match = document.cookie.match(/(^| )auth_token=([^;]+)/);
    return match && match[2] ? decodeURIComponent(match[2]).trim() : '';
  }

  function getOrCreateContainer() {
    let container = document.getElementById('mo-toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'mo-toast-container';
      container.style.cssText = 'position:fixed;top:20px;right:20px;z-index:999999;display:flex;flex-direction:column;gap:10px;max-width:420px;width:calc(100vw - 40px);pointer-events:none;';
      document.body.appendChild(container);
    }
    return container;
  }

  function resolveToastStyle(type) {
    const t = String(type || 'info').toLowerCase();
    if (t === 'error' || t === 'danger') {
      return {
        type: 'error',
        icon: '<i class="fa-solid fa-circle-xmark" style="color:#ef4444;font-size:18px;margin-top:2px;flex-shrink:0;"></i>',
        title: 'Có lỗi xảy ra',
        border: '4px solid #ef4444',
      };
    }
    if (t === 'warning') {
      return {
        type: 'warning',
        icon: '<i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b;font-size:18px;margin-top:2px;flex-shrink:0;"></i>',
        title: 'Cảnh báo',
        border: '4px solid #f59e0b',
      };
    }
    if (t === 'success') {
      return {
        type: 'success',
        icon: '<i class="fa-solid fa-circle-check" style="color:#10b981;font-size:18px;margin-top:2px;flex-shrink:0;"></i>',
        title: 'Thành công',
        border: '4px solid #10b981',
      };
    }
    return {
      type: 'info',
      icon: '<i class="fa-solid fa-circle-info" style="color:#2563eb;font-size:18px;margin-top:2px;flex-shrink:0;"></i>',
      title: 'Thông báo',
      border: '4px solid #2563eb',
    };
  }

  function isTabVisible(tabId) {
    const el = document.getElementById(tabId);
    if (!el) return false;
    return el.classList.contains('active') || el.style.display === 'block' || el.style.display === 'flex';
  }

  function refreshCurrentBmsView(category = '') {
    try {
      if (isTabVisible('tab-admin-buildings') && typeof window.loadAdminBuildingsList === 'function') {
        const page = typeof currentAdminBuildingPage !== 'undefined' ? currentAdminBuildingPage : null;
        window.loadAdminBuildingsList(page);
      }
      const unitModal = document.getElementById('modal-manage-units');
      if (unitModal && (unitModal.style.display === 'flex' || unitModal.style.display === 'block')
        && typeof window.loadBuildingUnits === 'function'
        && typeof currentActiveUnitBuildingId !== 'undefined' && currentActiveUnitBuildingId) {
        const uPage = typeof currentUnitPage !== 'undefined' ? currentUnitPage : null;
        window.loadBuildingUnits(currentActiveUnitBuildingId, uPage);
      }
      if (isTabVisible('tab-sales-leads') && typeof window.loadCrmLeads === 'function') {
        window.loadCrmLeads();
      }
      if (isTabVisible('tab-admin-contracts') && typeof window.loadContractsList === 'function') {
        window.loadContractsList();
      }
      if (isTabVisible('tab-admin-tenants') && typeof window.loadTenantsList === 'function') {
        window.loadTenantsList();
      }
      if ((isTabVisible('tab-admin-tickets') || isTabVisible('tab-tenant-tickets')) && typeof window.loadTicketsList === 'function') {
        window.loadTicketsList();
      }
      const assignModal = document.getElementById('modal-building-assignments');
      if (assignModal && (assignModal.style.display === 'flex' || assignModal.style.display === 'block')
        && typeof window.reloadBuildingAssignments === 'function') {
        window.reloadBuildingAssignments();
      }
      if (window.location.pathname.startsWith('/tenant') && window.Livewire) {
        const ws = document.querySelector('[wire\\:id]');
        if (ws && typeof window.Livewire.find === 'function') {
          const comp = window.Livewire.find(ws.getAttribute('wire:id'));
          if (comp && typeof comp.$refresh === 'function') {
            comp.$refresh();
          }
        }
      }
    } catch (e) {}
  }
  window.refreshCurrentBmsView = refreshCurrentBmsView;

  const moNotify = {
    _feedCache: null,
    _knownTopId: null,
    _initializedFeed: false,
    _isFetching: false,
    _pendingRefresh: false,
    _pollTimer: null,

    show(message, type = 'info', title = '', options = {}) {
      if (!message) return;
      const container = getOrCreateContainer();
      const style = resolveToastStyle(type);
      const toast = document.createElement('div');
      toast.className = `mo-toast mo-toast-${style.type}`;
      toast.style.cssText = `pointer-events:auto;display:flex;align-items:flex-start;gap:12px;padding:14px 16px;background:#ffffff;border-radius:12px;border-left:${style.border};box-shadow:0 10px 30px -5px rgba(15,23,42,0.18),0 0 0 1px rgba(15,23,42,0.08);transform:translateX(110%);transition:transform 0.28s cubic-bezier(0.16,1,0.3,1),opacity 0.25s ease;opacity:0;`;

      toast.innerHTML = `
        ${style.icon}
        <div style="flex:1;min-width:0;">
          <div style="font-weight:700;font-size:13.5px;color:#0f172a;margin-bottom:2px;">${getEscaped(title || style.title)}</div>
          <div style="font-size:12.5px;color:#475569;line-height:1.45;word-break:break-word;">${getEscaped(message)}</div>
        </div>
        <button type="button" class="mo-toast-close" title="Đóng" style="background:none;border:none;color:#94a3b8;cursor:pointer;padding:2px;font-size:16px;line-height:1;margin-left:4px;">&times;</button>
      `;

      const dismiss = () => {
        toast.style.transform = 'translateX(110%)';
        toast.style.opacity = '0';
        setTimeout(() => {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 280);
      };

      const closeBtn = toast.querySelector('.mo-toast-close');
      if (closeBtn) closeBtn.onclick = dismiss;

      container.appendChild(toast);
      requestAnimationFrame(() => {
        toast.style.transform = 'translateX(0)';
        toast.style.opacity = '1';
      });

      const duration = Number(options.duration || 4200);
      let timer = setTimeout(dismiss, duration);
      toast.addEventListener('mouseenter', () => clearTimeout(timer));
      toast.addEventListener('mouseleave', () => {
        timer = setTimeout(dismiss, 2000);
      });
    },

    success(message, title = 'Thành công') {
      this.show(message, 'success', title);
    },

    error(message, title = 'Có lỗi xảy ra') {
      this.show(message, 'error', title);
    },

    warning(message, title = 'Cảnh báo') {
      this.show(message, 'warning', title);
    },

    info(message, title = 'Thông báo') {
      this.show(message, 'info', title);
    },

    apiError(resOrJson, fallbackMessage = 'Thao tác không thành công.') {
      const json = resOrJson || {};
      let msg = json.message || fallbackMessage;
      if (json.errors && typeof json.errors === 'object') {
        const firstKey = Object.keys(json.errors)[0];
        if (firstKey && Array.isArray(json.errors[firstKey]) && json.errors[firstKey][0]) {
          msg = json.errors[firstKey][0];
        }
      }
      this.error(msg);
    },

    fromAlert(msg) {
      if (typeof msg !== 'string') return;
      const isErr = /lỗi|thất bại|không thể|vui lòng|sai|chưa|từ chối|cảnh báo|không tìm thấy|chỉ quản trị/i.test(msg);
      const isWarn = /vui lòng|cảnh báo|chưa|chọn/i.test(msg) && !/lỗi|thất bại|không thể|từ chối/i.test(msg);
      this.show(msg, isWarn ? 'warning' : (isErr ? 'error' : 'success'));
    },

    async fetchCenter(options = {}) {
      const token = getAuthToken();
      const container = document.getElementById('bms-notif-list-container');
      if (!token || !container) return null;
      if (this._isFetching) {
        if (options.forceRefresh) this._pendingRefresh = true;
        return null;
      }

      this._isFetching = true;
      try {
        const res = await fetch('/api/v1/notifications?limit=20', {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
          },
        });
        if (!res.ok) return null;
        const json = await res.json();
        const feed = json?.data || null;
        if (feed) {
          const prevTopId = this._knownTopId;
          const wasInit = this._initializedFeed;
          const newTopId = feed.latest_id || (Array.isArray(feed.items) && feed.items[0] ? feed.items[0].id : null);

          this._feedCache = feed;
          this.renderBellCenter(feed);
          this.syncSidebarCounts(feed.sidebar_counts || {});

          if (!wasInit) {
            this._knownTopId = newTopId;
            this._initializedFeed = true;
          } else if (newTopId && newTopId !== prevTopId) {
            this._knownTopId = newTopId;
            const newestItem = Array.isArray(feed.items) ? feed.items[0] : null;
            if (options.notifyNew && !options.skipToast && newestItem && !newestItem.is_read) {
              this.show(newestItem.title || '', newestItem.type || 'info', newestItem.badge_text || 'Thông báo mới', { fromFeed: true });
              if (typeof window.playNotificationChime === 'function') {
                window.playNotificationChime(newestItem.type || 'info');
              }
              refreshCurrentBmsView(newestItem.category || '');
            }
          }
        }
        return feed;
      } catch (e) {
        return null;
      } finally {
        this._isFetching = false;
        if (this._pendingRefresh) {
          this._pendingRefresh = false;
          this.fetchCenter({ skipToast: true });
        }
      }
    },

    refreshSidebar() {
      return this.fetchCenter({ skipToast: true, forceRefresh: true });
    },

    syncSidebarCounts(counts) {
      if (!counts || typeof counts !== 'object') return;
      const badgeMap = {
        total_buildings:     'sidebar-badge-buildings',
        pending_contracts:   'sidebar-badge-contracts',
        pending_leads:       'sidebar-badge-leads',
        active_leads:        'sidebar-badge-leads',
        total_tenants:       'sidebar-badge-tenants',
        open_tickets:        'sidebar-badge-tickets',
        pending_debit_notes: 'sidebar-badge-billing',
        available_units:     'sidebar-badge-units',
      };

      Object.entries(badgeMap).forEach(([key, domId]) => {
        if (!Object.prototype.hasOwnProperty.call(counts, key)) return;
        const el = document.getElementById(domId);
        if (!el) return;
        const num = Math.max(0, parseInt(counts[key], 10) || 0);
        el.textContent = String(num);
        if (domId === 'sidebar-badge-contracts') {
          el.title = `${num} hợp đồng mới chờ xử lý`;
        }
        if (el.dataset.hideZero === '1') {
          el.style.display = num > 0 ? '' : 'none';
        }
      });
    },

    startSmartPolling(intervalMs = 4000) {
      if (this._pollTimer) return;
      this._pollTimer = setInterval(() => {
        if (document.visibilityState !== 'visible') return;
        if (!getAuthToken() || !document.getElementById('bms-notif-list-container')) return;
        // Nếu Reverb Echo đang kết nối chủ động thì không cần poll dày
        const echoState = window.Echo?.connector?.pusher?.connection?.state;
        if (echoState === 'connected') return;
        this.fetchCenter({ notifyNew: true });
      }, intervalMs);

      document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible' && getAuthToken() && document.getElementById('bms-notif-list-container')) {
          this.fetchCenter({ notifyNew: true });
        }
      });
    },

    renderBellCenter(feed) {
      const container = document.getElementById('bms-notif-list-container');
      const badge = document.getElementById('bms-notif-count-badge');
      const dot = document.getElementById('bms-notif-dot');
      const titleEl = document.getElementById('bms-notif-title');
      if (!container || !feed) return;

      const items = Array.isArray(feed.items) ? feed.items : [];
      const unread = Number(feed.unread_count || 0);

      if (titleEl && feed.role === 'tenant') {
        titleEl.innerText = 'Thông báo khách thuê';
      }

      if (badge) {
        badge.innerText = unread > 0 ? `${unread} việc cần chú ý` : 'Đã xem hết';
        badge.style.background = unread > 0 ? '#eff6ff' : '#ecfdf5';
        badge.style.color = unread > 0 ? '#1d4ed8' : '#047857';
      }

      if (dot) {
        dot.style.display = unread > 0 ? 'inline-block' : 'none';
      }

      if (items.length === 0) {
        container.innerHTML = `
          <div style="padding:28px 16px;text-align:center;color:#94a3b8;font-size:13px;">
            <i class="fa-regular fa-circle-check" style="font-size:22px;color:#10b981;display:block;margin-bottom:6px;"></i>
            Không có cảnh báo hoặc công việc tồn đọng.
          </div>
        `;
        return;
      }

      container.innerHTML = items.map((item) => {
        const keyAttr = getEscaped(item.id || '');
        const urlAttr = getEscaped(item.action_url || '');
        const tabAttr = getEscaped(item.target_tab || '');
        const navAttr = getEscaped(item.nav_id || '');
        const bg = item.is_read ? '#f8fafc' : '#ffffff';
        const opacity = item.is_read ? '0.72' : '1';
        const unreadDot = item.is_read ? '' : '<span style="width:7px;height:7px;border-radius:50%;background:#2563eb;display:inline-block;margin-left:6px;"></span>';

        return `
          <div class="mo-notif-item"
               data-notif-key="${keyAttr}"
               onclick="moNotify.markRead('${keyAttr}', '${urlAttr}', '${tabAttr}', '${navAttr}')"
               style="padding:12px 16px;border-bottom:1px solid #f1f5f9;display:flex;gap:12px;align-items:flex-start;cursor:pointer;background:${bg};opacity:${opacity};transition:background 0.15s;">
            <div style="width:34px;height:34px;border-radius:9px;background:${item.icon_bg || '#eff6ff'};color:${item.icon_color || '#2563eb'};display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;margin-top:2px;">
              <i class="${getEscaped(item.icon || 'fa-solid fa-bell')}"></i>
            </div>
            <div style="flex:1;min-width:0;">
              <div style="margin-bottom:3px;display:flex;align-items:center;justify-content:space-between;gap:6px;">
                <span style="font-size:10.5px;font-weight:700;padding:2px 7px;border-radius:5px;${item.badge_style || ''}">${getEscaped(item.badge_text || 'THÔNG BÁO')}${unreadDot}</span>
                <span style="font-size:10.5px;color:#94a3b8;">${getEscaped(item.created_at_human || '')}</span>
              </div>
              <div style="font-size:13px;font-weight:700;color:#0f172a;line-height:1.35;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${getEscaped(item.title || '')}</div>
              <div style="font-size:11.5px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${getEscaped(item.subtitle || '')}</div>
            </div>
          </div>
        `;
      }).join('');
    },

    async markRead(notificationKey, actionUrl = '', targetTab = '', navId = '') {
      const dropdown = document.getElementById('bms-notif-dropdown');
      if (dropdown) dropdown.style.display = 'none';

      const token = getAuthToken();
      if (token && notificationKey) {
        try {
          await fetch(`/api/v1/notifications/${encodeURIComponent(notificationKey)}/read`, {
            method: 'PATCH',
            keepalive: true,
            headers: {
              'Authorization': `Bearer ${token}`,
              'Accept': 'application/json',
            },
          });
          await this.fetchCenter();
        } catch (e) {}
      }

      // Chuyển hướng đúng ngữ cảnh role hiện tại
      if (actionUrl && window.location.pathname !== actionUrl.split('?')[0]) {
        window.location.href = actionUrl;
        return;
      }

      if (actionUrl && actionUrl.includes('?tab=') && window.Livewire) {
        const tabName = actionUrl.split('?tab=')[1];
        const ws = document.querySelector('[wire\\:id]');
        if (ws && typeof Livewire.find === 'function') {
          const comp = Livewire.find(ws.getAttribute('wire:id'));
          if (comp && typeof comp.call === 'function') {
            comp.call('switchTab', tabName);
            return;
          }
        }
      }

      if (targetTab && document.getElementById(targetTab) && typeof window.switchFilamentTab === 'function') {
        const navEl = navId ? document.getElementById(navId) : null;
        window.switchFilamentTab(targetTab, navEl);
      } else if (actionUrl) {
        window.location.href = actionUrl;
      }
    },

    async markAllRead() {
      const token = getAuthToken();
      const dot = document.getElementById('bms-notif-dot');
      const dropdown = document.getElementById('bms-notif-dropdown');
      const badge = document.getElementById('bms-notif-count-badge');

      if (dot) dot.style.display = 'none';
      if (badge) {
        badge.innerText = 'Đã xem hết';
        badge.style.background = '#ecfdf5';
        badge.style.color = '#047857';
      }
      if (dropdown) dropdown.style.display = 'none';

      if (token) {
        try {
          await fetch('/api/v1/notifications/read-all', {
            method: 'POST',
            headers: {
              'Authorization': `Bearer ${token}`,
              'Accept': 'application/json',
            },
          });
          await this.fetchCenter();
        } catch (e) {}
      }
    },
  };

  window.moNotify = moNotify;
  window.moToast = function (message, type = 'info', title = '') {
    moNotify.show(message, type, title);
  };

  // Override window.alert một cách an toàn qua 1 đầu mối duy nhất
  if (!window._origAlert) {
    window._origAlert = window.alert;
    window.alert = function (msg) {
      if (typeof msg === 'string') {
        moNotify.fromAlert(msg);
      } else {
        window._origAlert(msg);
      }
    };
  }

  // Lắng nghe sự kiện mo-toast và mo-notify-refresh từ Livewire & Client
  window.addEventListener('mo-toast', (e) => {
    const d = Array.isArray(e.detail) ? e.detail[0] : (e.detail || {});
    moNotify.show(d.message || '', d.type || 'info', d.title || '');
    moNotify.fetchCenter();
  });

  window.addEventListener('mo-notify-refresh', () => {
    moNotify.fetchCenter();
  });

  document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('bms-notif-list-container') && getAuthToken()) {
      moNotify.fetchCenter();
      moNotify.startSmartPolling(4000);
    }
  });
})(window, document);
