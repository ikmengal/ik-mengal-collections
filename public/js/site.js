document.addEventListener('DOMContentLoaded', function () {
  // Product gallery thumbs
  document.querySelectorAll('[data-gallery-thumb]').forEach(function (thumb) {
    thumb.addEventListener('click', function () {
      var src = this.getAttribute('data-gallery-thumb');
      var main = document.getElementById('productMainImage');
      if (main && src) {
        main.src = src;
      }
      document.querySelectorAll('[data-gallery-thumb]').forEach(function (t) { t.classList.remove('active'); });
      this.classList.add('active');
    });
  });

  // Auto-dismiss alerts
  document.querySelectorAll('.site-alert').forEach(function (el) {
    setTimeout(function () {
      var alert = bootstrap.Alert.getOrCreateInstance(el);
      alert.close();
    }, 4500);
  });
});
