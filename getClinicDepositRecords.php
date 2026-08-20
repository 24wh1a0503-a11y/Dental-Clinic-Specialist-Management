<?php
include 'dbcon.php';

$clinic = $_GET['clinic_name'] ?? '';
$month  = $_GET['month'] ?? '';

if ($clinic === '' || $month === '') {
    echo "<p class='w3-text-red'>Invalid request</p>";
    exit;
}

$sql = "
    SELECT deposit_date, deposit_type, amount
    FROM deposits
    WHERE clinic_name = ?
      AND DATE_FORMAT(deposit_date,'%Y-%m') = ?
    ORDER BY deposit_date DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $clinic, $month);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;
?>

<table class="w3-table-all w3-hoverable w3-card">
<thead class="w3-light-grey">
<tr>
    <th>Date</th>
    <th>Deposit Type</th>
    <th>Amount</th>
</tr>
</thead>
<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) {
    $total += $row['amount'];
?>
<tr>
    <td><?= date("d/m/Y", strtotime($row['deposit_date'])) ?></td>
    <td><?= htmlspecialchars($row['deposit_type']) ?></td>
    <td><?= number_format($row['amount'], 2) ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot>
<tr class="w3-light-grey">
    <th colspan="2" class="w3-right-align">Total</th>
    <th class="w3-text-green">
        ₹ <?= number_format($total, 2) ?>
    </th>
</tr>
</tfoot>
</table>
