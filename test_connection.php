<?php
// test_connection.php
header('Content-Type: application/json');

try {
    require_once 'config.php';
    
    // Test database connection
    $conn = getMySQLiConnection();
    
    // Test if tables exist and get basic stats
    $stats = [];
    
    // Check students table
    $result = $conn->query("SELECT COUNT(*) as count FROM students");
    $stats['students'] = $result->fetch_assoc()['count'];
    
    // Check courses table
    $result = $conn->query("SELECT COUNT(*) as count FROM courses");
    $stats['courses'] = $result->fetch_assoc()['count'];
    
    // Check teachers table
    $result = $conn->query("SELECT COUNT(*) as count FROM teachers");
    $stats['teachers'] = $result->fetch_assoc()['count'];
    
    $conn->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Database connection successful',
        'database' => DB_NAME,
        'stats' => $stats
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
