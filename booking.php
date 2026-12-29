<?php

session_start();
require_once __DIR__ . '/includes/config.php';


// =====================================
// ACCEPT POST REQUESTS ONLY
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#booking');
}


// Bot trap and CSRF check
if (!empty($_POST['website'])) {
    redirect('index.php#booking');
}

foreach ($_POST as $value) {
    if (!is_string($value)) {
        redirect('index.php?error=missing#booking');
    }
}

$_SESSION['old'] = $_POST;

if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '') || empty($_SESSION['csrf'])) {
    redirect('index.php?error=expired#booking');
}

// =====================================
// COLLECT FORM DATA
// =====================================

$customerName = trim($_POST['customer_name'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$vehicle      = trim($_POST['vehicle'] ?? '');
$packageName  = trim($_POST['package'] ?? '');
$bookingDate  = trim($_POST['booking_date'] ?? '');
$bookingTime  = trim($_POST['booking_time'] ?? '');
$notes        = trim($_POST['notes'] ?? '');


// =====================================
// VALIDATE REQUIRED FIELDS
// =====================================

if (
    $customerName === '' ||
    $phone === '' ||
    $vehicle === '' ||
    $packageName === '' ||
    $bookingDate === '' ||
    $bookingTime === ''
) {
    redirect('index.php?error=missing#booking');
}


if (mb_strlen($customerName) > 150 || mb_strlen($vehicle) > 150 || mb_strlen($notes) > 1000 || mb_strlen($email) > 150) {
    redirect('index.php?error=missing#booking');
}

if (!preg_match('/^\+?[0-9 ()-]{7,20}$/', $phone)) {
    redirect('index.php?error=phone#booking');
}

// =====================================
// VALIDATE EMAIL
// =====================================

if (
    $email !== '' &&
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    redirect('index.php?error=email#booking');
}


// =====================================
// VALIDATE PACKAGE
// =====================================

$validPackages = array_column($packages, 'name');

if (!in_array($packageName, $validPackages, true)) {
    redirect('index.php?error=package#booking');
}


// =====================================
// VALIDATE BOOKING DATE
// =====================================

$dateObject = DateTime::createFromFormat('Y-m-d', $bookingDate);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $bookingDate ||
    $bookingDate < date('Y-m-d')
) {
    redirect('index.php?error=date#booking');
}


// =====================================
// VALIDATE BOOKING TIME
// =====================================

$timeObject = DateTime::createFromFormat('H:i', $bookingTime);

if (
    !$timeObject ||
    $timeObject->format('H:i') !== $bookingTime
) {
    redirect('index.php?error=time#booking');
}


[$opens, $closes] = $openingHours[(int) $dateObject->format('N')];

if (
    $bookingTime < $opens ||
    $bookingTime >= $closes ||
    ($bookingDate === date('Y-m-d') && $bookingTime <= date('H:i'))
) {
    redirect('index.php?error=time#booking');
}

// =====================================
// SAVE BOOKING TO DATABASE
// =====================================

try {

    $db = getDBConnection();

    $sql = "INSERT INTO bookings (
                customer_name,
                phone,
                email,
                vehicle,
                package,
                booking_date,
                booking_time,
                notes,
                status
            ) VALUES (
                :customer_name,
                :phone,
                :email,
                :vehicle,
                :package,
                :booking_date,
                :booking_time,
                :notes,
                :status
            )";

    $stmt = $db->prepare($sql);

    $stmt->execute([

        ':customer_name' => $customerName,
        ':phone'         => $phone,
        ':email'         => $email ?: null,
        ':vehicle'       => $vehicle,
        ':package'       => $packageName,
        ':booking_date'  => $bookingDate,
        ':booking_time'  => $bookingTime,
        ':notes'         => $notes ?: null,
        ':status'        => 'pending'

    ]);


    unset($_SESSION['old']);

    // Booking submitted successfully

    redirect('index.php?sent=1#booking');


} catch (PDOException $e) {

    // Log the technical error for the developer.
    error_log('Booking Error: ' . $e->getMessage());

    // Show a general error to the customer.
    redirect('index.php?error=database#booking');

}
