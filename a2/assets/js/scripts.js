document.addEventListener('DOMContentLoaded', () => {
  /* ------------------------ GALLERY PAGE ONLY ------------------------ */
  const galleryGrid = document.getElementById('galleryGrid');
  const modalEl = document.getElementById('imageModal');
  const modalImage = document.getElementById('modalImage');

  // 8 images for a 4x2 grid
  if (galleryGrid && modalImage) {
    const images = [
      { src: 'assets/images/skills/1.png', title: 'Beginner Guitar Lessons' },
      { src: 'assets/images/skills/2.png', title: 'Intermediate Fingerstyle' },
      { src: 'assets/images/skills/3.png', title: 'Artisan Bread Baking' },
      { src: 'assets/images/skills/4.png', title: 'French Pastry Making' },
      { src: 'assets/images/skills/5.png', title: 'Watercolor Basics' },
      { src: 'assets/images/skills/6.png', title: 'Digital Illustration with Procreate' },
      { src: 'assets/images/skills/7.png', title: 'Morning Vinyasa Flow' },
      { src: 'assets/images/skills/8.png', title: 'Intro to PHP &amp; MySQL' }
    ];

    // Build 4×2 grid (lg=4 cols, md=2, xs=1)
    galleryGrid.classList.add('row-cols-2', 'row-cols-lg-4');

    // Build the grid (RETURN a template string)
    galleryGrid.innerHTML = images.map(({ src, title }) => `
  <div class="col">
    <a href="#" class="tile d-block text-decoration-none" data-bs-toggle="modal" data-bs-target="#imageModal" data-full="${src}" data-alt="${title}">
      <div class="ratio ratio-1x1 rounded-3 overflow-hidden shadow-sm">
        <img src="${src}" alt="${title}" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async">
      </div>
      <div class="tile-caption text-center mt-2">${title}</div>
    </a>
  </div>
`).join('');


    // Open modal with clicked image
    galleryGrid.addEventListener('click', (e) => {
      const link = e.target.closest("a[data-bs-toggle='modal']");
      if (!link) return;
      e.preventDefault();

      modalImage.src = link.getAttribute('data-full');
      modalImage.alt = link.getAttribute('data-alt') || 'Selected Skill';
    });
  }
  /* ------------------------ END GALLERY PAGE ------------------------ */
  /* ------------------------ ADD SKILL PAGE ONLY ------------------------ */

// Mark labels for required fields with a class that adds the red asterisk
document.querySelectorAll('#addSkillForm .mb-3').forEach(group => {
  const requiredField = group.querySelector('input[required], select[required], textarea[required]');
  const label = group.querySelector('label.form-label');
  if (requiredField && label) label.classList.add('required');
});


  const form = document.getElementById('addSkillForm');
  const imageInput = document.getElementById('skillImage');
  const errorMessage = document.getElementById('errorMessage');

  if (form && imageInput && errorMessage) {
    const validImageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    const prettyList = ['JPG', 'PNG', 'GIF', 'WEBP'];
    const message = `Only image files are allowed (${prettyList.join(', ')}).`;

    const isValidImage = (file) => {
      if (!file) return false;
      const nameOk = validImageTypes.some(ext => file.name.toLowerCase().endsWith(`.${ext}`));
      const typeOk = file.type ? file.type.startsWith('image/') : nameOk;
      return nameOk && typeOk;
    };

    const showError = (msg) => {
      errorMessage.textContent = msg;
      errorMessage.classList.remove('d-none');
      errorMessage.classList.add('show');
      imageInput.setAttribute('aria-invalid', 'true');
      imageInput.setAttribute('aria-describedby', 'errorMessage');
    };

    const hideError = () => {
      errorMessage.classList.remove('show');
      errorMessage.classList.add('d-none');
      imageInput.removeAttribute('aria-invalid');
      imageInput.removeAttribute('aria-describedby');
    }

    imageInput.addEventListener('change', (e) => {
      const file = imageInput.files[0];
      if (!file || !isValidImage(file)) showError(message);
      else hideError();
    });

    form.addEventListener('submit', (e) => {
      const file = imageInput.files[0];
      if (!isValidImage(file)) {
        e.preventDefault();
        showError(message);
      } else {
        hideError();
      }
    });
  }
  /* ------------------------ END ADD SKILL PAGE ------------------------ */
});
