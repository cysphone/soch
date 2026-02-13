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

    /* Doctor Card Specifics */
    .doctor-card {
        background: var(--bg-white);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        transition: var(--transition);
        overflow: hidden;
        text-align: center;
    }

    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .doctor-img {
        height: 300px;
        background-color: #f0f0f0;
        width: 100%;
    }

    .doctor-info {
        padding: 25px;
    }

    .doctor-name {
        color: var(--secondary-color);
        font-size: 1.4rem;
        margin-bottom: 5px;
    }

    .doctor-specialty {
        color: var(--primary-color);
        font-weight: 500;
        font-size: 0.95rem;
        margin-bottom: 15px;
        display: block;
    }

    .booking-btn {
        margin-top: 10px;
    }
</style>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Meet Our Specialists</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a> &nbsp;/&nbsp; Doctors
            </div>
        </div>
    </section>

    <!-- Doctors Grid -->
    <section class="section-padding">
        <div class="container">
            <div class="services-grid"> <!-- Reusing grid layout -->

                <div class="services-grid">
                    <?php
                    include 'includes/data.php';
                    foreach ($doctors as $id => $doc):
                        ?>
                        <div class="doctor-card">
                            <div class="doctor-img">
                                <img src="<?php echo $doc['image']; ?>" alt="<?php echo $doc['name']; ?>">
                            </div>
                            <div class="doctor-info">
                                <h3 class="doctor-name"><?php echo $doc['name']; ?></h3>
                                <span class="doctor-specialty"><?php echo $doc['role']; ?></span>
                                <p><?php echo $doc['qualification']; ?></p>

                                <a href="doctor-profile.php?id=<?php echo $id; ?>" class="btn btn-outline"
                                    style="border-color: var(--secondary-color); color: var(--secondary-color); margin-bottom: 10px;">View
                                    Profile</a>

                                <a href="appointment.php?doctor=<?php echo urlencode($doc['name']); ?>"
                                    class="btn btn-primary booking-btn" style="width: 100%;">Book Appointment</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>