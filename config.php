<?php
// Database Configuration File
// config.php

// Database settings
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root'); // Change this to your MySQL username
define('DB_PASSWORD', ''); // Change this to your MySQL password
define('DB_NAME', 'dawooduni');
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('APP_NAME', 'Dawood University Management System');
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'Student Management Team');

// Error reporting (set to false in production)
define('DEBUG_MODE', true);

// Database connection function
function getDatabaseConnection() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    try {
        $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die("Database connection failed: " . $e->getMessage());
        } else {
            die("Database connection failed. Please try again later.");
        }
    }
}

// MySQLi connection function (alternative)
function getMySQLiConnection() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        if (DEBUG_MODE) {
            die("Connection failed: " . $conn->connect_error);
        } else {
            die("Database connection failed. Please try again later.");
        }
    }
    
    $conn->set_charset(DB_CHARSET);
    return $conn;
}

// Utility functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function formatAttendance($attendance) {
    if ($attendance >= 75) {
        return ['class' => 'bg-success', 'text' => 'Good'];
    } elseif ($attendance >= 50) {
        return ['class' => 'bg-warning', 'text' => 'Average'];
    } else {
        return ['class' => 'bg-danger', 'text' => 'Poor'];
    }
}

function getBadgeClass($type, $value) {
    switch ($type) {
        case 'attendance':
            return $value >= 75 ? 'bg-success' : ($value >= 50 ? 'bg-warning' : 'bg-danger');
        case 'course':
            return 'bg-info';
        case 'department':
            return 'bg-success';
        case 'id':
            return 'bg-primary';
        default:
            return 'bg-secondary';
    }
}

// Response helper functions
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function errorResponse($message, $status = 400) {
    jsonResponse(['error' => $message, 'status' => $status], $status);
}

function successResponse($data, $message = 'Success') {
    jsonResponse(['data' => $data, 'message' => $message, 'status' => 200]);
}
?>
