(() => { 
  // Mobile nav
  const btn = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (btn && nav) {
    btn.addEventListener('click', () => nav.classList.toggle('is-open'));
    document.addEventListener('click', (e) => {
      if (!nav.classList.contains('is-open')) return;
      const inside = nav.contains(e.target) || btn.contains(e.target);
      if (!inside) nav.classList.remove('is-open');
    });
  }

  // Reveal on scroll
  const els = Array.from(document.querySelectorAll('.reveal'));
  if (!els.length) return;

  const io = new IntersectionObserver((entries) => {
    for (const e of entries) {
      if (e.isIntersecting) e.target.classList.add('is-in');
    }
  }, { threshold: 0.12 });

  els.forEach(el => io.observe(el));
})();
