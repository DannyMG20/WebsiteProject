// Run script only after the DOM is fully loaded
document.addEventListener("DOMContentLoaded", () => {
  /* ------------------------ MODAL ------------------------ */
  const modalEl = document.getElementById("imageModal");
  if (modalEl) {
    modalEl.addEventListener("show.bs.modal", (event) => {
      const trigger = event.relatedTarget;
      if (!trigger) return;

      const full = trigger.getAttribute("data-full") || "";
      const alt = trigger.getAttribute("data-alt") || "";
      const id = trigger.getAttribute("data-id") || "";

      const img = document.getElementById("modalImage");
      const link = document.getElementById("modalLink");

      img.src = full;
      img.alt = alt;
      link.href = "details.php?id=" + id;
    });
  }
  /* ------------------------ END MODAL ------------------------ */
  /* ------------------------ GALLERY CATEGORY ------------------------ */
  const select = document.getElementById("categoryFilter");
  if (select) {
    const tiles = Array.from(document.querySelectorAll(".gallery-tile"));

    const applyFilter = () => {
      const val = (select.value || "").toLowerCase().trim();
      tiles.forEach((tile) => {
        const cat = (tile.dataset.category || "").toLowerCase().trim();
        tile.style.display = !val || cat === val ? "" : "none";
      });
    };
    applyFilter();
    select.addEventListener("change", applyFilter);
  }

  /* ------------------------ END GALLERY CATEGORY ------------------------ */

  /* ------------------------ ADD SKILL PAGE ONLY ------------------------ */

  // Add a "required" class to labels of required fields (to show red asterisk in CSS)
  document.querySelectorAll("#addSkillForm .mb-3").forEach((group) => {
    const requiredField = group.querySelector(
      "input[required], select[required], textarea[required]"
    );
    const label = group.querySelector("label.form-label");
    if (requiredField && label) label.classList.add("required");
  });

  const formSkill = document.getElementById("addSkillForm"); // Skill submission form
  const imageInput = document.getElementById("skillImage"); // File input
  const errorSkill = document.getElementById("errorSkill"); // Error message box

  // Only run validation if form exists on page
  if (formSkill && imageInput && errorSkill) {
    // Allowed image types (extensions)
    const validImageTypes = ["jpg", "jpeg", "png", "gif", "webp"];
    const prettyList = ["JPG", "PNG", "GIF", "WEBP"]; // For user-friendly error message
    const message = `Only image files are allowed (${prettyList.join(", ")}).`;

    // Helper function: check if file is a valid image
    const isValidImage = (file) => {
      if (!file) return false;
      const nameOk = validImageTypes.some((ext) =>
        file.name.toLowerCase().endsWith(`.${ext}`)
      );
      const typeOk = file.type ? file.type.startsWith("image/") : nameOk;
      return nameOk && typeOk;
    };

    // Show error message under input
    const showError = (msg) => {
      errorSkill.textContent = msg;
      errorSkill.classList.remove("d-none");
      errorSkill.classList.add("show");
      imageInput.setAttribute("aria-invalid", "true"); // Accessibility: mark invalid
      imageInput.setAttribute("aria-describedby", "errorSkill");
    };

    // Hide error message
    const hideError = () => {
      errorSkill.classList.remove("show");
      errorSkill.classList.add("d-none");
      imageInput.removeAttribute("aria-invalid");
      imageInput.removeAttribute("aria-describedby");
    };

    // Validate image on file selection
    imageInput.addEventListener("change", (e) => {
      const file = imageInput.files[0];
      if (!file || !isValidImage(file)) showError(message);
      else hideError();
    });

    // Validate again on form submission
    formSkill.addEventListener("submit", (e) => {
      const file = imageInput.files[0];
      if (!isValidImage(file)) {
        e.preventDefault(); // Stop form from submitting
        showError(message); // Show error if invalid
      } else {
        hideError(); // Allow form submission if valid
      }
    });
  }
  /* ------------------------ END ADD SKILL PAGE ------------------------ */

  /* ------------------------ REGISTER PAGE ONLY ------------------------ */
  document.querySelectorAll("#registerForm .mb-3").forEach((group) => {
    const requiredField = group.querySelector(
      "input[required], select[required], textarea[required]"
    );
    const label = group.querySelector("label.form-label");
    if (requiredField && label) label.classList.add("required");
  });

  const formRegister = document.getElementById("registerForm");
  const emailInput = document.getElementById("formEmail");
  const passwordInput = document.getElementById("formPassword");
  const matchInput = document.getElementById("formMatch");
  const errorEmail = document.getElementById("errorEmail");
  const errorPassword = document.getElementById("errorPassword");

  if (
    formRegister &&
    emailInput &&
    passwordInput &&
    matchInput &&
    errorEmail &&
    errorPassword
  ) {
    // Email regex
    const emailRegex = /^[\w.%+-]+@(?:[\w-]+\.)+[A-Za-z]{2,6}$/i;
    const emailMessage = "Please enter a valid email address.";
    const passwordMessage = "Passwords must match.";

    // Generic helpers that accept a specific input
    const showError = (inputEl, errorEl, msg) => {
      errorEl.textContent = msg;
      errorEl.classList.remove("d-none");
      errorEl.classList.add("show");
      inputEl.classList.add("is-invalid");
      inputEl.setAttribute("aria-invalid", "true");
      inputEl.setAttribute("aria-describedby", errorEl.id);
    };

    const hideError = (inputEl, errorEl) => {
      errorEl.classList.remove("show");
      errorEl.classList.add("d-none");
      inputEl.classList.remove("is-invalid");
      inputEl.removeAttribute("aria-invalid");
      inputEl.removeAttribute("aria-describedby");
    };

    // Email validation
    let emailIsValid = false;
    const validateEmail = () => {
      const value = emailInput.value.trim();
      if (!emailRegex.test(value)) {
        emailIsValid = false;
        showError(emailInput, errorEmail, emailMessage);
      } else {
        emailIsValid = true;
        hideError(emailInput, errorEmail);
      }
    };
    emailInput.addEventListener("input", validateEmail);

    // Password match validation
    let passwordsMatch = false;
    const validatePasswords = () => {
      if (passwordInput.value !== matchInput.value) {
        passwordsMatch = false;
        showError(matchInput, errorPassword, passwordMessage);
      } else {
        passwordsMatch = true;
        hideError(matchInput, errorPassword);
      }
    };
    passwordInput.addEventListener("input", validatePasswords);
    matchInput.addEventListener("input", validatePasswords);

    // Validate again on submit
    formRegister.addEventListener("submit", (e) => {
      validateEmail();
      validatePasswords();

      if (!emailIsValid) {
        e.preventDefault();
        showError(emailInput, errorEmail, emailMessage);
        return;
      }
      if (!passwordsMatch) {
        e.preventDefault();
        showError(matchInput, errorPassword, passwordMessage);
        return;
      }
      hideError(emailInput, errorEmail);
      hideError(matchInput, errorPassword);
    });
  }
  /* ------------------------ END REGISTER PAGE ------------------------ */
});
