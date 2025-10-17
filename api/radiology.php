<?php
header('Content-Type: application/json');
include 'db.php'; // Include your DB connection

$method = $_SERVER['REQUEST_METHOD'];

// Get input data
$input = json_decode(file_get_contents("php://input"), true);

switch($method) {

    case 'GET':
        if(isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM radiology_records WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        } else {
            $result = $conn->query("SELECT * FROM radiology_records ORDER BY scan_date DESC");
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        }
        break;

    case 'POST':
        $patient_name = $conn->real_escape_string($input['patient_name']);
        $scan_type = $conn->real_escape_string($input['scan_type']);
        $scan_date = $conn->real_escape_string($input['scan_date']);
        $scan_file = isset($input['scan_file']) ? $conn->real_escape_string($input['scan_file']) : NULL;

        $stmt = $conn->prepare("INSERT INTO radiology_records (patient_name, scan_type, scan_date, scan_file) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $patient_name, $scan_type, $scan_date, $scan_file);

        if($stmt->execute()) {
            echo json_encode(['status'=>'success', 'message'=>'Radiology record added']);
        } else {
            echo json_encode(['status'=>'error', 'message'=>$stmt->error]);
        }
        break;

    case 'PUT':
        $id = intval($input['id']);
        $patient_name = $conn->real_escape_string($input['patient_name']);
        $scan_type = $conn->real_escape_string($input['scan_type']);
        $scan_date = $conn->real_escape_string($input['scan_date']);
        $scan_file = isset($input['scan_file']) ? $conn->real_escape_string($input['scan_file']) : NULL;

        $stmt = $conn->prepare("UPDATE radiology_records SET patient_name=?, scan_type=?, scan_date=?, scan_file=? WHERE id=?");
        $stmt->bind_param("ssssi", $patient_name, $scan_type, $scan_date, $scan_file, $id);

        if($stmt->execute()) {
            echo json_encode(['status'=>'success', 'message'=>'Radiology record updated']);
        } else {
            echo json_encode(['status'=>'error', 'message'=>$stmt->error]);
        }
        break;

    case 'DELETE':
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM radiology_records WHERE id=?");
        $stmt->bind_param("i", $id);

        if($stmt->execute()) {
            echo json_encode(['status'=>'success', 'message'=>'Radiology record deleted']);
        } else {
            echo json_encode(['status'=>'error', 'message'=>$stmt->error]);
        }
        break;

    default:
        echo json_encode(['status'=>'error', 'message'=>'Invalid request method']);
        break;
}

$conn->close();
?>
