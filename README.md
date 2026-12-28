# HYDRO SHINE

A responsive car wash and detailing website with online appointment booking, built with PHP, MySQL and vanilla JavaScript.

## Features

**Website**
- Responsive layout for phones, tablets and desktops
- Sticky header with an accessible hamburger menu (closes on link tap, outside tap or Escape)
- Service overview and four wash packages generated from one configuration array
- Booking button fixed to the bottom of the screen on mobile

**Booking system**
- Appointment requests saved to MySQL with a `pending` status
- Server-side validation of phone, email, package, date and opening hours
- CSRF token, honeypot spam trap and PDO prepared statements
- Specific error messages, with the customer's input preserved

## Tech stack

| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3, JavaScript (no framework) |
| Back end | PHP 8.0+ with PDO and mbstring |
| Database | MySQL or MariaDB |
| Server | Apache (XAMPP for local development) |

## Getting started

1. Clone the repository into your web root (`C:\xampp\htdocs\` on XAMPP):

   ```bash
   git clone https://github.com/lukmanhussenone-web/hydro-shine.git
   ```

2. Start Apache and MySQL.
3. In phpMyAdmin, import `database/hydroshine_db.sql`. It creates the database and the `bookings` table.
4. Open `http://localhost/hydro-shine/`.

## Configuration

Business details, currency, opening hours and packages are set in `includes/config.php`.

The default database settings suit a local XAMPP install. For a live server, create `includes/config.local.php`:

```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database');
define('DB_USER', 'your_user');
define('DB_PASS', 'your_password');
```

This file is listed in `.gitignore`. Never commit it.

## Project structure

```text
hydro-shine/
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── database/hydroshine_db.sql
├── includes/
│   ├── config.php
│   ├── header.php
│   └── footer.php
├── index.php
└── booking.php
```

## Before going live

- [ ] Replace the placeholder phone number, email and address
- [ ] Confirm prices and opening hours (the footer and hero text are edited separately)
- [ ] Replace the sample reviews with real ones, or remove the section
- [ ] Add the live database credentials and enable HTTPS

## Roadmap

- Password-protected admin page for managing bookings
- Booking confirmation by email or SMS
- Prevention of double-booked time slots

## Author

**Lukman Hussen**, PHP & Laravel developer, Sylhet, Bangladesh
[GitHub](https://github.com/lukmanhussenone-web) · [Portfolio](https://lukmanweb.great-site.net/)
