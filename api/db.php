<?php
$host = "localhost";
$user = "core2_admin123"; // change if needed
$pass = "@cG%qkV0IMKPt**O";
$dbname = "core2_core2_hopital"; // your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . $conn->connect_error
    ]));
}

header("Content-Type: application/json; charset=UTF-8");
?>
