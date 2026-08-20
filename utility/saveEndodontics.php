<?php
session_start();
include("../dbcon.php");

//$key = $_GET['key'] ?? 'new';

$date = $_POST['endo_date'];
if($date > date('Y-m-d'))
{
    echo "<script>
            alert('Future dates are not allowed');
            window.history.back();
          </script>";
    exit;
}
$category = $_POST['endo_category'];
$doctor_name = $_POST['endo_doctor'];
$op_number = $_POST['endo_op'];
$treatment_done = $_POST['endo_treatment_done'];
$obtns = $_POST['endo_obtns'];
$posts = $_POST['endo_posts'];
$re_rct = $_POST['endo_rerct'];
$income = $_POST['endo_income'];
$tooth_preparation = $_POST['endo_toothprep'];
$crown_cementation = $_POST['endo_crowncement'];
$apexification = $_POST['endo_apexification'];
$periapical_surgery = $_POST['endo_periapical'];
$hq_quality_check = $_POST['endo_admin'];
$id = $_POST['id'] ?? '';

$imageStatus = $_POST['endo_images_status'];
/*
if(isset($_FILES['endo_images']) && $_FILES['endo_images']['name'] != "")
{
    $imageName = time().'_'.$_FILES['endo_images']['name'];

    move_uploaded_file(
        $_FILES['endo_images']['tmp_name'],
        "../uploads/".$imageName
    );
}
*/
if(empty($id))
{
    $check = mysqli_query(
    $conn,
    "SELECT id
     FROM endodontics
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
    $sql = "INSERT INTO endodontics
    (
        date,
        category,
        doctor_name,
        op_number,
        treatment_done,
        obtns,
        posts,
        re_rct,
        income,
        tooth_preparation,
        crown_cementation,
        apexification,
        periapical_surgery,
        pre_post_op_images,
        hq_quality_check
    )
    VALUES
    (
        '$date',
        '$category',
        '$doctor_name',
        '$op_number',
        '$treatment_done',
        '$obtns',
        '$posts',
        '$re_rct',
        '$income',
        '$tooth_preparation',
        '$crown_cementation',
        '$apexification',
        '$periapical_surgery',
        '$imageStatus',
        '$hq_quality_check'
    )";
}
else
{
    $id = $_POST['id'];

    $sql = "UPDATE endodontics SET
        date='$date',
        category='$category',
        doctor_name='$doctor_name',
        op_number='$op_number',
        treatment_done='$treatment_done',
        obtns='$obtns',
        posts='$posts',
        re_rct='$re_rct',
        income='$income',
        tooth_preparation='$tooth_preparation',
        crown_cementation='$crown_cementation',
        apexification='$apexification',
        periapical_surgery='$periapical_surgery',
        hq_quality_check='$hq_quality_check'";

    $sql .= ", pre_post_op_images='$imageStatus'";
    $sql .= " WHERE id='$id'";
}

if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Endodontics Saved Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo mysqli_error($conn);
}

mysqli_close($conn);
?>