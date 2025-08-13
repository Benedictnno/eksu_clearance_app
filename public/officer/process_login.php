<?php
require_once __DIR__ . '/../../config/helpers.php';

$email = trim($_POST['email'] ?? '');
$pass  = trim($_POST['password'] ?? '');

// If fields are empty, go back to login
if ($email === '' || $pass === '') {
    redirect('login.php'); // was /officer/login.php
}

global $mysqli;

// Look up officer by email
$stmt = $mysqli->prepare('SELECT * FROM officers WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$off = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Check password
if ($off && password_verify($pass, $off['password_hash'])) {
    $_SESSION['officer_id'] = $off['id'];
    redirect('dashboard.php'); // was /officer/dashboard.php
}

// If login fails
$_SESSION['err'] = 'Invalid credentials';
redirect('login.php'); // was /officer/login.php
