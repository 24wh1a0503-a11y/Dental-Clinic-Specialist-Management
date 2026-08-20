<?php
session_start();
include 'dbcon.php';

if (!isset($_SESSION["uname"]) || $_SESSION["uname"] == "") {
    header("Location: index");
    exit();
}

// 1. Capture sno (The ID for the WHERE clause)
$sno = (int)($_POST["sno"] ?? 0);

// 2. Map every single field from your UI form
// I've grouped these to match the order of your bind_param below
$clinic_name             = $_POST["clinic_name"] ?? "";
$consultant_visit_day    = isset($_POST['consultant_visit_day']) ? 'Yes' : 'No';
$total_op                = $_POST["total_op"] ?? 0;
$new_op                  = $_POST["new_op"] ?? 0;
$consultation_fee        = $_POST["consultation_fee"] ?? 0;
$revisits                = $_POST["revisits"] ?? 0;
$treated                 = $_POST["treated"] ?? 0;
$rvgs                    = $_POST["rvgs"] ?? 0;
$rvgs_amount             = $_POST["rvgs_amount"] ?? 0;
$normal_extractions      = $_POST["normal_extractions"] ?? 0;
$impactions              = $_POST["impactions"] ?? 0;
$surgical_amount         = $_POST["surgical_amount"] ?? 0;
$restorations_composite  = $_POST["restorations_composite"] ?? 0;
$restorations_gic        = $_POST["restorations_gic"] ?? 0;
$restorations_amount     = $_POST["restorations_amount"] ?? 0;
$scalings                = $_POST["scalings"] ?? 0;
$scalings_amount         = $_POST["scalings_amount"] ?? 0;
$ultra_scaling           = $_POST["ultra_scaling"] ?? 0;
$abcess_drainage         = $_POST["abcess_drainage"] ?? 0;
$root_planning           = $_POST["root_planning"] ?? 0;
$crown_lenghtening       = $_POST["crown_lenghtening"] ?? 0;
$perio_flap              = $_POST["perio_flap"] ?? 0;
$perio_amount            = $_POST["perio_amount"] ?? 0;
$rct_ao                  = $_POST["rct_ao"] ?? 0;
$rct_bmp                 = $_POST["rct_bmp"] ?? 0;
$rct_obtns               = $_POST["rct_obtns"] ?? 0;
$rct_posts               = $_POST["rct_posts"] ?? 0;
$rct_post_endo           = $_POST["rct_post_endo"] ?? 0;
$rct_amount              = $_POST["rct_amount"] ?? 0;
$crowns_tp               = $_POST["crowns_tp"] ?? 0;
$crowns_delivered        = $_POST["crowns_delivered"] ?? 0;
$crowns_amount           = $_POST["crowns_amount"] ?? 0;
$fpd_prepared            = $_POST["fpd_prepared"] ?? 0;
$fpd_cementation         = $_POST["fpd_cementation"] ?? 0;
$fpd_amount              = $_POST["fpd_amount"] ?? 0;
$rpd_steps               = $_POST["rpd_steps"] ?? 0;
$rpd_insertions          = $_POST["rpd_insertions"] ?? 0;
$rpd_amount              = $_POST["rpd_amount"] ?? 0;
$cd_steps                = $_POST["cd_steps"] ?? 0;
$cd_insertions           = $_POST["cd_insertions"] ?? 0;
$cd_amount               = $_POST["cd_amount"] ?? 0;
$ortho_new_cases         = $_POST["ortho_new_cases"] ?? 0;
$ortho_sittings          = $_POST["ortho_sittings"] ?? 0;
$ortho_completed         = $_POST["ortho_completed"] ?? 0;
$ortho_amount            = $_POST["ortho_amount"] ?? 0;
$implants_placed         = $_POST["implants_placed"] ?? 0;
$implant_crown_cementation = $_POST["implant_crown_cementation"] ?? 0;
$implant_followup        = $_POST["implant_followup"] ?? 0;
$implant_amount          = $_POST["implant_amount"] ?? 0;
$procedures_total        = $_POST["procedures_total"] ?? 0;
$procedures_total_amount = $_POST["procedures_total_amount"] ?? 0;

// 3. The SQL Query (Exactly 52 placeholders: 51 for SET, 1 for WHERE)
$sql = "UPDATE procedures_summary SET 
        clinic_name=?, consultant_visit_day=?, total_op=?, new_op=?, consultation_fee=?, revisits=?, treated=?, 
        rvgs=?, rvgs_amount=?, normal_extractions=?, impactions=?, surgical_amount=?, restorations_composite=?, 
        restorations_gic=?, restorations_amount=?, scalings=?, scalings_amount=?, ultra_scaling=?, abcess_drainage=?, 
        root_planning=?, crown_lenghtening=?, perio_flap=?, perio_amount=?, rct_ao=?, rct_bmp=?, rct_obtns=?, 
        rct_posts=?, rct_post_endo=?, rct_amount=?, crowns_tp=?, crowns_delivered=?, crowns_amount=?, 
        fpd_prepared=?, fpd_cementation=?, fpd_amount=?, rpd_steps=?, rpd_insertions=?, rpd_amount=?, 
        cd_steps=?, cd_insertions=?, cd_amount=?, ortho_new_cases=?, ortho_sittings=?, ortho_completed=?, 
        ortho_amount=?, implants_placed=?, implant_crown_cementation=?, implant_followup=?, implant_amount=?,
        procedures_total=?, procedures_total_amount=?
        WHERE sno=?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Statement Error: " . mysqli_error($conn));
}

// 4. Bind Parameters (51 's' for data, 1 'i' for sno = 52 characters total)
mysqli_stmt_bind_param($stmt, "sssssssssssssssssssssssssssssssssssssssssssssssssssi", 
    $clinic_name, $consultant_visit_day, $total_op, $new_op, $consultation_fee, $revisits, $treated,
    $rvgs, $rvgs_amount, $normal_extractions, $impactions, $surgical_amount, $restorations_composite,
    $restorations_gic, $restorations_amount, $scalings, $scalings_amount, $ultra_scaling, $abcess_drainage,
    $root_planning, $crown_lenghtening, $perio_flap, $perio_amount, $rct_ao, $rct_bmp, $rct_obtns,
    $rct_posts, $rct_post_endo, $rct_amount, $crowns_tp, $crowns_delivered, $crowns_amount,
    $fpd_prepared, $fpd_cementation, $fpd_amount, $rpd_steps, $rpd_insertions, $rpd_amount,
    $cd_steps, $cd_insertions, $cd_amount, $ortho_new_cases, $ortho_sittings, $ortho_completed,
    $ortho_amount, $implants_placed, $implant_crown_cementation, $implant_followup, $implant_amount,
    $procedures_total, $procedures_total_amount, $sno
);

$success = mysqli_stmt_execute($stmt);

if (!$success) {
    echo "ERROR: Could not execute query. " . mysqli_stmt_error($stmt);
} else {
    echo "<script>alert('Updated successfully'); window.location = 'viewPatientTrends.php?sno=$sno';</script>";
}

mysqli_close($conn);
?>