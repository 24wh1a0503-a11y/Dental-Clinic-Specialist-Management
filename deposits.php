<?php
session_start();
if (!isset($_SESSION["uname"])) {
    header("Location:index"); exit;
}
include 'dbcon.php';
require './sidebar.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Deposits</title>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

</head>
<body>

<!-- Top Controls -->
<div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
<div class="w3-row-padding w3-light-grey w3-round-xlarge w3-padding-small">

  <div class="w3-quarter">
    <button onclick="openAddDeposit()"
            class="w3-button w3-green w3-round-xlarge w3-block" style="display: inline-block;  margin-top: 8px">
      New Deposit
    </button>
  </div>

  <div class="w3-quarter">
    <label>From</label>
    <input type="date" id="fromDate" class="w3-input" onchange="loadDateRange()">
  </div>

  <div class="w3-quarter">
    <label>To</label>
    <input type="date" id="toDate" class="w3-input" onchange="loadDateRange()">
  </div>

  <div class="w3-quarter">
    <label>Month</label>
    <input type="month" id="monthFilter" class="w3-input" onchange="loadMonthly()">
  </div>

</div>

<div class="w3-center w3-margin-top">
  <b>Total Deposits:</b>
  <span class="w3-xlarge w3-text-green" id="totalAmount">₹ 0</span>
  <span class="w3-right">
            <button onclick="exportTableToCSV('deposit_records.csv')" 
                    class="w3-button w3-blue w3-round-large w3-small" title="Download CSV">
              <i class="fa fa-download"></i> CSV
            </button>
            <button onclick="exportToPDF()" 
                    class="w3-button w3-red w3-round-large w3-small" title="Download PDF">
              <i class="fa fa-file-pdf-o"></i> PDF
            </button>
   </span>    
</div>
</div>

<br>

<!-- Table -->
<div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
    <div class="w3-container w3-green w3-center"><h4>Deposits</h4></div>

    <table id="depositTable" class="w3-table-all w3-hoverable w3-card w3-round-xlarge">
        <thead>
            <tr class="w3-orange">
                <th>#</th>
                <th>Clinic</th>
                <th>Date</th>
                <th>Type</th>
                <th>Amount</th>
                <th>For Month</th>
                <th>Bill</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <tr class="w3-light-grey">
                <th></th>
                <th><input class="w3-input w3-round-xxlarge" onkeyup="filterTable(1,this.value)" placeholder="Clinic"></th>
                <th><input class="w3-input w3-round-xxlarge" onkeyup="filterTable(2,this.value)" placeholder="Date"></th>
                <th><input class="w3-input w3-round-xxlarge" onkeyup="filterTable(3,this.value)" placeholder="Type"></th>
                <th><input class="w3-input w3-round-xxlarge" onkeyup="filterTable(4,this.value)" placeholder="Amount"></th>
                <th><input class="w3-input w3-round-xxlarge" onkeyup="filterTable(5,this.value)" placeholder="Month"></th>
                
            </tr>
        </thead>

        <tbody></tbody>
    </table>
</div>

