<?php
// Reusable page blocks. All text goes through t(); all links through url() so they stay in the current language.

function services_grid(?string $exclude = null, array $only = []): void {
    $list = $only ? array_intersect_key(SERVICES, array_flip($only)) : SERVICES;
    if ($exclude) unset($list[$exclude]); ?>
    <div class="dept-grid">
      <?php foreach ($list as $slug => $s): ?>
        <a class="dept" href="<?= url("/services/$slug/") ?>">
          <span class="dept-ic"><?= icon($slug) ?></span>
          <span class="dept-txt">
            <strong><?= et($s['name']) ?></strong>
            <small><?= et($s['short']) ?></small>
          </span>
          <?= icon('arrow', 'ic dept-go') ?>
        </a>
      <?php endforeach; ?>
    </div>
<?php }

function quick_actions(): void { ?>
    <div class="quick">
      <a class="q q-red" href="tel:<?= PHONE_RAW ?>"><?= icon('emergency-care') ?><span><?= et('Emergency') ?><small><?= et('Call 24×7') ?></small></span></a>
      <a class="q" href="<?= url('/contact-us/') ?>#appointment"><?= icon('calendar') ?><span><?= et('Book visit') ?><small><?= et('Quick confirmation') ?></small></span></a>
      <a class="q" href="<?= url('/health-packages/') ?>"><?= icon('clipboard') ?><span><?= et('Health checkup') ?><small><?= et('From') ?> <?= inr(PACKAGES[0]['price']) ?></small></span></a>
      <a class="q" href="<?= url('/doctors/') ?>"><?= icon('doctor') ?><span><?= et('Find a doctor') ?><small><?= et('Our specialists') ?></small></span></a>
    </div>
<?php }

// Navy brand panel — stand-in for real hospital photos until they are supplied.
function brand_panel(): void { ?>
    <div class="brand-panel">
      <div class="bp-head">
        <img src="/assets/img/logo.webp" width="64" height="76" alt="" loading="lazy">
        <div><strong><?= et('Sri Sai Rama Hospital') ?></strong><small><?= icon('shield') ?><?= et('NABH accredited hospital') ?></small></div>
      </div>
      <dl class="bp-stats">
        <div><dt><?= STATS['years'] ?>+</dt><dd><?= et('Years of care') ?></dd></div>
        <div><dt><?= number_format(STATS['patients']) ?>+</dt><dd><?= et('Patients every month') ?></dd></div>
        <div><dt><?= STATS['insurers'] ?>+</dt><dd><?= et('Insurance partners') ?></dd></div>
        <div><dt>24×7</dt><dd><?= et('Emergency care') ?></dd></div>
      </dl>
      <a class="bp-call" href="tel:<?= PHONE_RAW ?>"><?= icon('phone') ?><span><small><?= et('24×7 emergency line') ?></small><strong><?= PHONE ?></strong></span></a>
    </div>
<?php }

function steps(): void { ?>
    <ol class="steps">
      <li><span>1</span><div><strong><?= et('Choose a department') ?></strong><p><?= et('Pick a service or tell us your symptoms.') ?></p></div></li>
      <li><span>2</span><div><strong><?= et('Send your details') ?></strong><p><?= et('Fill the form — your request reaches our team.') ?></p></div></li>
      <li><span>3</span><div><strong><?= et('Get confirmation') ?></strong><p><?= et('Our team confirms your time slot within minutes.') ?></p></div></li>
    </ol>
<?php }

// Long-form pages (policies, rights). $doc = [[heading, [paragraph | [list items]]], ...].
// Strings are trusted HTML written in the page file. English only: marked lang="en" on /te/ and /hi/.
function doc_body(array $doc, string $updated = ''): void { ?>
    <section class="section">
      <div class="wrap narrow doc"<?= lang() === 'en' ? '' : ' lang="en"' ?>>
        <?php if ($updated): ?><p class="muted">Last updated: <?= e($updated) ?></p><?php endif; ?>
        <?php foreach ($doc as [$h, $blocks]): ?>
          <h2><?= e($h) ?></h2>
          <?php foreach ($blocks as $b): ?>
            <?php if (is_array($b)): ?><ul><?php foreach ($b as $li): ?><li><?= $li ?></li><?php endforeach; ?></ul>
            <?php else: ?><p><?= $b ?></p><?php endif; ?>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>
    </section>
<?php }

