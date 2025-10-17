<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

  // ✅ GET — Fetch all or single record
  case 'GET':
    if (isset($_GET['id'])) {
      $id = intval($_GET['id']);
      $query = "SELECT * FROM doctor_availability WHERE id = $id";
      $result = $conn->query($query);
      echo json_encode($result->fetch_assoc());
    } else {
      $query = "SELECT * FROM doctor_availability ORDER BY availability_date DESC";
      $result = $conn->query($query);
      $data = [];
      while ($row = $result->fetch_assoc()) {
        $data[] = $row;
      }
      echo json_encode($data);
    }
    break;

  // ✅ POST — Add new record
  case 'POST':
    $input = json_decode(file_get_contents("php://input"), true);

    $doctor = $conn->real_escape_string($input['doctor_name'] ?? '');
    $specialty = $conn->real_escape_string($input['specialty'] ?? '');
    $date = $conn->real_escape_string($input['availability_date'] ?? '');
    $slot = $conn->real_escape_string($input['time_slots'] ?? '');

    if (!$doctor || !$specialty || !$date || !$slot) {
      echo json_encode(["status" => "error", "message" => "All fields are required."]);
      exit;
    }

    $sql = "INSERT INTO doctor_availability (doctor_name, specialty, availability_date, time_slots)
            VALUES ('$doctor', '$specialty', '$date', '$slot')";
    if ($conn->query($sql)) {
      echo json_encode(["status" => "success", "message" => "Availability added successfully."]);
    } else {
      echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    break;

  // ✅ PUT — Update record
  case 'PUT':
    $input = json_decode(file_get_contents("php://input"), true);

    $id = intval($input['id'] ?? 0);
    if ($id <= 0) {
      echo json_encode(["status" => "error", "message" => "Invalid ID"]);
      exit;
    }

    $doctor = $conn->real_escape_string($input['doctor_name'] ?? '');
    $specialty = $conn->real_escape_string($input['specialty'] ?? '');
    $date = $conn->real_escape_string($input['availability_date'] ?? '');
    $slot = $conn->real_escape_string($input['time_slots'] ?? '');

    $sql = "UPDATE doctor_availability 
            SET doctor_name='$doctor', specialty='$specialty', availability_date='$date', time_slots='$slot' 
            WHERE id=$id";

    if ($conn->query($sql)) {
      echo json_encode(["status" => "success", "message" => "Availability updated successfully."]);
    } else {
      echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    break;

  // ✅ DELETE — Remove record
  case 'DELETE':
    $id = intval($_GET['id'] ?? 0); // <-- FIXED HERE

    if ($id > 0) {
      $sql = "DELETE FROM doctor_availability WHERE id = $id";
      if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Record deleted successfully."]);
      } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
      }
    } else {
      echo json_encode(["status" => "error", "message" => "Invalid ID"]);
    }
    break;

  default:
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
