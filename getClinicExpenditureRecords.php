<?php
include 'dbcon.php';

$clinic = $_GET['clinic_name'] ?? '';
$month  = $_GET['month'] ?? '';

$sql = "
SELECT *
FROM expenditure
WHERE clinic_name = ?
  AND DATE_FORMAT(`date`, '%Y-%m') = ?
ORDER BY `date` DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $clinic, $month);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$total = 0;
?>

<table class="w3-table-all w3-hoverable w3-card">
<thead class="w3-light-grey">
<tr>
  <th>Date</th>
  <th>Reason</th>
  <th>Type</th>
  <th>Bill</th>
  <th>Amount</th>
</tr>
</thead>
<tbody>

<?php while($r=mysqli_fetch_assoc($res)){
$total += $r['amount']; ?>
<tr>
  <td><?= date("d/m/Y",strtotime($r['date'])) ?></td>
  <td><?= htmlspecialchars($r['reason']) ?></td>
  <td><?= htmlspecialchars($r['expense_type']) ?></td>
  <td>
    <a href="uploads/<?= $r['bill'] ?>" target="_blank">
      <?= $r['bill'] ?>
    </a>
  </td>
  <td><?= number_format($r['amount'],2) ?></td>
</tr>
<?php } ?>

</tbody>
<tfoot>
<tr class="w3-light-grey">
  <th colspan="4" class="w3-right-align">Total</th>
  <th class="w3-text-green">₹ <?= number_format($total,2) ?></th>
</tr>
</tfoot>
</table>
