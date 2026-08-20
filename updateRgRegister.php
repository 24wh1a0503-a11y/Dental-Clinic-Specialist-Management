<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
include 'dbcon.php';

// Get inputs
$clinic_name = $_POST["clinic_name"];
echo $sno = (int)$_POST["sno"];

$incharge_name = $_POST["incharge_name"];
$incharge_amount = $_POST["incharge_amount"];
$intern1_name = $_POST["intern1_name"];
$intern1_amount = $_POST["intern1_amount"];

$intern2_name = $_POST["intern2_name"];
$intern2_amount = $_POST["intern2_amount"];
$staff_endo_name = $_POST["staff_endo_name"];
$staff_endo_amount = $_POST["staff_endo_amount"];
$staff_prostho_name = $_POST["staff_prostho_name"];
$staff_prostho_amount = $_POST["staff_prostho_amount"];
$staff_ortho_name = $_POST["staff_ortho_name"];
$staff_ortho_amount = $_POST["staff_ortho_amount"];
$staff_omfs_name = $_POST["staff_omfs_name"];
$staff_omfs_amount = $_POST["staff_omfs_amount"];
$pg_endo_name = $_POST["pg_endo_name"];
$pg_endo_amount = $_POST["pg_endo_amount"];
$pg_prostho_name = $_POST["pg_prostho_name"];
$pg_prostho_amount = $_POST["pg_prostho_amount"];
$pg_pedo_name = $_POST["pg_pedo_name"];
$pg_pedo_amount = $_POST["pg_pedo_amount"];
$pg_perio_name = $_POST["pg_perio_name"];
$pg_perio_amount = $_POST["pg_perio_amount"];
$pg_omfs_name = $_POST["pg_omfs_name"];
$pg_omfs_amount = $_POST["pg_omfs_amount"];
$revenue_total_amount=$_POST["revenue_total_amount"];
$cash_payment=$_POST["cash_payment"];
$qr_payment=$_POST["qr_payment"];
                       

// SQL Update
$sql = "UPDATE revenue_generation_trends SET 
    incharge_name=?, incharge_amount=?, intern1_name=?, intern1_amount=?, intern2_name=?, intern2_amount=?,
    staff_endo_name=?, staff_endo_amount=?, staff_prostho_name=?, staff_prostho_amount=?, 
    staff_ortho_name=?, staff_ortho_amount=?, staff_omfs_name=?, staff_omfs_amount=?,
    pg_endo_name=?, pg_endo_amount=?, pg_prostho_name=?, pg_prostho_amount=?, 
    pg_pedo_name=?, pg_pedo_amount=?, pg_perio_name=?, pg_perio_amount=?, 
    pg_omfs_name=?, pg_omfs_amount=?, clinic_name=?,revenue_total_amount=?,cash_payment=?,qr_payment=? WHERE sno=?";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('Prepare failed: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ssssssssssssssssssssssssssssi", 
    $incharge_name, $incharge_amount, 
    $intern1_name, $intern1_amount,$intern2_name, $intern2_amount, 
    $staff_endo_name, $staff_endo_amount, 
    $staff_prostho_name, $staff_prostho_amount, 
    $staff_ortho_name, $staff_ortho_amount, 
    $staff_omfs_name, $staff_omfs_amount, 
    $pg_endo_name, $pg_endo_amount, 
    $pg_prostho_name, $pg_prostho_amount, 
    $pg_pedo_name, $pg_pedo_amount, 
    $pg_perio_name, $pg_perio_amount, 
    $pg_omfs_name, $pg_omfs_amount, 
    $clinic_name, $revenue_total_amount,$cash_payment,$qr_payment,$sno
);


// Execute
if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Revenue Generation Trends record is Updated succesfully'); window.location = 'viewRgTrends.php?sno=$sno';</script>";
} else {
    $error = mysqli_stmt_error($stmt);
    echo "<script>alert('Failed to update: $error'); window.history.back();</script>";
}

mysqli_close($conn);
?>
