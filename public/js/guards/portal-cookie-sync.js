(function () {
  try {
    var t = localStorage.getItem('auth_token');
    if (t && !document.cookie.includes('auth_token=')) {
      document.cookie = 'auth_token=' + encodeURIComponent(t) + '; path=/; max-age=86400; SameSite=Lax';
    }
  } catch (e) {}
})();
