<?php
include 'dbcon.php';

$type  = $_GET['type'] ?? '';
$date  = $_GET['date'] ?? '';  
$scope = $_GET['scope'] ?? 'day';

if (!$date || !$type) { die("Params Missing"); }

$firstOfMonth = date("Y-m-01", strtotime($date));
$selectedDay  = $date;
$dayString    = date("d/m/Y", strtotime($date));

// --- 1. DETAILED MAPPING FOR ALL TABLES ---
if ($type == "productivity") {
    $table = "procedures_summary";
    $dateCol = "inward_date";
    $isStr = true;
    $fields = "clinic_name, 
       SUM(CAST(NULLIF(total_op, '') AS DECIMAL(10,2))) as MTD_Total_OP,
        SUM(CAST(NULLIF(new_op, '') AS DECIMAL(10,2))) as MTD_New_OP,
        SUM(CAST(NULLIF(consultation_fee, '') AS DECIMAL(10,2))) as MTD_Cons_Fee,
        SUM(CAST(NULLIF(revisits, '') AS DECIMAL(10,2))) as MTD_Revisits,
        SUM(CAST(NULLIF(treated, '') AS DECIMAL(10,2))) as MTD_Treated,
        SUM(CAST(NULLIF(rvgs, '') AS DECIMAL(10,2))) as MTD_RVGs,
        SUM(CAST(NULLIF(rvgs_amount, '') AS DECIMAL(10,2))) as MTD_RVG_Amt,
        SUM(CAST(NULLIF(normal_extractions, '') AS DECIMAL(10,2))) as MTD_Extractions,
        SUM(CAST(NULLIF(impactions, '') AS DECIMAL(10,2))) as MTD_Impactions,
        SUM(CAST(NULLIF(surgical_amount, '') AS DECIMAL(10,2))) as MTD_Surg_Amt,
        SUM(CAST(NULLIF(restorations_composite, '') AS DECIMAL(10,2))) as MTD_Rest_Comp,
        SUM(CAST(NULLIF(restorations_gic, '') AS DECIMAL(10,2))) as MTD_Rest_GIC,
        SUM(CAST(NULLIF(restorations_amount, '') AS DECIMAL(10,2))) as MTD_Rest_Amt,
        SUM(CAST(NULLIF(scalings, '') AS DECIMAL(10,2))) as MTD_Scalings,
        SUM(CAST(NULLIF(scalings_amount, '') AS DECIMAL(10,2))) as MTD_Scalings_Amt,
        SUM(CAST(NULLIF(rct_ao, '') AS DECIMAL(10,2))) as MTD_RCT_AO,
        SUM(CAST(NULLIF(rct_bmp, '') AS DECIMAL(10,2))) as MTD_RCT_BMP,
        SUM(CAST(NULLIF(rct_obtns, '') AS DECIMAL(10,2))) as MTD_RCT_Obtns,
        SUM(CAST(NULLIF(rct_posts, '') AS DECIMAL(10,2))) as MTD_RCT_Posts,
        SUM(CAST(NULLIF(rct_post_endo, '') AS DECIMAL(10,2))) as MTD_RCT_PostEndo,
        SUM(CAST(NULLIF(rct_amount, '') AS DECIMAL(10,2))) as MTD_RCT_Amt,
        SUM(CAST(NULLIF(crowns_tp, '') AS DECIMAL(10,2))) as MTD_Crowns_TP,
        SUM(CAST(NULLIF(crowns_delivered, '') AS DECIMAL(10,2))) as MTD_Crowns_Del,
        SUM(CAST(NULLIF(crowns_amount, '') AS DECIMAL(10,2))) as MTD_Crowns_Amt,
        SUM(CAST(NULLIF(fpd_prepared, '') AS DECIMAL(10,2))) as MTD_FPD_Prep,
        SUM(CAST(NULLIF(fpd_cementation, '') AS DECIMAL(10,2))) as MTD_FPD_Cem,
        SUM(CAST(NULLIF(fpd_amount, '') AS DECIMAL(10,2))) as MTD_FPD_Amt,
        SUM(CAST(NULLIF(rpd_steps, '') AS DECIMAL(10,2))) as MTD_RPD_Steps,
        SUM(CAST(NULLIF(rpd_insertions, '') AS DECIMAL(10,2))) as MTD_RPD_Ins,
        SUM(CAST(NULLIF(rpd_amount, '') AS DECIMAL(10,2))) as MTD_RPD_Amt,
        SUM(CAST(NULLIF(cd_steps, '') AS DECIMAL(10,2))) as MTD_CD_Steps,
        SUM(CAST(NULLIF(cd_insertions, '') AS DECIMAL(10,2))) as MTD_CD_Ins,
        SUM(CAST(NULLIF(cd_amount, '') AS DECIMAL(10,2))) as MTD_CD_Amt,
        SUM(CAST(NULLIF(ortho_new_cases, '') AS DECIMAL(10,2))) as MTD_Ortho_New,
        SUM(CAST(NULLIF(ortho_sittings, '') AS DECIMAL(10,2))) as MTD_Ortho_Sittings,
        SUM(CAST(NULLIF(ortho_completed, '') AS DECIMAL(10,2))) as MTD_Ortho_Comp,
        SUM(CAST(NULLIF(ortho_amount, '') AS DECIMAL(10,2))) as MTD_Ortho_Amt,
        SUM(CAST(NULLIF(implants_placed, '') AS DECIMAL(10,2))) as MTD_Implants,
        SUM(CAST(NULLIF(implant_crown_cementation, '') AS DECIMAL(10,2))) as MTD_Imp_Cem,
        SUM(CAST(NULLIF(implant_followup, '') AS DECIMAL(10,2))) as MTD_Imp_Follow,
        SUM(CAST(NULLIF(implant_amount, '') AS DECIMAL(10,2))) as MTD_Imp_Amt,
        SUM(CAST(NULLIF(ultra_scaling, '') AS DECIMAL(10,2))) as MTD_Ultra_Scale,
        SUM(CAST(NULLIF(abcess_drainage, '') AS DECIMAL(10,2))) as MTD_Abs_Drain,
        SUM(CAST(NULLIF(root_planning, '') AS DECIMAL(10,2))) as MTD_Root_Plan,
        SUM(CAST(NULLIF(crown_lenghtening, '') AS DECIMAL(10,2))) as MTD_Crn_Len,
        SUM(CAST(NULLIF(perio_flap, '') AS DECIMAL(10,2))) as MTD_Flap,
        SUM(CAST(NULLIF(perio_amount, '') AS DECIMAL(10,2))) as MTD_Perio_Amt,
        SUM(CAST(NULLIF(procedures_total_amount, '') AS DECIMAL(10,2))) as Grand_Total_Amount";

} elseif ($type == "revenue" || $type == "cash") {
    $table = "revenue_generation_trends";
    $dateCol = "inward_date";
    $isStr = true;
    $fields = "clinic_name, 
        SUM(CAST(NULLIF(incharge_amount, '0') AS DECIMAL(10,2))) as Incharge_Amt,
        SUM(CAST(NULLIF(intern1_amount, '0') AS DECIMAL(10,2))) as Intern1_Amt,
        SUM(CAST(NULLIF(intern2_amount, '0') AS DECIMAL(10,2))) as Intern2_Amt,
        SUM(CAST(NULLIF(staff_endo_amount, '0') AS DECIMAL(10,2))) as Staff_Endo,
        SUM(CAST(NULLIF(staff_prostho_amount, '0') AS DECIMAL(10,2))) as Staff_Prostho,
        SUM(CAST(NULLIF(staff_ortho_amount, '0') AS DECIMAL(10,2))) as Staff_Ortho,
        SUM(CAST(NULLIF(staff_omfs_amount, '0') AS DECIMAL(10,2))) as Staff_OMFS,
        SUM(CAST(NULLIF(pg_endo_amount, '0') AS DECIMAL(10,2))) as PG_Endo,
        SUM(CAST(NULLIF(pg_prostho_amount, '0') AS DECIMAL(10,2))) as PG_Prostho,
        SUM(CAST(NULLIF(pg_pedo_amount, '0') AS DECIMAL(10,2))) as PG_Pedo,
        SUM(CAST(NULLIF(pg_perio_amount, '0') AS DECIMAL(10,2))) as PG_Perio,
        SUM(CAST(NULLIF(pg_omfs_amount, '0') AS DECIMAL(10,2))) as PG_OMFS,
        SUM(CAST(NULLIF(cash_payment, '0') AS DECIMAL(10,2))) as Cash_Total,
        SUM(CAST(NULLIF(qr_payment, '0') AS DECIMAL(10,2))) as QR_Total,
        SUM(CAST(NULLIF(revenue_total_amount, '0') AS DECIMAL(10,2))) as Grand_Total";

} elseif ($type == "upi") {
    $table = "upirecords";
    $dateCol = "entry_date";
    $isStr = true;
    // For UPI, we sum the amount and also count the total number of transactions
    $fields = "clinic_name, 
        COUNT(id) as Total_Transactions, 
        SUM(CAST(NULLIF(amount, '') AS DECIMAL(10,2))) as Sum_UPI_Amount";

} elseif ($type == "deposits") {
    $table = "deposits";
    $dateCol = "date";
    $isStr = false;
    $fields = "clinic_name, 
        SUM(CAST(NULLIF(amount, '') AS DECIMAL(10,2))) as Sum_Deposited_Amount";

} elseif ($type == "expenditure") {
    $table = "expenditure";
    $dateCol = "date";
    $isStr = false;
    $fields = "clinic_name, 
        SUM(CAST(NULLIF(amount, '') AS DECIMAL(10,2))) as Sum_Expenditure_Amount";

} else {
    die("Invalid Report Type");
}

// --- 2. BUILD THE QUERY ---
if ($scope == 'mtd') {
    if ($isStr) {
        $where = "STR_TO_DATE($dateCol, '%d/%m/%Y') BETWEEN '$firstOfMonth' AND '$selectedDay'";
    } else {
        $where = "$dateCol BETWEEN '$firstOfMonth' AND '$selectedDay'";
    }
    $sql = "SELECT $fields FROM $table WHERE $where GROUP BY clinic_name ORDER BY clinic_name ASC";
} else {
    // Day logic: Standard SELECT *
    $match = ($isStr) ? $dayString : $selectedDay;
    $sql = "SELECT * FROM $table WHERE $dateCol = '$match' ORDER BY clinic_name ASC";
}

// --- 3. CSV EXPORT ---
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename={$scope}_{$type}_{$date}.csv");

$output = fopen("php://output", "w");
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $finfo = mysqli_fetch_fields($result);
    $headers = [];
    foreach ($finfo as $val) { $headers[] = $val->name; }
    fputcsv($output, $headers);

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, $row);
    }
} else {
    fputcsv($output, ["STATUS", "No Data Found"]);
    fputcsv($output, ["SQL_DEBUG", $sql]);
}

fclose($output);
exit;
?>