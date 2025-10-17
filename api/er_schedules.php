<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php'; // adjust the path if needed

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

  // ---------------- GET ALL SCHEDULES ----------------
  case 'GET':
    $result = $conn->query("SELECT * FROM er_schedules ORDER BY schedule_date DESC");
    $schedules = [];
    while ($row = $result->fetch_assoc()) {
      $schedules[] = $row;
    }
    echo json_encode($schedules);
    break;

  // ---------------- ADD NEW SCHEDULE ----------------
  case 'POST':
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['doctor_name'], $data['shift_time'], $data['schedule_date'])) {
      echo json_encode(["error" => "Missing required fields"]);
      exit;
    }

    $stmt = $conn->prepare("INSERT INTO er_schedules (doctor_name, shift_time, schedule_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $data['doctor_name'], $data['shift_time'], $data['schedule_date']);

    if ($stmt->execute()) {
      echo json_encode(["message" => "ER schedule added successfully"]);
    } else {
      echo json_encode(["error" => $stmt->error]);
    }
    break;

  // ---------------- UPDATE SCHEDULE ----------------
  case 'PUT':
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['id'])) {
      echo json_encode(["error" => "Missing schedule ID"]);
      exit;
    }

    $stmt = $conn->prepare("UPDATE er_schedules SET doctor_name=?, shift_time=?, schedule_date=? WHERE id=?");
    $stmt->bind_param("sssi", $data['doctor_name'], $data['shift_time'], $data['schedule_date'], $data['id']);

    if ($stmt->execute()) {
      echo json_encode(["message" => "ER schedule updated successfully"]);
    } else {
      echo json_encode(["error" => $stmt->error]);
    }
    break;

  // ---------------- DELETE SCHEDULE ----------------
  case 'DELETE':
    parse_str($_SERVER['QUERY_STRING'], $params);
    if (!isset($params['id'])) {
      echo json_encode(["error" => "Missing ID parameter"]);
      exit;
    }

    $id = intval($params['id']);
    $stmt = $conn->prepare("DELETE FROM er_schedules WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
      echo json_encode(["message" => "ER schedule deleted successfully"]);
    } else {
      echo json_encode(["error" => $stmt->error]);
    }
    break;

  default:
    echo json_encode(["error" => "Invalid request method"]);
    break;
}
?>
