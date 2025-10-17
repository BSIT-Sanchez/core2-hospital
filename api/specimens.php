<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php"; // Adjust path to your DB connection

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM specimens WHERE id = ?");
            $stmt->bind_param("i", $id);
        } else {
            $stmt = $conn->prepare("SELECT * FROM specimens ORDER BY created_at DESC");
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['patient_name'], $data['test_type'], $data['collection_date'], $data['status'])) {
            echo json_encode(["status"=>"error","message"=>"Invalid input"]);
            exit;
        }

        // Auto-generate specimen_id
        $latest = $conn->query("SELECT specimen_id FROM specimens ORDER BY id DESC LIMIT 1");
        $newId = "SPC-1001";
        if ($latest->num_rows > 0) {
            $row = $latest->fetch_assoc();
            $num = intval(substr($row['specimen_id'],4)) + 1;
            $newId = "SPC-" . str_pad($num, 4, "0", STR_PAD_LEFT);
        }

        $stmt = $conn->prepare("INSERT INTO specimens (specimen_id, patient_name, test_type, collection_date, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $newId, $data['patient_name'], $data['test_type'], $data['collection_date'], $data['status']);

        if($stmt->execute()){
            echo json_encode(["status"=>"success","message"=>"Specimen added"]);
        } else {
            echo json_encode(["status"=>"error","message"=>"Failed to add specimen"]);
        }
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['id'])) {
            echo json_encode(["status"=>"error","message"=>"Missing specimen ID"]);
            exit;
        }
        $stmt = $conn->prepare("UPDATE specimens SET patient_name=?, test_type=?, collection_date=?, status=? WHERE id=?");
        $stmt->bind_param("ssssi", $data['patient_name'], $data['test_type'], $data['collection_date'], $data['status'], $data['id']);

        if($stmt->execute()){
            echo json_encode(["status"=>"success","message"=>"Specimen updated"]);
        } else {
            echo json_encode(["status"=>"error","message"=>"Failed to update specimen"]);
        }
        break;

    case "DELETE":
        if (!isset($_GET['id'])) {
            echo json_encode(["status"=>"error","message"=>"Missing specimen ID"]);
            exit;
        }
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM specimens WHERE id=?");
        $stmt->bind_param("i",$id);
        if($stmt->execute()){
            echo json_encode(["status"=>"success","message"=>"Specimen deleted"]);
        } else {
            echo json_encode(["status"=>"error","message"=>"Failed to delete specimen"]);
        }
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid request method"]);
}
?>
