    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="site-footer" id="contact">

        <div class="container">

            <div class="footer-grid">

                <!-- Brand Information -->

                <div class="footer-brand">

                    <a href="index.php" class="brand footer-logo">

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

                    <p>
                        Premium car wash and detailing services.
                        We bring back the shine your vehicle deserves.
                    </p>

                </div>


                <!-- Quick Links -->

                <div class="footer-column">

                    <h3>Quick Links</h3>

                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#services">Our Services</a></li>
                        <li><a href="index.php#packages">Wash Packages</a></li>
                        <li><a href="index.php#reviews">Customer Reviews</a></li>
                        <li><a href="index.php#booking">Book Appointment</a></li>
                    </ul>

                </div>


                <!-- Opening Hours -->

                <div class="footer-column">

                    <h3>Opening Hours</h3>

                    <ul class="opening-hours">

                        <li>
                            <span>Monday – Friday</span>
                            <span>8:00 AM – 8:00 PM</span>
                        </li>

                        <li>
                            <span>Saturday</span>
                            <span>9:00 AM – 7:00 PM</span>
                        </li>

                        <li>
                            <span>Sunday</span>
                            <span>9:00 AM – 5:00 PM</span>
                        </li>

                    </ul>

                </div>


                <!-- Contact Information -->

                <div class="footer-column">

                    <h3>Get In Touch</h3>

                    <ul class="footer-contact">

                        <li>
                            <span>Address</span>
                            <p><?php echo e(BUSINESS_ADDRESS); ?></p>
                        </li>

                        <li>
                            <span>Phone</span>
                            <a href="tel:<?php echo e(preg_replace('/[^+0-9]/', '', BUSINESS_PHONE)); ?>">
                                <?php echo e(BUSINESS_PHONE); ?>
                            </a>
                        </li>

                        <li>
                            <span>Email</span>
                            <a href="mailto:<?php echo e(BUSINESS_EMAIL); ?>">
                                <?php echo e(BUSINESS_EMAIL); ?>
                            </a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- Footer Bottom -->

            <div class="footer-bottom">

                <p>
                    &copy; <?php echo date('Y'); ?>
                    <?php echo e(SITE_NAME); ?>.
                    All rights reserved.
                </p>

            </div>

        </div>

    </footer>


    <!-- =====================================
         MOBILE STICKY BOOKING BUTTON
    ====================================== -->

    <div class="mobile-sticky-booking">

        <a href="index.php#booking" class="btn btn-primary">
            Book Your Wash
            
        </a>

    </div>


    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <script src="assets/js/main.js"></script>

</body>
</html>