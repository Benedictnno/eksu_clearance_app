<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials from environment or defaults
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'eksu_clearance_db';

// Connect to MySQL
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    http_response_code(500);
    die('DB failed: ' . $mysqli->connect_error);
}

// Set timezone
date_default_timezone_set('Africa/Lagos');

// Define base URL
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

define('BASE_URL', $scheme . '://' . $host . $basePath);
