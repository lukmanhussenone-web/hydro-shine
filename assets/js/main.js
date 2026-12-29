'use strict';

document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // MOBILE NAVIGATION
    // =====================================

    const menuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuToggle && mobileMenu) {

        menuToggle.addEventListener('click', function () {

            const isOpen = mobileMenu.classList.toggle('active');

            menuToggle.classList.toggle('active', isOpen);

            menuToggle.setAttribute('aria-expanded', isOpen);

            document.body.classList.toggle('menu-open', isOpen);

        });


        // Close menu after clicking a navigation link

        const menuLinks = mobileMenu.querySelectorAll('a');

        menuLinks.forEach(function (link) {

            link.addEventListener('click', function () {

                mobileMenu.classList.remove('active');
                menuToggle.classList.remove('active');

                menuToggle.setAttribute('aria-expanded', 'false');

                document.body.classList.remove('menu-open');

            });

        });


        // Close menu when clicking outside

        document.addEventListener('click', function (event) {

            const clickedInsideMenu = mobileMenu.contains(event.target);
            const clickedToggle = menuToggle.contains(event.target);

            if (!clickedInsideMenu && !clickedToggle) {

                mobileMenu.classList.remove('active');
                menuToggle.classList.remove('active');

                menuToggle.setAttribute('aria-expanded', 'false');

                document.body.classList.remove('menu-open');

            }

        });

    }


    // Escape closes the menu and returns focus to the button
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('active')) {
            menuToggle.click();
            menuToggle.focus();
        }
    });

    if (menuToggle) {
        new MutationObserver(function () {
            const open = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        }).observe(menuToggle, { attributes: true, attributeFilter: ['aria-expanded'] });
    }


    // =====================================
    // PACKAGE SELECTION
    // =====================================

    const packageButtons = document.querySelectorAll('.package-select-btn');
    const packageSelect = document.getElementById('package');

    if (packageButtons.length && packageSelect) {

        packageButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                const selectedPackage = this.dataset.package;

                if (selectedPackage) {

                    packageSelect.value = selectedPackage;

                }

            });

        });

    }


    // =====================================
    // BOOKING DATE VALIDATION
    // =====================================

    const bookingDate = document.getElementById('booking_date');

    if (bookingDate) {

        const today = new Date();

        const year = today.getFullYear();

        const month = String(today.getMonth() + 1).padStart(2, '0');

        const day = String(today.getDate()).padStart(2, '0');

        const formattedDate = `${year}-${month}-${day}`;

        bookingDate.setAttribute('min', formattedDate);

    }


    // =====================================
    // REVIEWS CAROUSEL
    // =====================================

    const reviewsGrid = document.querySelector('.reviews-grid');

    if (reviewsGrid) {

        let isDragging = false;
        let startX = 0;
        let scrollStart = 0;

        reviewsGrid.addEventListener('mousedown', function (event) {

            if (window.innerWidth > 768) return;

            isDragging = true;

            startX = event.pageX;
            scrollStart = reviewsGrid.scrollLeft;

        });


        reviewsGrid.addEventListener('mousemove', function (event) {

            if (!isDragging) return;

            event.preventDefault();

            const distance = event.pageX - startX;

            reviewsGrid.scrollLeft = scrollStart - distance;

        });


        document.addEventListener('mouseup', function () {

            isDragging = false;

        });

    }


    // =====================================
    // CLOSE MOBILE MENU ON RESIZE
    // =====================================

    window.addEventListener('resize', function () {

        if (window.innerWidth > 900 && mobileMenu && menuToggle) {

            mobileMenu.classList.remove('active');
            menuToggle.classList.remove('active');

            menuToggle.setAttribute('aria-expanded', 'false');

            document.body.classList.remove('menu-open');

        }

    });


    // =====================================
    // BOOKING FORM SUBMISSION FEEDBACK
    // =====================================

    const bookingForm = document.querySelector('.booking-form');

    if (bookingForm) {

        bookingForm.addEventListener('submit', function (event) {

            if (!bookingForm.checkValidity()) {

                event.preventDefault();

                bookingForm.reportValidity();

            }

        });

    }

});