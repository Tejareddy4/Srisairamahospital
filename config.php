<?php
// ---------------------------------------------------------------------------
// Sri Sai Rama Hospital — single source of truth for site content.
// Edit values here; every page, schema block and the sitemap read from it.
// ---------------------------------------------------------------------------

const SITE_URL  = 'https://srisairamahospital.com';   // no trailing slash
const SITE_NAME = 'Sri Sai Rama Hospital';
const PHONE     = '+91 88852 50163';
const PHONE_RAW = '+918885250163';
const WHATSAPP  = '918885250163';                     // digits only, country code first. VERIFY this number is on WhatsApp.
const EMAIL     = 'srisairamahospitalrjy@gmail.com';

// TODO VERIFY: taken from Star Health network-hospital listing. Old site showed a theme placeholder.
const ADDRESS = [
    'street'   => 'D.No 75-8-12, A.V. Apparao Road',
    'city'     => 'Rajahmundry',
    'region'   => 'Andhra Pradesh',
    'postcode' => '533101',
    'country'  => 'IN',
];
const MAP_EMBED = 'https://maps.google.com/maps?q=Sri+Sai+Rama+Hospital+A.V.+Apparao+Road+Rajahmundry&z=15&output=embed';
const MAP_LINK  = 'https://www.google.com/maps/search/?api=1&query=Sri+Sai+Rama+Hospital+Rajahmundry';

const HOURS_TEXT = ['OPD: Mon – Sat, 9 AM – 9 PM', 'OPD: Sunday, 10 AM – 7 PM', 'Emergency: 24 × 7'];

const SOCIAL = [
    'facebook'  => 'https://www.facebook.com/share/18LuMpFx8N/',
    'instagram' => 'https://www.instagram.com/srisairama_hospital/',
];

// Google reviews (optional). Set both to show live Google reviews + rating.
// Place ID: https://developers.google.com/maps/documentation/places/web-service/place-id
// Key: Google Cloud > Places API (New), restrict it to this server's IP.
const GOOGLE_PLACE_ID = '';
const GOOGLE_API_KEY  = '';

// Voice assistant (optional). URL of the voice app; leave '' to hide the button.
const VOICE_URL = '';

const STATS = ['years' => 10, 'patients' => 1500, 'insurers' => 32];

// Towns served — used in "areas we serve" copy for local SEO.
const AREAS = ['Rajahmundry', 'Rajamahendravaram', 'Dowleswaram', 'Kadiyam', 'Rajanagaram', 'Korukonda',
               'Kovvur', 'Nidadavolu', 'Anaparthi', 'Mandapeta', 'Ramachandrapuram', 'Peddapuram', 'Kakinada'];

