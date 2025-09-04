<?php
require_once __DIR__ . '/../../config/helpers.php';

$matric = trim($_POST['matric_no'] ?? '');
$first  = trim($_POST['first_name'] ?? '');
$last   = trim($_POST['last_name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$dept   = trim($_POST['department'] ?? '');
$pass   = trim($_POST['password'] ?? '');

if ($matric === '' || $last === '' || $pass === '') {
    $_SESSION['flash'] = "Matric, Last Name and Password are required.";
    redirect('../signup.php');
}

global $mysqli;

// Check if matric already exists
$stmt = $mysqli->prepare("SELECT id FROM students WHERE matric_no=?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($exists) {
    $_SESSION['flash'] = "Matric number already registered. Please login.";
    redirect('../signup.php');
}

// Hash password
$hashed = password_hash($pass, PASSWORD_DEFAULT);

// Insert new student
$stmt = $mysqli->prepare("INSERT INTO students (matric_no, first_name, last_name, email, department, created_at, password) VALUES (?,?,?,?,?,NOW(),?)");
$stmt->bind_param("ssssss", $matric, $first, $last, $email, $dept, $hashed);
$stmt->execute();
$student_id = $stmt->insert_id;
$stmt->close();

// Create clearance steps
$res = $mysqli->query("SELECT id FROM clearance_steps ORDER BY step_no ASC");
while ($row = $res->fetch_assoc()) {
    $sid = (int)$row['id'];
    $mysqli->query(
        "INSERT INTO student_clearance_progress (student_id, step_id, status, officer_comment, updated_at) 
         VALUES ($student_id, $sid, 'pending', '', NOW())"
    );
}

$_SESSION['student_id'] = $student_id;
$_SESSION['flash'] = "Signup successful. Welcome!";
redirect('dashboard.php');
