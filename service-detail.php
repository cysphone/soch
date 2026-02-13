<?php
include 'includes/data.php';
$svc_id = isset($_GET['id']) ? $_GET['id'] : 'checkup';
$service = isset($services[$svc_id]) ? $services[$svc_id] : $services['checkup'];
include 'includes/header.php';
?>

<style>
    /* New Layout Styles */
    .svc-detail-container {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 50px;
        align-items: start;
        padding-top: 50px;
        position: relative;
    }

    .svc-content-col {
        order: 1;
    }

    .svc-image-col {
        order: 2;
        position: sticky;
        top: 120px;
        /* Sticky top offset */
    }

    .svc-main-img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: var(--shadow-lg);
        transition: transform 0.3s ease;
    }

    .svc-main-img:hover {
        transform: scale(1.02);
    }

    /* Content Typography */
    .svc-title {
        font-size: 2.8rem;
        color: var(--secondary-color);
        margin-bottom: 10px;
        line-height: 1.2;
    }

    .svc-subtitle {
        font-size: 1.25rem;
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 30px;
        display: block;
    }

    .svc-overview p {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #555;
        margin-bottom: 30px;
    }

    /* Features List */
    .feature-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        margin-bottom: 40px;
    }

    .feature-item {
        background: #f8fcfc;
        padding: 18px 25px;
        border-radius: 12px;
        border-left: 4px solid var(--primary-color);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: 0.3s;
    }

    .feature-item:hover {
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transform: translateX(5px);
    }

    .feature-item i {
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    .feature-item span {
        font-weight: 600;
        color: var(--secondary-color);
        font-size: 1.05rem;
    }

    /* FAQ Accordion */
    .faq-section {
        margin-top: 50px;
    }

    .faq-title {
        font-size: 1.8rem;
        color: var(--secondary-color);
        margin-bottom: 25px;
    }

    .faq-item {
        margin-bottom: 15px;
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .faq-question {
        background: white;
        padding: 20px;
        width: 100%;
        text-align: left;
        border: none;
        outline: none;
        cursor: pointer;
        font-weight: 700;
        color: var(--secondary-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.05rem;
    }

    .faq-question::after {
        content: '+';
        font-size: 1.5rem;
        color: var(--primary-color);
    }

    .faq-question.active::after {
        content: '-';
    }

    .faq-answer {
        background: #fdfdfd;
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
        color: #666;
        line-height: 1.6;
    }

    .faq-answer p {
        margin: 20px 0;
    }

    /* Carousel Section */
    .other-services-section {
        background: #f9f9f9;
        padding: 80px 0;
        margin-top: 80px;
        overflow: hidden;
    }

    .carousel-container {
        display: flex;
        gap: 30px;
        overflow-x: auto;
        padding: 20px 5px;
        scroll-behavior: smooth;
        scrollbar-width: none;
        /* Firefox */
    }

    .carousel-container::-webkit-scrollbar {
        display: none;
        /* Chrome/Safari */
    }

    .carousel-card {
        min-width: 300px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        transition: 0.3s;
        flex-shrink: 0;
    }

    .carousel-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .carousel-img {
        height: 180px;
        width: 100%;
        object-fit: cover;
    }

    .carousel-content {
        padding: 20px;
    }

    .carousel-title {
        font-size: 1.2rem;
        color: var(--secondary-color);
        margin-bottom: 10px;
        font-weight: 700;
    }

    /* Carousel Navigation */
    .carousel-wrapper {
        position: relative;
        padding: 0 20px;
    }

    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        z-index: 10;
        color: var(--primary-color);
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }

    .carousel-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    .carousel-btn.prev {
        left: -20px;
    }

    .carousel-btn.next {
        right: -20px;
    }

    @media (max-width: 768px) {
        .carousel-btn.prev {
            left: 0;
        }

        .carousel-btn.next {
            right: 0;
        }
    }

    /* Sticky Floating CTA */
    .sticky-cta {
        position: fixed;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        bottom: auto;
        right: auto;
        /* Center Left */
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 15px 30px 15px 20px;
        border-radius: 0 50px 50px 0;
        /* Rounded on right side only */
        box-shadow: 5px 5px 20px rgba(0, 128, 128, 0.3);
        z-index: 1000;
        font-weight: 700;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
    }

    .sticky-cta:hover {
        padding-left: 25px;
        /* Slide out effect */
        color: white;
        box-shadow: 5px 10px 30px rgba(0, 128, 128, 0.5);
    }

    @keyframes float-pulse {
        0% {
            transform: translateY(0);
            box-shadow: 0 10px 30px rgba(0, 128, 128, 0.4);
        }

        50% {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 128, 128, 0.2);
        }

        100% {
            transform: translateY(0);
            box-shadow: 0 10px 30px rgba(0, 128, 128, 0.4);
        }
    }

    /* Responsive */
    @media (max-width: 991px) {
        .svc-detail-container {
            grid-template-columns: 1fr;
        }

        .svc-image-col {
            position: static;
            order: -1;
            /* Image on top for mobile */
            margin-bottom: 30px;
        }
    }
</style>

<main>
    <!-- Breadcrumb Only Hero -->
    <div style="background: #f8f9fa; padding: 20px 0;">
        <div class="container">
            <div class="breadcrumb" style="margin: 0; color: #666;">
                <a href="index.php" style="color: #666;">Home</a> &nbsp;/&nbsp; <a href="services.php"
                    style="color: #666;">Services</a> &nbsp;/&nbsp; <span
                    style="color: var(--primary-color);"><?php echo $service['title']; ?></span>
            </div>
        </div>
    </div>

    <section class="section-padding" style="padding-top: 20px;">
        <div class="container svc-detail-container">

            <!-- Left Column: Content -->
            <div class="svc-content-col">
                <h1 class="svc-title"><?php echo $service['title']; ?></h1>
                <span class="svc-subtitle"><?php echo $service['subtitle']; ?></span>

                <div class="svc-overview">
                    <p><?php echo $service['overview']; ?></p>
                </div>

                <h3 style="color: var(--secondary-color); margin-bottom: 20px;">What's Included</h3>
                <div class="feature-list">
                    <?php foreach ($service['features'] as $feature): ?>
                        <div class="feature-item">
                            <i class="fa-solid fa-check"></i>
                            <span><?php echo $feature; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (isset($service['faqs'])): ?>
                    <div class="faq-section">
                        <h3 class="faq-title">Frequently Asked Questions</h3>
                        <?php foreach ($service['faqs'] as $faq): ?>
                            <div class="faq-item">
                                <button class="faq-question">
                                    <?php echo $faq['q']; ?>
                                </button>
                                <div class="faq-answer">
                                    <p><?php echo $faq['a']; ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Right Column: Image & Price -->
            <div class="svc-image-col">
                <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" class="svc-main-img">

                <?php if (isset($service['price'])): ?>
                    <div class="price-box"
                        style="margin-top: 30px; background: white; box-shadow: var(--shadow-md); border-radius: 12px; padding: 25px; color: var(--secondary-color);">
                        <span style="font-weight: 600; display: block; margin-bottom: 5px;">Treatment Cost</span>
                        <span class="price"
                            style="color: var(--primary-color); font-size: 1.5rem; font-weight: 700; display: block; margin-bottom: 20px;">₹<?php echo $service['price']; ?></span>
                        <a href="appointment.php?service=<?php echo urlencode($service['title']); ?>"
                            class="btn btn-primary" style="width: 100%;">Book Appointment</a>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- Other Services Carousel -->
    <section class="other-services-section">
        <div class="container">
            <h2 class="section-title text-center" style="margin-bottom: 40px;">Explore Other Services</h2>
            <div class="carousel-wrapper">
                <button class="carousel-btn prev" id="prevServices"><i class="fa-solid fa-chevron-left"></i></button>
                <div class="carousel-container" id="servicesCarousel">
                    <?php
                    foreach ($services as $key => $s):
                        if ($key == $svc_id)
                            continue; // Skip current
                        ?>
                        <div class="carousel-card">
                            <a href="service-detail.php?id=<?php echo $key; ?>">
                                <img src="<?php echo $s['image']; ?>" alt="<?php echo $s['title']; ?>" class="carousel-img">
                                <div class="carousel-content">
                                    <h4 class="carousel-title"><?php echo $s['title']; ?></h4>
                                    <span style="color: var(--primary-color); font-weight: 600; font-size: 0.9rem;">Learn
                                        More
                                        <i class="fa-solid fa-arrow-right"></i></span>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-btn next" id="nextServices"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Sticky Floating CTA -->
    <a href="appointment.php?service=<?php echo urlencode($service['title']); ?>" class="sticky-cta">
        <i class="fa-solid fa-calendar-check"></i> Book Now
    </a>

</main>

<script>
    // Simple Accordion Script
    const acc = document.getElementsByClassName("faq-question");
    for (let i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function () {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.maxHeight) {
                panel.style.maxHeight = null;
            } else {
                panel.style.maxHeight = panel.scrollHeight + "px";
            }
        });
    }

    // Carousel Logic
    const carousel = document.getElementById('servicesCarousel');
    const prevBtn = document.getElementById('prevServices');
    const nextBtn = document.getElementById('nextServices');

    if (carousel && prevBtn && nextBtn) {
        nextBtn.addEventListener('click', () => {
            const cardWidth = 330; // 300px min-width + 30px gap
            carousel.scrollBy({
                left: cardWidth,
                behavior: 'smooth'
            });
        });
        prevBtn.addEventListener('click', () => {
            const cardWidth = 330;
            carousel.scrollBy({
                left: -cardWidth,
                behavior: 'smooth'
            });
        });
    }
</script>

<?php include 'includes/footer.php'; ?>