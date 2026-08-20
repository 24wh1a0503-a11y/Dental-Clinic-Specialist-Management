<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['ortho_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['ortho_category'];
$doctor_name = $_POST['ortho_doctor'];
$op_number = $_POST['ortho_op'];
$treatment_done = $_POST['ortho_treatment_done'];
$income = $_POST['ortho_income'];
$hq_quality_check = $_POST['ortho_admin'];
$id = $_POST['id'] ?? '';

$imageStatus = $_POST['ortho_images_status'];
/*
if(isset($_FILES['ortho_images']) && $_FILES['ortho_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['ortho_images']['name'];

    move_uploaded_file(
        $_FILES['ortho_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
*/
if(empty($id))
{
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM orthodontics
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
    $sql = "INSERT INTO orthodontics
    (
        date,
        category,
        doctor_name,
        op_number,
        treatment_done,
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
        '$income',
        '$imageStatus',
        '$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE orthodontics SET
        date='$date',
        category='$category',
        doctor_name='$doctor_name',
        op_number='$op_number',
        treatment_done='$treatment_done',
        income='$income',
        hq_quality_check='$hq_quality_check'";

    $sql .= ", clinical_images='$imageStatus'";

    $sql .= " WHERE id='$id'";
}


if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Orthodontics Saved Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}

mysqli_close($conn);
?>