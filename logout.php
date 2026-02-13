<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_unset();
    session_destroy();
    echo json_encode([
        "status" => "success",
        "message" => "You have successfully logged out."
    ]);
    exit;
}

echo json_encode([
    "status" => "error",
    "message" => "Invalid request."
]);
