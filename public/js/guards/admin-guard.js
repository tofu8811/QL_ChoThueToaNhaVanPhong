(function () {
  try {
    var t = localStorage.getItem('auth_token');
    if (!t) {
      window.location.replace('/?auth=required');
      return;
    }
    var role = String(localStorage.getItem('auth_role') || '').toUpperCase();
    if (role === 'TENANT') {
      var tid = localStorage.getItem('tenant_id') || '';
      window.location.replace('/tenant/portal' + (tid ? '?tenant_id=' + tid : ''));
      return;
    }
    if (t && !document.cookie.includes('auth_token=')) {
      document.cookie = 'auth_token=' + t + '; path=/; max-age=86400; SameSite=Lax';
    }
  } catch (e) {}
})();
