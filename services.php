<?php include 'includes/header.php'; ?>

<style>
    .page-header {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        padding: 120px 0 60px;
        color: var(--text-light);
        text-align: center;
    }

    .page-title {
        color: var(--text-light);
        margin-bottom: 10px;
    }

    .breadcrumb {
        font-size: 0.9rem;
        opacity: 0.8;
    }

    .breadcrumb a {
        color: var(--text-light);
    }

    .service-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Our Services</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a> &nbsp;/&nbsp; Services
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="section-padding">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">What We Offer</span>
                <h2 class="section-title">Comprehensive Eye Care</h2>
                <p>We provide a wide range of diagnostic and surgical services using the latest technology to ensure
                    optimal eye health for every patient.</p>
            </div>

            <div class="services-grid">

                <div class="services-grid">
                    <?php
                    include 'includes/data.php';
                    foreach ($services as $id => $svc):
                        ?>
                        <div class="service-card">
                            <div class="service-img">
                                <img src="<?php echo $svc['image']; ?>" alt="<?php echo $svc['title']; ?>">
                            </div>
                            <div class="service-content">
                                <h3><?php echo $svc['title']; ?></h3>
                                <p><?php echo $svc['description']; ?></p>
                                <a href="service-detail.php?id=<?php echo $id; ?>" class="read-more">Learn More <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Ideally all services would be in data.php, but for now we loop what we have -->
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container cta-content text-center">
            <h2>Need Expert Advice?</h2>
            <p>Schedule a consultation with our specialists to discuss your eye health needs.</p>
            <a href="appointment.php" class="btn btn-light">Book Appointment</a>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>