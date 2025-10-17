<?php
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // GET ALL or SINGLE
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM surgery_schedules WHERE id = $id");
            echo json_encode($result->fetch_assoc());
        } else {
            $result = $conn->query("SELECT * FROM surgery_schedules ORDER BY datetime DESC");
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            echo json_encode($data);
        }
        break;

    // CREATE
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        $patient_name = $conn->real_escape_string($input['patient_name']);
        $surgery_type = $conn->real_escape_string($input['surgery_type']);
        $or_room = $conn->real_escape_string($input['or_room']);
        $datetime = $conn->real_escape_string($input['datetime']);
        $surgeon = $conn->real_escape_string($input['surgeon']);
        $status = $conn->real_escape_string($input['status'] ?? 'Pending');

        $sql = "INSERT INTO surgery_schedules (patient_name, surgery_type, or_room, datetime, surgeon, status)
                VALUES ('$patient_name', '$surgery_type', '$or_room', '$datetime', '$surgeon', '$status')";

        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Surgery schedule added"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    // UPDATE
    case 'PUT':
        parse_str(file_get_contents("php://input"), $input);
        $id = intval($input['id']);
        $patient_name = $conn->real_escape_string($input['patient_name']);
        $surgery_type = $conn->real_escape_string($input['surgery_type']);
        $or_room = $conn->real_escape_string($input['or_room']);
        $datetime = $conn->real_escape_string($input['datetime']);
        $surgeon = $conn->real_escape_string($input['surgeon']);
        $status = $conn->real_escape_string($input['status']);

        $sql = "UPDATE surgery_schedules SET 
                patient_name='$patient_name', 
                surgery_type='$surgery_type', 
                or_room='$or_room', 
                datetime='$datetime', 
                surgeon='$surgeon', 
                status='$status' 
                WHERE id=$id";

        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Surgery schedule updated"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    // DELETE
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $input);
        $id = intval($input['id']);
        if ($conn->query("DELETE FROM surgery_schedules WHERE id = $id")) {
            echo json_encode(["status" => "success", "message" => "Surgery schedule deleted"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
        break;
}

$conn->close();
?>
