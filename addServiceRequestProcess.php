<?php

session_start();
include 'dbcon.php';

date_default_timezone_set("Asia/Kolkata");

function uploadImage($fileName, $tmpFile) {

    $target_dir = "uploads/";
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png"];

    if (!in_array($ext, $allowed))
        return false;

    $newName = "SR_" . time() . rand(100, 999) . "." . $ext;

    if (move_uploaded_file($tmpFile, $target_dir . $newName)) {
        return $newName;
    }
    return false;
}

$mode = $_POST['mode'] ?? 'add';
$id = $_POST['id'] ?? null;
$old_picture = $_POST['old_picture'] ?? "";

$clinic_name = $_POST['clinic_name'];
$reported_date = $_POST['reported_date'];
$equipment = $_POST['equipment'];
$serial_number = $_POST['serial_number'];
$problem = $_POST['problem'];
$priority = $_POST['priority'];
$incharge_comments = $_POST['incharge_comments'];
$status = $_POST['status'];
$technician_comments = $_POST['technician_comments'];

$uploadedFile = $old_picture;

if (!empty($_FILES['picture']['name'])) {

    $newFile = uploadImage($_FILES['picture']['name'], $_FILES['picture']['tmp_name']);

    if ($newFile === false) {
        echo "<script>alert('Invalid Image');window.location='service_requests';</script>";
        exit;
    }

    if ($old_picture != "" && file_exists("uploads/" . $old_picture)) {
        unlink("uploads/" . $old_picture);
    }

    $uploadedFile = $newFile;
}

if ($mode == "add") {

    $sql = "INSERT INTO service_requests
(clinic_name,reported_date,equipment,serial_number,problem,picture,priority,incharge_comments,status,technician_comments)
VALUES (?,?,?,?,?,?,?,?,?,?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssssss", $clinic_name, $reported_date, $equipment, $serial_number, $problem, $uploadedFile, $priority, $incharge_comments, $status, $technician_comments);

    mysqli_stmt_execute($stmt);

    echo "<script>alert('Request Added');window.location='service_requests';</script>";
}

if ($mode == "edit") {

    $sql = "UPDATE service_requests SET
reported_date=?,equipment=?,serial_number=?,problem=?,picture=?,priority=?,
incharge_comments=?,status=?,technician_comments=?
WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssssi", $reported_date, $equipment, $serial_number, $problem, $uploadedFile, $priority, $incharge_comments, $status, $technician_comments, $id);

    mysqli_stmt_execute($stmt);

    echo "<script>alert('Request Submitted succesfully');window.location='service_requests';</script>";
}

mysqli_close($conn);
?>