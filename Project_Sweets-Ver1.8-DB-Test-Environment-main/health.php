<?php
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// Simple health check that verifies database connection
include 'db_connection.php';

$status = array(
    'status' => 'error',
    'message' => 'Database connection failed'
);

if ($conn && $conn->ping()) {
    $status = array(
        'status' => 'ok',
        'message' => 'Server is running and database is connected'
    );
}

$conn->close();
echo json_encode($status);
?>