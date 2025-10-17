<?php
// diet_api.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");

include "db.php"; // <- adjust this path to your db.php (which creates $conn mysqli)

// Handle OPTIONS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

function jsonError($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(["status" => "error", "message" => $msg]);
    exit;
}

switch ($method) {

  // GET — list all or single by id ?id=#
  case 'GET':
    if (isset($_GET['id'])) {
      $id = intval($_GET['id']);
      $stmt = $conn->prepare("SELECT * FROM diet_plans WHERE id = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $res = $stmt->get_result();
      $row = $res->fetch_assoc();
      echo json_encode($row ?: []);
    } else {
      $res = $conn->query("SELECT * FROM diet_plans ORDER BY created_at DESC");
      $out = [];
      while ($r = $res->fetch_assoc()) $out[] = $r;
      echo json_encode($out);
    }
    break;


  // POST — create new diet plan (multipart/form-data expected)
  case 'POST':
    // Use $_POST and $_FILES because fetch() FormData was used
    $patient    = isset($_POST['patient']) ? trim($_POST['patient']) : '';
    $plan       = isset($_POST['plan']) ? trim($_POST['plan']) : '';
    $calories   = isset($_POST['calories']) ? trim($_POST['calories']) : '';
    $start_date = isset($_POST['start_date']) ? trim($_POST['start_date']) : '';
    $status     = isset($_POST['status']) ? trim($_POST['status']) : 'Pending';

    // Basic validation
    if ($patient === '' || $plan === '' || $calories === '' || $start_date === '') {
      jsonError("Invalid input — missing required fields (patient, plan, calories, start_date).");
    }

    if (!is_numeric($calories)) {
      jsonError("Invalid input — calories must be a number.");
    }

    // Image handling (optional)
    $imagePath = null;
    if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
      $f = $_FILES['image'];

      if ($f['error'] !== UPLOAD_ERR_OK) {
        jsonError("Image upload error code: " . $f['error']);
      }

      // Simple validation of file type (jpg, png, gif)
      $allowed = ['image/jpeg','image/jpg','image/png','image/gif'];
      if (!in_array($f['type'], $allowed)) {
        jsonError("Invalid image type. Allowed: jpg, png, gif");
      }

      $uploadDir = __DIR__ . "/../uploads/diets/"; // physical path
      if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
          jsonError("Failed to create upload directory on server.");
        }
      }

      $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
      $fileName = time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
      $target = $uploadDir . $fileName;

      if (!move_uploaded_file($f['tmp_name'], $target)) {
        jsonError("Failed to move uploaded file.");
      }

      // Save relative path for DB (adjust if your public URL structure differs)
      $imagePath = "uploads/diets/" . $fileName;
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO diet_plans (patient_name, plan_name, calories, start_date, status, image, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    if ($stmt === false) jsonError("DB prepare failed: " . $conn->error, 500);

    $stmt->bind_param("ssisss", $patient, $plan, $calories, $start_date, $status, $imagePath);
    if ($stmt->execute()) {
      $insertId = $stmt->insert_id;
      echo json_encode(["status" => "success", "message" => "Diet plan added", "id" => $insertId]);
    } else {
      jsonError("Insert failed: " . $stmt->error, 500);
    }
    $stmt->close();
    break;


  // PUT — update (expect JSON body or form-encoded; we'll accept JSON)
  case 'PUT':
    // Read raw input and decode JSON
    $raw = file_get_contents("php://input");
    $input = json_decode($raw, true);
    if (!$input) jsonError("Invalid JSON input for PUT.");

    $id = intval($input['id'] ?? 0);
    if ($id <= 0) jsonError("Missing or invalid id for update.");

    $patient = trim($input['patient'] ?? '');
    $plan = trim($input['plan'] ?? '');
    $calories = $input['calories'] ?? '';
    $start_date = $input['start_date'] ?? '';
    $status = $input['status'] ?? '';

    if ($patient === '' || $plan === '' || $calories === '' || $start_date === '') {
      jsonError("Invalid input — missing fields for update.");
    }
    if (!is_numeric($calories)) jsonError("Invalid calories for update.");

    $stmt = $conn->prepare("UPDATE diet_plans SET patient_name=?, plan_name=?, calories=?, start_date=?, status=? WHERE id=?");
    if ($stmt === false) jsonError("DB prepare failed: " . $conn->error, 500);

    $stmt->bind_param("ssissi", $patient, $plan, $calories, $start_date, $status, $id);
    if ($stmt->execute()) {
      echo json_encode(["status" => "success", "message" => "Diet plan updated"]);
    } else {
      jsonError("Update failed: " . $stmt->error, 500);
    }
    $stmt->close();
    break;


  // DELETE — delete by id parameter (expects ?id=)
  case 'DELETE':
    // prefer query param id
    parse_str($_SERVER['QUERY_STRING'], $qs);
    $id = intval($qs['id'] ?? 0);
    if ($id <= 0) jsonError("Missing id for delete.");

    // Optionally remove image file before delete
    $res = $conn->query("SELECT image FROM diet_plans WHERE id = $id");
    if ($res && $row = $res->fetch_assoc()) {
      if (!empty($row['image'])) {
        $file = __DIR__ . "/../" . $row['image'];
        if (file_exists($file)) @unlink($file);
      }
    }

    $stmt = $conn->prepare("DELETE FROM diet_plans WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
      echo json_encode(["status" => "success", "message" => "Deleted"]);
    } else {
      jsonError("Delete failed: " . $stmt->error, 500);
    }
    $stmt->close();
    break;


  default:
    jsonError("Method not allowed", 405);
    break;
}
$conn->close();