const SERVICES = [
    'general-medicine' => [
        'name'  => 'General Medicine',
        'title' => 'General Physician in Rajahmundry | Diabetes, BP & Fever Clinic',
        'desc'  => 'Consult an experienced general physician in Rajahmundry for fever, infections, diabetes, blood pressure and thyroid care at Sri Sai Rama Hospital. Book on WhatsApp.',
        'short' => 'Diagnosis and treatment of fever, infections, diabetes, hypertension and other everyday health conditions.',
        'intro' => 'Our General Medicine department is the first stop for most patients in Rajahmundry and across East Godavari. Led by Dr. Rajasekhar Reddy Ravuri (MBBS, MD – General Medicine), the team diagnoses and treats acute illnesses and manages long-term conditions so you stay healthy and out of hospital.',
        'conditions' => ['Fever, dengue, typhoid and malaria', 'Diabetes and thyroid disorders', 'High blood pressure (hypertension)', 'Respiratory and seasonal infections', 'Gastric problems, acidity and liver issues', 'Anaemia, fatigue and vitamin deficiencies'],
        'care'  => ['Detailed physician consultation', 'In-house lab tests and ECG', 'Chronic disease follow-up plans', 'Inpatient admission when needed'],
        'faq'   => [
            ['When should I see a general physician?', 'See a physician for fever lasting more than two days, sudden weight change, persistent tiredness, or to review diabetes and BP control every few months.'],
            ['Do you treat diabetes and BP long term?', 'Yes. We create a personalised plan with medicines, diet guidance and regular tests, and track your progress at each visit.'],
        ],
        'img' => 'general-medicine', 'related' => ['cardiology', 'diagnostics', 'pulmonology'],
    ],
    'cardiology' => [
        'name'  => 'Cardiology',
        'title' => 'Heart Care & Cardiology in Rajahmundry | ECG & Cardiac Checkup',
        'desc'  => 'Cardiology care in Rajahmundry: heart checkups, ECG, BP and cholesterol management at Sri Sai Rama Hospital. Cardiac health package from ₹2,499.',
        'short' => 'Heart checkups, ECG testing, hypertension and cholesterol management for a healthier heart.',
        'intro' => 'The Cardiology department at Sri Sai Rama Hospital provides expert care for heart-related conditions. We focus on early detection, treatment and prevention of heart disease using modern diagnostics, so patients in Rajahmundry and East Godavari get timely heart care close to home.',
        'conditions' => ['Chest pain and breathlessness', 'High blood pressure', 'High cholesterol', 'Palpitations and irregular heartbeat', 'Heart failure follow-up', 'Pre-surgery cardiac fitness'],
        'care'  => ['ECG and cardiac evaluation', 'Cardiac Health Checkup package', 'Risk-factor management (BP, sugar, lipids)', '24/7 emergency care for chest pain'],
        'faq'   => [
            ['What does the cardiac health checkup include?', 'Cardiologist consultation, ECG, blood sugar test, cholesterol test and a heart health report, for ₹2,499.'],
            ['Chest pain at night — what should I do?', 'Treat chest pain as an emergency. Call {phone} immediately; our emergency team is available 24 hours.'],
        ],
        'img' => 'cardiology', 'related' => ['general-medicine', 'emergency-care', 'diagnostics'],
    ],
    'neurology' => [
        'name'  => 'Neurology & Neurosurgery',
        'title' => 'Neurology Hospital in Rajahmundry | Stroke, Epilepsy & Migraine',
        'desc'  => 'Neurology and neurosurgery care in Rajahmundry for stroke, epilepsy, migraine, back pain and nerve disorders at Sri Sai Rama Hospital, East Godavari.',
        'short' => 'Care for brain, spine and nerve disorders such as stroke, epilepsy and migraine.',
        'intro' => 'The Neurology department at Sri Sai Rama Hospital provides specialised care for disorders of the brain, spine and nervous system. Our doctors diagnose and treat stroke, epilepsy, migraine and nerve disorders, giving families in Rajahmundry an accurate diagnosis and effective treatment without travelling far.',
        'conditions' => ['Stroke and paralysis', 'Epilepsy and seizures', 'Migraine and chronic headache', 'Neck and lower back pain with nerve involvement', 'Numbness, tingling and neuropathy', 'Head and spine injuries'],
        'care'  => ['Neurological examination', 'Emergency stroke response', 'Medication and rehabilitation plans', 'Surgical referral and follow-up'],
        'faq'   => [
            ['What are warning signs of a stroke?', 'Face drooping, arm weakness and slurred speech. Time matters: call {phone} or come to emergency immediately.'],
            ['Can migraine be treated?', 'Yes. We identify triggers and use preventive and rescue medicines to reduce how often and how badly attacks happen.'],
        ],
        'img' => 'neurology', 'related' => ['emergency-care', 'orthopedics', 'general-medicine'],
    ],
    'orthopedics' => [
        'name'  => 'Orthopedics',
        'title' => 'Orthopedic Hospital in Rajahmundry | Fracture, Joint & Back Pain',
        'desc'  => 'Orthopedic care in Rajahmundry for fractures, arthritis, knee and back pain and sports injuries at Sri Sai Rama Hospital. 24/7 trauma care.',
        'short' => 'Treatment for fractures, arthritis, back pain, joint problems and sports injuries.',
        'intro' => 'The Orthopedics department at Sri Sai Rama Hospital treats bone, joint and muscle conditions. From fractures after an accident to long-standing knee pain, we use modern techniques that help patients across Rajahmundry and East Godavari recover faster and move freely again.',
        'conditions' => ['Fractures and dislocations', 'Knee pain and arthritis', 'Back and neck pain', 'Sports and ligament injuries', 'Frozen shoulder', 'Osteoporosis'],
        'care'  => ['24/7 trauma and fracture care', 'Plaster, splinting and surgery', 'Joint pain management', 'Physiotherapy guidance'],
        'faq'   => [
            ['Do you treat accident fractures at night?', 'Yes. Our emergency and trauma team is available 24 hours for fractures and injuries.'],
            ['Is surgery always needed for knee pain?', 'No. Many patients improve with medicines, exercises and lifestyle changes. Surgery is advised only when needed.'],
        ],
        'img' => 'orthopedics', 'related' => ['emergency-care', 'neurology', 'diagnostics'],
    ],
    'pulmonology' => [
        'name'  => 'Pulmonology',
        'title' => 'Chest & Lung Specialist in Rajahmundry | Asthma, COPD Treatment',
        'desc'  => 'Pulmonology care in Rajahmundry for asthma, bronchitis, COPD, pneumonia and breathing problems at Sri Sai Rama Hospital, East Godavari.',
        'short' => 'Specialised care for asthma, bronchitis, COPD and breathing disorders.',
        'intro' => 'The Pulmonology department at Sri Sai Rama Hospital cares for lung and respiratory conditions. Our doctors diagnose and treat asthma, bronchitis, COPD and other breathing problems, helping patients in Rajahmundry breathe easier and improve their quality of life.',
        'conditions' => ['Asthma and wheezing', 'Chronic cough and bronchitis', 'COPD', 'Pneumonia and chest infections', 'Allergies affecting breathing', 'Breathlessness on exertion'],
        'care'  => ['Respiratory assessment', 'Inhaler and nebuliser therapy', 'Oxygen support', 'Long-term lung care plans'],
        'faq'   => [
            ['How long should a cough last before I see a doctor?', 'A cough that lasts more than three weeks, or any cough with blood or breathlessness, should be checked.'],
            ['Can asthma be controlled?', 'Yes. With the right inhaler and regular review, most people with asthma live normal, active lives.'],
        ],
        'img' => null, 'related' => ['general-medicine', 'emergency-care', 'diagnostics'],
    ],
    'gynecology' => [
        'name'  => 'Obstetrics & Gynecology',
        'title' => 'Gynecology & Pregnancy Care in Rajahmundry | Women\'s Health',
        'desc'  => 'Obstetrics and gynecology in Rajahmundry: pregnancy care, delivery, period problems and women\'s health at Sri Sai Rama Hospital, East Godavari.',
        'short' => 'Pregnancy care, childbirth and treatment for women\'s health conditions.',
        'intro' => 'The Gynecology department at Sri Sai Rama Hospital provides complete care for women\'s health. Our specialists handle pregnancy, menstrual disorders, reproductive health and other gynecological issues, offering safe and personal care to women in Rajahmundry at every stage of life.',
        'conditions' => ['Antenatal (pregnancy) care', 'Normal and caesarean delivery', 'Irregular or painful periods', 'PCOS / PCOD', 'Infertility evaluation', 'Menopause care'],
        'care'  => ['Regular pregnancy checkups', 'Delivery and postnatal care', 'Gynecology consultation', 'Women\'s health screening'],
        'faq'   => [
            ['When should I start pregnancy checkups?', 'As soon as you know you are pregnant. Early visits help check the baby\'s growth and your health.'],
            ['Do you treat PCOS?', 'Yes. We combine medicines with diet and lifestyle advice to regulate cycles and manage symptoms.'],
        ],
        'img' => 'gynecology', 'related' => ['diagnostics', 'general-medicine', 'emergency-care'],
    ],
    'diagnostics' => [
        'name'  => 'Diagnostics & Laboratory',
        'title' => 'Diagnostic Centre & Lab in Rajahmundry | Blood Tests, ECG',
        'desc'  => 'Accurate blood tests, urine tests, ECG and health checkups in Rajahmundry at Sri Sai Rama Hospital lab. Full body checkup from ₹4,999.',
        'short' => 'Accurate blood tests, urine tests and medical investigations with timely reports.',
        'intro' => 'The Diagnostic & Laboratory department at Sri Sai Rama Hospital provides accurate tests that support the right treatment. We offer blood tests, urine tests and other investigations with reliable, timely reports for patients across Rajahmundry and East Godavari.',
        'conditions' => ['Complete blood count (CBC)', 'Blood sugar and HbA1c', 'Lipid, liver and kidney profiles', 'Thyroid tests', 'Urine analysis', 'ECG'],
        'care'  => ['In-house modern laboratory', 'Quick, accurate reports', 'Preventive health packages', 'Reports shared with your doctor'],
        'faq'   => [
            ['Do I need to fast for blood tests?', 'For sugar and cholesterol tests, fast for 10–12 hours. Water is allowed. Other tests usually need no fasting.'],
            ['Which checkup should I choose?', 'Basic (₹999) for routine screening, Cardiac (₹2,499) for heart risk, Complete Body (₹4,999) for a full review.'],
        ],
        'img' => 'diagnostics', 'related' => ['general-medicine', 'cardiology', 'gynecology'],
    ],
    'emergency-care' => [
        'name'  => '24/7 Emergency & Critical Care',
        'title' => '24 Hours Emergency Hospital in Rajahmundry | Critical Care',
        'desc'  => '24/7 emergency hospital in Rajahmundry for accidents, trauma, chest pain, stroke and critical care. Call {phone} — Sri Sai Rama Hospital.',
        'short' => 'Round-the-clock care for accidents, trauma and life-threatening conditions.',
        'intro' => 'The 24/7 Emergency & Critical Care department at Sri Sai Rama Hospital gives immediate medical attention for accidents, injuries and life-threatening conditions. Our team is available round the clock to deliver fast, efficient, lifesaving care for Rajahmundry and nearby towns when every second matters.',
        'conditions' => ['Road accidents and trauma', 'Chest pain and heart attack', 'Stroke', 'Breathing difficulty', 'Poisoning and snake bite', 'High fever and seizures'],
        'care'  => ['24 × 7 emergency doctors', 'Critical care monitoring', 'Rapid diagnostics', 'Specialist support on call'],
        'faq'   => [
            ['Is the emergency open on Sundays and holidays?', 'Yes. Emergency is open 24 hours a day, 7 days a week, including Sundays and holidays.'],
            ['What number should I call in an emergency?', 'Call {phone}. Keep the patient calm and bring any previous medical records if possible.'],
        ],
        'img' => null, 'related' => ['cardiology', 'neurology', 'orthopedics'],
    ],
];

