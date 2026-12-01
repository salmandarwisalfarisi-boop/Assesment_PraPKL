document.addEventListener('DOMContentLoaded', function () {
  // Auto-dismiss alert after 5 seconds
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (alert) {
    const closeBtn = alert.querySelector('.alert-dismiss-btn');
    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        alert.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        setTimeout(function () {
          alert.remove();
        }, 300);
      });
    }

    setTimeout(function () {
      if (alert && alert.parentElement) {
        alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        setTimeout(function () {
          alert.remove();
        }, 500);
      }
    }, 5000);
  });

  // Logout cache cleanup & 15-minute closed-tab auto-logout
  const CLOSED_AT_KEY = 'hallouks_tab_closed_at';
  const TIMEOUT_MS = 15 * 60 * 1000;
  const HEARTBEAT_MS = 4 * 60 * 1000;
  const body = document.body;

  function clearClientCaches() {
    try {
      localStorage.removeItem(CLOSED_AT_KEY);
      sessionStorage.clear();
    } catch (_) {}

    if ('caches' in window) {
      caches.keys().then(function (names) {
        names.forEach(function (name) {
          caches.delete(name);
        });
      }).catch(function () {});
    }
  }

  const logoutForm = document.querySelector('.sidebar-logout-form');
  if (logoutForm) {
    logoutForm.addEventListener('submit', function (event) {
      if (event.defaultPrevented) {
        return;
      }
      clearClientCaches();
    });
  }

  if (body && body.dataset.authenticated === '1') {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const heartbeatUrl = body.dataset.heartbeatUrl;
    const logoutUrl = body.dataset.logoutUrl;
    const loginUrl = body.dataset.loginUrl;

    function forceLogout() {
      clearClientCaches();
      if (logoutUrl && csrfToken) {
        fetch(logoutUrl, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          credentials: 'same-origin'
        }).finally(function () {
          window.location.replace(loginUrl || '/login');
        });
      } else {
        window.location.replace(loginUrl || '/login');
      }
    }

    function sendHeartbeat() {
      if (!heartbeatUrl || !csrfToken || document.visibilityState !== 'visible') {
        return;
      }
      fetch(heartbeatUrl, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        credentials: 'same-origin'
      }).then(function (res) {
        if (res.status === 401) {
          clearClientCaches();
          window.location.replace(loginUrl || '/login');
        }
      }).catch(function () {});
    }

    function checkClosedTimeout(persisted) {
      let closedAt = 0;
      try {
        closedAt = Number(localStorage.getItem(CLOSED_AT_KEY) || 0);
      } catch (_) {}

      if (closedAt > 0 && (Date.now() - closedAt) >= TIMEOUT_MS) {
        forceLogout();
        return true;
      }

      if (persisted) {
        window.location.reload();
        return true;
      }

      try {
        localStorage.removeItem(CLOSED_AT_KEY);
      } catch (_) {}
      return false;
    }

    checkClosedTimeout(false);

    window.addEventListener('pagehide', function () {
      try {
        localStorage.setItem(CLOSED_AT_KEY, String(Date.now()));
      } catch (_) {}
    });

    window.addEventListener('pageshow', function (event) {
      checkClosedTimeout(Boolean(event.persisted));
    });

    document.addEventListener('visibilitychange', function () {
      if (document.visibilityState === 'hidden') {
        try {
          localStorage.setItem(CLOSED_AT_KEY, String(Date.now()));
        } catch (_) {}
      } else if (document.visibilityState === 'visible') {
        if (!checkClosedTimeout(false)) {
          sendHeartbeat();
        }
      }
    });

    setInterval(sendHeartbeat, HEARTBEAT_MS);
  }
});
