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
    <title>Admin UPI Records</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<div class="w3-container w3-main" style="margin-left:200px;">
    <div class="w3-center w3-green w3-round-xlarge">
        <h4>Clinic-wise Monthly UPI Summary</h4>
    </div>
</div>
<br>

<!-- ================= SUMMARY TABLE ================= -->
<div class="w3-container w3-responsive w3-main" style="margin-left:200px;">
<table id="upiSummaryTable" class="w3-table-all w3-hoverable w3-card w3-round-xlarge">

<thead>
<tr class="w3-orange">
    <th>Clinic Name</th>
    <th>Month</th>
    <th>Transactions</th>
    <th>Total Amount (₹)</th>
</tr>

<!-- 🔍 Table Filters -->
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
        DATE_FORMAT(entry_date,'%Y-%m') AS month,
        COUNT(*) AS txn_count,
        SUM(amount) AS total_amount
    FROM upirecords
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
           onclick="openClinicModal(
               '<?= addslashes($row['clinic_name']) ?>',
               '<?= $row['month'] ?>'
           )">
           <?= htmlspecialchars($row['clinic_name']) ?>
        </a>
    </td>
    <td><?= $row['month'] ?></td>
    <td><?= $row['txn_count'] ?></td>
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

<!-- ================= CLINIC MODAL ================= -->
<div id="clinicModal" class="w3-modal">
  <div class="w3-modal-content w3-card-4 w3-round-xlarge" style="max-width:800px">

    <span onclick="closeClinicModal()"
          class="w3-button w3-xlarge w3-display-topright">&times;</span>

    <div class="w3-container w3-green w3-round-xlarge">
      <h4 id="clinicModalTitle"></h4>
    </div>

    <div class="w3-container w3-responsive" id="clinicModalBody">
      <p class="w3-center">Loading...</p>
    </div>

  </div>
</div>

<!-- ================= SCRIPTS ================= -->
<script>
function filterTable(colIndex, value) {
    const rows = document.querySelectorAll("#upiSummaryTable tbody tr");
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
    document.querySelectorAll("#upiSummaryTable tbody tr").forEach(row => {
        if (row.style.display !== "none") {
            total += parseFloat(
                row.querySelector(".amount").innerText.replace(/,/g,'')
            ) || 0;
        }
    });
    document.getElementById("grandTotal").innerText =
        "₹ " + total.toFixed(2);
}

function openClinicModal(clinic, month) {
    document.getElementById("clinicModal").style.display = "block";
    document.getElementById("clinicModalTitle").innerText =
        clinic + " – " + month;

    const xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("clinicModalBody").innerHTML =
                xhr.responseText;
        }
    };

    xhr.open(
        "GET",
        "getClinicUpiRecords.php?clinic_name=" +
        encodeURIComponent(clinic) +
        "&month=" + month,
        true
    );
    xhr.send();
}

function closeClinicModal() {
    document.getElementById("clinicModal").style.display = "none";
}

calculateGrandTotal();
</script>
<br><br>
<?php require './footer.php'; ?>
</body>
</html>
