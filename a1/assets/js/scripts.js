// Run script only after the DOM is fully loaded
document.addEventListener("DOMContentLoaded", () => {
  /* ------------------------ GALLERY PAGE ONLY ------------------------ */
  const galleryGrid = document.getElementById("galleryGrid"); // Container for gallery grid
  const modalEl = document.getElementById("imageModal"); // Bootstrap modal element
  const modalImage = document.getElementById("modalImage"); // Image inside modal

  // Check if we're on the gallery page (grid + modal image must exist)
  if (galleryGrid && modalImage) {
    // 8 images for a 4x2 grid
    const images = [
      {src: "assets/images/skills/1.png", title: "Beginner Guitar Lessons"},
      {src: "assets/images/skills/2.png", title: "Intermediate Fingerstyle"},
      {src: "assets/images/skills/3.png", title: "Artisan Bread Baking"},
      {src: "assets/images/skills/4.png", title: "French Pastry Making"},
      {src: "assets/images/skills/5.png", title: "Watercolor Basics"},
      {src: "assets/images/skills/6.png",  title: "Digital Illustration with Procreate"},
      {src: "assets/images/skills/7.png", title: "Morning Vinyasa Flow"},
      {src: "assets/images/skills/8.png", title: "Intro to PHP &amp; MySQL"},
    ];

    // Set Bootstrap column layout: 2 cols on small screens, 4 cols on large screens
    galleryGrid.classList.add("row-cols-2", "row-cols-lg-4");

    // Build gallery grid dynamically using template strings
    // Each item is a clickable link that opens the modal
    galleryGrid.innerHTML = images.map(({ src, title }) => `
      <div class="col">
        <a href="#" class="tile d-block text-decoration-none" data-bs-toggle="modal" data-bs-target="#imageModal" data-full="${src}" data-alt="${title}">
          <div class="ratio ratio-1x1 rounded-3 overflow-hidden shadow-sm">
            <img src="${src}" alt="${title}" class="w-100 h-100 object-fit-cover" 
                 loading="lazy" decoding="async">
          </div>
          <div class="tile-caption text-center mt-2">${title}</div>
        </a>
      </div>
    `).join("");

    // Event listener: when an image link is clicked, update modal with correct image
    galleryGrid.addEventListener("click", (e) => {
      const link = e.target.closest("a[data-bs-toggle='modal']"); // Only trigger on image links
      if (!link) return;
      e.preventDefault();

      // Set modal image src and alt based on clicked link
      modalImage.src = link.getAttribute("data-full");
      modalImage.alt = link.getAttribute("data-alt") || "Selected Skill";
    });
  }
  /* ------------------------ END GALLERY PAGE ------------------------ */



  /* ------------------------ ADD SKILL PAGE ONLY ------------------------ */

  // Add a "required" class to labels of required fields (to show red asterisk in CSS)
  document.querySelectorAll("#addSkillForm .mb-3").forEach((group) => {
    const requiredField = group.querySelector("input[required], select[required], textarea[required]");
    const label = group.querySelector("label.form-label");
    if (requiredField && label) label.classList.add("required");
  });

  const form = document.getElementById("addSkillForm"); // Skill submission form
  const imageInput = document.getElementById("skillImage"); // File input
  const errorMessage = document.getElementById("errorMessage"); // Error message box

  // Only run validation if form exists on page
  if (form && imageInput && errorMessage) {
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
      errorMessage.textContent = msg;
      errorMessage.classList.remove("d-none");
      errorMessage.classList.add("show");
      imageInput.setAttribute("aria-invalid", "true"); // Accessibility: mark invalid
      imageInput.setAttribute("aria-describedby", "errorMessage");
    };

    // Hide error message
    const hideError = () => {
      errorMessage.classList.remove("show");
      errorMessage.classList.add("d-none");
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
    form.addEventListener("submit", (e) => {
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
});
