<?php include 'includes/header.php'; ?>

<style>
    /* Page Header Specific Styles */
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
</style>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">About Us</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a> &nbsp;/&nbsp; About Us
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="section-padding">
        <div class="container about-container">
            <div class="about-img-col">
                <div class="about-img-wrapper">
                    <!-- Placeholder -->
                    <div class="img-placeholder about-placeholder"></div>
                </div>
            </div>
            <div class="about-text-col">
                <span class="section-subtitle">Our Story</span>
                <h2 class="section-title">A Legacy of Clear Vision</h2>
                <p>Founded with a mission to provide world-class eye care to everyone, Soch Eye Care has grown into
                    a trusted name in ophthalmology. We combine cutting-edge technology with compassionate care to
                    ensure that every patient sees the world clearly.</p>
                <p>Our team of dedicated specialists works tirelessly to treat complex eye conditions, from
                    cataracts to glaucoma, ensuring the best possible outcomes for our patients.</p>

                <div class="stat-row" style="margin-top: 30px; display: flex; gap: 40px;">
                    <div>
                        <h3 style="color: var(--primary-color); font-size: 2rem;">15+</h3>
                        <p>Years Experience</p>
                    </div>
                    <div>
                        <h3 style="color: var(--primary-color); font-size: 2rem;">20k+</h3>
                        <p>Successful Surgeries</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card text-center">
                    <div class="feature-icon"><i class="fa-solid fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To deliver accessible, high-quality eye care services through advanced medical practices and
                        a patient-first approach.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon"><i class="fa-solid fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To be the leading eye care provider known for excellence, innovation, and trust in the
                        community.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <h3>Our Values</h3>
                    <p>Compassion, Integrity, Excellence, and Innovation drive everything we do at Soch Eye Care.
                    </p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>