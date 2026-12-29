<?php

session_start();
require_once __DIR__ . '/includes/config.php';

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$oldInput = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
$old = fn(string $key) => e($oldInput[$key] ?? '');

$errors = [
    'missing'  => 'Please fill in all required fields.',
    'phone'    => 'Please enter a valid phone number.',
    'email'    => 'Please enter a valid email address.',
    'package'  => 'Please choose a wash package.',
    'date'     => 'Please choose today or a later date.',
    'time'     => 'Please choose a future time within our opening hours.',
    'expired'  => 'The page expired. Please send the form again.',
    'database' => 'We could not save your booking. Please call us instead.'
];

$pageTitle = 'Premium Car Wash & Detailing';

include __DIR__ . '/includes/header.php';

?>

<main id="main">

    <!-- =====================================
         HERO SECTION
    ====================================== -->

    <section class="hero-section">

        <div class="container hero-container">

            <div class="hero-content">

                <h1>
                    Give Your Car
                    <span>The Shine It Deserves.</span>
                </h1>

                <p>
                    Experience premium car washing and detailing
                    services designed to keep your vehicle looking
                    clean, fresh, and beautiful.
                </p>

                <div class="hero-actions">

                    <a href="#booking" class="btn btn-primary">
                        Book an Appointment
                        
                    </a>

                    <a href="#packages" class="btn btn-secondary">
                        Explore Packages
                    </a>

                </div>

                <div class="hero-trust">
                    <div><strong>From <?php echo e(CURRENCY . min(array_column($packages, 'price'))); ?></strong><span>Exterior wash</span></div>
                    <div><strong>30 min</strong><span>Quickest package</span></div>
                    <div><strong>7 days</strong><span>Open every week</span></div>
                </div>

            </div>


            <!-- Hero Visual -->

            <div class="hero-visual">

                <div class="hero-image-placeholder">

                    <div class="beads" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>

                    <div class="hero-visual-content">

                        <span>HYDRO SHINE</span>

                        <h2>
                            Clean.
                            <br>
                            Shine.
                            <br>
                            Protect.
                        </h2>

                        <p>
                            Premium care for every journey.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         TRUST SECTION
    ====================================== -->

    <section class="trust-section">

        <div class="container trust-grid">

            <div class="trust-item">
                <div>
                    <h3>Professional Care</h3>
                    <p>Attention to every detail.</p>
                </div>
            </div>

            <div class="trust-item">
                <div>
                    <h3>Quality Products</h3>
                    <p>Products made for your vehicle.</p>
                </div>
            </div>

            <div class="trust-item">
                <div>
                    <h3>Reliable Service</h3>
                    <p>Care you can count on.</p>
                </div>
            </div>

        </div>

    </section>


    <!-- =====================================
         SERVICES SECTION
    ====================================== -->

    <section class="services-section section-padding" id="services">

        <div class="container">

            <div class="section-heading">

                <h2>
                    Complete Care for
                    <span>Every Vehicle.</span>
                </h2>

                <p>
                    From a quick exterior wash to complete interior
                    detailing, we help your vehicle look its best.
                </p>

            </div>


            <div class="services-grid">

                <article class="service-card">

                    <h3>Exterior Washing</h3>

                    <p>
                        Remove dirt, dust, and road grime with
                        professional exterior cleaning.
                    </p>

                    <a href="#packages" class="text-link">
                        Explore Packages
                    </a>

                </article>


                <article class="service-card">

                    <h3>Interior Cleaning</h3>

                    <p>
                        Refresh your vehicle's interior with
                        detailed cleaning and careful treatment.
                    </p>

                    <a href="#packages" class="text-link">
                        Explore Packages
                    </a>

                </article>


                <article class="service-card">

                    <h3>Wax & Protection</h3>

                    <p>
                        Enhance your vehicle's appearance with
                        premium waxing and protective treatments.
                    </p>

                    <a href="#packages" class="text-link">
                        Explore Packages
                    </a>

                </article>

            </div>

        </div>

    </section>


    <!-- =====================================
         PACKAGES SECTION
    ====================================== -->

    <section class="packages-section section-padding" id="packages">

        <div class="container">

            <div class="section-heading">

                <h2>
                    Choose Your
                    <span>Perfect Wash.</span>
                </h2>

                <p>
                    Simple packages for different vehicle
                    cleaning and detailing needs.
                </p>

            </div>


            <div class="packages-grid">

                <?php foreach ($packages as $index => $package): ?>

                    <article class="package-card">

                        <div class="package-top">

                            <?php if ($index === 3): ?>

                                <span class="package-badge">
                                    Premium
                                </span>

                            <?php endif; ?>

                        </div>


                        <h3>
                            <?php echo e($package['name']); ?>
                        </h3>


                        <p class="package-description">
                            <?php echo e($package['description']); ?>
                        </p>


                        <div class="package-price">

                            <span class="price-currency"><?php echo e(CURRENCY); ?></span>

                            <strong>
                                <?php echo e($package['price']); ?>
                            </strong>

                        </div>


                        <p class="package-duration">
                            Estimated time:
                            <?php echo e($package['duration']); ?>
                        </p>


                        <div class="package-divider"></div>


                        <ul class="package-features">

                            <?php foreach ($package['features'] as $feature): ?>

                                <li>
                                    <span aria-hidden="true">✓</span>
                                    <?php echo e($feature); ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>


                        <a
                            href="#booking"
                            class="btn btn-outline package-select-btn"
                            data-package="<?php echo e($package['name']); ?>"
                        >
                            Choose Package
                            
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- =====================================
         REVIEWS SECTION
    ====================================== -->

    <section class="reviews-section section-padding" id="reviews">

        <div class="container">

            <div class="reviews-layout">

                <div class="reviews-intro">

                    <h2>
                        A Better Shine.
                        <span>Happy Customers.</span>
                    </h2>

                    <p>
                        We believe great service starts with
                        attention to detail and ends with a
                        satisfied customer.
                    </p>

                    <a href="#booking" class="text-link">
                        Experience It Yourself
                    </a>

                </div>


                <div class="reviews-grid">

                    <article class="review-card">

                        <div class="review-stars" role="img" aria-label="5 out of 5 stars">
                            ★★★★★
                        </div>

                        <p>
                            Excellent service. My car looks fresh
                            and clean after the wash. Really
                            impressed with the attention to detail.
                        </p>

                        <div class="review-author">

                            <div class="review-avatar">
                                A
                            </div>

                            <div>
                                <h3>Alex Morgan</h3>
                                <span>Sample review</span>
                            </div>

                        </div>

                    </article>


                    <article class="review-card">

                        <div class="review-stars" role="img" aria-label="5 out of 5 stars">
                            ★★★★★
                        </div>

                        <p>
                            Professional team and great results.
                            The interior cleaning made a huge
                            difference. Highly recommended.
                        </p>

                        <div class="review-author">

                            <div class="review-avatar">
                                J
                            </div>

                            <div>
                                <h3>James Wilson</h3>
                                <span>Sample review</span>
                            </div>

                        </div>

                    </article>


                    <article class="review-card">

                        <div class="review-stars" role="img" aria-label="5 out of 5 stars">
                            ★★★★★
                        </div>

                        <p>
                            Great experience from start to finish.
                            Easy booking and quality service.
                        </p>

                        <div class="review-author">

                            <div class="review-avatar">
                                S
                            </div>

                            <div>
                                <h3>Sarah Ahmed</h3>
                                <span>Sample review</span>
                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         BOOKING SECTION
    ====================================== -->

    <section class="booking-section section-padding" id="booking">

        <div class="container">

            <div class="booking-layout">

                <div class="booking-info">

                    <h2>
                        Your Car Deserves
                        <span>Some Extra Care.</span>
                    </h2>

                    <p>
                        Choose your preferred package, select a
                        convenient time, and send us your
                        appointment request.
                    </p>


                    <div class="booking-detail">

                        <span class="booking-detail-icon">01</span>

                        <div>
                            <h3>Choose Your Service</h3>
                            <p>Select the package that suits your vehicle.</p>
                        </div>

                    </div>


                    <div class="booking-detail">

                        <span class="booking-detail-icon">02</span>

                        <div>
                            <h3>Select a Date & Time</h3>
                            <p>Choose a convenient appointment slot.</p>
                        </div>

                    </div>


                    <div class="booking-detail">

                        <span class="booking-detail-icon">03</span>

                        <div>
                            <h3>Confirm Your Booking</h3>
                            <p>Submit your details to request an appointment.</p>
                        </div>

                    </div>

                </div>


                <!-- Booking Form -->

                <div class="booking-form-wrapper">

                    <div class="booking-form-heading">

                        <h3>Book an Appointment</h3>

                        <p>
                            Fill in your details below.
                        </p>

                    </div>


                    <?php if (isset($_GET['sent'])): ?>

                        <div class="form-message success-message" role="status">
                            Request received. We will contact you to confirm your time.
                        </div>

                    <?php endif; ?>


                    <?php if (isset($_GET['error'])): ?>

                        <div class="form-message error-message" role="alert">
                            <?php echo e($errors[$_GET['error']] ?? 'Please check your details and try again.'); ?>
                        </div>

                    <?php endif; ?>


                    <form action="booking.php" method="POST" class="booking-form">

                        <input type="hidden" name="csrf" value="<?php echo e($_SESSION['csrf']); ?>">
                        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <div class="form-group">

                            <label for="customer_name">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="<?php echo $old('customer_name'); ?>"
                                autocomplete="name" maxlength="150"
                                placeholder="Enter your full name"
                                required
                            >

                        </div>


                        <div class="form-row">

                            <div class="form-group">

                                <label for="phone">
                                    Phone Number
                                </label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                value="<?php echo $old('phone'); ?>"
                                autocomplete="tel" maxlength="30"
                                    placeholder="+880"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label for="email">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                value="<?php echo $old('email'); ?>"
                                autocomplete="email" maxlength="150"
                                    placeholder="you@example.com"
                                >

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="vehicle">
                                Vehicle Model
                            </label>

                            <input
                                type="text"
                                id="vehicle"
                                name="vehicle"
                                value="<?php echo $old('vehicle'); ?>"
                                autocomplete="off" maxlength="150"
                                placeholder="e.g. Toyota Corolla"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="package">
                                Select Package
                            </label>

                            <select id="package" name="package" required>

                                <option value="">
                                    Choose a wash package
                                </option>

                                <?php foreach ($packages as $package): ?>

                                    <option value="<?php echo e($package['name']); ?>" <?php echo $old('package') === e($package['name']) ? 'selected' : ''; ?>>
                                        <?php echo e($package['name']); ?>
                                        - <?php echo e(CURRENCY); ?><?php echo e($package['price']); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="form-row">

                            <div class="form-group">

                                <label for="booking_date">
                                    Preferred Date
                                </label>

                                <input
                                    type="date"
                                    id="booking_date"
                                    name="booking_date"
                                value="<?php echo $old('booking_date'); ?>"
                                    min="<?php echo date('Y-m-d'); ?>"
                                    required
                                >

                            </div>


                            <div class="form-group">

                                <label for="booking_time">
                                    Preferred Time
                                </label>

                                <input
                                    type="time"
                                    id="booking_time"
                                    name="booking_time"
                                value="<?php echo $old('booking_time'); ?>"
                                    required
                                >

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="notes">
                                Additional Notes
                                <span>(Optional)</span>
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="4"
                                maxlength="1000"
                                placeholder="Anything we should know about your vehicle?"
                            ><?php echo $old('notes'); ?></textarea>

                        </div>


                        <button type="submit" class="btn btn-primary booking-submit">

                            Submit Booking Request

                            

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================
         FINAL CTA SECTION
    ====================================== -->

    <section class="final-cta-section">

        <div class="container">

            <div class="final-cta-content">

                <h2>
                    Let's Make Your Car
                    <span>Shine Again.</span>
                </h2>

                <a href="#booking" class="btn btn-light">
                    Book Your Wash
                    
                </a>

            </div>

        </div>

    </section>

</main>


<?php include __DIR__ . '/includes/footer.php'; ?>