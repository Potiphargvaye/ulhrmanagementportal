<?php
include "db_connection.php";

header('Content-Type: application/json');

$id = $_POST['id'] ?? null;
$name = $_POST['full_name'] ?? null;
$email = $_POST['email'] ?? null;
$empid = $_POST['employee_id'] ?? null;
$gender = $_POST['gender'] ?? null;
$dept = $_POST['department'] ?? null;
$pos = $_POST['position'] ?? null;
$status = $_POST['status'] ?? "Active";

if(!$id || !$name || !$email || !$empid){
    echo json_encode([
        "status"=>"error",
        "message"=>"Required fields missing."
    ]);
    exit;
}

// ===== Handle profile image if uploaded =====
$profile_image = null;

if(!empty($_FILES['profile_image']['name'])){
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));

    if(!in_array($ext,$allowed)){
        echo json_encode([
            "status"=>"error",
            "message"=>"Invalid image type."
        ]);
        exit;
    }

    $uploadDir = "uploads/";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0755,true);
    }

    $newName = uniqid("emp_").".".$ext;
    $path = $uploadDir.$newName;

    if(!move_uploaded_file($_FILES['profile_image']['tmp_name'],$path)){
        echo json_encode([
            "status"=>"error",
            "message"=>"Image upload failed."
        ]);
        exit;
    }

    $profile_image = $path;
}

// ===== Build update query =====
if($profile_image){
    $query="UPDATE employees 
        SET full_name=?, email=?, employee_id=?, gender=?, department=?, position=?, status=?, profile_image=? 
        WHERE id=?";
    $stmt=$conn->prepare($query);
    $stmt->bind_param("ssssssssi",$name,$email,$empid,$gender,$dept,$pos,$status,$profile_image,$id);
}else{
    $query="UPDATE employees 
        SET full_name=?, email=?, employee_id=?, gender=?, department=?, position=?, status=? 
        WHERE id=?";
    $stmt=$conn->prepare($query);
    $stmt->bind_param("sssssssi",$name,$email,$empid,$gender,$dept,$pos,$status,$id);
}

// ===== Execute =====
if($stmt->execute()){
    echo json_encode([
        "status"=>"success",
        "message"=>"Employee updated successfully."
    ]);
}else{
    echo json_encode([
        "status"=>"error",
        "message"=>"Database error. Please try again."
    ]);
}

exit;
