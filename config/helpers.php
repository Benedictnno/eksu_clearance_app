<?php
require_once __DIR__ . '/config.php';

// Escape HTML
function e($s)
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

// Redirect helper
function redirect($p)
{
    header('Location: ' . $p);
    exit;
}

// Auth check helpers
function is_student()
{
    return !empty($_SESSION['student_id']);
}

function is_admin()
{
    return !empty($_SESSION['admin_id']);
}

function is_officer()
{
    return !empty($_SESSION['officer_id']);
}

// Auth require helpers
function require_student()
{
    if (!is_student()) redirect('/login.php');
}

function require_admin()
{
    if (!is_admin()) redirect('/admin/login.php');
}

function require_officer()
{
    if (!is_officer()) redirect('/officer/login.php');
}

// Current user fetchers
function current_student()
{
    global $mysqli;
    if (!is_student()) return null;
    $id = $_SESSION['student_id'];
    $r = $mysqli->query('SELECT * FROM students WHERE id=' . (int) $id);
    return $r ? $r->fetch_assoc() : null;
}

function current_admin()
{
    global $mysqli;
    if (!is_admin()) return null;
    $id = $_SESSION['admin_id'];
    $r = $mysqli->query('SELECT * FROM admins WHERE id=' . (int) $id);
    return $r ? $r->fetch_assoc() : null;
}

function current_officer()
{
    global $mysqli;
    if (!is_officer()) return null;
    $id = $_SESSION['officer_id'];
    $r = $mysqli->query(
        'SELECT o.*, cs.step_no, cs.step_name 
         FROM officers o 
         LEFT JOIN clearance_steps cs ON cs.id = o.step_id 
         WHERE o.id=' . (int) $id
    );
    return $r ? $r->fetch_assoc() : null;
}

// Notification helper
function notify($type, $uid, $msg)
{
    global $mysqli;
    $st = $mysqli->prepare(
        'INSERT INTO notifications (user_type, user_id, message, created_at) 
         VALUES (?, ?, ?, NOW())'
    );
    $st->bind_param('sis', $type, $uid, $msg);
    $st->execute();
    $st->close();
}

// File upload helper
function save_upload($student_id, $step_id, $field = 'file')
{
    if (empty($_FILES[$field]['name'])) return null;

    $orig = $_FILES[$field]['name'];
    $tmp  = $_FILES[$field]['tmp_name'];
    $err  = $_FILES[$field]['error'];
    $size = $_FILES[$field]['size'];

    if ($err !== UPLOAD_ERR_OK) return null;

    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $ext     = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) return null;
    if ($size > 8 * 1024 * 1024) return null; // 8MB limit

    $dir = __DIR__ . '/../public/uploads/' . intval($student_id) . '/' . intval($step_id);
    if (!is_dir($dir)) mkdir($dir, 0775, true);

    $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
    $dest = $dir . '/' . $name;

    if (move_uploaded_file($tmp, $dest)) {
        return '/uploads/' . intval($student_id) . '/' . intval($step_id) . '/' . $name;
    }

    return null;
}
