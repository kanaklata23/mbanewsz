document.addEventListener('DOMContentLoaded', () => {
  const $ = (id) => document.getElementById(id);
  const date = $('date');
  if (date) {
    date.textContent = new Date().toLocaleDateString('en-IN', { dateStyle: 'full' });
  }

  const grid = $('news') || $('listing');
  const search = $('search') || $('inner-search');
  const more = $('more');
  const filters = $('filters');
  let active = 'All';
  let limit = more ? 8 : Infinity;

  if (grid) {
    const isAjaxListing = grid.id === 'listing';
    const getCards = () => [...grid.querySelectorAll('.news-card')];

    function cardMatchesCategory(card) {
      if (active === 'All') {
        return true;
      }
      const eyebrow = card.querySelector('.eyebrow')?.textContent?.trim();
      if (eyebrow === active) {
        return true;
      }
      const raw = card.getAttribute('data-categories') || '';
      if (!raw) {
        return false;
      }
      return raw.split('|').some((name) => name.trim() === active);
    }

    function cardMatches(card, q) {
      return cardMatchesCategory(card) && card.textContent.toLowerCase().includes(q);
    }

    function update() {
      const cards = getCards();
      const q = (search?.value || '').trim().toLowerCase();
      let matchCount = 0;
      let count = 0;

      cards.forEach((card) => {
        const match = cardMatches(card, q);
        if (match) {
          matchCount++;
        }
        card.hidden = !match || count >= limit;
        if (match) {
          count++;
        }
      });

      if (more) {
        more.hidden = count <= limit;
      }

      const empty = $('no-results');
      if (empty) {
        let showEmpty;
        if (isAjaxListing) {
          showEmpty = q.length > 0 && matchCount === 0;
        } else {
          showEmpty = matchCount === 0 && (q.length > 0 || active !== 'All');
        }
        empty.hidden = !showEmpty;
      }
    }

    search?.addEventListener('input', () => {
      limit = more ? 8 : Infinity;
      update();
    });

    filters?.addEventListener('click', (e) => {
      const b = e.target.closest('button');
      if (!b) {
        return;
      }
      active = b.textContent.trim();
      limit = more ? 8 : Infinity;
      filters.querySelectorAll('button').forEach((x) => x.classList.toggle('active', x === b));
      update();
    });

    more?.addEventListener('click', () => {
      limit += 6;
      update();
    });

    document.querySelectorAll('[data-search]').forEach((a) =>
      a.addEventListener('click', () => {
        if (search) {
          search.value = a.dataset.search;
          search.dispatchEvent(new Event('input'));
        }
      })
    );

    new MutationObserver(update).observe(grid, { childList: true });
    update();
  }

  const contactForm = $('contact-form');
  if (contactForm && !contactForm.dataset.ajax) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const f = new FormData(e.target);
      location.href =
        'mailto:info@mbanewsz.com?subject=' +
        encodeURIComponent('Website enquiry from ' + f.get('name')) +
        '&body=' +
        encodeURIComponent(f.get('message') + '\n' + f.get('email') + '\n' + f.get('phone'));
    });
  }
});