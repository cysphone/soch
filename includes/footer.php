<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <a href="index.php" class="logo footer-logo">
                    <img src="assets/images/logo.png" alt="Soch Eye Care"
                        style="height: 60px; filter: brightness(0) invert(1);">
                </a>
                <p style="margin-top:20px; color:rgba(255,255,255,0.7);">
                    Leading eye care center providing advanced diagnostic and surgical services with a patient-first
                    approach.
                </p>
                <div style="margin-top: 20px; display: flex; gap: 15px;">
                    <a href="https://www.instagram.com/utsav_soch/" target="_blank"
                        style="color: white; font-size: 1.2rem;"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://share.google/DD0JLk56HfcaoBXDS" target="_blank"
                        style="color: white; font-size: 1.2rem;"><i class="fa-brands fa-google"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Our Services</a></li>
                    <li><a href="doctors.php">Doctors</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="appointment.php">Book Appointment</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <li><a href="services.php">Cataract Surgery</a></li>
                    <li><a href="services.php">LASIK & Refractive</a></li>
                    <li><a href="services.php">Retina Services</a></li>
                    <li><a href="services.php">Glaucoma Treatment</a></li>
                    <li><a href="services.php">Pediatric Ophthalmology</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul>
                    <li><i class="fa-solid fa-location-dot" style="margin-right:10px; color:var(--primary-color);"></i>
                        1073/1, Block, C, NFM, New Friends Colony, New Delhi, Delhi 110065</li>
                    <li><i class="fa-solid fa-phone" style="margin-right:10px; color:var(--primary-color);"></i> +91
                        99109 29521</li>
                    <li><i class="fa-solid fa-envelope" style="margin-right:10px; color:var(--primary-color);"></i>
                        info@socheyecare.com</li>
                    <li><i class="fa-solid fa-clock" style="margin-right:10px; color:var(--primary-color);"></i> Mon -
                        Sat: 10:00 AM - 7:00 PM</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Soch Eye Care. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- WhatsApp Widget -->
<div class="whatsapp-widget">
    <!-- Chat Box -->
    <div id="whatsapp-chat-box" class="whatsapp-chat-box">
        <div class="whatsapp-header">
            <div class="whatsapp-header-info">
                <img src="assets/images/logo.png" alt="Soch Eye Care Logo">
                <div>
                    <h4>Soch Eye Care</h4>
                    <span class="status">Typically replies instantly</span>
                </div>
            </div>
            <button id="close-chat">&times;</button>
        </div>
        <div class="whatsapp-body">
            <div class="message received">
                Hi! 👋<br>How can we help you with your vision today?
                <span class="message-time">Just now</span>
            </div>
        </div>
        <div class="whatsapp-footer">
            <input type="text" id="whatsapp-input" placeholder="Type a message...">
            <button id="whatsapp-send"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>

    <!-- Floating Button -->
    <div id="whatsapp-toggle" class="whatsapp-btn">
        <i class="fa-brands fa-whatsapp"></i>
        <div class="notification-dot">1</div>
    </div>
</div>

<!-- Free Eye Checkup Popup -->
<?php if(basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
<div id="checkup-popup" class="popup-overlay">
    <div class="popup-content">
        <button id="close-popup" class="popup-close">&times;</button>
        <div class="popup-icon">
            <i class="fa-solid fa-user-doctor"></i>
        </div>
        <h2 style="color:var(--secondary-color); margin-bottom:10px;">Free Eye Checkup!</h2>
        <p style="color:#666; margin-bottom:25px;">Book your first comprehensive consultation with our experts for free.
            Limited time offer.</p>
        <a href="appointment.php" class="btn btn-primary">Book Now</a>
    </div>
</div>
<?php endif; ?>

<script src="script.js"></script>
</body>

</html>