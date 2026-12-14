(() => {
  'use strict';
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const cards = '.news-card, .feature, .issue';
  const selector = `main ${cards.replaceAll(', ', ', main ')}, main h1, main h2, main h3, main p, main img, main .section-label, main .side > a`;
  const observer = new IntersectionObserver(entries => {
    entries.forEach(({target, isIntersecting}) => {
      if (!isIntersecting) return;
      target.classList.remove('scroll-reveal-pending');
      target.classList.add('scroll-reveal-visible');
      target.addEventListener('animationend', () => target.classList.remove('scroll-reveal-visible'), {once:true});
      observer.unobserve(target);
    });
  }, {threshold: 0, rootMargin: '0px 0px -12px 0px'});
  document.querySelectorAll(selector).forEach(el => {
    if (el.parentElement.closest(cards) || !el.getClientRects().length) return;
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight - 12) return;
    if (el.matches(cards)) {
      const siblings = Array.from(el.parentElement.children).filter(node => node.matches(cards));
      el.style.setProperty('--reveal-delay', `${(siblings.indexOf(el) % 3) * 70}ms`);
    }
    observer.observe(el);
    el.classList.add('scroll-reveal-pending');
  });
})();
