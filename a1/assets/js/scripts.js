document.addEventListener('DOMContentLoaded', () => {
  const galleryGrid = document.getElementById('galleryGrid');
  const modalEl = document.getElementById('imageModal');
  const modalImage = document.getElementById('modalImage');
  const modalTitle = document.getElementById('imageModalLabel');

  if (!galleryGrid) return; // safety

  // 8 images for a 4x2 grid
  const images = [
    'assets/images/skills/1.png',
    'assets/images/skills/2.png',
    'assets/images/skills/3.png',
    'assets/images/skills/4.png',
    'assets/images/skills/5.png',
    'assets/images/skills/6.png',
    'assets/images/skills/7.png',
    'assets/images/skills/8.png'
  ];

  // Build a readable alt from the filename
  const altFromPath = (p) => {
    const file = p.split('/').pop();                   // skill1.jpg
    const base = file.replace(/\.[^.]+$/, '');         // skill1
    const pretty = base.replace(/[-_]+/g, ' ');        // skill 1
    return pretty.charAt(0).toUpperCase() + pretty.slice(1);
  };

  // Build 4×2 grid (lg=4 cols, md=2, xs=1)
  galleryGrid.innerHTML = images.map((src) => {
    const alt = altFromPath(src);
    return `
      <div class="col-12 col-md-6 col-lg-3">
        <a href="#" class="d-block"
           data-bs-toggle="modal"
           data-bs-target="#imageModal"
           data-full="${src}"
           data-alt="${alt}">
          <div class="ratio ratio-1x1 rounded overflow-hidden shadow-sm">
            <img src="${src}" alt="${alt}" class="w-100 h-100 object-fit-cover">
          </div>
        </a>
      </div>
    `;
  }).join('');

  // Update modal with clicked image
  galleryGrid.addEventListener('click', (e) => {
    const link = e.target.closest("a[data-bs-toggle='modal']");
    if (!link) return;
    e.preventDefault();

    const full = link.getAttribute('data-full');
    const alt = link.getAttribute('data-alt') || 'Selected image';

    modalImage.src = full;
    modalImage.alt = alt;
    modalTitle.textContent = alt;
  });
});
