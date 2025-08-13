<?php
require_once __DIR__ . '/../../config/helpers.php';
require_officer();

$me = current_officer();
global $mysqli;

$student_id = intval($_POST['student_id'] ?? 0);
$step_id    = intval($_POST['step_id'] ?? 0);
$action     = $_POST['action'] ?? 'approve';
$comment    = trim($_POST['comment'] ?? '');

// Validate IDs
if ($student_id <= 0 || $step_id <= 0) {
    redirect('dashboard.php'); // was /officer/dashboard.php
}

// Determine status
$status = ($action === 'reject') ? 'rejected' : 'approved';

// Update progress
$stmt = $mysqli->prepare(
    'UPDATE student_clearance_progress 
     SET status = ?, officer_comment = ?, updated_at = NOW() 
     WHERE student_id = ? AND step_id = ?'
);
$stmt->bind_param('ssii', $status, $comment, $student_id, $step_id);
$stmt->execute();
$stmt->close();

// Notify student
notify('student', $student_id, 'Step update: #' . $step_id . ' is ' . $status . '. ' . $comment);

// Go back to dashboard
redirect('dashboard.php'); // was /officer/dashboard.php
