<?php

/*
|--------------------------------------------------------------------------
| Clinic content
|--------------------------------------------------------------------------
| EVERYTHING HERE IS DUMMY DATA. Replace it with the real clinic's details,
| then set CLINIC_DEMO=false in .env. While demo mode is on, the site shows
| a "sample data" notice and asks search engines not to index the site.
|
| Rates appear on the site in English, Hindi and Marathi. Patients cannot be
| charged more than the amounts published here, so keep this list identical
| to the one displayed at reception and update 'rates_updated' and 'rates_effective' on change.
*/

return [
    'demo' => (bool) env('CLINIC_DEMO', true),

    'name' => 'Codezinr Clinic',
    'phone' => '+91 00000 00000',
    'email' => 'reception@example.com',
    'address' => ['Ground Floor, Sample Building', 'Example Road, Pune 411 000', 'Maharashtra'],

    // Keys are ISO weekdays: 1 = Monday ... 7 = Sunday.
    'hours' => [
        1 => '9:00 am – 8:00 pm',
        2 => '9:00 am – 8:00 pm',
        3 => '9:00 am – 8:00 pm',
        4 => '9:00 am – 8:00 pm',
        5 => '9:00 am – 8:00 pm',
        6 => '9:00 am – 2:00 pm',
        7 => null,
    ],

    'registration' => [
        'number' => 'SAMPLE-REG-0000',
        'type' => 'Provisional',
        'category' => 'Clinic (out-patient services only)',
        'system' => 'Allopathy',
        'owner' => 'Sample Owner Name',
        'authority' => 'Name of the local registering authority',
        'issued' => '1 January 2027',
        'valid_until' => '30 June 2027',
        // Put a scan in public/documents and give its path, e.g. 'documents/certificate.pdf'.
        'certificate_file' => null,
    ],

    'grievance_officer' => [
        'name' => 'Sample Officer Name',
        'role' => 'Patient grievance officer',
        'phone' => '+91 00000 00000',
        'email' => 'grievance@example.com',
        'acknowledge' => '2 working days',
        'resolve' => '15 working days',
    ],

    'doctors' => [
        'general' => [
            'name' => 'Dr. Sample One',
            'qualifications' => 'MBBS, MD (General Medicine)',
            'specialty' => 'General medicine',
            'council' => 'Maharashtra Medical Council',
            'registration' => 'SAMPLE-0001',
            'status' => 'Active',
            'days' => [1, 2, 3, 4, 5, 6],
            'time' => '9:00 am – 1:00 pm',
            'fee' => 'consult_specialist',
        ],
        'family' => [
            'name' => 'Dr. Sample Two',
            'qualifications' => 'MBBS',
            'specialty' => 'Family practice',
            'council' => 'Maharashtra Medical Council',
            'registration' => 'SAMPLE-0002',
            'status' => 'Active',
            'days' => [1, 2, 3, 4, 5],
            'time' => '4:00 pm – 8:00 pm',
            'fee' => 'consult_general',
        ],
        'child' => [
            'name' => 'Dr. Sample Three',
            'qualifications' => 'MBBS, MD (Paediatrics)',
            'specialty' => 'Child health',
            'council' => 'Maharashtra Medical Council',
            'registration' => 'SAMPLE-0003',
            'status' => 'Active',
            'days' => [2, 4, 6],
            'time' => '10:00 am – 1:00 pm',
            'fee' => 'consult_specialist',
        ],
    ],

    'services' => [
        ['name' => 'General consultation', 'text' => 'Fever, infections, stomach complaints, aches and other everyday illness.', 'rate' => 'consult_general'],
        ['name' => 'Diabetes and blood pressure', 'text' => 'Diagnosis, medicine review and scheduled follow-up for long-term conditions.', 'rate' => 'consult_specialist'],
        ['name' => 'Child health', 'text' => 'Growth checks, childhood illness and advice on the immunisation schedule.', 'rate' => 'consult_specialist'],
        ['name' => 'Wound care', 'text' => 'Cleaning, dressing and removal of stitches.', 'rate' => 'dressing'],
        ['name' => 'ECG', 'text' => 'A resting 12-lead heart tracing, read by the doctor on duty.', 'rate' => 'ecg'],
        ['name' => 'Blood tests', 'text' => 'Samples are collected here. You may use any laboratory you prefer.', 'rate' => 'cbc'],
    ],

    'rates_updated' => '26 December 2026',
    'rates_effective' => '1 January 2027',

    'rates' => [
        'consultation' => [
            'title' => ['en' => 'Consultations', 'hi' => 'परामर्श', 'mr' => 'सल्लामसलत'],
            'items' => [
                'consult_general' => ['amount' => 300, 'en' => 'General consultation', 'hi' => 'सामान्य परामर्श', 'mr' => 'सर्वसाधारण तपासणी'],
                'consult_specialist' => ['amount' => 600, 'en' => 'Specialist consultation', 'hi' => 'विशेषज्ञ परामर्श', 'mr' => 'तज्ज्ञ डॉक्टरांची तपासणी'],
                'follow_up' => ['amount' => 200, 'en' => 'Follow-up within 7 days', 'hi' => '7 दिनों के भीतर पुनः जाँच', 'mr' => '7 दिवसांच्या आत फेरतपासणी'],
            ],
        ],
        'procedures' => [
            'title' => ['en' => 'Procedures', 'hi' => 'प्रक्रियाएँ', 'mr' => 'उपचार प्रक्रिया'],
            'items' => [
                'dressing' => ['amount' => 250, 'en' => 'Wound dressing', 'hi' => 'घाव की पट्टी', 'mr' => 'जखमेची मलमपट्टी'],
                'suture_removal' => ['amount' => 300, 'en' => 'Removal of stitches', 'hi' => 'टाँके निकालना', 'mr' => 'टाके काढणे'],
                'injection' => ['amount' => 100, 'en' => 'Giving an injection (medicine extra)', 'hi' => 'इंजेक्शन लगाना (दवा का शुल्क अलग)', 'mr' => 'इंजेक्शन देणे (औषधाचे शुल्क वेगळे)'],
                'nebulisation' => ['amount' => 200, 'en' => 'Nebulisation', 'hi' => 'नेबुलाइज़ेशन', 'mr' => 'नेब्युलायझेशन'],
            ],
        ],
        'investigations' => [
            'title' => ['en' => 'Tests', 'hi' => 'जाँच', 'mr' => 'चाचण्या'],
            'items' => [
                'ecg' => ['amount' => 350, 'en' => 'ECG', 'hi' => 'ईसीजी', 'mr' => 'ईसीजी'],
                'sugar' => ['amount' => 80, 'en' => 'Blood sugar (finger prick)', 'hi' => 'रक्त शर्करा (उँगली से)', 'mr' => 'रक्तातील साखर (बोटातून)'],
                'cbc' => ['amount' => 350, 'en' => 'Complete blood count', 'hi' => 'संपूर्ण रक्त गणना (सीबीसी)', 'mr' => 'संपूर्ण रक्त गणना (सीबीसी)'],
                'hba1c' => ['amount' => 500, 'en' => 'HbA1c', 'hi' => 'एचबीए1सी', 'mr' => 'एचबीए1सी'],
            ],
        ],
        'facilities' => [
            'title' => ['en' => 'Facilities and documents', 'hi' => 'सुविधाएँ और दस्तावेज़', 'mr' => 'सुविधा आणि कागदपत्रे'],
            'items' => [
                'observation' => ['amount' => 400, 'en' => 'Observation bed, per hour', 'hi' => 'निगरानी बिस्तर, प्रति घंटा', 'mr' => 'निरीक्षण खाट, प्रति तास'],
                'certificate' => ['amount' => 200, 'en' => 'Medical certificate', 'hi' => 'चिकित्सा प्रमाणपत्र', 'mr' => 'वैद्यकीय प्रमाणपत्र'],
            ],
        ],
    ],

    'rates_text' => [
        'en' => ['title' => 'Treatment charges', 'item' => 'Service', 'amount' => 'Charge', 'effective' => 'In effect from', 'note' => 'The listed charges are the most you’ll pay for each item. If you need additional care, we’ll give you a written estimate and ask for your consent first, except in an emergency. You’ll receive an itemised bill.'],
        'hi' => ['title' => 'दरें और शुल्क', 'item' => 'सेवा', 'amount' => 'शुल्क', 'effective' => 'लागू होने की तिथि', 'note' => 'आपसे इन दरों से अधिक शुल्क नहीं लिया जाएगा। यदि आपकी स्थिति के कारण कुछ अतिरिक्त आवश्यक हो, तो आपातकाल को छोड़कर, हम पहले लिखित अनुमान देंगे और आपकी सहमति लेंगे। आपको मदवार बिल दिया जाएगा।'],
        'mr' => ['title' => 'दर आणि शुल्क', 'item' => 'सेवा', 'amount' => 'शुल्क', 'effective' => 'लागू दिनांक', 'note' => 'तुमच्याकडून या दरांपेक्षा जास्त शुल्क घेतले जाणार नाही. तुमच्या प्रकृतीमुळे काही अतिरिक्त आवश्यक असल्यास, आपत्कालीन परिस्थिती वगळता, आम्ही आधी लेखी अंदाजपत्रक देऊ आणि तुमची संमती घेऊ. तुम्हाला बाबनिहाय बिल दिले जाईल.'],
    ],

    'rates_ui' => [
        'en' => [
            'description' => 'Consultations, procedures, tests and facilities.',
            'language' => 'Language',
            'contents' => 'Jump to a category',
            'print' => 'Print',
            'download' => 'Download CSV',
            'search' => 'Find a charge',
            'placeholder' => 'Search services, e.g. ECG',
            'category' => 'Category',
            'all' => 'All categories',
            'result' => 'Services shown: :count',
            'empty' => 'No services match your search.',
            'reset' => 'Clear filters',
            'demo' => 'Illustrative prices',
            'updated' => 'Last updated',
            'billing' => 'Estimates and bills',
            'billing_link' => 'Read about estimates and billing',
        ],
        'hi' => [
            'description' => 'परामर्श, प्रक्रियाओं, जाँच और सुविधाओं के शुल्क।',
            'language' => 'भाषा',
            'contents' => 'शुल्क की श्रेणियाँ',
            'print' => 'प्रिंट करें',
            'download' => 'CSV डाउनलोड करें',
            'search' => 'शुल्क खोजें',
            'placeholder' => 'सेवा खोजें, जैसे ईसीजी',
            'category' => 'श्रेणी',
            'all' => 'सभी श्रेणियाँ',
            'result' => 'दिखाई गई सेवाएँ: :count',
            'empty' => 'आपकी खोज से कोई सेवा नहीं मिली।',
            'reset' => 'फ़िल्टर हटाएँ',
            'demo' => 'उदाहरण के शुल्क',
            'updated' => 'पिछला अपडेट',
            'billing' => 'लागत का अनुमान और बिल',
            'billing_link' => 'अनुमान और बिल के बारे में पढ़ें (अंग्रेज़ी में)',
        ],
        'mr' => [
            'description' => 'सल्ला, प्रक्रिया, तपासण्या आणि सुविधांचे शुल्क.',
            'language' => 'भाषा',
            'contents' => 'शुल्काचे गट',
            'print' => 'छापा',
            'download' => 'CSV डाउनलोड करा',
            'search' => 'शुल्क शोधा',
            'placeholder' => 'सेवा शोधा, उदा. ईसीजी',
            'category' => 'गट',
            'all' => 'सर्व गट',
            'result' => 'दिसणाऱ्या सेवा: :count',
            'empty' => 'तुमच्या शोधाशी जुळणारी सेवा सापडली नाही.',
            'reset' => 'फिल्टर काढा',
            'demo' => 'नमुना शुल्क',
            'updated' => 'शेवटचे अद्यतन',
            'billing' => 'खर्चाचा अंदाज आणि बिल',
            'billing_link' => 'अंदाज आणि बिलाबद्दल वाचा (इंग्रजीत)',
        ],
    ],

    // Plain-language wording of section 13(1)(a)-(k) as reported by the Joint Committee.
    'rights_text' => [
        'en' => ['title' => 'Charter of patients’ rights', 'intro' => 'Every patient at this clinic has the right to:'],
        'hi' => ['title' => 'रोगी अधिकार सनद', 'intro' => 'इस क्लिनिक में प्रत्येक रोगी को ये अधिकार हैं:'],
        'mr' => ['title' => 'रुग्ण हक्क सनद', 'intro' => 'या क्लिनिकमधील प्रत्येक रुग्णाला पुढील हक्क आहेत:'],
    ],
    'rights' => [
        ['en' => 'Know the nature of your illness, the provisional diagnosis, the proposed tests and treatment, and the estimated cost, which may be revised as treatment progresses.', 'hi' => 'अपनी बीमारी का स्वरूप, प्रारंभिक निदान, प्रस्तावित जाँच व उपचार और अनुमानित खर्च जानना; उपचार के दौरान यह अनुमान बदल सकता है।', 'mr' => 'आजाराचे स्वरूप, प्राथमिक निदान, प्रस्तावित तपासण्या व उपचार आणि अंदाजे खर्च जाणून घेणे; उपचारादरम्यान हा अंदाज बदलू शकतो.'],
        ['en' => 'See your medical records and case papers, and get copies of them.', 'hi' => 'अपने चिकित्सा अभिलेख और केस पेपर देखना तथा उनकी प्रतियाँ पाना।', 'mr' => 'आपल्या वैद्यकीय नोंदी व केस पेपर पाहणे आणि त्यांच्या प्रती मिळवणे.'],
        ['en' => 'Give or refuse informed consent before any test or procedure, except when treatment is needed at once to save life and consent cannot be obtained.', 'hi' => 'किसी भी जाँच या प्रक्रिया से पहले सोच-समझकर सहमति देना या मना करना; सिवाय तब जब जीवन बचाने के लिए तुरंत उपचार आवश्यक हो और सहमति लेना संभव न हो।', 'mr' => 'कोणत्याही तपासणी किंवा प्रक्रियेपूर्वी माहितीपूर्ण संमती देणे किंवा नाकारणे; मात्र जीव वाचवण्यासाठी तातडीचे उपचार आवश्यक असून संमती घेणे शक्य नसल्यास अपवाद.'],
        ['en' => 'Seek a second opinion from another expert medical practitioner.', 'hi' => 'किसी अन्य विशेषज्ञ चिकित्सक से दूसरी राय लेना।', 'mr' => 'दुसऱ्या तज्ज्ञ डॉक्टरांचे मत घेणे.'],
        ['en' => 'Privacy, confidentiality and dignity during treatment, subject to any disclosure the law requires.', 'hi' => 'उपचार के दौरान निजता, गोपनीयता और मानवीय गरिमा; कानून द्वारा आवश्यक प्रकटीकरण के अधीन।', 'mr' => 'उपचारादरम्यान खाजगीपणा, गोपनीयता आणि मानवी प्रतिष्ठा; कायद्याने आवश्यक असलेल्या माहितीच्या अधीन राहून.'],
        ['en' => 'Equal treatment, whatever your religion, race, caste, sex, place of birth, language, disability, gender identity or health status, including HIV status.', 'hi' => 'धर्म, नस्ल, जाति, लिंग, जन्मस्थान, भाषा, दिव्यांगता, लैंगिक पहचान या एचआईवी सहित स्वास्थ्य स्थिति के आधार पर भेदभाव के बिना समान उपचार।', 'mr' => 'धर्म, वंश, जात, लिंग, जन्मस्थान, भाषा, दिव्यांगत्व, लिंगओळख किंवा एचआयव्हीसह आरोग्यस्थिती यांवरून भेदभाव न होता समान उपचार.'],
        ['en' => 'Be told the rates and receive an itemised bill.', 'hi' => 'दरों की जानकारी और मदवार बिल पाना।', 'mr' => 'दरांची माहिती आणि बाबनिहाय बिल मिळणे.'],
        ['en' => 'Receive a discharge card.', 'hi' => 'डिस्चार्ज कार्ड पाना।', 'mr' => 'डिस्चार्ज कार्ड मिळणे.'],
        ['en' => 'Record a complaint in the clinic’s complaint register.', 'hi' => 'क्लिनिक की शिकायत पंजी में शिकायत दर्ज कराना।', 'mr' => 'क्लिनिकच्या तक्रार नोंदवहीत तक्रार नोंदवणे.'],
        ['en' => 'Choose an alternative system of medicine.', 'hi' => 'वैकल्पिक चिकित्सा पद्धति चुनना।', 'mr' => 'पर्यायी वैद्यकीय पद्धती निवडणे.'],
        ['en' => 'Choose where you buy medicines and have tests done.', 'hi' => 'दवाएँ कहाँ से लेनी हैं और जाँच कहाँ करानी है, यह चुनना।', 'mr' => 'औषधे कोठून घ्यायची आणि चाचण्या कोठे करायच्या हे निवडणे.'],
    ],
];
