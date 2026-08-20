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
    <title>Procedures</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<div class="w3-container w3-main" style="margin-left:200px;">
    <div class="w3-center w3-green w3-round-xlarge">
        <h4>Clinic-wise Monthly Revenue Trends</h4>
    </div>
</div>
<br>

<!-- ================= SUMMARY TABLE ================= -->
<div class="w3-container w3-responsive w3-main" style="margin-left:200px;">
<table id="depositSummaryTable"
       class="w3-table-all w3-hoverable w3-card w3-round-xlarge">

<thead>
<tr class="w3-orange">
    <th>Clinic Name</th>
    <th>Month</th>
    <th>No. of Generations</th>
    <th>Total Amount (₹)</th>
</tr>

<!-- 🔍 Filters -->
<tr class="w3-light-grey">
    <th>
        <input class="w3-input w3-border w3-round-xxlarge"
               onkeyup="filterTable(0,this.value)"
               placeholder="Clinic">
    </th>
    <th>
        <input class="w3-input w3-border w3-round-xxlarge"
               onkeyup="filterTable(1,this.value)"
               placeholder="YYYY-MM">
    </th>
    <th>
        <input class="w3-input w3-border w3-round-xxlarge"
               onkeyup="filterTable(2,this.value)"
               placeholder="Count">
    </th>
    <th>
        <input class="w3-input w3-border w3-round-xxlarge"
               onkeyup="filterTable(3,this.value)"
               placeholder="Amount">
    </th>
</tr>
</thead>

<tbody>
<?php
$sql = "
    SELECT
        clinic_name,
        DATE_FORMAT(STR_TO_DATE(inward_date,'%d/%m/%Y'),'%Y-%m') AS month,
        COUNT(*) AS revenue_count,
        SUM(revenue_total_amount) AS total_amount
    FROM revenue_generation_trends
    GROUP BY clinic_name, month
    ORDER BY month DESC, clinic_name ASC
";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td>
        <a href="javascript:void(0)"
           class="w3-text-blue"
           onclick="openDepositModal(
               '<?= addslashes($row['clinic_name']) ?>',
               '<?= $row['month'] ?>'
           )">
           <?= htmlspecialchars($row['clinic_name']) ?>
        </a>
    </td>
    <td><?= $row['month'] ?></td>
    <td><?= $row['revenue_count'] ?></td>
    <td class="amount"><?= number_format($row['total_amount'], 2) ?></td>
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
<div id="depositModal" class="w3-modal">
  <div class="w3-modal-content w3-card-4 w3-round-xlarge" style="max-width:800px">

    <span onclick="closeDepositModal()"
          class="w3-button w3-xlarge w3-display-topright">&times;</span>

    <div class="w3-container w3-green w3-round-xlarge">
      <h4 id="depositModalTitle"></h4>
    </div>

    <div class="w3-container w3-responsive" id="depositModalBody">
      <p class="w3-center">Loading...</p>
    </div>

  </div>
</div>

<!-- ================= SCRIPTS ================= -->
<script>
function filterTable(colIndex, value) {
    const rows = document.querySelectorAll("#depositSummaryTable tbody tr");
    value = value.toUpperCase();

    rows.forEach(row => {
        const cell = row.cells[colIndex];
        row.style.display =
            cell && cell.innerText.toUpperCase().includes(value) ? "" : "none";
    });
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let total = 0;
    document.querySelectorAll("#depositSummaryTable tbody tr").forEach(row => {
        if (row.style.display !== "none") {
            total += parseFloat(
                row.querySelector(".amount").innerText.replace(/,/g,'')
            ) || 0;
        }
    });
    document.getElementById("grandTotal").innerText =
        "₹ " + total.toFixed(2);
}

function openDepositModal(clinic, month) {
    document.getElementById("depositModal").style.display = "block";
    document.getElementById("depositModalTitle").innerText =
        clinic + " – " + month;

    const xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("depositModalBody").innerHTML =
                xhr.responseText;
        }
    };

    xhr.open(
        "GET",
        "getClinicRevenueRecords.php?clinic_name=" +
        encodeURIComponent(clinic) +
        "&month=" + month,
        true
    );
    xhr.send();
}

function closeDepositModal() {
    document.getElementById("depositModal").style.display = "none";
}

calculateGrandTotal();
</script>
<br><br>
<?php require './footer.php'; ?>
</body>
</html>
