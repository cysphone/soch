<?php
// Doctor Data
$doctors = [
    'utsav' => [
        'name' => 'Dr. Utsav Bansal',
        'role' => 'Director - SOCH Eye Care',
        'qualification' => 'MBBS, DOMS',
        'image' => 'assets/images/IMG_2441.PNG',
        'bio' => 'Dr. Utsav Bansal is the Director of SOCH Eye Care. With his extensive experience and dedication, he leads the team in providing top-notch eye care services.',
        'social' => ['facebook' => '#', 'twitter' => '#', 'instagram' => '#']
    ],
    'vinita' => [
        'name' => 'Dr. Vinita Arora',
        'role' => 'Senior Eye Surgeon',
        'qualification' => 'MBBS, DOMS, DNB',
        'image' => 'assets/images/IMG_2442.PNG',
        'bio' => 'Dr. Vinita Arora is a Senior Eye Surgeon known for her precision and patient-centric approach. She has performed numerous successful surgeries.',
        'social' => ['facebook' => '#', 'twitter' => '#', 'instagram' => '#']
    ],
    'chaudhary' => [
        'name' => 'Dr. S.P. Chaudhary',
        'role' => 'Consultant Ophthalmologist',
        'qualification' => 'MBBS, MS (MAMC New Delhi), FMRF',
        'image' => 'assets/images/IMG_2443.PNG',
        'bio' => 'Dr. S.P. Chaudhary is a Uveitis Specialist and Consultant Ophthalmologist. He brings advanced expertise from MAMC and FMRF.',
        'social' => ['facebook' => '#', 'twitter' => '#', 'instagram' => '#']
    ],
    'nupur' => [
        'name' => 'Dr. Nupur Gupta',
        'role' => 'Ophthalmologist',
        'qualification' => 'Vision Correction Expert',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.22 PM.jpeg',
        'bio' => 'Dr. Nupur Gupta is a dedicated Ophthalmologist at Soch Eye Care, specializing in vision correction and general eye health.',
        'social' => ['facebook' => '#', 'twitter' => '#', 'instagram' => '#']
    ]
];

