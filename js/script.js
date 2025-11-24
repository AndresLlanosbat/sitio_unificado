// script.js - ligero, sin jQuery
document.addEventListener('DOMContentLoaded', function() {
  // Carrusel simple
  const slides = Array.from(document.querySelectorAll('.carousel-slide'));
  const prev = document.querySelector('.carousel-btn.prev');
  const next = document.querySelector('.carousel-btn.next');
  const indicators = Array.from(document.querySelectorAll('.indicator'));
  let idx = 0;
  function show(i) {
    slides.forEach(s => s.classList.remove('active'));
    indicators.forEach(ind => ind.classList.remove('active'));
    slides[i].classList.add('active');
    if (indicators[i]) indicators[i].classList.add('active');
    idx = i;
  }
  if (prev && next && slides.length) {
    prev.addEventListener('click', () => show((idx - 1 + slides.length) % slides.length));
    next.addEventListener('click', () => show((idx + 1) % slides.length));
    indicators.forEach(ind => ind.addEventListener('click', e => show(Number(e.target.dataset.index))));
    // autoplay
    setInterval(() => show((idx + 1) % slides.length), 6000);
  }

  // Filtros y búsqueda para páginas de catálogo (si existen)
  const searchInput = document.querySelector('#search');
  const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));
  const products = Array.from(document.querySelectorAll('.product-card'));

  function filterProducts(filter, query) {
    products.forEach(p => {
      const cat = p.dataset.category || '';
      const text = p.textContent.toLowerCase();
      const matchesFilter = (filter === 'all') || (cat === filter);
      const matchesQuery = !query || text.includes(query.toLowerCase());
      p.style.display = (matchesFilter && matchesQuery) ? '' : 'none';
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', e => {
      const q = e.target.value.trim();
      const activeBtn = document.querySelector('.btn.active[data-filter]');
      const filter = activeBtn ? activeBtn.dataset.filter : 'all';
      filterProducts(filter, q);
    });
  }

  if (filterButtons.length) {
    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const q = searchInput ? searchInput.value.trim() : '';
        filterProducts(btn.dataset.filter, q);
      });
    });
  }
});
