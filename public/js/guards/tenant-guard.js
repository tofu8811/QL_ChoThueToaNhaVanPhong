(function () {
  try {
    var t = localStorage.getItem('auth_token');
    if (!t) {
      window.location.replace('/?auth=required');
      return;
    }
    if (t && !document.cookie.includes('auth_token=')) {
      document.cookie = 'auth_token=' + t + '; path=/; max-age=86400; SameSite=Lax';
    }
    var tid = localStorage.getItem('tenant_id');
    if (tid && !document.cookie.includes('tenant_id=' + tid)) {
      document.cookie = 'tenant_id=' + tid + '; path=/; max-age=86400; SameSite=Lax';
    }
  } catch (e) {}
})();
