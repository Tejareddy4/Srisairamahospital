<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Privacy Policy | Sri Sai Rama Hospital Rajahmundry'),
    'desc'   => t('How Sri Sai Rama Hospital, Rajahmundry collects, uses and protects your personal data, and how to exercise your rights under the DPDP Act, 2023.'),
    'path'   => '/privacy-policy/',
    'crumbs' => [[t('Privacy Policy'), '/privacy-policy/']],
];
require __DIR__ . '/inc/header.php';
$mail = '<a href="mailto:' . e(EMAIL) . '">' . e(EMAIL) . '</a>';
$tel  = '<a href="tel:' . PHONE_RAW . '">' . PHONE . '</a>';
$addr = e(ADDRESS['street'] . ', ' . ADDRESS['city'] . ', ' . ADDRESS['region'] . ' ' . ADDRESS['postcode']);

doc_body([
    ['Who we are', [
        SITE_NAME . " (\"we\", \"us\") runs this website and is responsible for the personal data you share through it. Address: $addr. Email: $mail. Phone: $tel.",
        'This policy covers this website, appointment requests, and the WhatsApp and phone contact it links to. It follows the Digital Personal Data Protection Act, 2023 (DPDP Act) and its Rules.',
    ]],
    ['What we collect', [[
        '<strong>Appointment requests:</strong> your name, mobile number, the department you choose, your preferred date and any symptoms or message you type.',
        '<strong>WhatsApp and calls:</strong> what you send us on WhatsApp or tell us on the phone. WhatsApp is run by Meta, and its own privacy policy also applies to those chats.',
        '<strong>Technical data:</strong> our web server records your IP address, browser type and the pages you open, to keep the site secure and working.',
    ],
        'We do not use advertising trackers. The site loads fonts from Google Fonts and the map on the contact page from Google Maps, so Google receives your IP address when those load.',
    ]],
    ['Why we use it', [[
        'To arrange, confirm or change your appointment and call you back.',
        'To answer the question you asked us.',
        'To keep the website secure and fix problems.',
    ],
        'We do not sell your data. We do not use it for marketing unless you agree to that separately.',
    ]],
    ['Consent', [
        'When you send an appointment request or message us, you agree to us using your details for the purposes above. You can withdraw this consent at any time by writing to ' . $mail . '. Withdrawing does not affect anything we did before you withdrew.',
        'If the patient is under 18, a parent or guardian should send the request.',
    ]],
    ['Who we share it with', [
        'Only hospital staff who arrange your care can see your request. We share data with others only when needed for your treatment (for example, your insurer or TPA for a cashless claim, with your approval), or when the law requires it.',
    ]],
    ['How long we keep it', [
        'We keep appointment requests only as long as needed to arrange and follow up your visit, then delete them. Medical records created during your treatment are kept for the period required by medical regulations.',
    ]],
    ['How we protect it', [
        'The site uses HTTPS encryption. Access to appointment requests is limited to authorised staff with a password.',
    ]],
    ['Your rights', [[
        'Ask for a summary of the personal data we hold about you.',
        'Ask us to correct, complete or update it.',
        'Ask us to erase it, unless the law requires us to keep it.',
        'Withdraw your consent.',
        'Nominate a person to act for you if you are unable to.',
        'Raise a grievance with us, and if you are not satisfied, with the Data Protection Board of India.',
    ],
        "To use any of these rights, email $mail or call $tel. We reply as soon as possible.",
    ]],
    ['Grievance contact', [
        "Hospital Administrator, $addr. Email: $mail. Phone: $tel.",
    ]],
    ['Changes to this policy', [
        'If we change this policy, we update this page and the date above.',
    ]],
], '24 December 2026');

require __DIR__ . '/inc/footer.php';
