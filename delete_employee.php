<?php
require_once "db_connection.php";

header("Content-Type: application/json");

// Only allow POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method"
    ]);
    exit;
}

// Validate ID
$id = $_POST["id"] ?? null;

if (!$id || !is_numeric($id)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid employee ID"
    ]);
    exit;
}

try {

    // ============================
    // CHECK IF EMPLOYEE EXISTS
    // ============================
    $check = $conn->prepare("SELECT profile_image FROM employees WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Employee not found"
        ]);
        exit;
    }

    $employee = $result->fetch_assoc();

    // ============================
    // DELETE EMPLOYEE
    // ============================
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        // ============================
        // DELETE IMAGE FROM SERVER (optional)
        // ============================
        if (!empty($employee["profile_image"]) && file_exists($employee["profile_image"])) {
            unlink($employee["profile_image"]);
        }

        echo json_encode([
            "status" => "success",
            "message" => "Employee deleted successfully"
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to delete employee"
        ]);
    }

} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => "Server error occurred"
    ]);
}
