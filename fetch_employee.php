<?php
header("Content-Type: application/json; charset=UTF-8");

// disable PHP warnings showing in output
ini_set('display_errors', 0);
error_reporting(0);

require_once "db_connection.php";

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "No ID provided"]);
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo json_encode(["error" => "Employee not found"]);
    exit;
}

/* VERY IMPORTANT — ensure proper encoding */
echo json_encode($row, JSON_UNESCAPED_UNICODE);
exit;
