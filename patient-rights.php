<?php
require __DIR__ . '/inc/functions.php';
$page = [
    'title'  => t('Patient Rights & Responsibilities | Sri Sai Rama Hospital'),
    'desc'   => t('Your rights and responsibilities as a patient at Sri Sai Rama Hospital, Rajahmundry, and how to raise a complaint or give feedback.'),
    'path'   => '/patient-rights/',
    'crumbs' => [[t('Patient Rights'), '/patient-rights/']],
    'h1'     => t('Patient Rights & Responsibilities'),
    'lead'   => t('As a NABH accredited hospital, we respect every patient\'s rights and ask for your help in keeping care safe.'),
];
require __DIR__ . '/inc/header.php';
$mail = '<a href="mailto:' . e(EMAIL) . '">' . e(EMAIL) . '</a>';
$tel  = '<a href="tel:' . PHONE_RAW . '">' . PHONE . '</a>';

doc_body([
    ['Your rights', [[
        'To be treated with respect and dignity, without discrimination by religion, caste, gender, age, illness or ability to pay.',
        'To know the name and role of the doctor responsible for your care.',
        'To clear information about your illness, the planned treatment, its risks and other options, in a language you understand.',
        'To an estimate of the cost of treatment before it starts, and an itemised bill.',
        'To give or refuse informed consent before any procedure, surgery, anaesthesia or blood transfusion.',
        'To privacy during examination and treatment, and to confidentiality of your information.',
        'To ask for a second opinion.',
        'To get a copy of your medical records, as per hospital policy.',
        'To refuse treatment after being told what this may mean for your health.',
        'To safe care and to have your pain assessed and managed.',
        'To make a complaint and have it looked into fairly, without it affecting your care.',
    ]]],
    ['Your responsibilities', [[
        'Give full and correct information about your health, past illnesses, medicines and allergies.',
        'Follow the treatment plan you agreed to, and tell us if you cannot.',
        'Tell us if you do not understand any instruction.',
        'Treat doctors, staff and other patients with respect.',
        'Follow hospital rules on visitors, smoking and safety.',
        'Pay bills on time, or tell us early about any difficulty.',
        'Tell us if you decide to leave against medical advice.',
    ]]],
    ['Complaints and feedback', [
        "Speak to the front desk or the duty manager first. You can also email $mail or call $tel. We record every complaint and get back to you with what we did about it.",
        'Happy with your care? A Google review helps other families find us: <a href="' . e(review_link()) . '" target="_blank" rel="noopener">write a review</a>.',
    ]],
]);

require __DIR__ . '/inc/footer.php';
