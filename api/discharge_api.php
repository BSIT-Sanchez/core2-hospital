<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // 🟢 GET - Fetch all discharge follow-ups
    case 'GET':
        $result = $conn->query("SELECT * FROM discharge_followups ORDER BY id DESC");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    // 🟢 POST - Create new record
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        if (!$input || !isset($input['patient_name']) || !isset($input['discharge_date'])) {
            echo json_encode(["status" => "error", "message" => "Invalid input"]);
            exit;
        }

        $patient_name = $conn->real_escape_string($input['patient_name']);
        $discharge_date = $conn->real_escape_string($input['discharge_date']);
        $follow_up_date = isset($input['follow_up_date']) ? $conn->real_escape_string($input['follow_up_date']) : null;
        $status = isset($input['status']) ? $conn->real_escape_string($input['status']) : 'Scheduled';

        $query = "INSERT INTO discharge_followups (patient_name, discharge_date, follow_up_date, status)
                  VALUES ('$patient_name', '$discharge_date', " . ($follow_up_date ? "'$follow_up_date'" : "NULL") . ", '$status')";

        if ($conn->query($query)) {
            echo json_encode(["status" => "success", "message" => "Record added successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to add record."]);
        }
        break;

    // 🟡 PUT - Update existing record
    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true); // ✅ Fixed: JSON parsing

        if (!isset($input['id'])) {
            echo json_encode(["status" => "error", "message" => "Missing ID"]);
            exit;
        }

        $id = intval($input['id']);
        $patient_name = $conn->real_escape_string($input['patient_name']);
        $discharge_date = $conn->real_escape_string($input['discharge_date']);
        $follow_up_date = isset($input['follow_up_date']) ? $conn->real_escape_string($input['follow_up_date']) : null;
        $status = isset($input['status']) ? $conn->real_escape_string($input['status']) : 'Scheduled';

        $query = "UPDATE discharge_followups SET 
                    patient_name='$patient_name',
                    discharge_date='$discharge_date',
                    follow_up_date=" . ($follow_up_date ? "'$follow_up_date'" : "NULL") . ",
                    status='$status'
                  WHERE id=$id";

        if ($conn->query($query)) {
            echo json_encode(["status" => "success", "message" => "Record updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update record."]);
        }
        break;

    // 🔴 DELETE - Delete record
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $input);
        if (!isset($input['id'])) {
            echo json_encode(["status" => "error", "message" => "Missing ID"]);
            exit;
        }

        $id = intval($input['id']);
        $query = "DELETE FROM discharge_followups WHERE id=$id";

        if ($conn->query($query)) {
            echo json_encode(["status" => "success", "message" => "Record deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to delete record."]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
        break;
}
?>
