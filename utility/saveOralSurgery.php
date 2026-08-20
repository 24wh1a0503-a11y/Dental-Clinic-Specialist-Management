<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['oral_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['oral_category'];
$doctor_name = $_POST['oral_doctor'];
$op_number = $_POST['oral_op'];
$treatment_done = $_POST['oral_treatment_done'];

$extraction = $_POST['oral_extraction'];
$impaction = $_POST['oral_impaction'];
$alveoplasty = $_POST['oral_alveoplasty'];
$transelveolar_extraction = $_POST['oral_transelveolar_extraction'];

$income = $_POST['oral_income'];
$hq_quality_check = $_POST['oral_admin'];
$id = $_POST['id'] ?? '';

$imageStatus = $_POST['oral_images_status'];/*
if(isset($_FILES['oral_images']) && $_FILES['oral_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['oral_images']['name'];

    move_uploaded_file(
        $_FILES['oral_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
*/
if(empty($id)){
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM oral_surgery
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
    $sql = "INSERT INTO oral_surgery
    (
        date,category,doctor_name,op_number,
        treatment_done,extraction,impaction,alveoplasty,
        transelveolar_extraction,income,clinical_images,hq_quality_check
    )
    VALUES
    (
        '$date','$category','$doctor_name','$op_number',
        '$treatment_done','$extraction','$impaction','$alveoplasty',
        '$transelveolar_extraction','$income','$imageStatus','$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE oral_surgery SET
        date='$date',
        category='$category',
        doctor_name='$doctor_name',
        op_number='$op_number',
        treatment_done='$treatment_done',
        extraction='$extraction',
        impaction='$impaction',
        alveoplasty='$alveoplasty',
        transelveolar_extraction='$transelveolar_extraction',
        income='$income',
        hq_quality_check='$hq_quality_check'";

  $sql .= ", clinical_images='$imageStatus'";
    $sql .= " WHERE id='$id'";
}

if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Oral Surgery Saved Successfully');
            window.location='../specialityRecords.php';
          </script>"; 
}
else
{
    echo mysqli_error($conn);
}?>