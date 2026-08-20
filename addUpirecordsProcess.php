<?php
session_start();
include 'dbcon.php';

/* ================= FILE UPLOAD ================= */
function uploadFile($file){
    if(!isset($file) || $file['error'] == UPLOAD_ERR_NO_FILE) return null;

    $target_dir = "uploads/";
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ["jpg","jpeg","png","pdf"];

    if(!in_array($ext,$allowed)){
        die("<script>alert('Invalid file type. Only JPG, PNG, PDF allowed.');history.back();</script>");
    }

    // Ensure directory exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $newName = "upi_".time()."_".rand(100,999).".".$ext;

    if(move_uploaded_file($file['tmp_name'], $target_dir.$newName)){
        return $newName;
    }
    return null;
}

/* ================= FORM DATA ================= */
$mode = $_POST['mode'] ?? 'add';
$id   = $_POST['id'] ?? null;

$clinic_name  = $_POST['clinic_name'];
$entry_date   = $_POST['entry_date'];
$op_number    = $_POST['op_number'];
$patient_name = $_POST['patient_name'];
$amount       = $_POST['amount'];
$upi_id       = $_POST['upi_id'];

/* ================= VALIDATION ================= */
if(!$clinic_name || !$entry_date || !$op_number || !$patient_name || !$amount || !$upi_id){
    echo "<script>alert('Mandatory fields missing'); window.location='upirecords';</script>";
    exit;
}

// Handle File Upload
$newBill = uploadFile($_FILES['bill']);

/* ================= ADD MODE ================= */
if($mode == "add"){
    

    $sql = "INSERT INTO upirecords (clinic_name, entry_date, op_number, patient_name, amount, upi_id, bill) VALUES (?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssss", $clinic_name, $entry_date, $op_number, $patient_name, $amount, $upi_id, $newBill);
    mysqli_stmt_execute($stmt);

    echo "<script>alert('UPI record submitted successfully'); window.location='upirecords';</script>";
}

/* ================= EDIT MODE ================= */
if($mode == "edit"){
    if(!$id){
        echo "<script>alert('Invalid ID'); window.location='upirecords';</script>";
        exit;
    }

    // If no new file uploaded, fetch the existing one from the DB
    if(!$newBill){
        $stmt_check = mysqli_prepare($conn, "SELECT bill FROM upirecords WHERE id=?");
        mysqli_stmt_bind_param($stmt_check, "i", $id);
        mysqli_stmt_execute($stmt_check);
        $res = mysqli_stmt_get_result($stmt_check);
        $row = mysqli_fetch_assoc($res);
        $newBill = $row['bill'];
    }

    $sql = "UPDATE upirecords SET clinic_name=?, entry_date=?, op_number=?, patient_name=?, amount=?, upi_id=?, bill=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssi", $clinic_name, $entry_date, $op_number, $patient_name, $amount, $upi_id, $newBill, $id);
    mysqli_stmt_execute($stmt);

    echo "<script>alert('UPI record updated successfully'); window.location='upirecords';</script>";
}

mysqli_close($conn);
?>