// Patient journey: how someone finds us, connects, books, visits and follows up.
function journey(): void {
    $steps = [
        ['pin', 'Find us', 'Search “hospital in Rajahmundry” on Google, or hear about us from family and friends.', []],
        ['whatsapp', 'Connect your way', 'Call or WhatsApp us — any time, day or night.', array_filter([
            ['tel:' . PHONE_RAW, 'phone', 'Call'],
            [wa_link(), 'whatsapp', 'WhatsApp Us'],
            VOICE_URL ? [VOICE_URL, 'mic', 'Talk to our voice assistant'] : null,
        ])],
        ['calendar', 'Book in minutes', 'Choose a department and a time. Our desk confirms your slot quickly.', [[url('/contact-us/') . '#appointment', 'calendar', 'Book Appointment']]],
        ['doctor', 'Visit and treatment', 'NABH-accredited care, diagnostics and cashless insurance under one roof.', [[url('/services/'), 'arrow', 'All services']]],
        ['star', 'Follow-up and feedback', 'Reports and reminders on WhatsApp. Happy with your care? Leave us a Google review.', [[review_link(), 'star', 'Write a Google review']]],
    ]; ?>
    <ol class="journey">
      <?php foreach ($steps as $i => [$ic, $title, $text, $links]): ?>
        <li>
          <span class="j-ic"><?= icon($ic) ?><b><?= $i + 1 ?></b></span>
          <strong><?= et($title) ?></strong>
          <p><?= et($text) ?></p>
          <?php if ($links): ?><p class="j-links"><?php foreach ($links as [$href, $lic, $label]): ?><a href="<?= e($href) ?>"<?= str_starts_with($href, 'http') ? ' target="_blank" rel="noopener"' : '' ?>><?= icon($lic) ?><?= et($label) ?></a><?php endforeach; ?></p><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
<?php }

function packages_grid(): void { ?>
    <div class="packages">
      <?php foreach (PACKAGES as $p): $feat = !empty($p['featured']); ?>
        <article class="pkg<?= $feat ? ' pkg-featured' : '' ?>">
          <?php if ($feat): ?><span class="badge"><?= et('Most chosen') ?></span><?php endif; ?>
          <h3><?= et($p['name']) ?></h3>
          <p class="price"><?= inr($p['price']) ?></p>
          <p class="pkg-tag"><?= et($p['tag']) ?></p>
          <ul class="ticks"><?php foreach ($p['items'] as $i): ?><li><?= icon('check') ?><?= et($i) ?></li><?php endforeach; ?></ul>
          <a class="btn <?= $feat ? 'btn-accent' : 'btn-outline' ?>" href="<?= e(wa_link(t('Hello, I want to book the {pkg}.', ['{pkg}' => t($p['name']) . ' (' . inr($p['price']) . ')']))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><?= et('Book on WhatsApp') ?></a>
        </article>
      <?php endforeach; ?>
    </div>
<?php }

