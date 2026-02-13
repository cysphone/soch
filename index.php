<?php include 'includes/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-bg-overlay"></div>
        <div class="container hero-content">
            <span class="hero-subtitle">Welcome to Soch Eye Care</span>
            <h1 class="hero-title">Better Vision Through <br> <span class="highlight">Better Care</span></h1>
            <p class="hero-description">
                Trusted eye experts dedicated to you. We help patients clearly understand their eye health while
                ensuring safe, comfortable, and transparent treatment procedures.
            </p>
            <div class="hero-btns">
                <a href="appointment.php" class="btn btn-primary">Book Consultation</a>
                <a href="#services" class="btn btn-outline">Explore Services</a>
            </div>
        </div>

        <!-- Floating Stats Card -->
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-number">15k+</span>
                <span class="stat-label">Happy Patients</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">10+</span>
                <span class="stat-label">Expert Doctors</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Emergency Care</span>
            </div>
        </div>
    </section>

    <!-- Features / Why Choose Us -->
    <section class="features section-padding">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">Why Choose Us</span>
                <h2 class="section-title">Experience the Difference</h2>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <h3>Certified Specialists</h3>
                    <p>Highly qualified optometrists and surgeons dedicated to your eye health.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-microscope"></i></div>
                    <h3>Modern Technology</h3>
                    <p>Advanced diagnostic and surgical equipment for precise treatments.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                    <h3>Patient Focused</h3>
                    <p>Personalized care plans designed for your specific vision needs and lifestyle.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-hospital-user"></i></div>
                    <h3>Emergency Care</h3>
                    <p>Immediate attention for sudden vision issues or eye injuries.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about section-padding bg-light">
        <div class="container about-container">
            <div class="about-img-col">
                <div class="about-img-wrapper">
                    <!-- Using one of the provided images for About section -->
                    <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.20 PM (1).jpeg"
                        alt="Soch Eye Care Facility" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>
            <div class="about-text-col">
                <span class="section-subtitle">About Soch Eye Care</span>
                <h2 class="section-title">Providing Trusted Eye Care Services</h2>
                <p>Soch Eye Care is dedicated to delivering high-quality eye care through advanced diagnostic
                    methods, experienced specialists, and personalized treatment approaches.</p>
                <p>We are not just a clinic; we are a partner in your vision journey. From routine checkups to
                    complex surgeries, our goal is to enhance your quality of life through better sight.</p>
                <ul class="about-list">
                    <li><i class="fa-solid fa-check-circle"></i> Successful Eye Exams</li>
                    <li><i class="fa-solid fa-check-circle"></i> Contact Lens Fittings</li>
                    <li><i class="fa-solid fa-check-circle"></i> Advanced Surgical Center</li>
                </ul>
                <a href="doctors.php" class="btn btn-primary">Meet Our Team</a>
            </div>
        </div>
    </section>

    <!-- Services Section (ALL 13 SERVICES) -->
    <section id="services" class="services section-padding">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">Our Expertise</span>
                <h2 class="section-title">Comprehensive Eye Care Solutions</h2>
                <p class="section-desc">We offer a full spectrum of eye care services, ensuring every aspect of your
                    vision is covered.</p>
            </div>

            <div class="services-grid">
                <?php
                include_once 'includes/data.php';
                foreach ($services as $id => $svc):
                    ?>
                    <div class="service-card">
                        <div class="service-img">
                            <img src="<?php echo $svc['image']; ?>" alt="<?php echo $svc['title']; ?>">
                        </div>
                        <div class="service-content">
                            <h3><?php echo $svc['title']; ?></h3>
                            <p><?php echo $svc['subtitle']; ?></p>
                            <a href="service-detail.php?id=<?php echo $id; ?>" class="read-more">Learn More <i
                                    class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Modern CTA Section (Exact Reference) -->
    <section class="cta-modern">
        <div class="container">
            <div class="cta-modern-container">
                <div class="cta-text-side">
                    <h2>Get the Right Eye Care<br>When You Need It</h2>

                    <div class="cta-feature">
                        <div class="cta-feature-icon"><i class="fa-solid fa-check"></i></div>
                        <span class="cta-feature-text">Professional treatment for sudden vision issues, infections, or
                            eye injuries.</span>
                    </div>

                    <div class="cta-divider"></div>

                    <p class="cta-desc">Our specialists provide immediate diagnosis and treatment to protect your
                        eyesight. Early consultation prevents complications.</p>

                    <a href="appointment.php" class="cta-btn-modern">Book Free Checkup</a>
                </div>

                <div class="cta-image-side">
                    <!-- Decorative Badges -->
                    <div class="cta-floating-badge"><i class="fa-regular fa-eye" style="color:white;"></i></div>
                    <div class="cta-dark-badge"><i class="fa-regular fa-comment-dots"></i></div>

                    <!-- Doctor Image -->
                    <img src="assets/images/cta-img.webp" alt="Doctor Thumbs Up" class="cta-img-main">

                    <!-- Floating Support Text -->
                    <div class="cta-support-box">
                        <span class="cta-support-label">Call for Quick Support</span>
                        <div class="cta-support-number">
                            <i class="fa-solid fa-phone-volume"></i> +91 99109 29521
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section class="tech-section section-padding bg-light">
        <div class="container">
            <div class="about-container">
                <div class="about-text-col">
                    <span class="section-subtitle">Advanced Care</span>
                    <h2 class="section-title">State-of-the-Art Technology</h2>
                    <p>We pride ourselves on using the most advanced diagnostic and surgical equipment available in
                        ophthalmology today. Our investment in technology ensures:</p>
                    <ul class="about-list">
                        <li><i class="fa-solid fa-check-circle"></i> Precise Diagnostics</li>
                        <li><i class="fa-solid fa-check-circle"></i> Minimally Invasive Procedures</li>
                        <li><i class="fa-solid fa-check-circle"></i> Faster Recovery Times</li>
                    </ul>
                    <a href="appointment.php" class="btn btn-primary">Book a Scan</a>
                </div>
                <div class="about-img-col">
                    <div class="about-img-wrapper">
                        <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.21 PM (3).jpeg"
                            alt="Advanced Eye Tech" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Doctors Section -->
    <section class="doctors-section section-padding">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">Our Team</span>
                <h2 class="section-title">Meet Our Specialists</h2>
                <p>Experts dedicated to restoring and preserving your vision.</p>
            </div>

            <div class="services-grid">
                <div class="services-grid">
                    <?php
                    include_once 'includes/data.php'; // Use include_once to prevent re-declaration issues
                    $count = 0;
                    foreach ($doctors as $id => $doc):
                        if ($count >= 3)
                            break; // Display only top 3 on home
                        ?>
                        <div class="doctor-card">
                            <div class="doctor-img">
                                <img src="<?php echo $doc['image']; ?>" alt="<?php echo $doc['name']; ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="doctor-info">
                                <h3 class="doctor-name"><?php echo $doc['name']; ?></h3>
                                <span class="doctor-specialty"><?php echo $doc['role']; ?></span>

                                <a href="doctor-profile.php?id=<?php echo $id; ?>" class="btn btn-outline"
                                    style="border-color: var(--secondary-color); color: var(--secondary-color); margin-bottom: 10px; width: 100%; display: block;">View
                                    Profile</a>

                                <a href="appointment.php?doctor=<?php echo urlencode($doc['name']); ?>"
                                    class="btn btn-primary booking-btn" style="width: 100%;">Book Appointment</a>
                            </div>
                        </div>
                        <?php $count++; endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Google Reviews Section -->
    <section class="gmb-section">
        <div class="container">
            <div class="gmb-header">
                <i class="fa-brands fa-google gmb-logo"></i>
                <h2 class="section-title">Patient Success Stories</h2>
                <p>Rated 4.9/5 by our happy patients on Google</p>
            </div>

            <!-- Manual Google Reviews Grid (Best Free Option) -->
            <div class="gmb-grid">
                <div class="gmb-card">
                    <div class="review-header">
                        <div class="reviewer-img" style="background: #e91e63;">A</div>
                        <div>
                            <h4 style="margin:0; font-size:1.1rem; font-weight:700;">Amit Verma</h4>
                            <div class="review-stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:1rem; font-weight:500;">"Excellent experience. The staff is very cooperative
                        and Dr. Ankit gave ample time to explain the issue. Highly recommended."</p>
                </div>

                <div class="gmb-card">
                    <div class="review-header">
                        <div class="reviewer-img" style="background: #3f51b5;">P</div>
                        <div>
                            <h4 style="margin:0; font-size:1.1rem; font-weight:700;">Priya Singh</h4>
                            <div class="review-stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:1rem; font-weight:500;">"Very clean and hygienic clinic. The cataract surgery
                        for my mother was done smoothly. Thank you Soch Eye Care."</p>
                </div>

                <div class="gmb-card">
                    <div class="review-header">
                        <div class="reviewer-img" style="background: #009688;">R</div>
                        <div>
                            <h4 style="margin:0; font-size:1.1rem; font-weight:700;">Rahul Gupta</h4>
                            <div class="review-stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:1rem; font-weight:500;">"Best eye specialist in New Friends Colony. Professional
                        behavior and advanced technology. 5 stars!"</p>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <a href="https://share.google/DD0JLk56HfcaoBXDS" target="_blank" class="btn btn-outline"
                    style="border-color: #4285F4; color: #4285F4;">
                    <i class="fa-brands fa-google"></i> Read More Reviews
                </a>
            </div>
        </div>
    </section>

    <!-- Instagram Section -->
    <section class="insta-section">
        <div class="container">
            <div class="insta-header">
                <h2 class="section-title">Life at Soch Eye Care</h2>
                <div class="insta-handle">
                    <i class="fa-brands fa-instagram"></i> @utsav_soch
                </div>
                <a href="https://www.instagram.com/utsav_soch/" target="_blank" class="btn btn-outline"
                    style="border-color: #E1306C; color: #E1306C;">Follow Us</a>
            </div>

            <!-- Manual Instagram Grid (Free Option) -->
            <div class="insta-gallery">
                <!-- 4-item grid using local images to simulate the feed -->
                <div class="insta-item">
                    <img src="assets/images/WhatsApp Image 2026-02-02 at 5.59.35 PM.jpeg" alt="Latest Update 1">
                    <a href="https://www.instagram.com/utsav_soch/" target="_blank" class="insta-overlay">
                        <i class="fa-brands fa-instagram insta-icon"></i>
                    </a>
                </div>
                <div class="insta-item">
                    <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.21 PM (2).jpeg" alt="Latest Update 2">
                    <a href="https://www.instagram.com/utsav_soch/" target="_blank" class="insta-overlay">
                        <i class="fa-brands fa-instagram insta-icon"></i>
                    </a>
                </div>
                <div class="insta-item">
                    <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.22 PM (2).jpeg" alt="Latest Update 3">
                    <a href="https://www.instagram.com/utsav_soch/" target="_blank" class="insta-overlay">
                        <i class="fa-brands fa-instagram insta-icon"></i>
                    </a>
                </div>
                <div class="insta-item">
                    <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.20 PM (2).jpeg" alt="Latest Update 4">
                    <a href="https://www.instagram.com/utsav_soch/" target="_blank" class="insta-overlay">
                        <i class="fa-brands fa-instagram insta-icon"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section (New) -->
    <section class="blog-section section-padding bg-light">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">Latest Updates</span>
                <h2 class="section-title">Eye Health Insights</h2>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-img">
                        <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.21 PM.jpeg" alt="Blog 1">
                    </div>
                    <div class="service-content">
                        <span style="font-size: 0.8rem; color: #888; display: block; margin-bottom: 5px;">Feb 10,
                            2024</span>
                        <h3>5 Signs You Need Glasses</h3>
                        <p>Blurry vision, headaches, and eye strain are common signs. Learn when it's time for a
                            checkup.</p>
                        <a href="#" class="read-more">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-img">
                        <img src="assets/images/WhatsApp Image 2026-02-02 at 5.55.12 PM.jpeg" alt="Blog 2">
                    </div>
                    <div class="service-content">
                        <span style="font-size: 0.8rem; color: #888; display: block; margin-bottom: 5px;">Jan 25,
                            2024</span>
                        <h3>Cataract Surgery Recovery</h3>
                        <p>What to expect after surgery? Tips for a smooth and quick recovery process.</p>
                        <a href="#" class="read-more">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="service-card">
                    <div class="service-img">
                        <img src="assets/images/WhatsApp Image 2026-02-02 at 5.58.19 PM.jpeg" alt="Blog 3">
                    </div>
                    <div class="service-content">
                        <span style="font-size: 0.8rem; color: #888; display: block; margin-bottom: 5px;">Jan 10,
                            2024</span>
                        <h3>Managing Digital Eye Strain</h3>
                        <p>Simple exercises and habits to protect your eyes in the digital age.</p>
                        <a href="#" class="read-more">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials section-padding">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">Patient Stories</span>
                <h2 class="section-title">Real Experiences From Our Patients</h2>
            </div>

            <div class="features-grid"> <!-- Reusing grid for testimonials -->
                <div class="feature-card text-center" style="border: 1px solid #eee;">
                    <i class="fa-solid fa-quote-left"
                        style="color: var(--primary-color); font-size: 2rem; margin-bottom: 20px;"></i>
                    <p style="font-style: italic; margin-bottom: 20px;">"The team explained everything in detail and
                        made me feel completely comfortable. My eye exam was thorough and incredibly reassuring."
                    </p>
                    <h4 style="margin-bottom: 5px;">Emma Johnson</h4>
                    <span style="font-size: 0.9rem; color: #888;">Office Manager</span>
                </div>

                <div class="feature-card text-center" style="border: 1px solid #eee;">
                    <i class="fa-solid fa-quote-left"
                        style="color: var(--primary-color); font-size: 2rem; margin-bottom: 20px;"></i>
                    <p style="font-style: italic; margin-bottom: 20px;">"Truly life changing. The LASIK procedure
                        was quick, and I could see clearly the very next day. Highly recommended!"</p>
                    <h4 style="margin-bottom: 5px;">Rajiv Sharma</h4>
                    <span style="font-size: 0.9rem; color: #888;">Software Engineer</span>
                </div>

                <div class="feature-card text-center" style="border: 1px solid #eee;">
                    <i class="fa-solid fa-quote-left"
                        style="color: var(--primary-color); font-size: 2rem; margin-bottom: 20px;"></i>
                    <p style="font-style: italic; margin-bottom: 20px;">"Professional and kind staff. They handled
                        my mother's cataract surgery with such care. Thank you Dr. Soch!"</p>
                    <h4 style="margin-bottom: 5px;">Priya Patel</h4>
                    <span style="font-size: 0.9rem; color: #888;">Teacher</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section section-padding bg-light">
        <div class="container" style="max-width: 800px;">
            <div class="section-header text-center">
                <span class="section-subtitle">Common Questions</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>

            <div class="faq-item"
                style="background: #fff; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                <h4 style="margin-bottom: 10px; cursor: pointer;">How often should I get an eye checkup?</h4>
                <p>We recommend a comprehensive eye exam every 1-2 years for adults, or more frequently if you have
                    existing conditions like diabetes or high blood pressure.</p>
            </div>

            <div class="faq-item"
                style="background: #fff; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                <h4 style="margin-bottom: 10px; cursor: pointer;">Is LASIK surgery painful?</h4>
                <p>No, LASIK is generally painless. Numbing drops are used before the procedure, and most patients
                    only feel slight pressure.</p>
            </div>

            <div class="faq-item"
                style="background: #fff; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                <h4 style="margin-bottom: 10px; cursor: pointer;">Do you accept health insurance?</h4>
                <p>Yes, we partner with major insurance providers. Please contact our front desk to verify your
                    specific plan coverage.</p>
            </div>
        </div>
    </section>

    <!-- Appointment / CTA Section -->
    <section id="appointment" class="cta-section">
        <div class="container cta-content text-center">
            <h2>Ready for clearer vision?</h2>
            <p>Book your appointment today and take the first step towards better eye health.</p>
            <a href="contact.php" class="btn btn-light">Schedule Appointment</a>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>