<!-- Modal (unchanged) -->
<div id="depositModal" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-round-xlarge w3-animate-top" style="max-width:450px">
        
        <header class="w3-container w3-light-grey w3-round-xlarge" style="border-bottom: 1px solid #ddd">
            <span onclick="document.getElementById('depositModal').style.display='none'" 
                  class="w3-button w3-display-topright w3-round-xlarge w3-hover-red">&times;</span>
            <h4 class="w3-padding-small"><b>Record Deposit</b></h4>
        </header>

        <form id="depositForm" class="w3-container w3-padding-24"
              action="addDepositProcess.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="mode" id="mode">
            <input type="hidden" name="id" id="id">

            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">Deposit Date (Today)</label>
                    <input class="w3-input w3-border w3-round-large" type="date" name="deposit_date" id="deposit_date"  required onclick="this.showPicker()">
                </div>

                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">For Month Of</label>
                    <input class="w3-input w3-border w3-round-large" type="month" name="amount_for_month" id="amount_for_month" required>
                </div>
            </div>

            <div class="w3-section">
                <label class="w3-text-grey w3-small">Deposit Type</label>
                <select name="deposit_type" id="deposit_type" class="w3-select w3-border w3-round-large" required> 
                    <option value="" disabled selected>Choose type</option>
                    <option value="Bank Deposit">Bank Deposit</option> 
                    <option value="Sent to Head Office">Sent to Head Office</option>
                    <option value="Transfer from Self Account">Transfer from Self Account</option>
                    <option value="Nurse Salary">Nurse Salary</option>
                    <option value="Attender Salary">Attender Salary</option>
                    
                    
                </select>
            </div>

            <div class="w3-section">
                <label class="w3-text-grey w3-small">Amount (₹)</label>
                <input class="w3-input w3-border w3-round-large" type="number" name="amount" id="amount" placeholder="0.00" required>
            </div>

            
             <div class="w3-section" >
                <?php if($_SESSION['role_id']==6 || $_SESSION['role_id']==7){ ?>
                    
                        <label class="w3-small">Select Clinic</label>
                        <select class="w3-select w3-border w3-round-xlarge"
                                name="clinic_name" id="clinic_name" required>
                          <option value="">Select Clinic</option>
                          <?php
                            include 'dbcon.php';
                            $r = mysqli_query($conn,"SELECT cluster_name FROM cluster");
                            while($c=mysqli_fetch_assoc($r)){
                              echo "<option>{$c['cluster_name']}</option>";
                            }
                            mysqli_close($conn);
                          ?>
                        </select>
                      
                <?php }else{ ?>
                    <input class="w3-input" type="hidden" name="clinic_name" id="clinic_name" value="<?= explode('@', $_SESSION['uname'])[0]; ?>" readonly="" required="">
                <?php }?>    
            </div>
            <div class="w3-section">
                <label class="w3-text-grey w3-small">Upload Bill / Receipt</label>
                <input class="w3-input w3-border w3-round-large" type="file" name="bill" required>
            </div>

            <button type="submit" class="w3-button w3-blue w3-block w3-round-large w3-margin-top w3-padding-large">
                <b>SAVE TRANSACTION</b>
            </button>
        </form>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Get today's date in local time (important to avoid timezone offsets)
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');

                const maxDate = yyyy + '-' + mm + '-' + dd;

                // Select by ID
                const dateInput = document.getElementById('deposit_date'); 

                if(dateInput) {
                    dateInput.setAttribute("max", maxDate);
                    // Optional: Set default value to today
                    dateInput.value = maxDate; 
                }
            });
        </script>
    </div>
</div>

<script>
function openAddDeposit(){
 depositForm.reset();
 mode.value="add";
 id.value="";
 depositModal.style.display="block";
}

function openEditDeposit(data) {
    // 1. Reset and show modal
    const form = document.getElementById('depositForm');
    form.reset();
    document.getElementById('mode').value = "edit";
    document.getElementById('depositModal').style.display = "block";

    // 2. Set Hidden ID
    document.getElementById('id').value = data.id;

    // 3. Map standard fields using the loop
    for (let k in data) {
        // We skip the month field in the loop to handle it manually below
        if (k === 'amount_for_month') continue;
        
        let field = document.getElementById(k);
        if (field) {
            field.value = data[k];
        }
    }

    // 4. THE MONTH FIX
    // Your DB stores "2026-02". We ensure it targets the ID 'amount_for_month'
    if (data.amount_for_month) {
        // We use set timeout to ensure the browser has finished rendering the modal
        setTimeout(() => {
            document.getElementById('amount_for_month').value = data.amount_for_month;
        }, 10);
    }
}

//function loadMonthly(){
//  document.getElementById('fromDate').value = ""; // Clear date range
//  document.getElementById('toDate').value = "";   // Clear date range
//  fetch("getDepositRecords.php?key=monthRange&month="+monthFilter.value)
//  .then(r=>r.text()).then(showData);
//}
//
//function loadDateRange(){
//  document.getElementById('monthFilter').value = ""; // Clear month filter
//  fetch("getDepositRecords.php?key=dateRange&fromDate="+fromDate.value+"&toDate="+toDate.value)
//  .then(r=>r.text()).then(showData);
//}

function loadMonthly() {
    showLoader(); // START SPINNER
    
    document.getElementById('fromDate').value = ""; 
    document.getElementById('toDate').value = "";  
    
    fetch("getDepositRecords.php?key=monthRange&month=" + monthFilter.value)
    .then(r => r.text())
    .then(html => {
        showData(html);
        hideLoader(); // STOP SPINNER
    })
    .catch(err => {
        console.error(err);
        hideLoader(); // STOP SPINNER EVEN ON ERROR
    });
}

function loadDateRange() {
    showLoader(); // START SPINNER
    document.getElementById('monthFilter').value = ""; // Clear month filter
    let from = document.getElementById('fromDate').value;
    let to = document.getElementById('toDate').value;
    
    fetch(`getDepositRecords.php?key=dateRange&fromDate=${from}&toDate=${to}`)
    .then(r => r.text())
    .then(html => {
        showData(html);
        hideLoader(); // STOP SPINNER
    })
    .catch(err => {
        hideLoader();
    });
}

// Also trigger on initial page load
window.addEventListener('load', function() {
    // The initial loadMonthly() is already called in your script, 
    // so it will trigger the spinner automatically.
});

function showData(html) {
    document.querySelector("#depositTable tbody").innerHTML = html;
    recalculateIndices(); // New: Number them as soon as they appear
    calculateTotal();
}

