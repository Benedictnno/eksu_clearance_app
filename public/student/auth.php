<?php
require_once __DIR__ . '/../../config/helpers.php';

$matric = trim($_POST['matric_no'] ?? '');
$last   = trim($_POST['last_name'] ?? '');
$first  = trim($_POST['first_name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$dept   = trim($_POST['department'] ?? '');

// If required fields missing, go back to login
if ($matric === '' || $last === '') {
    redirect('../login.php'); // was /login.php
} 

global $mysqli;

// Check if student exists
$stmt = $mysqli->prepare('SELECT * FROM students WHERE LOWER(matric_no) = LOWER(?) AND LOWER(last_name) = LOWER(?)');
$stmt->bind_param('ss', $matric, $last);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    // Insert new student
    $stmt = $mysqli->prepare('INSERT INTO students (matric_no, first_name, last_name, email, department, created_at) VALUES (?,?,?,?,?,NOW())');
    $stmt->bind_param('sssss', $matric, $first, $last, $email, $dept);
    $stmt->execute();
    $student_id = $stmt->insert_id;
    $stmt->close();

    // Create clearance steps for new student
    $res = $mysqli->query('SELECT id FROM clearance_steps ORDER BY step_no ASC');
    while ($row = $res->fetch_assoc()) {
        $sid = (int)$row['id'];
        $mysqli->query(
            'INSERT INTO student_clearance_progress (student_id, step_id, status, officer_comment, updated_at) 
             VALUES (' . (int)$student_id . ',' . $sid . ',\'pending\',\'\', NOW())'
        );
    }
} else {
    $student_id = $student['id'];
}

// Save to session
$_SESSION['student_id'] = $student_id;

// Redirect to dashboard
redirect('dashboard.php'); // was /student/dashboard.php