// Service Data
$services = [
    'checkup' => [
        'title' => 'Comprehensive Eye Checkup',
        'subtitle' => 'Complete Evaluation for Clear and Healthy Vision',
        'description' => 'A detailed eye examination to assess visual clarity, detect early eye diseases, and evaluate overall eye health.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.55.11 PM.jpeg',
        'overview' => 'Our comprehensive eye checkup includes multiple diagnostic tests to measure vision accuracy, screen for eye diseases, and analyze eye structures. These examinations help identify potential problems early and allow doctors to recommend personalized treatment or preventive care.',
        'features' => [
            'Vision testing for distance and near sight',
            'Refraction test for accurate glasses prescription',
            'Eye pressure measurement for glaucoma screening',
            'Retina examination for internal eye health',
            'Cornea and lens evaluation',
            'Doctor consultation and treatment guidance'
        ],
        'price' => '899',
        'faqs' => [
            ['q' => 'How often should I get an eye checkup?', 'a' => 'We recommend a comprehensive eye exam every 1-2 years, or more frequently if you have existing eye conditions or are over 60.'],
            ['q' => 'Is the eye checkup painful?', 'a' => 'No, the entire process is painless. Some tests may involve mild bright lights or air puffs, but they are not painful.'],
            ['q' => 'How long does the checkup take?', 'a' => 'A complete comprehensive checkup usually takes between 30 to 45 minutes.']
        ]
    ],
    'cataract' => [
        'title' => 'MICS & Femto Cataract Surgery',
        'subtitle' => 'Advanced Bladeless Cataract Removal',
        'description' => 'State-of-the-art cataract surgery using Femto-Laser technology and Micro Incision techniques (MICS) for precision and safety.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.55.12 PM.jpeg',
        'overview' => 'Cataract surgery is a safe and effective procedure to replace the cloudy lens of your eye with a clear artificial lens (IOL). We use the latest MICS and Femto-Laser technology to ensure minimal incision, faster healing, and best visual outcomes.',
        'features' => [
            'Bladeless Femto-Laser Precision',
            'Micro-Incision (1.8mm - 2.2mm)',
            'Premium IOL Options (Multifocal, Toric)',
            'No Stitch, No Pain, No Injection',
            'Quick Recovery (Back to normal in days)',
            'Performed by Senior Surgeons'
        ],
        'price' => 'Starting from ₹25,000',
        'faqs' => [
            ['q' => 'Is cataract surgery painful?', 'a' => 'No, it is performed under local anesthesia (eye drops), so you will not feel any pain during the procedure.'],
            ['q' => 'How long does the surgery take?', 'a' => 'The actual procedure typically takes about 10-15 minutes per eye.'],
            ['q' => 'When can I resume normal activities?', 'a' => 'Most patients can resume normal daily activities like watching TV and walking within 2-3 days, with full recovery in a few weeks.']
        ]
    ],
    'icl' => [
        'title' => 'ICL Surgery',
        'subtitle' => 'Implantable Collamer Lens',
        'description' => 'Permanent vision correction for high spectacle powers where LASIK is not suitable.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.55.13 PM.jpeg',
        'overview' => 'ICL (Implantable Collamer Lens) is a revolutionary vision correction procedure for patients with high myopia or hyperopia. It involves implanting a biocompatible lens inside the eye, working with your natural eye to provide high-definition vision.',
        'features' => [
            'Ideal for High Powers (-8D to -20D)',
            'Reversible Procedure',
            'Biocompatible Material',
            'UV Protection',
            'Excellent Night Vision',
            'Preserves Corneal Integrity'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'Is the IOL visible to others?', 'a' => 'No, the ICL is positioned behind the iris (the colored part of the eye), so it is invisible to others.'],
            ['q' => 'Can I feel the lens in my eye?', 'a' => 'No, the lens is made of advanced collagen material that is fully biocompatible, and you will not feel it at all.'],
            ['q' => 'Is ICL reversible?', 'a' => 'Yes, unlike LASIK which permanently alters the cornea, ICL can be removed or replaced if necessary.']
        ]
    ],
    'lasik' => [
        'title' => 'LASIK & Contoura Vision',
        'subtitle' => 'Spectacle Removal Surgery',
        'description' => 'State-of-the-art laser vision correction including Contoura LASIK and Wavelight technology for 20/20 vision.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.55.14 PM.jpeg',
        'overview' => 'We offer the most advanced laser specs removal surgeries, including Contoura Vision, which maps 22,000 points on the cornea for personalized treatment. Say goodbye to glasses and contacts with a quick, painless procedure.',
        'features' => [
            'Contoura Vision (Topography-Guided)',
            'Blade-Free Femto LASIK',
            'Wavelight Technology',
            'Customized Ablation Profile',
            'Quick Recovery (24-48 hours)',
            'Freedom from Glasses & Contacts'
        ],
        'price' => 'Starting from ₹40,000',
        'faqs' => [
            ['q' => 'Am I a candidate for LASIK?', 'a' => 'Candidates generally need stable vision prescription for at least a year and healthy corneas. We offer a pre-LASIK assessment to confirm eligibility.'],
            ['q' => 'Does LASIK hurt?', 'a' => 'Anesthetic drops are used to numb the eye, so most patients report only mild pressure, not pain.'],
            ['q' => 'How soon will I see clearly?', 'a' => 'Visual recovery is very rapid. Many patients notice improved vision immediately, with significantly clear vision by the next morning.']
        ]
    ],
    'pterygium' => [
        'title' => 'Pterygium Excision Surgery',
        'subtitle' => 'Restoring Clear Vision',
        'description' => 'Surgical removal of Pterygium (fleshy growth) using autograft techniques to prevent recurrence.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.17 PM.jpeg',
        'overview' => 'Pterygium is a pinkish, triangular tissue growth on the cornea that can obstruct vision. Our excision surgery with conjunctival autograft ensures complete removal and significantly reduces the chance of recurrence, restoring cosmetic appearance and vision.',
        'features' => [
            'Conjunctival Autograft Technique',
            'Fibrin Glue (No Stitch Surgery)',
            'Minimal Discomfort',
            'Low Recurrence Rate',
            'Cosmetic Improvement',
            'Day Care Procedure'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'What causes Pterygium?', 'a' => 'Significant factors include prolonged exposure to UV light (sunlight), dust, and wind.'],
            ['q' => 'Will it grow back after surgery?', 'a' => 'We use the latest autograft technique with fibrin glue, which lowers the recurrence rate to less than 5%.'],
            ['q' => 'How long is the surgery?', 'a' => 'The procedure typically takes about 20-30 minutes and you can go home the same day.']
        ]
    ],
    'retina' => [
        'title' => 'Retinal Detachment Surgery',
        'subtitle' => 'Emergency Vision Rescue',
        'description' => 'Surgical intervention to repair detached retinas and prevent permanent blindness.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.18 PM.jpeg',
        'overview' => 'Retinal detachment is a medical emergency. Our vitreoretinal surgeons use advanced techniques like Vitrectomy, Scleral Buckling, or Pneumatic Retinopexy to reattach the retina and preserve your vision.',
        'features' => [
            'Advanced Vitrectomy Systems',
            '24/7 Emergency Availability',
            'Laser Barrage',
            'Silicone Oil/Gas Tamponade',
            'Expert Retinal Surgeons',
            'Comprehensive Post-Op Care'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'What are the warning signs of retinal detachment?', 'a' => 'Sudden onset of floaters, flashes of light, or a curtain-like shadow appearing across your vision.'],
            ['q' => 'Is surgery always necessary?', 'a' => 'In most cases of detachment, surgery is required to reattach the retina and prevent permanent vision loss.'],
            ['q' => 'What is the recovery position?', 'a' => 'If a gas or oil bubble is used, you may need to maintain a face-down position for a few days to help the retina heal in place.']
        ]
    ],
    'diabetic' => [
        'title' => 'Diabetic Retinopathy Clinic',
        'subtitle' => 'Protecting Vision from Diabetes',
        'description' => 'Specialized screening and treatment (Laser/Injections) for diabetes-related eye complications.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.19 PM.jpeg',
        'overview' => 'Diabetes can severely affect the eyes, leading to Diabetic Retinopathy. Our clinic offers comprehensive management including regular screening, Green Laser Photocoagulation, and Anti-VEGF Intravitreal Injections to prevent vision loss.',
        'features' => [
            'Regular Fundus Screening',
            'OCT Imaging',
            'Green Laser Treatment',
            'Anti-VEGF Injections (Lucentis/Eylea)',
            'Control of Macular Edema',
            'Collaborative Care with Diabetologists'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'How often should diabetics have eye exams?', 'a' => 'At least once a year, or more frequently if signs of retinopathy are detected.'],
            ['q' => 'Can vision loss from diabetes be reversed?', 'a' => 'Treatment can often stop or slow progression and improve vision if caught early, but advanced damage may be permanent.'],
            ['q' => 'Are injections into the eye painful?', 'a' => 'The eye is numbed with drops before the injection, so most patients feel only minor pressure, not pain.']
        ]
    ],
    'dryeye' => [
        'title' => 'Dry Eye Clinic',
        'subtitle' => 'Relief from Irritation',
        'description' => 'Comprehensive diagnosis and management of dry eye syndrome for lasting comfort.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.20 PM.jpeg',
        'overview' => 'Dry Eye Syndrome can cause discomfort, redness, and blurred vision. We analyze the root cause using advanced diagnostic tools and offer treatments ranging from lubricants and punctal plugs to IPL therapy for Meibomian Gland Dysfunction.',
        'features' => [
            'Tear Film Osmolarity Test',
            'Meibography',
            'IPL Therapy',
            'Punctal Plugs',
            'Specialized Lubricants',
            'Lifestyle Counseling'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'What are common symptoms of dry eye?', 'a' => 'Stinging, burning, redness, scratchiness, and occasional blurred vision.'],
            ['q' => 'Is dry eye curable?', 'a' => 'It is often a chronic condition, but it can be effectively managed to maintain comfort and eye health.'],
            ['q' => 'Does screen time cause dry eyes?', 'a' => 'Yes, reduced blinking during screen use is a major cause. We can recommend habits to help.']
        ]
    ],
    'botox' => [
        'title' => 'Botox Injections',
        'subtitle' => 'Therapeutic & Aesthetic',
        'description' => 'Treatments for blepharospasm and facial rejuvenation.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.21 PM.jpeg',
        'overview' => 'We offer Botox injections for both functional eye conditions like Blepharospasm (uncontrollable blinking) and cosmetic enhancements to reduce crow\'s feet and frown lines specifically around the eyes.',
        'features' => [
            'Treatment for Blepharospasm',
            'Hemifacial Spasm Relief',
            'Crow\'s Feet Reduction',
            'Brow Positioning',
            'Safe & Minimally Invasive',
            'Administered by Experts'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'How long does Botox last?', 'a' => 'Effects typically last between 3 to 6 months, after which repeat treatment is needed.'],
            ['q' => 'Is it safe for the eyes?', 'a' => 'When administered by a trained ophthalmologist, it is very safe and highly effective for eyelid spasms.'],
            ['q' => 'Is there any downtime?', 'a' => 'There is virtually no downtime. You can resume most normal activities immediately after the procedure.']
        ]
    ],
    'fillers' => [
        'title' => 'Eyelid Aesthetic Fillers',
        'subtitle' => 'restore Youthful Eyes',
        'description' => 'Non-surgical enhancements to reduce hollows and rejuvenate the under-eye area.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.22 PM.jpeg',
        'overview' => 'Tear trough fillers effectively treat under-eye hollows and dark circles, giving you a refreshed and rested look instantly without surgery. We use high-quality hyaluronic acid fillers for safe, natural-looking results.',
        'features' => [
            'Tear Trough Correction',
            'Dark Circle Reduction',
            'Instant Results',
            'Hyaluronic Acid Fillers',
            'Minimal Downtime',
            'Natural Look'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'How long do under-eye fillers last?', 'a' => 'They typically last between 9 months to 1 year, depending on the product and individual metabolism.'],
            ['q' => 'Is it painful?', 'a' => 'We use numbing cream and fillers containing lidocaine to ensure the procedure is comfortable.'],
            ['q' => 'Will I look unnatural?', 'a' => 'Our goal is subtle, natural rejuvenation. We avoid over-filling to keep you looking like yourself, just more rested.']
        ]
    ],
    'browlift' => [
        'title' => 'Brow Lift Surgery',
        'subtitle' => 'Elevate Your Look',
        'description' => 'Surgical correction for drooping brows to improve vision and aesthetics.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.23 PM.jpeg',
        'overview' => 'A brow lift, or forehead lift, corrects drooping eyebrows that may impair vision or create a tired appearance. This procedure restores a more youthful and alert expression while improving the superior visual field.',
        'features' => [
            'Direct Brow Lift',
            'Endoscopic Options',
            'Visual Field Improvement',
            'Symmetrical Results',
            'Long-lasting Outcome',
            'Combined with Blepharoplasty'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'Who is a good candidate for a brow lift?', 'a' => 'Individuals with sagging brows that obstruct vision or those seeking to reverse signs of aging in the forehead area.'],
            ['q' => 'How long is recovery?', 'a' => 'Swelling and bruising usually subside within 10-14 days.'],
            ['q' => 'Will the scars be visible?', 'a' => 'Incisions are strategically placed within the hairline or natural creases to minimize visible scarring.']
        ]
    ],
    'squint' => [
        'title' => 'Squint Surgery',
        'subtitle' => 'Aligning Vision',
        'description' => 'Corrective surgery for Strabismus to align the eyes and improve depth perception.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.24 PM.jpeg',
        'overview' => 'Squint (Strabismus) surgery involves tightening or loosening specific eye muscles to change the eye position. This aligns the eyes, improving cosmetic appearance and, in some cases, restoring binocular vision and depth perception.',
        'features' => [
            'Pediatric & Adult Squint',
            'Muscle Recession/Resection',
            'Adjustable Sutures',
            'Cosmetic Alignment',
            'Functional Improvement',
            'Day Care Surgery'
        ],
        'price' => 'Consult for Pricing',
        'faqs' => [
            ['q' => 'What is the best age for squint surgery?', 'a' => 'It can be done at any age, but early intervention in children is often recommended for better visual development.'],
            ['q' => 'Is there a risk of double vision?', 'a' => 'In adults, transient double vision can occur but usually resolves. We test for this risk pre-operatively.'],
            ['q' => 'Is it cosmetic only?', 'a' => 'While it improves appearance, it also helps in restoring binocular single vision and depth perception significantly.']
        ]
    ],
    'ai' => [
        'title' => 'AI-Based Investigations',
        'subtitle' => 'Future of Precision Diagnosis',
        'description' => 'Advanced imaging powered by AI for early and accurate detection of eye diseases.',
        'image' => 'assets/images/WhatsApp Image 2026-02-02 at 5.58.25 PM.jpeg',
        'overview' => 'We leverage the power of Artificial Intelligence in diagnostic imaging. AI algorithms analyze retinal scans and OCT images to detect early signs of Glaucoma, Diabetic Retinopathy, and Age-Related Macular Degeneration with unmatched accuracy.',
        'features' => [
            'Early Disease Detection',
            'AI-Analysis of Retinal Scans',
            'Glaucoma Progression Analysis',
            'Automated Screening',
            '3D Imaging',
            'High Diagnostic Accuracy'
        ],
        'price' => '899',
        'faqs' => [
            ['q' => 'How does AI help in eye exams?', 'a' => 'AI can detect minute patterns in retinal scans that may be missed by the human eye, identifying diseases years before symptoms appear.'],
            ['q' => 'Is it expensive?', 'a' => 'No, we integrate it into our standard advanced diagnostic packages to ensure everyone gets the best care.'],
            ['q' => 'Is it reliable?', 'a' => 'Yes, our AI systems are clinically validated and used in conjunction with our expert doctors\' diagnosis for double confirmation.']
        ]
    ]
];
?>