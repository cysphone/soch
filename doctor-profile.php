<?php
include 'includes/data.php';
$doc_id = isset($_GET['id']) ? $_GET['id'] : 'utsav';
$doctor = isset($doctors[$doc_id]) ? $doctors[$doc_id] : $doctors['utsav'];
include 'includes/header.php';
?>

<style>
    .profile-header {
        background: linear-gradient(135deg, var(--bg-light) 0%, #e0f2f1 100%);
        padding: 60px 0;
    }

    .profile-img-container {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow-hover);
        border: 5px solid white;
    }

    .profile-name {
        font-size: 2.5rem;
        color: var(--secondary-color);
        margin-bottom: 5px;
    }

    .profile-role {
        font-size: 1.2rem;
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 20px;
        display: block;
    }

    .profile-qual {
        background: white;
        display: inline-block;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 600;
        color: var(--text-gray);
        margin-bottom: 25px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .bio-text {
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .social-links {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .social-btn {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--secondary-color);
        transition: var(--transition);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .social-btn:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
    }
</style>

<main>
    <section class="profile-header">
        <div class="container">
            <div class="services-grid" style="grid-template-columns: 1fr 1.5fr; align-items: center;">
                <div class="profile-img-col">
                    <div class="profile-img-container">
                        <img src="<?php echo $doctor['image']; ?>" alt="<?php echo $doctor['name']; ?>"
                            style="width: 100%; height: auto;">
                    </div>
                </div>
                <div class="profile-content-col">
                    <h1 class="profile-name">
                        <?php echo $doctor['name']; ?>
                    </h1>
                    <span class="profile-role">
                        <?php echo $doctor['role']; ?>
                    </span>
                    <span class="profile-qual"><i class="fa-solid fa-graduation-cap"></i>
                        <?php echo $doctor['qualification']; ?>
                    </span>

                    <p class="bio-text">
                        <?php echo $doctor['bio']; ?>
                    </p>

                    <div class="social-links">
                        <a href="<?php echo $doctor['social']['facebook']; ?>" class="social-btn"><i
                                class="fa-brands fa-facebook-f"></i></a>
                        <a href="<?php echo $doctor['social']['twitter']; ?>" class="social-btn"><i
                                class="fa-brands fa-twitter"></i></a>
                        <a href="<?php echo $doctor['social']['instagram']; ?>" class="social-btn"><i
                                class="fa-brands fa-instagram"></i></a>
                    </div>

                    <a href="appointment.php?doctor=<?php echo urlencode($doctor['name']); ?>"
                        class="btn btn-primary">Book Appointment with
                        <?php echo explode(' ', $doctor['name'])[1]; ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>