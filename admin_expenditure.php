<?php
session_start();
if (!isset($_SESSION["uname"]) || $_SESSION["uname"] == "") {
    header("Location:index");
    exit;
}
include 'dbcon.php';
require './sidebar.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Expenditure</title>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<div class="w3-container w3-main" style="margin-left:200px;">
  <div class="w3-center w3-green w3-round-xlarge">
    <h4>Clinic-wise Monthly Expenditure</h4>
  </div>
</div>
<br>

<!-- ================= SUMMARY TABLE ================= -->
<div class="w3-container w3-responsive w3-main" style="margin-left:200px;">
<table id="expSummaryTable"
       class="w3-table-all w3-hoverable w3-card w3-round-xlarge">

<thead>
<tr class="w3-orange">
  <th>Clinic</th>
  <th>Month</th>
  <th>No. of Expenses</th>
  <th>Total Amount (₹)</th>
</tr>

<tr class="w3-light-grey">
  <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(0,this.value)" placeholder="Clinic"></th>
  <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(1,this.value)" placeholder="YYYY-MM"></th>
  <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(2,this.value)" placeholder="Count"></th>
  <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(3,this.value)" placeholder="Amount"></th>
</tr>
</thead>

<tbody>
<?php
$sql = "
SELECT
  clinic_name,
  DATE_FORMAT(
    STR_TO_DATE(`date`, '%Y-%m-%d'),
    '%Y-%m'
  ) AS month,
  COUNT(*) AS exp_count,
  SUM(amount) AS total_amount
FROM expenditure
GROUP BY clinic_name, month
ORDER BY month DESC, clinic_name ASC
";
$res = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($res)) {
?>
<tr>
  <td>
    <a href="javascript:void(0)"
       class="w3-text-blue"
       onclick="openExpModal(
         '<?= addslashes($row['clinic_name']) ?>',
         '<?= $row['month'] ?>'
       )">
      <?= htmlspecialchars($row['clinic_name']) ?>
    </a>
  </td>
  <td><?= $row['month'] ?></td>
  <td><?= $row['exp_count'] ?></td>
  <td class="amount"><?= number_format($row['total_amount'],2) ?></td>
</tr>
<?php } mysqli_close($conn); ?>
</tbody>

<tfoot>
<tr class="w3-light-grey">
  <th colspan="3" class="w3-right-align">Grand Total</th>
  <th class="w3-text-green w3-large" id="grandTotal">₹ 0.00</th>
</tr>
</tfoot>
</table>
</div>

<!-- ================= MODAL ================= -->
<div id="expModal" class="w3-modal w3-main">
  <div class="w3-modal-content w3-card-4 w3-round-xlarge" style="max-width:800px">

    <span onclick="closeExpModal()" class="w3-button w3-xlarge w3-display-topright">&times;</span>

    <div class="w3-container w3-green">
      <h4 id="expModalTitle"></h4>
    </div>

    <div class="w3-container w3-responsive" id="expModalBody">
      <p class="w3-center">Loading...</p>
    </div>

  </div>
</div>

<!-- ================= JS ================= -->
<script>
function filterTable(col,val){
  val = val.toUpperCase();
  document.querySelectorAll("#expSummaryTable tbody tr").forEach(r=>{
    let c = r.cells[col];
    r.style.display = c && c.innerText.toUpperCase().includes(val) ? "" : "none";
  });
  calcTotal();
}

function calcTotal(){
  let t = 0;
  document.querySelectorAll("#expSummaryTable tbody tr").forEach(r=>{
    if(r.style.display!=="none"){
      t += parseFloat(r.querySelector(".amount").innerText.replace(/,/g,''))||0;
    }
  });
  grandTotal.innerText = "₹ " + t.toFixed(2);
}

function openExpModal(clinic,month){
  expModal.style.display="block";
  expModalTitle.innerText = clinic+" – "+month;

  fetch("getClinicExpenditureRecords.php?clinic_name="+
        encodeURIComponent(clinic)+"&month="+month)
    .then(r=>r.text())
    .then(html=>expModalBody.innerHTML=html);
}

function closeExpModal(){
  expModal.style.display="none";
}

calcTotal();
</script>
<br><br>
<?php require './footer.php'; ?>
</body>
</html>
