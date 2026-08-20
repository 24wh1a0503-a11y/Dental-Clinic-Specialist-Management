<?php
session_start();
if(!isset($_SESSION["uname"])){ header("Location:index"); exit; }
include 'dbcon.php';
require './sidebar.php';

$clinic = explode('@',$_SESSION['uname'])[0];
$role   = $_SESSION['role_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Expenditure Management</title>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<style>
    .current-bill-box { margin-top: 5px; padding: 5px; border: 1px dashed #ccc; background: #f9f9f9; display: none; }
</style>
</head>
<body>

<div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
    <div class="w3-row-padding w3-light-grey w3-round-xlarge w3-padding-small">
        <div class="w3-quarter">
            <button onclick="openAddModal()" class="w3-button w3-green w3-round-xlarge w3-block" style="margin-top: 8px">
                <i class="fa fa-plus"></i> New Expenditure
            </button>
        </div>
        <div class="w3-quarter">
            <label class="w3-small">From</label>
            <input type="date" id="fromDate" class="w3-input w3-border w3-round" onchange="loadDateRange()">
        </div>
        <div class="w3-quarter">
            <label class="w3-small">To</label>
            <input type="date" id="toDate" class="w3-input w3-border w3-round" onchange="loadDateRange()">
        </div>
        <div class="w3-quarter">
            <label class="w3-small">Month</label>
            <input type="month" id="monthFilter" class="w3-input w3-border w3-round" onchange="loadMonthly()">
        </div>
    </div>

    <div class="w3-center w3-margin-top">
        <b>Total:</b> <span class="w3-xlarge w3-text-green" id="totalAmount">₹ 0</span>
        <span class="w3-right">
            <button onclick="exportTableToCSV('expenditure_records.csv')" class="w3-button w3-blue w3-round-large w3-small"><i class="fa fa-download"></i> CSV</button>
            <button onclick="exportToPDF()" class="w3-button w3-red w3-round-large w3-small"><i class="fa fa-file-pdf-o"></i> PDF</button>
        </span>     
    </div>
</div>

<br>

<div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
    <div class="w3-container w3-green w3-center w3-round-top"><h4>Expenditure Records</h4></div>
    <table id="expTable" class="w3-table-all w3-hoverable w3-card">
        <thead>
            <tr class="w3-orange">
                <th>#</th><th>Clinic</th><th>Date</th><th>Reason</th><th>Type</th><th>Amount</th><th>Bill</th><th>Edit</th><th>Delete</th>
            </tr>
            <tr class="w3-light-grey">
                <th></th>
                <th><input class="w3-input w3-border w3-round" placeholder="Clinic" onkeyup="filterTable(1,this.value)"></th>
                <th><input class="w3-input w3-border w3-round" placeholder="Date" onkeyup="filterTable(2,this.value)"></th>
                <th><input class="w3-input w3-border w3-round" placeholder="Reason" onkeyup="filterTable(3,this.value)"></th>
                <th><input class="w3-input w3-border w3-round" placeholder="Type" onkeyup="filterTable(4,this.value)"></th>
                <th><input class="w3-input w3-border w3-round" placeholder="Amount" onkeyup="filterTable(5,this.value)"></th>
                <th></th><th></th><th></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div id="AddModal" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-round-xlarge w3-animate-top" style="max-width:450px">
        <header class="w3-container w3-dark-grey w3-round-top">
            <span onclick="closeAddModal()" class="w3-button w3-display-topright w3-hover-red">&times;</span>
            <h4 class="w3-padding-small">Add New Expenditure</h4>
        </header>
        <form class="w3-container w3-padding-24" action="addExpenditureProcess.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="type" value="add">
            
            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-half">
                    <label class="w3-small">Clinic</label>
                    <?php if($role==6 || $role==7){ ?>
                        <select class="w3-select w3-border w3-round" name="clinic_name" required>
                            <option value="">Select Clinic</option>
                            <?php $r=mysqli_query($conn,"SELECT cluster_name FROM cluster"); while($c=mysqli_fetch_assoc($r)){ echo "<option>{$c['cluster_name']}</option>"; } ?>
                        </select>
                    <?php } else { ?>
                        <input class="w3-input w3-light-grey" type="text" name="clinic_name" value="<?= $clinic ?>" readonly>
                    <?php } ?>
                </div>
                <div class="w3-half">
                    <label class="w3-small">Date</label>
                    <input class="w3-input w3-border w3-round future-disable" type="date" name="date" id="add_date" required onclick="this.showPicker()">
                </div>
            </div>

            <label class="w3-small w3-margin-top">Category</label>
            <select name="expense_type" class="w3-select w3-border w3-round" required>
                <option value="" disabled selected>-- Select Type --</option>
                    <optgroup label="Utility Bills">
                        <option value="Phone bill">Phone bill</option>
                        <option value="Net bill">Net bill</option>
                        <option value="Cable bill">Cable bill</option>
                        <option value="Electricity bill">Electricity bill</option>
                        <option value="Water bill">Water bill</option>
                        <option value="Paper bill">Paper bill</option>
                    </optgroup>
                    <optgroup label="Staff & Interns">
                        <option value="Intern room rent">Intern room rent</option>
                        <option value="Intern Electricity bill">Intern Electricity bill</option>
                        <option value="Intern travelling charges">Intern travelling charges</option>
                        <option value="Intern Food bill">Intern Food bill</option>
                        <option value="PG Food bill">PG Food bill</option>
                        <option value="PG travelling charges">PG travelling charges</option>
                        <option value="Cluster lead travelling charges">Cluster lead travelling charges</option>
                        <option value="Consultant travelling charges">Consultant travelling charges</option>
                        <option value="Technician travelling charges">Technician travelling charges</option>
                    </optgroup>
                    <optgroup label="Miscellaneous">
                        <option value="Bio Medical Waste bill">Bio Medical Waste bill</option>
                        <option value="Courier charges">Courier charges</option>
                        <option value="Misc: Given to patient">Misc: Given to patient</option>
                        <option value="Misc: Lab Charges">Misc: Lab Charges</option>
                        <option value="Misc: Stationary">Misc: Stationary</option>
                        <option value="Misc: Others (Surf, Lizol & Soap)">Misc: Others</option>
                        <option value="Others">Others</option>
                    </optgroup>
            </select>

            <label class="w3-small w3-margin-top">Reason</label>
            <input class="w3-input w3-border w3-round" type="text" name="reason" placeholder="Details...">

            <label class="w3-small w3-margin-top">Amount (₹)</label>
            <input class="w3-input w3-border w3-round" type="number" step="0.01" name="amount" required>

            <label class="w3-small w3-margin-top">Bill Receipt</label>
            <input type="file" class="w3-input w3-border w3-round" name="bill" onchange="validateFile(this)">

            <button type="submit" class="w3-button w3-green w3-block w3-round w3-margin-top">SAVE</button>
        </form>
    </div>
</div>

<div id="EditModal" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-round-xlarge w3-animate-top" style="max-width:450px">
        <header class="w3-container w3-red w3-round-top">
            <span onclick="closeEditModal()" class="w3-button w3-display-topright w3-hover-black">&times;</span>
            <h4 class="w3-padding-small">Edit Expenditure</h4>
        </header>
        <form class="w3-container w3-padding-24" action="addExpenditureProcess.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="type" value="edit">
            <input type="hidden" name="exp_id" id="edit_id">

            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-half">
                    <label class="w3-small">Clinic</label>
                    <input class="w3-input w3-light-grey" type="text" id="edit_clinic" name="clinic_name" readonly>
                </div>
                <div class="w3-half">
                    <label class="w3-small">Date</label>
                    <input class="w3-input w3-border w3-round future-disable" type="date" name="date" id="edit_date" required>
                </div>
            </div>

            <label class="w3-small w3-margin-top">Category</label>
            <select name="expense_type" id="edit_type" class="w3-select w3-border w3-round" required>
                <option value="" disabled selected>-- Select Expense type --</option>
                    <optgroup label="Utility Bills">
                        <option value="Phone bill">Phone bill</option>
                        <option value="Net bill">Net bill</option>
                        <option value="Cable bill">Cable bill</option>
                        <option value="Electricity bill">Electricity bill</option>
                        <option value="Water bill">Water bill</option>
                        <option value="Paper bill">Paper bill</option>
                    </optgroup>
                    <optgroup label="Staff & Interns">
                        <option value="Intern room rent">Intern room rent</option>
                        <option value="Intern Electricity bill">Intern Electricity bill</option>
                        <option value="Intern travelling charges">Intern travelling charges</option>
                        <option value="Intern Food bill">Intern Food bill</option>
                        <option value="PG Food bill">PG Food bill</option>
                        <option value="PG travelling charges">PG travelling charges</option>
                        <option value="Cluster lead travelling charges">Cluster lead travelling charges</option>
                        <option value="Consultant travelling charges">Consultant travelling charges</option>
                        <option value="Technician travelling charges">Technician travelling charges</option>
                    </optgroup>
                    <optgroup label="Miscellaneous">
                        <option value="Bio Medical Waste bill">Bio Medical Waste bill</option>
                        <option value="Courier charges">Courier charges</option>
                        <option value="Misc: Given to patient">Misc: Given to patient</option>
                        <option value="Misc: Lab Charges">Misc: Lab Charges</option>
                        <option value="Misc: Stationary">Misc: Stationary</option>
                        <option value="Misc: Others (Surf, Lizol & Soap)">Misc: Others</option>
                        <option value="Others">Others</option>
                    </optgroup>
            </select>

            <label class="w3-small w3-margin-top">Reason</label>
            <input class="w3-input w3-border w3-round" type="text" name="reason" id="edit_reason">

            <label class="w3-small w3-margin-top">Amount (₹)</label>
            <input class="w3-input w3-border w3-round" type="number" step="0.01" name="amount" id="edit_amount" required>

            <label class="w3-small w3-margin-top">Update Bill (Optional)</label>
            <input type="file" class="w3-input w3-border w3-round" name="bill" onchange="validateFile(this)">
            
            <div id="current_bill_container" class="current-bill-box">
                <span class="w3-small w3-text-grey">Existing Bill: </span>
                <a id="edit_bill_link" href="#" target="_blank" class="w3-text-blue w3-small">View Attachment</a>
            </div>

            <button type="submit" class="w3-button w3-red w3-block w3-round w3-margin-top">UPDATE</button>
        </form>
    </div>
</div>

<script>
// 1. MODAL CONTROLS
function openAddModal(){ document.getElementById('AddModal').style.display="block"; }
function closeAddModal(){ document.getElementById('AddModal').style.display="none"; }
function openEditModal(){ document.getElementById('EditModal').style.display="block"; }
function closeEditModal(){ document.getElementById('EditModal').style.display="none"; }

// 2. EDIT ROW DATA POPULATION
function editRow(d){
  document.getElementById("edit_id").value = d.expenditure_id;
  document.getElementById("edit_clinic").value = d.clinic_name;
  document.getElementById("edit_date").value = d.date;
  document.getElementById("edit_reason").value = d.reason;
  document.getElementById("edit_type").value = d.expense_type;
  document.getElementById("edit_amount").value = d.amount;

  // Handle Bill Attachment View
  let billBox = document.getElementById("current_bill_container");
  let billLink = document.getElementById("edit_bill_link");
  
  if(d.bill && d.bill !== "") {
      billBox.style.display = "block";
      billLink.href = "uploads/" + d.bill; // Ensure path is correct
  } else {
      billBox.style.display = "none";
  }

  openEditModal();
}

// 3. DATE RESTRICTIONS (FUTURE DISABLE)
document.addEventListener("DOMContentLoaded", function() {
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('.future-disable, #fromDate, #toDate').forEach(el => {
        el.setAttribute("max", today);
    });
    // Set Add date to today by default
    document.getElementById('add_date').value = today;
});

// 4. DATA LOADING & FILTERING
function loadMonthly() {
    fetch("getExpenditureFile.php?key=monthRange&month=" + monthFilter.value)
    .then(r => r.text()).then(showData);
}

function loadDateRange() {
    let from = document.getElementById('fromDate').value;
    let to = document.getElementById('toDate').value;
    if(from && to) fetch(`getExpenditureFile.php?key=dateRange&fromDate=${from}&toDate=${to}`).then(r => r.text()).then(showData);
}

function showData(html){
    expTable.tBodies[0].innerHTML=html;
    recalculateIndices();
    calculateTotal();
}

function calculateTotal(){
    let t=0;
    document.querySelectorAll(".amount").forEach(a=>{
       if(a.closest("tr").style.display!=="none") t+=parseFloat(a.innerText||0);
    });
    totalAmount.innerText="₹ "+t.toFixed(2);
}

function filterTable(c,v){
    v=v.toUpperCase();
    for(let r of expTable.tBodies[0].rows){
        let cell=r.cells[c];
        r.style.display=cell && cell.innerText.toUpperCase().includes(v)?"":"none";
    }
    recalculateIndices();
    calculateTotal();
}

function recalculateIndices() {
    let count = 1;
    document.querySelectorAll("#expTable tbody tr").forEach(row => {
        if (row.style.display !== "none") { row.cells[0].innerText = count++; }
    });
}

function validateFile(input) {
    const maxSize = 200 * 1024;
    if (input.files && input.files[0]) {
        if (input.files[0].size > maxSize) {
            alert('File too large! Max 200 KB.');
            input.value = '';
        }
    }
}

// Initial Load
let d=new Date();
monthFilter.value=d.toISOString().slice(0,7);
loadMonthly();

function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("#expTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        // 1. Skip the filter row (row index 1)
        if (i === 1) continue; 
        
        // 2. Only export rows that are visible (respecting search filters)
        if (rows[i].style.display === "none") continue;

        let row = [], cols = rows[i].querySelectorAll("td, th");
        
        // 3. Capture columns 0 to 5 (Index, Clinic, Date, Reason, Type, Amount)
        // We stop at 5 to avoid the 'Bill', 'Edit', and 'Delete' button text
        for (let j = 0; j <= 5; j++) {
            let data = cols[j] ? cols[j].innerText.trim() : "";
            // Remove new lines and escape double quotes
            data = data.replace(/(\r\n|\n|\r)/gm, "").replace(/"/g, '""');
            row.push('"' + data + '"');
        }
        csv.push(row.join(","));
    }

    // 4. THE FIX: Add UTF-8 BOM (\ufeff) so Excel recognizes symbols like ₹
    let csvContent = "\ufeff" + csv.join("\n");
    let csvFile = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
    
    // 5. Download Logic
    let downloadLink = document.createElement("a");
    if (navigator.msSaveBlob) { // For older IE/Edge
        navigator.msSaveBlob(csvFile, filename);
    } else {
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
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
        doc.text("Expenditure Report", 14, 15);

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
            html: '#expTable', // Ensure your table ID is 'depositTable'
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

        doc.save(`Expenditure_Report_${generatedOn.replace(/\//g, '-')}.pdf`);

    } catch (error) {
        console.error("PDF Error:", error);
        alert("Export failed. Make sure the table ID matches and libraries are loaded.");
    }
}
</script>
<br><br>
<?php require './footer.php'; ?>
</body>
</html>