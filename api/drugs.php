<?php
header('Content-Type: application/json');
include 'db.php'; // Your DB connection file

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents('php://input'), true);

// GET: fetch all or single drug
if($method === 'GET') {
    if(isset($_GET['id'])) {
        $stmt = $conn->prepare("SELECT * FROM drugs WHERE id = ?");
        $stmt->bind_param("i", $_GET['id']);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        echo json_encode([$result]);
    } else {
        $result = $conn->query("SELECT * FROM drugs ORDER BY id DESC");
        $drugs = [];
        while($row = $result->fetch_assoc()) {
            $drugs[] = $row;
        }
        echo json_encode($drugs);
    }
}

// POST: create new drug
if($method === 'POST') {
    $name = $data['name'] ?? '';
    $category = $data['category'] ?? '';
    $stock = $data['stock'] ?? 0;
    $expiry_date = $data['expiry_date'] ?? null;

    if($name && $category && $expiry_date) {
        $stmt = $conn->prepare("INSERT INTO drugs (name, category, stock, expiry_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $category, $stock, $expiry_date);
        if($stmt->execute()) {
            echo json_encode(['status'=>'success','id'=>$stmt->insert_id]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to insert drug']);
        }
    } else {
        echo json_encode(['status'=>'error','message'=>'Missing required fields']);
    }
}

// PUT: update existing drug
if($method === 'PUT') {
    $id = $data['id'] ?? 0;
    $name = $data['name'] ?? '';
    $category = $data['category'] ?? '';
    $stock = $data['stock'] ?? 0;
    $expiry_date = $data['expiry_date'] ?? null;

    if($id && $name && $category && $expiry_date) {
        $stmt = $conn->prepare("UPDATE drugs SET name=?, category=?, stock=?, expiry_date=? WHERE id=?");
        $stmt->bind_param("ssisi", $name, $category, $stock, $expiry_date, $id);
        if($stmt->execute()) {
            echo json_encode(['status'=>'success']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to update drug']);
        }
    } else {
        echo json_encode(['status'=>'error','message'=>'Missing required fields']);
    }
}

// DELETE: remove drug
if($method === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    if($id) {
        $stmt = $conn->prepare("DELETE FROM drugs WHERE id=?");
        $stmt->bind_param("i", $id);
        if($stmt->execute()) {
            echo json_encode(['status'=>'success']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to delete drug']);
        }
    } else {
        echo json_encode(['status'=>'error','message'=>'Missing ID']);
    }
}
?>
