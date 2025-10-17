<?php
// Set header for JSON response
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include the database connection file
include 'db.php'; // Use your db.php connection

// Ensure the request method is GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed. Only GET is supported.']);
    exit;
}

$counts = [];
$status = 'success';
$message = 'Dashboard counts fetched successfully.';

// Function to safely fetch the count from a table
function get_table_count($conn, $table_name) {
    $sql = "SELECT COUNT(*) AS count FROM " . $table_name;
    
    // Check if the table name is valid/safe (basic sanitization)
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $table_name)) {
        return ['count' => 0, 'error' => "Invalid table name: " . $table_name];
    }
    
    $result = $conn->query($sql);
    
    if ($result === FALSE) {
        return ['count' => 0, 'error' => "SQL Error on {$table_name}: " . $conn->error];
    }
    
    $row = $result->fetch_assoc();
    return ['count' => (int)$row['count'], 'error' => null];
}

// 1. Get count of ER Schedules
$er_schedules_data = get_table_count($conn, 'er_schedules');
$counts['er_schedules'] = $er_schedules_data['count'];

// 2. Get count of Lab Records
$lab_records_data = get_table_count($conn, 'lab_records');
$counts['lab_records'] = $lab_records_data['count'];

// 3. Get count of Outpatient Appointments
$outpatient_appointments_data = get_table_count($conn, 'outpatient_appointments');
$counts['outpatient_appointments'] = $outpatient_appointments_data['count'];

// 4. Get count of Patients
$patients_data = get_table_count($conn, 'patients');
$counts['patients'] = $patients_data['count'];

// Check for any database errors during the process
if ($er_schedules_data['error'] || $lab_records_data['error'] || $outpatient_appointments_data['error'] || $patients_data['error']) {
    $status = 'error';
    $message = 'One or more counts failed due to a database error.';
    http_response_code(500); // Internal Server Error
} else {
    http_response_code(200);
}

// Close the connection and return the JSON response
$conn->close();

echo json_encode([
    'status' => $status,
    'message' => $message,
    'data' => $counts
]);
?>