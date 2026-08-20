<?php
session_start();
include 'dbcon.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: employees.php");
    exit;
}

/* =========================
   Collect POST data
   ========================= */
$mode                = $_POST['mode'] ?? 'add';
$id                  = $_POST['id'] ?? null;

$full_name            = trim($_POST['full_name'] ?? '');
$qualification        = trim($_POST['qualification'] ?? '');
$incharge             = trim($_POST['incharge'] ?? '');
$contact_number       = trim($_POST['contact_number'] ?? '');
$clinic_name          = trim($_POST['clinic_name'] ?? '');
$salary               = $_POST['salary'] !== '' ? $_POST['salary'] : NULL;
$last_increment       = $_POST['last_increment'] !== '' ? $_POST['last_increment'] : NULL;
$joining_date         = $_POST['joining_date'] !== '' ? $_POST['joining_date'] : NULL;
$last_increment_date  = $_POST['last_increment_date'] !== '' ? $_POST['last_increment_date'] : NULL;

/* =========================
   Basic validation
   ========================= */
if ($full_name === '' || $clinic_name === '') {
    echo "<script>alert('Mandatory fields missing'); window.location='employees.php';</script>";
    exit;
}

/* =========================
   ADD MODE
   ========================= */
if ($mode === 'add') {

    // Duplicate check (only for ADD)
    $checkSql = "SELECT 1 FROM employee 
                 WHERE full_name = ? AND contact_number = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "ss", $full_name, $contact_number);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_store_result($checkStmt);

    if (mysqli_stmt_num_rows($checkStmt) > 0) {
        echo "<script>alert('Employee already exists'); window.location='employees.php';</script>";
        exit;
    }

    // INSERT
    $sql = "INSERT INTO employee (
                full_name,
                qualification,
                incharge,
                contact_number,
                clinic_name,
                salary,
                last_increment,
                joining_date,
                last_increment_date
            ) VALUES (?,?,?,?,?,?,?,?,?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssdsss",
        $full_name,
        $qualification,
        $incharge,
        $contact_number,
        $clinic_name,
        $salary,
        $last_increment,
        $joining_date,
        $last_increment_date
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Employee added successfully'); window.location='employees';</script>";
    } else {
        die("INSERT ERROR: " . mysqli_error($conn));
    }
}

/* =========================
   EDIT MODE
   ========================= */
if ($mode === 'edit') {

    if (!$id) {
        echo "<script>alert('Invalid employee ID'); window.location='employees';</script>";
        exit;
    }

    // UPDATE
    $sql = "UPDATE employee SET
                full_name = ?,
                qualification = ?,
                incharge = ?,
                contact_number = ?,
                clinic_name = ?,
                salary = ?,
                last_increment = ?,
                joining_date = ?,
                last_increment_date = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssi",
        $full_name,
        $qualification,
        $incharge,
        $contact_number,
        $clinic_name,
        $salary,
        $last_increment,
        $joining_date,
        $last_increment_date,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Employee updated successfully'); window.location='employees';</script>";
    } else {
        die("UPDATE ERROR: " . mysqli_error($conn));
    }
}

mysqli_close($conn);
?>
