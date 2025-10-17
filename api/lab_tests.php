<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php"; // ← adjust path if needed

$method = $_SERVER['REQUEST_METHOD'];

// Convert JSON body into PHP object
$input = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    // ✅ GET — Fetch all or single
    case "GET":
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $query = $conn->prepare("SELECT * FROM lab_tests WHERE id = ?");
            $query->bind_param("i", $id);
            $query->execute();
            $result = $query->get_result()->fetch_assoc();
            echo json_encode($result ?: ["message" => "No record found"]);
        } else {
            $result = $conn->query("SELECT * FROM lab_tests ORDER BY created_at DESC");
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            echo json_encode($data);
        }
        break;

    // ✅ POST — Add new test
    case "POST":
        if (!isset($input['test_name'], $input['category'], $input['cost'], $input['status'])) {
            echo json_encode(["status" => "error", "message" => "Invalid input"]);
            exit;
        }

        $test_name = $conn->real_escape_string($input['test_name']);
        $category  = $conn->real_escape_string($input['category']);
        $cost      = floatval($input['cost']);
        $status    = $conn->real_escape_string($input['status']);

        $stmt = $conn->prepare("INSERT INTO lab_tests (test_name, category, cost, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $test_name, $category, $cost, $status);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Test added successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => $stmt->error]);
        }
        break;

    // ✅ PUT — Update test
    case "PUT":
        if (!isset($_GET['id'])) {
            echo json_encode(["status" => "error", "message" => "Missing ID"]);
            exit;
        }

        $id        = intval($_GET['id']);
        $test_name = $conn->real_escape_string($input['test_name']);
        $category  = $conn->real_escape_string($input['category']);
        $cost      = floatval($input['cost']);
        $status    = $conn->real_escape_string($input['status']);

        $stmt = $conn->prepare("UPDATE lab_tests SET test_name=?, category=?, cost=?, status=? WHERE id=?");
        $stmt->bind_param("ssdsi", $test_name, $category, $cost, $status, $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Test updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => $stmt->error]);
        }
        break;

    // ✅ DELETE — Remove test
    case "DELETE":
        if (!isset($_GET['id'])) {
            echo json_encode(["status" => "error", "message" => "Missing ID"]);
            exit;
        }

        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM lab_tests WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Test deleted successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => $stmt->error]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
