<?php
session_start();
include 'dbcon.php';

// 1. Capture and Format Date
$clinic_name = $_POST["clinic_name"];
$inward_date = date("d/m/Y", strtotime($_POST["inward_date"]));

// 2. Check for existing record
$sql3 = "SELECT clinic_name from procedures_summary where clinic_name=? and inward_date=?";
$stmt_check = mysqli_prepare($conn, $sql3);
mysqli_stmt_bind_param($stmt_check, "ss", $clinic_name, $inward_date);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if(mysqli_stmt_num_rows($stmt_check) > 0) {
    echo "<script>alert('This record already exists...');window.location = 'ptRegister.php'</script>"; 
} else {
    // 3. Prepare variables (ensuring they aren't null)
    // Note: I added 'implant_amount' because it was in your UI form
    $data = [
        $clinic_name,
        $_POST["total_op"] ?? 0,
        $_POST["new_op"] ?? 0,
        $_POST["consultation_fee"] ?? 0,
        $_POST["revisits"] ?? 0,
        $_POST["treated"] ?? 0,
        $_POST["rvgs"] ?? 0,
        $_POST["rvgs_amount"] ?? 0,
        $_POST["normal_extractions"] ?? 0,
        $_POST["impactions"] ?? 0,
        $_POST["surgical_amount"] ?? 0,
        $_POST["restorations_composite"] ?? 0,
        $_POST["restorations_gic"] ?? 0,
        $_POST["restorations_amount"] ?? 0,
        $_POST["scalings"] ?? 0,
        $_POST["scalings_amount"] ?? 0,
        $_POST["rct_ao"] ?? 0,
        $_POST["rct_bmp"] ?? 0,
        $_POST["rct_obtns"] ?? 0,
        $_POST["rct_posts"] ?? 0,
        $_POST["rct_post_endo"] ?? 0,
        $_POST["rct_amount"] ?? 0,
        $_POST["crowns_tp"] ?? 0,
        $_POST["crowns_delivered"] ?? 0,
        $_POST["crowns_amount"] ?? 0,
        $_POST["fpd_prepared"] ?? 0,
        $_POST["fpd_cementation"] ?? 0,
        $_POST["fpd_amount"] ?? 0,
        $_POST["rpd_steps"] ?? 0,
        $_POST["rpd_insertions"] ?? 0,
        $_POST["rpd_amount"] ?? 0,
        $_POST["cd_steps"] ?? 0,
        $_POST["cd_insertions"] ?? 0,
        $_POST["cd_amount"] ?? 0,
        $_POST["ortho_new_cases"] ?? 0,
        $_POST["ortho_sittings"] ?? 0,
        $_POST["ortho_completed"] ?? 0,
        $_POST["ortho_amount"] ?? 0,
        $inward_date,
        $_POST["procedures_total_amount"] ?? 0,
        (isset($_POST['consultant_visit_day']) ? 'Yes' : 'No'),
        $_POST["implants_placed"] ?? 0,
        $_POST["implant_crown_cementation"] ?? 0,
        $_POST["implant_followup"] ?? 0,
        $_POST["implant_amount"] ?? 0, // Added to match UI
        $_POST["procedures_total"] ?? 0,
        $_POST["ultra_scaling"] ?? 0,
        $_POST["abcess_drainage"] ?? 0,
        $_POST["root_planning"] ?? 0,
        $_POST["crown_lenghtening"] ?? 0,
        $_POST["perio_flap"] ?? 0,
        $_POST["perio_amount"] ?? 0
    ];

    // 4. Build Query (52 Columns)
    $sql = "INSERT INTO procedures_summary (
        clinic_name, total_op, new_op, consultation_fee, revisits, treated, rvgs, rvgs_amount, 
        normal_extractions, impactions, surgical_amount, restorations_composite, restorations_gic, restorations_amount, 
        scalings, scalings_amount, rct_ao, rct_bmp, rct_obtns, rct_posts, rct_post_endo, rct_amount, 
        crowns_tp, crowns_delivered, crowns_amount, fpd_prepared, fpd_cementation, fpd_amount, 
        rpd_steps, rpd_insertions, rpd_amount, cd_steps, cd_insertions, cd_amount, 
        ortho_new_cases, ortho_sittings, ortho_completed, ortho_amount, inward_date, 
        procedures_total_amount, consultant_visit_day, implants_placed, implant_crown_cementation, 
        implant_followup, implant_amount, procedures_total, ultra_scaling, abcess_drainage, 
        root_planning, crown_lenghtening, perio_flap, perio_amount
    ) VALUES (" . str_repeat("?,", 51) . "?)";

    $stmt = mysqli_prepare($conn, $sql);
    
    // 52 's' characters
    $types = str_repeat("s", 52);
    
    mysqli_stmt_bind_param($stmt, $types, ...$data);
    $q1 = mysqli_stmt_execute($stmt);

    if($q1) {
        echo "<script>alert('Submitted successfully'); window.location = 'patientTrends'</script>"; 
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }
}
mysqli_close($conn);
?>