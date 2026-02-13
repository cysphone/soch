<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soch Eye Care | Lasik, Cataract & Retina Specialists</title>
    <link rel="stylesheet" href="styles.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Header / Navigation -->
    <header id="header">
        <div class="container header-container">
            <!-- Logo -->
            <a href="index.php" class="logo">
                <img src="assets/images/logo.png" alt="Soch Eye Care" style="height: 50px;">
            </a>

            <!-- Nav Menu -->
            <nav class="nav-menu">
                <ul class="nav-list">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    ?>
                    <li><a href="index.php"
                            class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="about.php"
                            class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                    </li>
                    <li><a href="services.php"
                            class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
                    </li>
                    <li><a href="doctors.php"
                            class="nav-link <?php echo ($current_page == 'doctors.php') ? 'active' : ''; ?>">Doctors</a>
                    </li>
                    <li><a href="contact.php"
                            class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
                    </li>
                </ul>
                <a href="appointment.php" class="btn btn-primary">Book Appointment</a>
            </nav>

            <!-- Hamburger for Mobile -->
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </header>

    <!-- Spacer for Fixed Header -->
    <div style="height: var(--header-height);"></div>