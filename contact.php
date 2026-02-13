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

    .map-container {
        height: 400px;
        background-color: #eee;
        width: 100%;
        margin-bottom: 50px;
        border-radius: var(--border-radius);
        overflow: hidden;
    }
</style>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Contact Us</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a> &nbsp;/&nbsp; Contact
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <!-- Map -->
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.664448557343!2d77.1683411!3d28.6098358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjjCsDM2JzM1LjQiTiA3N8KwMTAnMDYuMCJF!5e0!3m2!1sen!2sin!4v1625642849542!5m2!1sen!2sin"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <div class="contact-wrapper">
                <div class="contact-info">
                    <h2>Get In Touch</h2>
                    <p style="margin-bottom: 30px;">We are here to help you with your eye care needs. Reach out to
                        us for appointments or queries.</p>

                    <div class="info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <h4>Our Location</h4>
                            <p>123 Eye Care Lane, Medical District, New Delhi</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <h4>Phone Number</h4>
                            <p>+1 234 567 8900</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <h4>Email Address</h4>
                            <p>info@socheyecare.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fa-solid fa-clock"></i>
                        <div>
                            <h4>Working Hours</h4>
                            <p>Mon - Fri: 9:00 AM - 7:00 PM</p>
                            <p>Sat: 9:00 AM - 5:00 PM</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form-col">
                    <form class="contact-form">
                        <h3>Send Us A Message</h3>
                        <div class="form-group">
                            <label>Your Name</label>
                            <input type="text" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" placeholder="john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" placeholder="+91 9876543210" required>
                        </div>
                        <div class="form-group">
                            <label>Message</label>
                            <textarea placeholder="How can we help you?" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>