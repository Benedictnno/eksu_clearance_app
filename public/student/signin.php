<?php
require_once __DIR__ . '/../../config/helpers.php';

$matric = trim($_POST['matric_no'] ?? '');
$pass   = trim($_POST['password'] ?? '');

if ($matric === '' || $pass === '') {
    $_SESSION['flash'] = "Matric No and Password are required.";
    redirect('../login.php');
}

global $mysqli;

$stmt = $mysqli->prepare("SELECT * FROM students WHERE matric_no=?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student || !password_verify($pass, $student['password'])) {
    $_SESSION['flash'] = "Invalid matric number or password.";
    redirect('../login.php');
}

$_SESSION['student_id'] = $student['id'];
$_SESSION['flash'] = "Welcome back, " . $student['first_name'] . "!";
redirect('dashboard.php');
