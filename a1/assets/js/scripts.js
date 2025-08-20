// Gallery script to dynamically build a 4x2 grid of images with modal preview
document.addEventListener('DOMContentLoaded', () => {
  const galleryGrid = document.getElementById('galleryGrid');
  const modalEl = document.getElementById('imageModal');
  const modalImage = document.getElementById('modalImage');

  // 8 images for a 4x2 grid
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
});

//Add skill script to validate image file extension
