</main>

<section class="cta-band">
  <div class="wrap cta-in">
    <div>
      <h2><?= et('Need a doctor today?') ?></h2>
      <p><?= et('Call or WhatsApp us — our team confirms appointments quickly. Emergency is open 24×7.') ?></p>
    </div>
    <div class="cta-actions">
      <a class="btn btn-light" href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><?= PHONE ?></a>
      <a class="btn btn-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><?= et('WhatsApp Us') ?></a>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="wrap footer-grid">
    <div class="footer-about">
      <a class="brand brand-light" href="<?= url('/') ?>">
        <img src="/assets/img/logo.webp" width="44" height="52" alt="" loading="lazy">
        <span><strong><?= et('Sri Sai Rama Hospital') ?></strong><small><?= et('Rajahmundry') ?></small></span>
      </a>
      <p><?= et('NABH accredited multispeciality hospital in Rajahmundry, East Godavari — safe, ethical and affordable care with 24×7 emergency services.') ?></p>
      <img src="/assets/img/nabh.webp" width="64" height="64" alt="<?= et('NABH accredited hospital') ?>" loading="lazy">
    </div>
    <div>
      <h3><?= et('Our Services') ?></h3>
      <ul>
        <?php foreach (SERVICES as $fSlug => $fSvc): ?>
          <li><a href="<?= url("/services/$fSlug/") ?>"><?= et($fSvc['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h3><?= et('Quick Links') ?></h3>
      <ul>
        <?php foreach (NAV as [$label, $href]): ?><li><a href="<?= url($href) ?>"><?= et($label) ?></a></li><?php endforeach; ?>
        <li><a href="<?= url('/faqs/') ?>"><?= et('FAQs') ?></a></li>
        <li><a href="<?= url('/contact-us/') ?>#appointment"><?= et('Book Appointment') ?></a></li>
        <li><a href="<?= url('/patient-rights/') ?>"><?= et('Patient Rights') ?></a></li>
        <li><a href="<?= url('/careers/') ?>"><?= et('Careers') ?></a></li>
      </ul>
    </div>
    <div>
      <h3><?= et('Contact') ?></h3>
      <ul class="contact-list">
        <li><?= icon('pin') ?><address><?= e(ADDRESS['street']) ?>, <?= e(ADDRESS['city']) ?>, <?= et('East Godavari') ?>, <?= e(ADDRESS['region']) ?> <?= e(ADDRESS['postcode']) ?></address></li>
        <li><?= icon('phone') ?><a href="tel:<?= PHONE_RAW ?>"><?= PHONE ?></a></li>
        <li><?= icon('mail') ?><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></li>
        <?php foreach (HOURS_TEXT as $h): ?><li><?= icon('clock') ?><span><?= et($h) ?></span></li><?php endforeach; ?>
      </ul>
      <p class="social">
        <a href="<?= SOCIAL['facebook'] ?>" target="_blank" rel="noopener">Facebook</a>
        <a href="<?= SOCIAL['instagram'] ?>" target="_blank" rel="noopener">Instagram</a>
      </p>
    </div>
  </div>
  <div class="wrap areas">
    <strong><?= et('Serving patients from:') ?></strong> <?= e(implode(', ', array_map('t', AREAS))) ?> <?= et('and across East Godavari.') ?>
  </div>
  <div class="wrap copy">
    <span>© <?= date('Y') ?> <?= et('Sri Sai Rama Hospital') ?>, <?= et('Rajahmundry') ?>.</span>
    <span class="legal"><a href="<?= url('/privacy-policy/') ?>"><?= et('Privacy Policy') ?></a> · <a href="<?= url('/terms/') ?>"><?= et('Terms of Use') ?></a> · <a href="/sitemap.xml"><?= et('Sitemap') ?></a></span>
  </div>
</footer>

<!-- Mobile action bar -->
<nav class="mbar" aria-label="<?= et('Quick actions') ?>">
  <a href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><?= et('Call') ?></a>
  <button type="button" data-wa-open class="mbar-wa"><?= icon('whatsapp') ?>WhatsApp</button>
  <a href="<?= url('/contact-us/') ?>#appointment" class="mbar-book"><?= icon('calendar') ?><?= et('Book') ?></a>
</nav>

<!-- WhatsApp chat popup -->
<div class="wa">
  <div class="wa-card" id="wa-card" role="dialog" aria-labelledby="wa-title" hidden>
    <div class="wa-head">
      <img src="/assets/img/logo.webp" width="36" height="42" alt="">
      <div><strong id="wa-title"><?= et('Sri Sai Rama Hospital') ?></strong><small><?= et('Typically replies within minutes') ?></small></div>
      <button type="button" class="wa-close" data-wa-close aria-label="<?= et('Close chat') ?>">×</button>
    </div>
    <div class="wa-body">
      <p class="wa-bubble"><?= et('Namaste 🙏 How can we help you today?') ?></p>
      <div class="wa-quick">
        <a href="<?= e(wa_link(t('Hello, I would like to book a doctor appointment.'))) ?>" target="_blank" rel="noopener"><?= icon('calendar') ?><?= et('Book an appointment') ?></a>
        <a href="<?= e(wa_link(t('Hello, I want details about health checkup packages.'))) ?>" target="_blank" rel="noopener"><?= icon('clipboard') ?><?= et('Health checkup packages') ?></a>
        <a href="<?= e(wa_link(t('Hello, I want to know doctor availability today.'))) ?>" target="_blank" rel="noopener"><?= icon('doctor') ?><?= et('Doctor availability') ?></a>
        <a href="tel:<?= PHONE_RAW ?>" class="wa-emg"><?= icon('emergency-care') ?><?= et('Emergency — call now') ?></a>
      </div>
      <form class="wa-form" data-wa-form>
        <label class="sr" for="wa-msg"><?= et('Your message') ?></label>
        <input id="wa-msg" name="msg" placeholder="<?= et('Type a message…') ?>" autocomplete="off" required>
        <button type="submit" aria-label="<?= et('Send on WhatsApp') ?>"><?= icon('send') ?></button>
      </form>
    </div>
  </div>
  <?php if (VOICE_URL): ?>
  <a class="fab voice-fab" href="<?= e(VOICE_URL) ?>" target="_blank" rel="noopener" aria-label="<?= et('Talk to our voice assistant') ?>"><?= icon('mic') ?></a>
  <?php endif; ?>
  <button type="button" class="fab wa-fab" data-wa-open aria-controls="wa-card" aria-expanded="false" aria-label="<?= et('Chat on WhatsApp') ?>"><?= icon('whatsapp') ?></button>
</div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></symbol>
    <symbol id="i-whatsapp" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-3.3-.8-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .5l-.3.5-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.6-.1l2 1c.3.1.5.2.5.3.1.2.1.6-.1 1.2z"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><path d="M7 2v3M17 2v3M4 6h16v15H4zM4 10h16M8 14h2M14 14h2M8 17h2"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><path d="M3 5h18v14H3zM3 7l9 6 9-6"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="M4 12l16-8-6 16-2.5-6.5z"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></symbol>
    <symbol id="i-star" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5-4.8-4.6 6.6-.9z"/></symbol>
    <symbol id="i-doctor" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M4 21a8 8 0 0 1 16 0M12 15v4M10 17h4"/></symbol>
    <symbol id="i-clipboard" viewBox="0 0 24 24"><path d="M9 3h6v3H9zM7 4.5H5V21h14V4.5h-2M9 13l2 2 4-4"/></symbol>
    <symbol id="i-video" viewBox="0 0 24 24"><path d="M3 6h12v12H3zM15 10l6-3v10l-6-3"/></symbol>
    <symbol id="i-rupee" viewBox="0 0 24 24"><path d="M6 4h12M6 9h12M9 4c6 0 6 10 0 10H6l8 7"/></symbol>
    <symbol id="i-mic" viewBox="0 0 24 24"><path d="M12 3a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3zM5 11a7 7 0 0 0 14 0M12 18v3"/></symbol>
    <symbol id="i-general-medicine" viewBox="0 0 24 24"><path d="M5 3v5a4 4 0 0 0 8 0V3M9 12v3a5 5 0 0 0 10 0v-2"/><circle cx="19" cy="11" r="2"/></symbol>
    <symbol id="i-cardiology" viewBox="0 0 24 24"><path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.2a4.3 4.3 0 0 1 7.5 2.6C19.5 15.4 12 20 12 20z"/><path d="M6 12h3l1.5-2.5 2.5 5 1.5-2.5H18"/></symbol>
    <symbol id="i-neurology" viewBox="0 0 24 24"><path d="M12 5.5A3 3 0 0 0 6.5 6 3 3 0 0 0 4 10.5a3 3 0 0 0 1 4.7A3 3 0 0 0 9 19.5a3 3 0 0 0 3-1.5M12 5.5A3 3 0 0 1 17.5 6 3 3 0 0 1 20 10.5a3 3 0 0 1-1 4.7 3 3 0 0 1-4 4.3 3 3 0 0 1-3-1.5M12 5.5V18M8.5 10.5c1 0 2 .5 2.5 1.5M15.5 10.5c-1 0-2 .5-2.5 1.5"/></symbol>
    <symbol id="i-orthopedics" viewBox="0 0 24 24"><path d="M15.5 5.5a2.2 2.2 0 1 1 3 3 2.2 2.2 0 1 1-3 3l-4 4a2.2 2.2 0 1 1-3 3 2.2 2.2 0 1 1-3-3 2.2 2.2 0 1 1 3-3l4-4a2.2 2.2 0 1 1 3-3z"/></symbol>
    <symbol id="i-pulmonology" viewBox="0 0 24 24"><path d="M12 3v9M12 12l-2.5 2M12 12l2.5 2M8.5 7C5.5 7 4 12 4 16.5 4 18.5 5 20 7 20s3-1.2 3-3.2V8.6A1.6 1.6 0 0 0 8.5 7zM15.5 7C18.5 7 20 12 20 16.5c0 2-1 3.5-3 3.5s-3-1.2-3-3.2V8.6A1.6 1.6 0 0 1 15.5 7z"/></symbol>
    <symbol id="i-gynecology" viewBox="0 0 24 24"><circle cx="12" cy="8.5" r="5"/><path d="M12 13.5V21M9 18h6M10.2 8.3a1.3 1.3 0 0 1 1.8-1.3 1.3 1.3 0 0 1 1.8 1.3c0 1.2-1.8 2.2-1.8 2.2s-1.8-1-1.8-2.2z"/></symbol>
    <symbol id="i-diagnostics" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6L4.5 18.5A1.8 1.8 0 0 0 6.1 21h11.8a1.8 1.8 0 0 0 1.6-2.5L14 9V3M7 15h10"/></symbol>
    <symbol id="i-emergency-care" viewBox="0 0 24 24"><path d="M2.5 7h11v10h-11zM13.5 10h4l3 3.5V17h-7M8 9.5v5M5.5 12h5"/><circle cx="6.5" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></symbol>
  </defs>
</svg>
<script>window.WA_NUMBER = "<?= WHATSAPP ?>";</script>
<?php if (getenv('I18N_DEBUG') && $GLOBALS['I18N_MISSES']): ?>
<!-- I18N-MISSES <?= e(json_encode(array_keys($GLOBALS['I18N_MISSES']), JSON_UNESCAPED_UNICODE)) ?> -->
<?php endif; ?>
</body>
</html>