const DOCTORS = [
    ['name' => 'Dr. Rajasekhar Reddy Ravuri', 'role' => 'MBBS, MD – General Medicine', 'img' => 'dr-rajasekhar-reddy',
     'bio' => 'A dedicated and compassionate physician committed to high-quality healthcare. With a focus on patient well-being and clinical excellence, he ensures every patient receives personal attention and advanced treatment in a caring environment.'],
];

const PACKAGES = [
    ['name' => 'Basic Health Checkup', 'price' => 999, 'tag' => 'Basic tests to keep your health on track.',
     'items' => ['General physician consultation', 'Blood pressure check', 'Basic blood tests', 'Health report']],
    ['name' => 'Cardiac Health Checkup', 'price' => 2499, 'tag' => 'Protect your heart with expert cardiac care.', 'featured' => true,
     'items' => ['Cardiologist consultation', 'ECG test', 'Blood sugar test', 'Cholesterol test', 'Heart health report']],
    ['name' => 'Complete Body Checkup', 'price' => 4999, 'tag' => 'Regular screening finds problems early.',
     'items' => ['Full body blood tests', 'Liver & kidney function tests', 'ECG', 'Doctor consultation', 'Detailed health report']],
];

// Shown when Google reviews are not configured. Real patient testimonials from the old site.
const TESTIMONIALS = [
    ['Amarnadh Reddy', 'Outstanding healthcare services with well-maintained facilities. The doctors are experienced and give clear guidance about treatment. The staff are polite, caring and attentive. I highly recommend this hospital.'],
    ['Pardhu Reddy', 'Good hygiene and a clean environment, which is essential for a hospital. The staff are helpful and welcoming. Coming to treatment, I would say, the best! Thank you Sri Sai Rama Hospital.'],
    ['Sandhya', 'I had a surgical procedure here and couldn\'t be more pleased with the results and care. The team took time to address my concerns and explain the process. I felt safe and well-informed.'],
    ['Karthikeya Reddy', 'A wonderful experience. The doctors are knowledgeable and patient while explaining treatment options. Nurses and staff are kind and always available. Excellent care overall.'],
];

const FAQS = [
    ['Is Sri Sai Rama Hospital open 24 hours?', 'Yes. Emergency and critical care run 24 × 7. OPD timings are Monday–Saturday 9 AM–9 PM and Sunday 10 AM–7 PM.'],
    ['How do I book an appointment?', 'Call {phone}, message us on WhatsApp, or use the appointment form. Our team confirms your slot quickly.'],
    ['Is the hospital NABH accredited?', 'Yes, Sri Sai Rama Hospital is a NABH accredited hospital, following national standards for patient safety and quality of care.'],
    ['Do you accept health insurance?', 'Yes. We work with {insurers}+ insurance providers. Call us with your policy details to check cashless eligibility.'],
    ['Do you offer online consultation?', 'Yes. We offer teleconsultation and remote patient monitoring. Message us on WhatsApp to set one up.'],
    ['Where is the hospital located?', 'We are on A.V. Apparao Road, Rajahmundry (Rajamahendravaram), East Godavari, Andhra Pradesh, and serve patients from across the district.'],
];
