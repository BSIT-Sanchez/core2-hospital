<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'db.php'; // adjust if your db connection file is in another path

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $query = $conn->prepare("SELECT * FROM lab_records WHERE id = ?");
            $query->bind_param("i", $id);
            $query->execute();
            $result = $query->get_result()->fetch_assoc();
            echo json_encode($result);
        } else {
            $result = $conn->query("SELECT * FROM lab_records ORDER BY id DESC");
            $records = [];
            while ($row = $result->fetch_assoc()) {
                $row['report_path'] = $row['report_path']
                    ? "http://localhost/core2-hospital/api/" . $row['report_path']
                    : null;
                $records[] = $row;
            }
            echo json_encode($records);
        }
        break;

    case 'POST':
        $patient_name = $_POST['patient_name'] ?? '';
        $test_type = $_POST['test_type'] ?? '';
        $result = $_POST['result'] ?? '';
        $test_date = $_POST['date'] ?? '';
        $status = $_POST['status'] ?? 'Pending';
        $report_path = null;

        // Handle file upload if provided
        if (!empty($_FILES['report']['name'])) {
            $uploadDir = 'uploads/lab_reports/';
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . '_' . basename($_FILES['report']['name']);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['report']['tmp_name'], $targetFile)) {
                $report_path = $targetFile;
            }
        }

        $stmt = $conn->prepare("INSERT INTO lab_records (patient_name, test_type, result, test_date, status, report_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $patient_name, $test_type, $result, $test_date, $status, $report_path);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Record added successfully"]);
        } else {
            echo json_encode(["error" => "Failed to add record"]);
        }
        break;

    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $id = intval($_PUT['id']);
        $patient_name = $_PUT['patient_name'] ?? '';
        $test_type = $_PUT['test_type'] ?? '';
        $result = $_PUT['result'] ?? '';
        $test_date = $_PUT['date'] ?? '';
        $status = $_PUT['status'] ?? '';

        $stmt = $conn->prepare("UPDATE lab_records SET patient_name=?, test_type=?, result=?, test_date=?, status=? WHERE id=?");
        $stmt->bind_param("sssssi", $patient_name, $test_type, $result, $test_date, $status, $id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Record updated successfully"]);
        } else {
            echo json_encode(["error" => "Failed to update record"]);
        }
        break;

    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $id = intval($_DELETE['id']);
        $stmt = $conn->prepare("DELETE FROM lab_records WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Record deleted successfully"]);
        } else {
            echo json_encode(["error" => "Failed to delete record"]);
        }
        break;

    default:
        echo json_encode(["error" => "Invalid Request"]);
        break;
}
?>
