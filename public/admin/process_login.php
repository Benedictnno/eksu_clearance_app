<?php
require_once __DIR__ . '/../../config/helpers.php';

$email = trim($_POST['email'] ?? '');
$pass  = trim($_POST['password'] ?? '');

// If fields are empty, go back to login
if ($email === '' || $pass === '') {
    redirect('login.php'); // was /admin/login.php
}

global $mysqli;

// Look up admin by email
$stmt = $mysqli->prepare('SELECT * FROM admins WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$adm = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Check password
if ($adm && password_verify($pass, $adm['password_hash'])) {
    $_SESSION['admin_id'] = $adm['id'];
    redirect('dashboard.php'); // was /admin/dashboard.php
}

// If login fails
$_SESSION['err'] = 'Invalid credentials';
redirect('login.php'); // was /admin/login.php
