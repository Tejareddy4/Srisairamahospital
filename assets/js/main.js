// Menu, WhatsApp popup, appointment form. No dependencies.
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

  // Appointment forms: save on the server; offer WhatsApp as an extra (or as the fallback if saving fails)
  $$('[data-appointment]').forEach((form) => form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const f = form.elements, l = form.dataset; // texts are translated server-side (data-l-*, data-m-*)
    const status = $('.form-status', form), note = $('p', status), waLink = $('a', status);
    const submit = $('button[type="submit"]', form);
    const mark = (name, bad) => f[name].setAttribute('aria-invalid', bad);
    const show = (text, ok, withWa) => {
      note.textContent = text;
      status.classList.toggle('ok', ok);
      waLink.hidden = !withWa;
      status.hidden = false;
      status.scrollIntoView({ block: 'center' });
    };

    let first = null;
    ['name', 'phone', 'date'].forEach((n) => {
      const i = f[n], bad = !i.checkValidity() || (i.required && !i.value.trim());
      mark(n, bad);
      if (bad) first ||= i;
    });
    if (first) { first.focus(); show(l.mCheck, false, false); return; }

    const dept = f.department.value && f.department.selectedOptions[0].text;
    waLink.href = waUrl([
      l.lTitle,
      `${l.lName}: ${f.name.value.trim()}`,
      `${l.lPhone}: ${f.phone.value.trim()}`,
      dept && `${l.lDept}: ${dept}`,
      f.date.value && `${l.lDate}: ${f.date.value}`,
      f.message.value.trim() && `${l.lMsg}: ${f.message.value.trim()}`,
    ].filter(Boolean).join('\n'));

    submit.disabled = true;
    status.hidden = true;
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form), signal: AbortSignal.timeout?.(10000) });
      const data = await res.json();
      if (res.ok && data.ok) { form.reset(); show(`${l.mOk} ${data.ref}`, true, true); }
      else if (res.status === 422) { data.fields.forEach((n) => mark(n, true)); show(l.mCheck, false, false); }
      else if (res.status === 429) show(l.mBusy, false, true);
      else show(l.mFail, false, true);
    } catch {
      show(l.mFail, false, true);
    } finally {
      submit.disabled = false;
    }
  }));

  // Gentle fade-up for sections as they scroll into view. Added from JS so content stays visible without it.
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.section, .trust, .cta-band').forEach((el) => { el.classList.add('reveal'); io.observe(el); });
  }
})();
