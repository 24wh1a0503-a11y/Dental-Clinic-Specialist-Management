<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['implant_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['implant_category'];
$doctor_name = $_POST['implant_doctor'];
$op_number = $_POST['implant_op'];
$treatment_done = $_POST['implant_treatment_done'];
$implants_placed = $_POST['implant_implants_placed'];
$income = $_POST['implant_income'];
$hq_quality_check = $_POST['implant_admin'];
$id = $_POST['id'] ?? '';

$imageStatus = $_POST['implant_images_status'];
/*
if(isset($_FILES['implant_images']) && $_FILES['implant_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['implant_images']['name'];

    move_uploaded_file(
        $_FILES['implant_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
    */

if(empty($id))
{
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM implant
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
    $sql = "INSERT INTO implant
    (
        date,
        category,
        doctor_name,
        op_number,
        treatment_done,
        implants_placed,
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
        '$implants_placed',
        '$income',
        '$imageStatus',
        '$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE implant SET
        date='$date',
        category='$category',
        doctor_name='$doctor_name',
        op_number='$op_number',
        treatment_done='$treatment_done',
        implants_placed='$implants_placed',
        income='$income',
        hq_quality_check='$hq_quality_check'";

   $sql .= ", clinical_images='$imageStatus'";

    $sql .= " WHERE id='$id'";
}


if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Implant Saved Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}

mysqli_close($conn);
?>