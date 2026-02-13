<?php
session_start();
require_once "db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit;
}

$email    = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (!$email || !$password) {
    echo json_encode([
        "status" => "error",
        "message" => "Email and password are required."
    ]);
    exit;
}

// Fetch employee
$stmt = $conn->prepare("
    SELECT id, full_name, email, password 
    FROM employees 
    WHERE email = ?
    LIMIT 1
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password."
    ]);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password."
    ]);
    exit;
}

// ✅ Login success → store session
$_SESSION["employee_id"]   = $user["id"];
$_SESSION["employee_name"] = $user["full_name"];
$_SESSION["employee_email"] = $user["email"];

echo json_encode([
    "status" => "success",
    "message" => "Login successful. Welcome back!"
]);
exit;
