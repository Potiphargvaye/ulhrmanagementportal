<?php
session_start();
require_once "db_connection.php";

header("Content-Type: application/json");

// Safety check
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit;
}

// Sanitize inputs
$full_name   = trim($_POST["full_name"] ?? "");
$email       = trim($_POST["email"] ?? "");
$employee_id = trim($_POST["employee_id"] ?? "");
$gender      = $_POST["gender"] ?? "";
$department  = trim($_POST["department"] ?? "");
$position    = trim($_POST["position"] ?? "");
$passwordRaw = $_POST["password"] ?? "";

if (!$full_name || !$email || !$employee_id || !$passwordRaw) {
    echo json_encode([
        "status" => "error",
        "message" => "All required fields must be filled."
    ]);
    exit;
}

$password = password_hash($passwordRaw, PASSWORD_DEFAULT);

/// =====================
/// DUPLICATE CHECK
/// =====================
$check = $conn->prepare(
    "SELECT id FROM employees WHERE email = ? OR employee_id = ? LIMIT 1"
);
$check->bind_param("ss", $email, $employee_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "An account with this email or employee ID already exists."
    ]);
    exit;
}

/// =====================
/// IMAGE UPLOAD (OPTIONAL)
/// =====================
$profile_image = NULL;

if (!empty($_FILES["profile_image"]["name"])) {
    $allowed = ["jpg", "jpeg", "png", "gif"];
    $ext = strtolower(pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid image type."
        ]);
        exit;
    }

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newName = uniqid("emp_") . "." . $ext;
    $path = $uploadDir . $newName;

    if (!move_uploaded_file($_FILES["profile_image"]["tmp_name"], $path)) {
        echo json_encode([
            "status" => "error",
            "message" => "Image upload failed."
        ]);
        exit;
    }

    $profile_image = $path;
}

/// =====================
/// INSERT USER
/// =====================
$stmt = $conn->prepare("
    INSERT INTO employees 
(full_name, email, employee_id, gender, department, position, profile_image, password, status)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Active')
");

$stmt->bind_param(
    "ssssssss",
    $full_name,
    $email,
    $employee_id,
    $gender,
    $department,
    $position,
    $password,
    $profile_image
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Account created successfully."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error. Please try again."
    ]);
}
exit;
