// Menu, WhatsApp popup, appointment form -> WhatsApp. No dependencies.
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const waUrl = (text) => `https://wa.me/${window.WA_NUMBER}?text=${encodeURIComponent(text)}`;
  const openWa = (text) => window.open(waUrl(text), '_blank', 'noopener');

  // Mobile menu
  const btn = $('.menu-btn'), nav = $('#nav');
  btn?.addEventListener('click', () => {
    const open = btn.getAttribute('aria-expanded') !== 'true';
    btn.setAttribute('aria-expanded', open);
    // Start the panel at the header's real bottom edge (the top bar scrolls away).
    if (open) nav.style.top = $('.header').getBoundingClientRect().bottom + 'px';
    nav.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  });
  // Close the menu when growing to desktop, so the page never stays scroll-locked.
  matchMedia('(min-width: 1000px)').addEventListener('change', (m) => {
    if (m.matches && nav?.classList.contains('open')) btn.click();
  });

  // WhatsApp popup
  const card = $('#wa-card'), fab = $('.wa-fab');
  const setWa = (open) => {
    card.hidden = !open;
    fab.setAttribute('aria-expanded', open);
    if (open) $('#wa-msg')?.focus({ preventScroll: true });
  };
  $$('[data-wa-open]').forEach((b) => b.addEventListener('click', () => setWa(card.hidden)));
  $('[data-wa-close]')?.addEventListener('click', () => setWa(false));
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (!card.hidden) { setWa(false); fab.focus(); }
    if (nav?.classList.contains('open')) btn.click();
  });
  $('[data-wa-form]')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const msg = e.target.msg.value.trim();
    if (msg) { openWa(msg); e.target.reset(); }
  });

  // Appointment forms -> WhatsApp message
  $$('[data-wa-appointment]').forEach((form) => form.addEventListener('submit', (e) => {
    e.preventDefault();
    let ok = true;
    $$('input[required]', form).forEach((i) => {
      const bad = !i.checkValidity() || !i.value.trim();
      i.setAttribute('aria-invalid', bad);
      if (bad && ok) { i.focus(); ok = false; }
    });
    if (!ok) return;
    const f = form.elements, l = form.dataset; // labels are translated server-side (data-l-*)
    const lines = [
      l.lTitle,
      `${l.lName}: ${f.name.value.trim()}`,
      `${l.lPhone}: ${f.phone.value.trim()}`,
      f.department.value && `${l.lDept}: ${f.department.value}`,
      f.date.value && `${l.lDate}: ${f.date.value}`,
      f.message.value.trim() && `${l.lMsg}: ${f.message.value.trim()}`,
    ].filter(Boolean);
    openWa(lines.join('\n'));
  }));

  // Gentle fade-up for sections as they scroll into view. Added from JS so content stays visible without it.
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.section, .trust, .cta-band').forEach((el) => { el.classList.add('reveal'); io.observe(el); });
  }
})();
