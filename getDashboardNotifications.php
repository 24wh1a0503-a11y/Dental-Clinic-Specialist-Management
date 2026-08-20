<?php
session_start();
include 'dbcon.php';

$date = $_GET['date'] ?? "";
$selectedClinic = $_GET['clinic'] ?? "SELF";

$loginClinic = explode('@', $_SESSION['uname'])[0];
$role_id = $_SESSION['role_id'];

if($date == ""){
    echo json_encode([
        "procedureMissing"=>[],
        "revenueMissing"=>[],
        "mismatch"=>[]
    ]);
    exit;
}

$formattedDate = date('d/m/Y', strtotime($date));

$procedureMissing = [];
$revenueMissing = [];
$mismatch = [];

/* ===============================
   ROLE BASED CLINIC LIST
================================ */

$clinicList = [];

if($role_id == 6 || $role_id == 7){

    // Admin
    if($selectedClinic == "ALL"){
        $clinicQuery = "SELECT cluster_name FROM cluster";
        $clinicResult = mysqli_query($conn,$clinicQuery);
        while($row = mysqli_fetch_assoc($clinicResult)){
            $clinicList[] = $row['cluster_name'];
        }
    }
    else if($selectedClinic != "SELF"){
        $clinicList[] = $selectedClinic;
    }
    else{
        $clinicList[] = $loginClinic;
    }

} else {

    // Normal clinic user
    $clinicList[] = $loginClinic;

}

/* ===============================
   CHECK EACH CLINIC
================================ */

foreach($clinicList as $clinic){

    /* Check Procedures */
    $procCheck = mysqli_query($conn,"
        SELECT procedures_total_amount
        FROM procedures_summary
        WHERE inward_date='$formattedDate'
        AND clinic_name='$clinic'
    ");

    $hasProcedure = mysqli_num_rows($procCheck) > 0;

    /* Check Revenue */
    $revCheck = mysqli_query($conn,"
        SELECT revenue_total_amount
        FROM revenue_generation_trends
        WHERE inward_date='$formattedDate'
        AND clinic_name='$clinic'
    ");

    $hasRevenue = mysqli_num_rows($revCheck) > 0;

    /* Procedure NOT DONE */
    if(!$hasProcedure){
        $procedureMissing[] = $clinic;
    }

    /* Revenue NOT DONE */
    if(!$hasRevenue){
        $revenueMissing[] = $clinic;
    }

    /* Mismatch */
    if($hasProcedure && $hasRevenue){

        $procRow = mysqli_fetch_assoc($procCheck);
        $revRow  = mysqli_fetch_assoc($revCheck);

        if((float)$procRow['procedures_total_amount'] != (float)$revRow['revenue_total_amount']){
            $mismatch[] = $clinic;
        }
    }

}

echo json_encode([
    "procedureMissing"=>$procedureMissing,
    "revenueMissing"=>$revenueMissing,
    "mismatch"=>$mismatch
]);

mysqli_close($conn);
?>