<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php'; // adjust path if needed

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

switch ($method) {

    // 🟢 GET ALL PATIENTS
    case 'GET':
        $sql = "SELECT * FROM patients ORDER BY created_at DESC";
        $result = $conn->query($sql);

        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = [
                'patient_id' => $row['patient_id'],
                'fullname' => $row['fullname'],
                'dob' => $row['dob'],
                'gender' => $row['gender'],
                'contact' => $row['contact'],
                'address' => $row['address'],
                'registered_on' => $row['created_at']
            ];
        }

        echo json_encode($patients);
        break;


    // 🟡 REGISTER NEW PATIENT
    case 'POST':
        $fullname = $_POST['fullname'] ?? '';
        $dob = $_POST['dob'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $contact = $_POST['contact'] ?? '';
        $address = $_POST['address'] ?? '';

        if (!$fullname || !$dob || !$gender || !$contact || !$address) {
            echo json_encode(["status" => "error", "error" => "Invalid input"]);
            exit;
        }

        // ✅ Auto-generate Patient ID (e.g. P-0001)
        $query = "SELECT patient_id FROM patients ORDER BY id DESC LIMIT 1";
        $result = $conn->query($query);
        $nextId = 1;
        if ($result && $result->num_rows > 0) {
            $last = $result->fetch_assoc()['patient_id'];
            $num = (int) filter_var($last, FILTER_SANITIZE_NUMBER_INT);
            $nextId = $num + 1;
        }
        $patient_id = "P-" . str_pad($nextId, 4, "0", STR_PAD_LEFT);

        // ✅ Insert new patient
        $stmt = $conn->prepare("INSERT INTO patients (patient_id, fullname, dob, gender, contact, address, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssss", $patient_id, $fullname, $dob, $gender, $contact, $address);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Patient registered successfully", "patient_id" => $patient_id]);
        } else {
            echo json_encode(["status" => "error", "error" => "Database insert failed"]);
        }

        $stmt->close();
        break;


    // 🔴 INVALID METHOD
    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "error" => "Method not allowed"]);
        break;
}
?>
