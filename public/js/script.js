// Script umum untuk aplikasi
document.addEventListener("DOMContentLoaded", function () {
  // Toggle sidebar mobile
  const sidebarToggle = document.querySelector(".sidebar-toggle");
  const sidebar = document.querySelector(".sidebar");
  const overlay = document.querySelector(".sidebar-overlay");

  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", function () {
      sidebar.classList.toggle("show");

      if (!overlay) {
        const overlayEl = document.createElement("div");
        overlayEl.className = "sidebar-overlay";
        overlayEl.style = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0,0,0,0.5);
                    z-index: 999;
                    display: none;
                `;
        document.body.appendChild(overlayEl);
        overlayEl.addEventListener("click", function () {
          sidebar.classList.remove("show");
          this.style.display = "none";
        });
      } else {
        overlay.style.display = sidebar.classList.contains("show") ? "block" : "none";
      }
    });
  }

  // Tooltip initialization
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Toast notifications
  var toastElList = [].slice.call(document.querySelectorAll(".toast"));
  var toastList = toastElList.map(function (toastEl) {
    return new bootstrap.Toast(toastEl);
  });

  // Form validation
  var forms = document.querySelectorAll(".needs-validation");
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener(
      "submit",
      function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add("was-validated");
      },
      false
    );
  });

  // Confirmation dialogs
  document.querySelectorAll("[data-confirm]").forEach(function (element) {
    element.addEventListener("click", function (e) {
      const message = this.getAttribute("data-confirm");
      if (!confirm(message)) {
        e.preventDefault();
        e.stopPropagation();
      }
    });
  });

  // Auto-hide alerts
  setTimeout(function () {
    const alert = document.querySelector(".alert-autohide");
    if (alert) {
      alert.classList.add("fade");
      setTimeout(() => alert.remove(), 300);
    }
  }, 5000);

  // Smooth scrolling untuk anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      document.querySelector(this.getAttribute("href")).scrollIntoView({
        behavior: "smooth",
      });
    });
  });

  // Loader saat submit form
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", function () {
      const submitBtn = this.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
        submitBtn.disabled = true;
      }
    });
  });

  console.log("WebGIS UMKM Sepatu Cibaduyut - Sistem dimuat dengan sukses!");
});
