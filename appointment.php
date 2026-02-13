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

    .appointment-form-container {
        max-width: 800px;
        margin: 0 auto;
        background: var(--bg-white);
        padding: 40px;
        border-radius: var(--border-radius);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    select {
        width: 100%;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-family: inherit;
        color: var(--text-gray);
        background: #fff;
    }
</style>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Book An Appointment</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a> &nbsp;/&nbsp; Appointment
            </div>
        </div>
    </section>

    <!-- Booking Form -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="appointment-form-container">
                <div class="text-center" style="margin-bottom: 30px;">
                    <span class="section-subtitle">Schedule Your Visit</span>
                    <h2>Request a Consultation</h2>
                </div>

                <form>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>First Name*</label>
                            <input type="text" placeholder="First Name" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name*</label>
                            <input type="text" placeholder="Last Name" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Phone Number*</label>
                            <input type="tel" placeholder="Phone Number" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" placeholder="Email Address">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Preferred Date*</label>
                            <input type="date" required>
                        </div>
                        <div class="form-group">
                            <label>Preferred Time</label>
                            <select>
                                <option>Morning (9AM - 12PM)</option>
                                <option>Afternoon (12PM - 4PM)</option>
                                <option>Evening (4PM - 7PM)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Type of Service</label>
                            <select>
                                <option>General Eye Checkup</option>
                                <option>Cataract Consultation</option>
                                <option>LASIK Consultation</option>
                                <option>Glaucoma Checkup</option>
                                <option>Retina Checkup</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preferred Doctor (Optional)</label>
                            <select>
                                <option value="">No Preference</option>
                                <option>Dr. Rajesh Kumar</option>
                                <option>Dr. Anita Sharma</option>
                                <option>Dr. Vikram Singh</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Additional Notes</label>
                        <textarea rows="4"
                            placeholder="Describe your symptoms or any specific requirements..."></textarea>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" class="btn btn-primary" style="padding: 15px 50px;">Confirm
                            Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>