document.addEventListener('DOMContentLoaded', function () {
  var wrapper = document.getElementById('admin-wrapper');
  if (!wrapper) return;

  var tab = wrapper.getAttribute('data-bms-tab');
  var role = wrapper.getAttribute('data-bms-role');
  var isSales = wrapper.getAttribute('data-bms-is-sales') === '1';
  var pushState = wrapper.getAttribute('data-bms-push') === '1';
  var useNavSelector = wrapper.getAttribute('data-bms-nav-link') === '1';
  var loader = wrapper.getAttribute('data-bms-loader');
  var syncStorage = wrapper.getAttribute('data-bms-sync-storage') === '1';

  if (isSales) {
    window.isSalesUser = true;
  }
  if (role) {
    window.currentUiRole = role;
    if (syncStorage) {
      try {
        localStorage.setItem('auth_role', role);
      } catch (e) {}
    }
  }

  if (tab && typeof switchFilamentTab === 'function') {
    var link = null;
    if (useNavSelector) {
      link = document.querySelector('.filament-link[href*="contracts"]') || document.querySelector('.filament-link[onclick*="' + tab + '"]');
    }
    switchFilamentTab(tab, link, pushState);
  }

  if (loader === 'contracts' && typeof loadContractsList === 'function') {
    loadContractsList();
  } else if (loader === 'leads' && typeof loadCrmLeads === 'function') {
    loadCrmLeads();
  }
});
