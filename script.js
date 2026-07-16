// Toggle password visibility
document.addEventListener("DOMContentLoaded", () => {
  const passwordField = document.querySelector("input[name='password']");
  const toggleBtn = document.createElement("span");
  toggleBtn.textContent = "👁";
  toggleBtn.style.cursor = "pointer";
  toggleBtn.style.marginLeft = "8px";

  passwordField.parentNode.insertBefore(toggleBtn, passwordField.nextSibling);

  toggleBtn.addEventListener("click", () => {
    if (passwordField.type === "password") {
      passwordField.type = "text";
      toggleBtn.textContent = "🙈";
    } else {
      passwordField.type = "password";
      toggleBtn.textContent = "👁";
    }
  });

  // Google button click
  const googleBtn = document.querySelector(".google-btn");
  if (googleBtn) {
    googleBtn.addEventListener("click", () => {
      alert("Google sign-in integration coming soon!");
    });
  }
});
