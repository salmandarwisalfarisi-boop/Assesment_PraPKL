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
});
