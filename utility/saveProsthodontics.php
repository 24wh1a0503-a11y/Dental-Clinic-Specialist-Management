<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['pros_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['pros_category'];
$doctor_name = $_POST['pros_doctor'];
$op_number = $_POST['pros_op'];
$treatment_done = $_POST['pros_treatment_done'];
$tooth_preparations = $_POST['pros_toothprep'];
$crown_cementations = $_POST['pros_crowncement'];
$fpd_preparations = $_POST['pros_fpdprep'];
$fpd_cementations = $_POST['pros_fpdcement'];$income = $_POST['pros_income'];
$hq_quality_check = $_POST['pros_admin'];
$id = $_POST['id'] ?? '';

$imageStatus = $_POST['pros_images_status'];
/*
if(isset($_FILES['pros_images']) && $_FILES['pros_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['pros_images']['name'];

    move_uploaded_file(
        $_FILES['pros_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
*/
if(empty($id)){
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM prosthodontics
     WHERE date='$date'
     AND doctor_name='$doctor_name'
     AND op_number='$op_number'"
);

if(mysqli_num_rows($check) > 0)
{
    echo "<script>
            alert('Duplicate record already exists');
            window.location='../specialityRecords.php';
          </script>";
    exit;
}
    $sql = "INSERT INTO prosthodontics
    (
        date,
        category,
        doctor_name,
        op_number,
        treatment_done,
        tooth_preparations,
        crown_cementations,
        fpd_preparations,
        fpd_cementations,
        income,
        clinical_images,
        hq_quality_check
    )
    VALUES
    (
        '$date',
        '$category',
        '$doctor_name',
        '$op_number',
        '$treatment_done',
        '$tooth_preparations',
        '$crown_cementations',
        '$fpd_preparations',
        '$fpd_cementations',        
        '$income',
        '$imageStatus',
        '$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE prosthodontics SET
        date='$date',
        category='$category',
        doctor_name='$doctor_name',
        op_number='$op_number',
        treatment_done='$treatment_done',
        tooth_preparations='$tooth_preparations',
        crown_cementations='$crown_cementations',
        fpd_preparations='$fpd_preparations',
        fpd_cementations='$fpd_cementations',        
        income='$income',
        hq_quality_check='$hq_quality_check'";

    $sql .= ", clinical_images='$imageStatus'";

    $sql .= " WHERE id='$id'";
}

if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Prosthodontics Saved Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}

mysqli_close($conn);
?>