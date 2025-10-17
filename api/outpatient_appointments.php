<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'db.php'; // make sure this file returns $conn = new mysqli(...);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

  // 🟩 READ ALL or ONE
  case 'GET':
    if (isset($_GET['id'])) {
      $id = intval($_GET['id']);
      $result = $conn->query("SELECT * FROM outpatient_appointments WHERE id = $id");
      echo json_encode($result->fetch_assoc());
    } else {
      $result = $conn->query("SELECT * FROM outpatient_appointments ORDER BY appointment_datetime DESC");
      $appointments = [];
      while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
      }
      echo json_encode($appointments);
    }
    break;

  // 🟦 CREATE
  case 'POST':
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) {
      echo json_encode(["status" => "error", "message" => "Invalid JSON."]);
      exit;
    }

    $patient_name = $conn->real_escape_string($data['patient_name']);
    $doctor_name = $conn->real_escape_string($data['doctor_name']);
    $appointment_datetime = $conn->real_escape_string($data['appointment_datetime']);
    $status = isset($data['status']) ? $conn->real_escape_string($data['status']) : 'Pending';

    $sql = "INSERT INTO outpatient_appointments (patient_name, doctor_name, appointment_datetime, status)
            VALUES ('$patient_name', '$doctor_name', '$appointment_datetime', '$status')";

    if ($conn->query($sql)) {
      echo json_encode(["status" => "success", "message" => "Appointment added successfully."]);
    } else {
      echo json_encode(["status" => "error", "message" => "Failed to add appointment."]);
    }
    break;

  // 🟨 UPDATE
  case 'PUT':
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['id'])) {
      echo json_encode(["status" => "error", "message" => "Missing appointment ID."]);
      exit;
    }

    $id = intval($data['id']);
    $patient_name = $conn->real_escape_string($data['patient_name']);
    $doctor_name = $conn->real_escape_string($data['doctor_name']);
    $appointment_datetime = $conn->real_escape_string($data['appointment_datetime']);
    $status = $conn->real_escape_string($data['status']);

    $sql = "UPDATE outpatient_appointments
            SET patient_name='$patient_name', doctor_name='$doctor_name',
                appointment_datetime='$appointment_datetime', status='$status'
            WHERE id=$id";

    if ($conn->query($sql)) {
      echo json_encode(["status" => "success", "message" => "Appointment updated successfully."]);
    } else {
      echo json_encode(["status" => "error", "message" => "Failed to update appointment."]);
    }
    break;

  // 🟥 DELETE
  case 'DELETE':
    if (!isset($_GET['id'])) {
      echo json_encode(["status" => "error", "message" => "Missing appointment ID."]);
      exit;
    }
    $id = intval($_GET['id']);
    $sql = "DELETE FROM outpatient_appointments WHERE id = $id";

    if ($conn->query($sql)) {
      echo json_encode(["status" => "success", "message" => "Appointment deleted successfully."]);
    } else {
      echo json_encode(["status" => "error", "message" => "Failed to delete appointment."]);
    }
    break;

  default:
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    break;
}

$conn->close();
?>