function recalculateIndices() {
    let visibleRows = document.querySelectorAll("#depositTable tbody tr");
    let count = 1;
    
    visibleRows.forEach(row => {
        if (row.style.display !== "none") {
            // Assumes the '#' column is the first cell (index 0)
            row.cells[0].innerText = count; 
            count++;
        }
    });
}

function filterTable(col, val) {
    val = val.toUpperCase();
    document.querySelectorAll("#depositTable tbody tr").forEach(r => {
        let c = r.cells[col];
        r.style.display = c && c.innerText.toUpperCase().includes(val) ? "" : "none";
    });
    
    // New: Update row numbers and totals
    recalculateIndices();
    calculateTotal();
}

function calculateTotal(){
 let t=0;
 document.querySelectorAll("#depositTable tbody tr").forEach(r=>{
  if(r.style.display!=="none"){
    t+=parseFloat(r.querySelector(".amount").innerText||0);
  }
 });
 totalAmount.innerText="₹ "+t.toFixed(2);
}

let d=new Date();
monthFilter.value=d.toISOString().slice(0,7);
loadMonthly();

function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("#depositTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        // Skip the filter row (row index 1)
        if (i === 1) continue; 
        
        // Only export rows that are visible (respecting your search filters)
        if (rows[i].style.display === "none") continue;

        let row = [], cols = rows[i].querySelectorAll("td, th");
        
        // We only want columns 0 to 6 (skipping Bill, Edit, Delete buttons)
        for (let j = 0; j <= 6; j++) {
            let data = cols[j] ? cols[j].innerText.replace(/(\r\n|\n|\r)/gm, "").replace(/,/g, ";") : "";
            row.push('"' + data + '"');
        }
        csv.push(row.join(","));
    }

    // Download CSV file
    let csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    let downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
function exportToPDF() {
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4'); 

        // 1. Get Values
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        const monthInput = document.getElementById('monthFilter').value;
        const rawTotal = document.getElementById('totalAmount').innerText;
        
        const cleanTotal = rawTotal.replace(/[^\d.]/g, ''); 
        const generatedOn = new Date().toLocaleDateString('en-GB');

        // 2. FIXED LOGIC: Prioritize Date Range over Month
        // We check if BOTH from and to are filled. 
        // If they are, we ignore the month input entirely.
        let filterText = "";
        
        if (fromDate !== "" && toDate !== "") {
            filterText = `Range: ${fromDate} to ${toDate}`;
        } else if (monthInput !== "") {
            filterText = `Month: ${monthInput}`;
        } else {
            filterText = "All Records";
        }

        // 3. Header Styling
        doc.setFontSize(18);
        doc.setTextColor(40);
        doc.text("Deposits Report", 14, 15);

        doc.setFontSize(11);
        doc.setTextColor(100);
        
        // Left: Filter Info
        doc.text(filterText, 14, 23);
        
        // Center: Total Amount (Cleaned of the superscript '1' error)
        doc.setFont(undefined, 'bold');
        doc.setTextColor(76, 175, 80); 
        doc.text("Total: " + cleanTotal + " INR", 120, 23);
        
        // Right: Generation Date
        doc.setFont(undefined, 'normal');
        doc.setTextColor(100);
        doc.text("Generated: " + generatedOn, 220, 23);

        // 4. Generate Table
        doc.autoTable({
            html: '#depositTable', // Ensure your table ID is 'depositTable'
            startY: 30,
            columns: [0, 1, 2, 3, 4, 5], 
            didParseCell: function(data) {
                if (data.section === 'head' && data.row.index === 1) {
                    data.cell.styles.fontSize = 0;
                    data.cell.styles.cellPadding = 0;
                }
            },
            headStyles: { fillColor: [76, 175, 80] }, 
            theme: 'striped',
            styles: { fontSize: 9 }
        });

        doc.save(`Deposits_Report_${generatedOn.replace(/\//g, '-')}.pdf`);

    } catch (error) {
        console.error("PDF Error:", error);
        alert("Export failed. Make sure the table ID matches and libraries are loaded.");
    }
}
function validateFile(input) {
  const filePath = input.value;
  const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
  const maxSize = 200 * 1024; // 200 KB in bytes

  if (input.files && input.files[0]) {
    const file = input.files[0];

    // Check Extension
    if (!allowedExtensions.exec(filePath)) {
      alert('Invalid file type. Please upload .jpg, .jpeg, .png only.');
      input.value = ''; // Clear the input
      return false;
    }

    // Check Size
    if (file.size > maxSize) {
      alert('File is too large! Maximum size is 200 KB.');
      input.value = ''; // Clear the input
      return false;
    }
  }
}


</script>
<br><br>
<?php require './footer.php'; ?>
</body>
</html>
