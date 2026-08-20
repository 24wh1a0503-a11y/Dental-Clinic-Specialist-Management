<?php
session_start();
include 'dbcon.php';

$clinic_name = explode('@', $_SESSION['uname'])[0];
$role_id     = $_SESSION['role_id'];
$key = $_GET['key'] ?? "";

$whereClinic = "";
if (!($role_id == 6 || $role_id == 7)) {
    $whereClinic = " AND clinic_name = '$clinic_name' ";
}

$sql = "
    SELECT 
    sno, clinic_name, inward_date, incharge_amount,
    (IFNULL(intern1_amount,0) + IFNULL(intern2_amount,0)) AS interns_amount,
    (IFNULL(staff_endo_amount,0) + IFNULL(staff_prostho_amount,0) + IFNULL(staff_ortho_amount,0) + IFNULL(staff_omfs_amount,0)) AS staff_consultants,
    (IFNULL(pg_endo_amount,0) + IFNULL(pg_prostho_amount,0) + IFNULL(pg_pedo_amount,0) + IFNULL(pg_perio_amount,0) + IFNULL(pg_omfs_amount,0)) AS pg_total,
    revenue_total_amount
    FROM revenue_generation_trends
    WHERE 1=1
";

if ($key == "dateRange") {
    $from = $_GET['fromDate'] ?? "";
    $to   = $_GET['toDate'] ?? "";
    if ($from && $to) {
        $sql .= " AND STR_TO_DATE(inward_date,'%d/%m/%Y') BETWEEN STR_TO_DATE('$from','%Y-%m-%d') AND STR_TO_DATE('$to','%Y-%m-%d') ";
    }
} elseif ($key == "monthRange") {
    $month = $_GET['month']; 
    $sql .= " AND DATE_FORMAT(STR_TO_DATE(inward_date,'%d/%m/%Y'), '%Y-%m') = '$month' ";
}

$sql .= $whereClinic . " ORDER BY STR_TO_DATE(inward_date,'%d/%m/%Y') DESC";
$result = mysqli_query($conn, $sql);

while ($r = mysqli_fetch_assoc($result)) {
    echo "<tr class='w3-mobile'>
        <td></td>
        <td>
            <form action='viewRgTrends.php' method='post'>
                <input type='hidden' name='sno' value='{$r['sno']}'>
                <button class='w3-text-blue w3-button' style='border:none;background:none;padding:0'>
                    {$r['clinic_name']}
                </button>
            </form>
        </td>
        <td>{$r['inward_date']}</td>
        <td class='inv_incharge'>{$r['incharge_amount']}</td>
        <td class='inv_intern'>{$r['interns_amount']}</td>
        <td class='inv_staff'>{$r['staff_consultants']}</td>
        <td class='inv_pg'>{$r['pg_total']}</td>
        <td class='amount'>{$r['revenue_total_amount']}</td>
    </tr>";
}
mysqli_close($conn);
?>