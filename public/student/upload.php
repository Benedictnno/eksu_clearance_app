<?php
require_once __DIR__ . '/../../config/helpers.php';
require_student();

$me = current_student();
global $mysqli;

$step_id = intval($_POST['step_id'] ?? 0);

// If no step ID, go back to dashboard
if ($step_id <= 0) {
    redirect('dashboard.php'); // was /student/dashboard.php
}

$q = $mysqli->query('SELECT cs.step_no FROM clearance_steps cs WHERE cs.id=' . (int)$step_id);
$st = $q->fetch_assoc();
if (!$st) {
    redirect('dashboard.php'); // was /student/dashboard.php
}

$step_no = (int)$st['step_no'];

// Check unlock step
$rows = $mysqli->query(
    'SELECT scp.*, cs.step_no, cs.requires_payment 
     FROM student_clearance_progress scp 
     JOIN clearance_steps cs ON cs.id = scp.step_id 
     WHERE scp.student_id = ' . (int)$me['id'] . ' 
     ORDER BY cs.step_no ASC'
);

$unlock = null;
while ($r = $rows->fetch_assoc()) {
    if ($r['status'] !== 'approved') {
        $unlock = (int)$r['step_no'];
        break;
    }
}

if ($unlock !== $step_no) {
    $_SESSION['err'] = 'You can only submit the current step.';
    redirect('dashboard.php'); // was /student/dashboard.php
}

// Save uploaded file
$rel = save_upload($me['id'], $step_id, 'file');

// Update progress
$stmt = $mysqli->prepare(
    'UPDATE student_clearance_progress 
     SET status = \'pending\', updated_at = NOW() 
     WHERE student_id = ? AND step_id = ?'
);
$stmt->bind_param('ii', $me['id'], $step_id);
$stmt->execute();
$stmt->close();

// Notify officer
$res = $mysqli->query('SELECT o.id FROM officers o WHERE o.step_id = ' . (int)$step_id . ' LIMIT 1');
$off = $res->fetch_assoc();
if ($off) {
    notify('officer', intval($off['id']), 'New submission from student #' . $me['id'] . ' for step ' . $step_no);
}

$_SESSION['ok'] = 'Submitted for review.';

// Redirect back to dashboard
redirect('dashboard.php'); // was /student/dashboard.php
