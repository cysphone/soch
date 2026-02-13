document.addEventListener('DOMContentLoaded', () => {

    // Mobile Menu Toggle
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Close menu when clicking a link
        document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        }));
    }

    // Sticky Header
    const header = document.getElementById('header');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)";
            header.style.backgroundColor = "rgba(255, 255, 255, 0.98)";
        } else {
            header.style.boxShadow = "none";
            // Check if we want transparent or white at top. 
            // Currently CSS sets it to white/98% always, but we can make it transparent at top if desired.
        }
    });

    // Smooth Scrolling for Anchor Links (if not supported natively)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                // Offset for fixed header
                const headerHeight = header ? header.offsetHeight : 0;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerHeight;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
            }
        });
    });
    // WhatsApp Widget Logic
    const waToggle = document.getElementById('whatsapp-toggle');
    const waChatBox = document.getElementById('whatsapp-chat-box');
    const closeChat = document.getElementById('close-chat');
    const waSend = document.getElementById('whatsapp-send');
    const waInput = document.getElementById('whatsapp-input');

    if (waToggle && waChatBox) {
        // Toggle Chat Box
        waToggle.addEventListener('click', () => {
            waChatBox.classList.toggle('active');

            // Hide notification dot when opened
            const notifDot = waToggle.querySelector('.notification-dot');
            if (notifDot && waChatBox.classList.contains('active')) {
                notifDot.style.display = 'none';
            }
        });

        // Close Chat Box
        if (closeChat) {
            closeChat.addEventListener('click', () => {
                waChatBox.classList.remove('active');
            });
        }

        // Send Message
        function sendWhatsAppMessage() {
            const message = waInput.value.trim();
            if (message) {
                // Replace with actual doctor's number
                const phoneNumber = "9910929521";
                const encodedMessage = encodeURIComponent(message);
                const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;

                // Open WhatsApp in a popup window to keep user on the site
                const width = 600;
                const height = 700;
                const left = (screen.width / 2) - (width / 2);
                const top = (screen.height / 2) - (height / 2);
                window.open(whatsappUrl, 'WhatsAppChat', `width=${width},height=${height},top=${top},left=${left}`);

                // Clear input
                waInput.value = '';
            }
        }

        if (waSend) {
            waSend.addEventListener('click', sendWhatsAppMessage);
        }

        if (waInput) {
            waInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    sendWhatsAppMessage();
                }
            });
        }
    }

    // Free Checkup Popup Logic
    const popup = document.getElementById('checkup-popup');
    const closePopupBtn = document.getElementById('close-popup');

    if (popup && closePopupBtn) {
        // Show popup after 3 seconds
        setTimeout(() => {
            popup.style.display = 'flex';
        }, 3000);

        // Close popup
        closePopupBtn.addEventListener('click', () => {
            popup.style.display = 'none';
        });

        // Close if clicked outside
        window.addEventListener('click', (e) => {
            if (e.target === popup) {
                popup.style.display = 'none';
            }
        });
    }
});
