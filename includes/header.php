<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="HYDRO SHINE provides premium car washing and detailing services. Book your vehicle cleaning appointment today.">

    <meta name="theme-color" content="#0b192c">
    <meta property="og:title" content="HYDRO SHINE | Car Wash & Detailing">
    <meta property="og:description" content="Book a car wash or detailing appointment online.">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><path d='M20 3S7 17 7 25a13 13 0 0 0 26 0C33 17 20 3 20 3Z' fill='%230066ff'/></svg>">

    <title>
        <?php echo isset($pageTitle)
            ? e($pageTitle) . ' | ' . SITE_NAME
            : SITE_NAME . ' | Premium Car Wash & Detailing'; ?>
    </title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- =====================================
         HEADER / NAVIGATION
    ====================================== -->

    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">

        <div class="container header-container">

            <!-- Brand Logo -->

            <a href="index.php" class="brand">

                <span class="brand-icon">
                    <svg viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg">

                        <path
                            d="M20 3C20 3 7 17 7 25C7 32.18 12.82 38 20 38C27.18 38 33 32.18 33 25C33 17 20 3 20 3Z"
                            fill="currentColor" />

                        <path
                            d="M14 25C14 28.31 16.69 31 20 31"
                            stroke="white"
                            stroke-width="2.5"
                            stroke-linecap="round" />

                    </svg>
                </span>

                <span class="brand-text">
                    <strong>HYDRO</strong>
                    <span>SHINE</span>
                </span>

            </a>


            <!-- Desktop Navigation -->

            <nav class="nav-links" aria-label="Main">

                <a href="index.php"
                    class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
                    Home
                </a>

                <a href="index.php#services">
                    Services
                </a>

                <a href="index.php#packages">
                    Packages
                </a>

                <a href="index.php#reviews">
                    Reviews
                </a>

                <a href="index.php#contact">
                    Contact
                </a>

            </nav>


            <!-- Header Action -->

            <div class="header-actions">

                <a href="index.php#booking" class="btn btn-primary header-booking-btn">
                    Book Appointment
                    
                </a>

            </div>


            <!-- Mobile Menu Button -->

            <button
                class="mobile-menu-toggle"
                id="mobileMenuToggle"
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="mobileMenu">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>


        <!-- Mobile Navigation -->

        <div class="mobile-menu" id="mobileMenu">

            <nav class="mobile-nav">

                <a href="index.php">Home</a>

                <a href="index.php#services">Services</a>

                <a href="index.php#packages">Packages</a>

                <a href="index.php#reviews">Reviews</a>

                <a href="index.php#contact">Contact</a>

                <a href="index.php#booking" class="btn btn-primary mobile-booking-btn">
                    Book Appointment
                </a>

            </nav>

        </div>

    </header>