<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['perio_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['perio_category'];
$doctor_name = $_POST['perio_doctor'];
$op_number = $_POST['perio_op'];
$treatment_done = $_POST['perio_treatment_done'];
$income = $_POST['perio_income'];
$hq_quality_check = $_POST['perio_admin'];
$id = $_POST['id'] ?? '';
$imageStatus = $_POST['perio_images_status'];
/*
if(isset($_FILES['perio_images']) && $_FILES['perio_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['perio_images']['name'];

    move_uploaded_file(
        $_FILES['perio_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
*/
if(empty($id)){
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM periodontics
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
    $sql = "INSERT INTO periodontics
    (
        date,category,doctor_name,op_number,
        treatment_done,income,clinical_images,hq_quality_check
    )
    VALUES
    (
        '$date','$category','$doctor_name','$op_number',
        '$treatment_done','$income','$imageStatus','$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE periodontics SET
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
            alert('Periodontics Saved Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}

mysqli_close($conn);
?>