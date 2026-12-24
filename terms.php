<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Terms of Use & Medical Disclaimer | Sri Sai Rama Hospital'),
    'desc'   => t('Terms of use for the Sri Sai Rama Hospital website, including our medical disclaimer, appointment and pricing terms.'),
    'path'   => '/terms/',
    'crumbs' => [[t('Terms of Use'), '/terms/']],
    'h1'     => t('Terms of Use & Medical Disclaimer'),
];
require __DIR__ . '/inc/header.php';
$tel = '<a href="tel:' . PHONE_RAW . '">' . PHONE . '</a>';

doc_body([
    ['Medical disclaimer', [
        'The information on this website is general health information. It is not medical advice and does not replace a consultation with a doctor. Do not ignore or delay medical advice because of something you read here.',
    ]],
    ['Emergencies', [
        "In an emergency, call $tel or come straight to our 24×7 emergency department. Do not use the appointment form or WhatsApp for emergencies.",
    ]],
    ['Appointments', [
        'An appointment request is not a confirmed booking. Your appointment is confirmed only when our team calls or messages you. Doctor availability can change; we tell you if it does.',
    ]],
    ['Prices and insurance', [
        'Health package prices and inclusions on this site may change. The price confirmed at our billing desk applies. Cashless treatment depends on approval from your insurer or TPA under your policy terms.',
    ]],
    ['Website content', [
        'The text, photos and logo on this site belong to ' . SITE_NAME . '. Do not copy them without our written permission. Links to other websites are for convenience; we are not responsible for their content.',
    ]],
    ['Patient reviews', [
        'Reviews on this site are the experiences of individual patients. Results differ from person to person.',
    ]],
    ['Governing law', [
        'These terms follow the laws of India. Any dispute falls under the courts of Rajahmundry (Rajamahendravaram), Andhra Pradesh.',
    ]],
    ['Privacy', [
        'How we handle your personal data is explained in our <a href="' . url('/privacy-policy/') . '">Privacy Policy</a>.',
    ]],
], '24 December 2026');

require __DIR__ . '/inc/footer.php';
