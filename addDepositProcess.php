<?php
session_start();
            function uploadFile($fileName,$tmpFile,$fileSize) {
                date_default_timezone_set("Asia/Kolkata");
                $target_dir = "uploads/";
                $time=date("d.m.y_G.i.s");
                $fileType = strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
                $target_file =  "bill".rand(1,2000)."_".$time.".".$fileType;
                $extensions= array("jpeg","jpg","png","pdf");
                if(in_array($fileType,$extensions)=== false){
                   $errors[]="extension not allowed, please choose a JPEG/JPG/PNG file.";
                }
                
                if(empty($errors)==true){
                    if(move_uploaded_file($tmpFile,$target_dir.$target_file)){
                        return $target_file;
                    }
                }else{
                    print_r($errors);
                }
            }
            $uploaded_file_name_file = $_FILES['bill']['name'];
            
            if($uploaded_file_name_file==""){
                $uploaded_file_name_file="NA";
            }else{
                $uploaded_file_name_size =$_FILES['bill']['size'];
                $uploaded_file_name_tmp =$_FILES['bill']['tmp_name'];
                $uploadedFile= uploadFile($uploaded_file_name_file,$uploaded_file_name_tmp,$uploaded_file_name_size);
               // echo $uploadedFile;
            }
            
include 'dbcon.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: deposits");
    exit;
}

/* =========================
   Collect POST data
   ========================= */
$mode          = $_POST['mode'] ?? 'add';
$id            = $_POST['id'] ?? null;

$deposit_date  = trim($_POST['deposit_date'] ?? '');
$deposit_type  = trim($_POST['deposit_type'] ?? '');
$amount        = $_POST['amount'] !== '' ? $_POST['amount'] : NULL;
$clinic_name   = trim($_POST['clinic_name'] ?? '');
$amount_for_month   = trim($_POST['amount_for_month'] ?? '');


/* =========================
   Basic validation
   ========================= */
if ($deposit_date === '' || $deposit_type === '' || $clinic_name === '') {
    echo "<script>alert('Mandatory fields missing'); window.location='deposits';</script>";
    exit;
}

/* =========================
   ADD MODE
   ========================= */
if ($mode === 'add') {

   
    // INSERT
    $sql = "INSERT INTO deposits (
                deposit_date,
                deposit_type,
                amount,
                clinic_name,
                bill,
                amount_for_month
            ) VALUES (?,?,?,?,?,?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssdsss",
        $deposit_date,
        $deposit_type,
        $amount,
        $clinic_name,
        $uploadedFile,
        $amount_for_month    
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Deposit added successfully'); window.location='deposits';</script>";
    } else {
        die("INSERT ERROR: " . mysqli_error($conn));
    }
}

/* =========================
   EDIT MODE
   ========================= */
if ($mode === 'edit') {

    if (!$id) {
        echo "<script>alert('Invalid Deposit ID'); window.location='deposits';</script>";
        exit;
    }

    // UPDATE
    $sql = "UPDATE deposits SET
                deposit_date = ?,
                deposit_type = ?,
                amount = ?,
                clinic_name = ?,
                bill=?,
                amount_for_month=?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssdsssi",
        $deposit_date,
        $deposit_type,
        $amount,
        $clinic_name,
        $uploadedFile,
        $amount_for_month,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Deposit updated successfully'); window.location='deposits';</script>";
    } else {
        die("UPDATE ERROR: " . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
