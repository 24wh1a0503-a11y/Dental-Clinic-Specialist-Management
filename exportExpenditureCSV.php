<?php
include 'dbcon.php';

$clinic = $_GET['clinic'] ?? '';
$month  = $_GET['month'] ?? '';

if ($clinic === '' || $month === '') {
    die("Invalid request");
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=expenditure_{$clinic}_{$month}.csv");

$out = fopen("php://output", "w");

fputcsv($out, ["Date","Clinic","Expense Type","Reason","Amount"]);

$sql = "
SELECT *
FROM expenditure
WHERE clinic_name = ?
  AND DATE_FORMAT(`date`, '%Y-%m') = ?
ORDER BY `date` ASC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $clinic, $month);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

while($r=mysqli_fetch_assoc($res)){
  fputcsv($out, [
    date("d/m/Y",strtotime($r['date'])),
    $r['clinic_name'],
    $r['expense_type'],
    $r['reason'],
    $r['amount']
  ]);
}

fclose($out);
exit;
