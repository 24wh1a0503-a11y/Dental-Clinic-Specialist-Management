<?php
include 'dbcon.php';

// 1. Capture and Sanitize Input
$date = mysqli_real_escape_string($conn, $_GET['date']); 
$formattedDate = date('d/m/Y', strtotime($date));

// Logic for MTD: Start of the month to the selected day
$firstOfMonth = date('Y-m-01', strtotime($date));
$currentDay = $date;

// 2. The SQL Query
$sql = "
SELECT 
    c.cluster_name as clinic,
    c.establishment_date,
    COALESCE(daily.total_op, 0) as total_op,
    COALESCE(daily.treated, 0) as treated,
    COALESCE(daily.income, 0) as income,
    COALESCE(mtd.total_op_mtd, 0) as total_op_mtd,
    COALESCE(mtd.treated_mtd, 0) as treated_mtd,
    COALESCE(mtd.income_mtd, 0) as income_mtd
FROM cluster c
LEFT JOIN (
    SELECT p.clinic_name, p.total_op, p.treated, r.revenue_total_amount as income
    FROM procedures_summary p
    LEFT JOIN revenue_generation_trends r 
        ON p.inward_date = r.inward_date AND p.clinic_name = r.clinic_name
    WHERE p.inward_date = '$formattedDate'
) daily ON c.cluster_name = daily.clinic_name
LEFT JOIN (
    SELECT p.clinic_name, SUM(p.total_op) as total_op_mtd, SUM(p.treated) as treated_mtd, SUM(r.revenue_total_amount) as income_mtd
    FROM procedures_summary p
    LEFT JOIN revenue_generation_trends r 
        ON p.inward_date = r.inward_date AND p.clinic_name = r.clinic_name
    /* FIXED MTD: From 1st of month until the selected day only */
    WHERE STR_TO_DATE(p.inward_date, '%d/%m/%Y') BETWEEN '$firstOfMonth' AND '$currentDay'
    GROUP BY p.clinic_name
) mtd ON c.cluster_name = mtd.clinic_name
ORDER BY c.establishment_date ASC;
";

$result = mysqli_query($conn, $sql);

// 3. Render Table UI
echo "<div class='w3-card w3-padding w3-round-xlarge w3-white w3-margin-bottom'>";
echo "<h4 class='w3-border-bottom w3-padding-small'>Day-wise KPI Report: $formattedDate</h4>";

// Clinic Search Input
echo "<div class='w3-padding-small'>
        <label><i class='fa fa-search'></i> Filter by Clinic Name:</label>
        <input class='w3-input w3-border w3-round' type='text' id='clinicSearch' 
               onkeyup='filterClinics()' placeholder='Type clinic name...'>
      </div>";

echo "<div class='w3-responsive'>"; 
echo "<table class='w3-table-all w3-small w3-hoverable' id='kpiTable'>";
echo "<tr class='w3-green'>
        <th>Clinic</th><th>Est. Date</th><th>OP (Day)</th><th>Treated</th><th>Income</th>
        <th>OP (MTD)</th><th>Treated (MTD)</th><th>Income (MTD)</th>
      </tr>";

$gt = ['op'=>0, 'tr'=>0, 'in'=>0, 'opm'=>0, 'trm'=>0, 'inm'=>0];

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $gt['op'] += $row['total_op']; $gt['tr'] += $row['treated']; $gt['in'] += $row['income'];
        $gt['opm'] += $row['total_op_mtd']; $gt['trm'] += $row['treated_mtd']; $gt['inm'] += $row['income_mtd'];

        $est_disp = date('d/m/Y', strtotime($row['establishment_date']));
        echo "<tr>
                <td><b>{$row['clinic']}</b></td>
                <td>$est_disp</td>
                <td>{$row['total_op']}</td>
                <td>{$row['treated']}</td>
                <td>" . number_format($row['income'], 2) . "</td>
                <td>{$row['total_op_mtd']}</td>
                <td>{$row['treated_mtd']}</td>
                <td>" . number_format($row['income_mtd'], 2) . "</td>
              </tr>";
    }
    // Grand Total Row
    echo "<tr class='w3-light-grey' style='font-weight:bold' id='totalRow'>
            <td colspan='2'>GRAND TOTAL</td>
            <td>{$gt['op']}</td><td>{$gt['tr']}</td><td>" . number_format($gt['in'], 2) . "</td>
            <td>{$gt['opm']}</td><td>{$gt['trm']}</td><td>" . number_format($gt['inm'], 2) . "</td>
          </tr>";
} else {
    echo "<tr><td colspan='8' class='w3-center'>No data found for this period.</td></tr>";
}
echo "</table></div><br>";

// Export Buttons
echo "<div class='w3-bar'>
        <button onclick=\"exportTableToCSV('KPI_Report_$date.csv')\" class='w3-button w3-round w3-blue w3-small'>
            <i class='fa fa-file-excel-o'></i> Download CSV
        </button>
        <button onclick=\"window.print()\" class='w3-button w3-round w3-red w3-small'>
            <i class='fa fa-file-pdf-o'></i> Print to PDF
        </button>
      </div>";
echo "</div>";
?>