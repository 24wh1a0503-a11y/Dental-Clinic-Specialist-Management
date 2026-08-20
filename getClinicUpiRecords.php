<?php
include 'dbcon.php';

$clinic = $_GET['clinic_name'] ?? '';
$month  = $_GET['month'] ?? '';

if ($clinic === '' || $month === '') {
    echo "<p class='w3-text-red'>Invalid request</p>";
    exit;
}

$sql = "
    SELECT entry_date, op_number, patient_name, amount, upi_id
    FROM upirecords
    WHERE clinic_name = ?
      AND DATE_FORMAT(entry_date,'%Y-%m') = ?
    ORDER BY entry_date DESC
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
    <th>OP No</th>
    <th>Patient</th>
    <th>Amount</th>
    <th>UPI ID</th>
</tr>
</thead>
<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) {
    $total += $row['amount'];
?>
<tr>
    <td><?= date("d/m/Y", strtotime($row['entry_date'])) ?></td>
    <td><?= htmlspecialchars($row['op_number']) ?></td>
    <td><?= htmlspecialchars($row['patient_name']) ?></td>
    <td><?= number_format($row['amount'], 2) ?></td>
    <td><?= htmlspecialchars($row['upi_id']) ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot>
<tr class="w3-light-grey">
    <th colspan="3" class="w3-right-align">Total</th>
    <th colspan="2" class="w3-text-green">
        ₹ <?= number_format($total, 2) ?>
    </th>
</tr>
</tfoot>
</table>
