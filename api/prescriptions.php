<?php
// Set headers for CORS and JSON response
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: *"); // Allow all methods
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight request (necessary for PUT/DELETE in browsers)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

include 'db.php'; // Ensure this file establishes the $conn MySQLi connection

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // ---------------------- CREATE (POST) ----------------------
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Basic validation
        if(!isset($data['patient_name'], $data['doctor_name'], $data['medications'], $data['prescription_date'])) {
            http_response_code(400); // Bad Request
            echo json_encode(['status'=>'error','message'=>'Missing required fields: patient_name, doctor_name, medications, and prescription_date.']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO prescriptions (patient_name, doctor_name, medications, prescription_date) VALUES (?, ?, ?, ?)");
        // 'ssss' - all are treated as strings
        $stmt->bind_param("ssss", $data['patient_name'], $data['doctor_name'], $data['medications'], $data['prescription_date']);
        
        if($stmt->execute()){
            http_response_code(201); // Created
            echo json_encode(['status'=>'success','message'=>'Prescription created successfully.','id'=>$stmt->insert_id]);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(['status'=>'error','message'=>'Database error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    // ---------------------- READ (GET) ----------------------
    case 'GET':
        if(isset($_GET['id'])){
            // Read single record
            $stmt = $conn->prepare("SELECT id, patient_name, doctor_name, medications, prescription_date FROM prescriptions WHERE id=?");
            $stmt->bind_param("i", $_GET['id']);
        } else {
            // Read all records
            $stmt = $conn->prepare("SELECT id, patient_name, doctor_name, medications, prescription_date FROM prescriptions ORDER BY prescription_date DESC");
        }
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $rows = [];
            while($row = $result->fetch_assoc()){
                $rows[] = $row;
            }
            http_response_code(200);
            echo json_encode($rows);
        } else {
            http_response_code(500);
            echo json_encode(['status'=>'error','message'=>'Database error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    // ---------------------- UPDATE (PUT) ----------------------
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        
        if(!isset($data['id'], $data['patient_name'], $data['doctor_name'], $data['medications'], $data['prescription_date'])){
            http_response_code(400);
            echo json_encode(['status'=>'error','message'=>'Missing required fields for update (id, patient_name, doctor_name, medications, prescription_date).']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE prescriptions SET patient_name=?, doctor_name=?, medications=?, prescription_date=? WHERE id=?");
        // 'sssi' - four strings, one integer
        $stmt->bind_param("ssssi", $data['patient_name'], $data['doctor_name'], $data['medications'], $data['prescription_date'], $data['id']);
        
        if($stmt->execute()){
            if ($stmt->affected_rows > 0) {
                http_response_code(200);
                echo json_encode(['status'=>'success','message'=>'Prescription updated successfully.']);
            } else {
                // If ID is valid but no change was made
                http_response_code(200);
                echo json_encode(['status'=>'success','message'=>'Prescription found, but no changes were applied.']);
            }
        } else {
            http_response_code(500);
            echo json_encode(['status'=>'error','message'=>'Database error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    // ---------------------- DELETE (DELETE) ----------------------
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        
        if(!isset($data['id'])){
            http_response_code(400);
            echo json_encode(['status'=>'error','message'=>'Missing id for deletion.']);
            exit;
        }
        
        $stmt = $conn->prepare("DELETE FROM prescriptions WHERE id=?");
        $stmt->bind_param("i", $data['id']);
        
        if($stmt->execute()){
            if ($stmt->affected_rows > 0) {
                http_response_code(200);
                echo json_encode(['status'=>'success','message'=>'Prescription deleted successfully.']);
            } else {
                http_response_code(404);
                echo json_encode(['status'=>'error','message'=>'Prescription not found.']);
            }
        } else {
            http_response_code(500);
            echo json_encode(['status'=>'error','message'=>'Database error: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    // ---------------------- Default ----------------------
    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(['status'=>'error','message'=>'Method not allowed']);
        break;
}

$conn->close();
?>