function reviews_block(): void {
    $g = google_reviews();
    $items = $g && $g['reviews'] ? array_map(fn($r) => [$r['author'], $r['text'], $r['rating'], $r['time']], $g['reviews'])
                                 : array_map(fn($t) => [$t[0], $t[1], 5, t('Patient')], TESTIMONIALS); ?>
    <section class="section reviews" id="reviews">
      <div class="wrap">
        <div class="section-head">
          <div>
            <p class="eyebrow"><?= et('Patient reviews') ?></p>
            <h2><?= et('What patients in Rajahmundry say about us') ?></h2>
          </div>
          <?php if ($g): ?>
            <p class="rating"><strong><?= number_format($g['rating'], 1) ?></strong>
              <span class="stars"><?= str_repeat(icon('star'), 5) ?></span>
              <small><?= (int)$g['count'] ?> <?= et('Google reviews') ?></small></p>
          <?php endif; ?>
        </div>
        <div class="review-track">
          <?php foreach ($items as [$name, $text, $stars, $meta]): ?>
            <figure class="review">
              <div class="stars" role="img" aria-label="<?= (int)$stars ?>/5"><?= str_repeat(icon('star'), (int)$stars) ?></div>
              <blockquote lang="en"><?= e(mb_strimwidth($text, 0, 320, '…')) ?></blockquote>
              <figcaption><span class="avatar" aria-hidden="true"><?= e(mb_substr($name, 0, 1)) ?></span><span><strong><?= e($name) ?></strong><small><?= e($meta) ?></small></span></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
        <p class="center">
          <a class="btn btn-outline" href="<?= e(review_link()) ?>" target="_blank" rel="noopener"><?= icon('star') ?><?= et('Write a Google review') ?></a>
          <?php if ($g): ?><a class="btn-link" href="<?= e($g['url']) ?>" target="_blank" rel="noopener"><?= et('See all reviews on Google') ?></a><?php endif; ?>
        </p>
      </div>
    </section>
<?php }

// Appointment form: saved through /api/appointment.php. If saving fails, the page offers WhatsApp instead.
function appointment_form(string $preselect = ''): void { ?>
    <form class="form" id="appointment" action="/api/appointment.php" method="post" data-appointment novalidate
          data-l-title="<?= et('Appointment request — Sri Sai Rama Hospital') ?>" data-l-name="<?= et('Name') ?>" data-l-phone="<?= et('Mobile') ?>"
          data-l-dept="<?= et('Department') ?>" data-l-date="<?= et('Preferred date') ?>" data-l-msg="<?= et('Message') ?>"
          data-m-ok="<?= et('Request received. Our team will call you to confirm. Reference number:') ?>"
          data-m-fail="<?= et('We could not save your request online. Please send it on WhatsApp or call us.') ?>"
          data-m-busy="<?= et('Too many requests. Please call us instead.') ?>"
          data-m-check="<?= et('Please check the highlighted fields.') ?>">
      <input type="hidden" name="lang" value="<?= lang() ?>">
      <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
      <h3 class="form-title field-full"><?= et('Request an appointment') ?></h3>
      <div class="field"><label for="f-name"><?= et('Full name') ?> *</label><input id="f-name" name="name" autocomplete="name" required></div>
      <div class="field"><label for="f-phone"><?= et('Mobile number') ?> *</label><input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9+\s\-]{10,15}" required></div>
      <div class="field"><label for="f-dept"><?= et('Department') ?></label>
        <select id="f-dept" name="department">
          <option value=""><?= et('Not sure / General') ?></option>
          <?php foreach (SERVICES as $slug => $s): ?><option value="<?= $slug ?>"<?= $slug === $preselect ? ' selected' : '' ?>><?= et($s['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label for="f-date"><?= et('Preferred date') ?></label><input id="f-date" name="date" type="date" min="<?= date('Y-m-d') ?>"></div>
      <div class="field field-full"><label for="f-msg"><?= et('Symptoms / message') ?></label><textarea id="f-msg" name="message" rows="3"></textarea></div>
      <button class="btn btn-accent field-full" type="submit"><?= icon('calendar') ?><?= et('Request appointment') ?></button>
      <div class="form-status field-full" role="status" hidden>
        <p></p>
        <a class="btn btn-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><?= et('Send on WhatsApp') ?></a>
      </div>
      <p class="form-note field-full"><?= et('Prefer a call?') ?> <a href="tel:<?= PHONE_RAW ?>"><?= PHONE ?></a></p>
      <p class="form-note field-full"><?= et('We use your details only to arrange your appointment.') ?> <a href="<?= url('/privacy-policy/') ?>"><?= et('Privacy Policy') ?></a></p>
    </form>
<?php }

function faq_list(array $faqs): void {
    foreach ($faqs as [$q, $a]): ?>
      <details class="faq"><summary><?= et($q) ?></summary><p><?= et($a) ?></p></details>
<?php endforeach;
}
