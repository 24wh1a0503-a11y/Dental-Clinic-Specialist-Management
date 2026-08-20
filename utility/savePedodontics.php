<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['pedo_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['pedo_category'];
$doctor_name = $_POST['pedo_doctor'];
$op_number = $_POST['pedo_op'];
$treatment_done = $_POST['pedo_treatment_done'];
$obturations = $_POST['pedo_obturations'];
$income = $_POST['pedo_income'];
$hq_quality_check = $_POST['pedo_admin'];
$id = $_POST['id'] ?? '';

$imageStatus = $_POST['pedo_images_status'];/*
if(isset($_FILES['pedo_images']) && $_FILES['pedo_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['pedo_images']['name'];

    move_uploaded_file(
        $_FILES['pedo_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
*/
if(empty($id)){
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM pedodontics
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
    $sql = "INSERT INTO pedodontics
    (
        date,category,doctor_name,op_number,
        treatment_done,obturations,income,
        clinical_images,hq_quality_check
    )
    VALUES
    (
        '$date','$category','$doctor_name','$op_number',
        '$treatment_done','$obturations','$income',
        '$imageStatus','$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE pedodontics SET
        date='$date',
        category='$category',
        doctor_name='$doctor_name',
        op_number='$op_number',
        treatment_done='$treatment_done',
        obturations='$obturations',
        income='$income',
        hq_quality_check='$hq_quality_check'";

    $sql .= ", clinical_images='$imageStatus'";
    $sql .= " WHERE id='$id'";
}

if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Pedodontics Saved Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}?>