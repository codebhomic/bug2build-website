// setup or error message disappearing after 5 sec
document.addEventListener("DOMContentLoaded", function () {
  const alerts = document.querySelectorAll(".login-card .alert.auto-dismiss");
  if (!alerts.length) return;
  // Dismiss after 5 seconds
  setTimeout(function () {
    alerts.forEach(function (el) {
      el.style.transition =
        "opacity 0.5s ease, max-height 0.5s ease, margin 0.5s ease, padding 0.5s ease";
      el.style.opacity = "0";
      el.style.maxHeight = "0";
      el.style.margin = "0";
      el.style.padding = "0";
      // remove from DOM after transition
      setTimeout(function () {
        if (el.parentNode) el.parentNode.removeChild(el);
      }, 600);
    });
  }, 5000);
});

function togglePassword() {
  const passwordInput = document.getElementById("password");
  const toggleIcon = document.querySelector(".toggle-password i");

  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    toggleIcon.className = "fas fa-eye-slash";
  } else {
    passwordInput.type = "password";
    toggleIcon.className = "fas fa-eye";
  }
}

// Add enter key support
document.addEventListener("DOMContentLoaded", function () {
  const inputs = document.querySelectorAll("input");
  inputs.forEach((input) => {
    input.addEventListener("keypress", function (e) {
      if (e.key === "Enter") {
        e.preventDefault();
        if (input.type !== "password") {
          document.getElementById("password").focus();
        } else {
          document.querySelector("form").submit();
        }
      }
    });
  });
});
