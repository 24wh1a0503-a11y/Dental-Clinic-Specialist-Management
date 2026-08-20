<?php
session_start();
if (!isset($_SESSION["uname"]) || $_SESSION["uname"] == "") {
    header("Location: index");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
    <?php require 'sidebar.php'; ?>

    <div class="w3-container w3-main" style="margin-left:200px;">
        <div class="w3-row-padding w3-light-grey w3-round-xlarge w3-padding-small">
            <div class="w3-quarter">
                <a class="w3-button w3-green w3-round-xxlarge w3-block w3-margin-top" href="rgRegister.php">New Revenue</a>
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

        <div class="w3-row-padding w3-center w3-margin-top">
            <div class="w3-col l2 m4 s6">
                <div class="w3-card w3-round-large w3-white w3-padding-small">
                    <small>In-charge</small><br>
                    <b class="w3-text-blue" id="sumIncharge">₹ 0</b>
                </div>
            </div>
            <div class="w3-col l2 m4 s6">
                <div class="w3-card w3-round-large w3-white w3-padding-small">
                    <small>Interns</small><br>
                    <b class="w3-text-purple" id="sumIntern">₹ 0</b>
                </div>
            </div>
            <div class="w3-col l2 m4 s6">
                <div class="w3-card w3-round-large w3-white w3-padding-small">
                    <small>Staff Cons.</small><br>
                    <b class="w3-text-teal" id="sumStaff">₹ 0</b>
                </div>
            </div>
            <div class="w3-col l2 m4 s6">
                <div class="w3-card w3-round-large w3-white w3-padding-small">
                    <small>PG Cons.</small><br>
                    <b class="w3-text-deep-orange" id="sumPG">₹ 0</b>
                </div>
            </div>
            <div class="w3-col l4 m8 s12">
                <div class="w3-card w3-round-large w3-green w3-padding-small">
                    <small>Total Revenue</small><br>
                    <b class="w3-large" id="totalAmount">₹ 0</b>
                </div>
            </div>
        </div>

        <div class="w3-padding w3-right-align">
            <button onclick="exportTableToCSV('revenue_records.csv')" class="w3-button w3-blue w3-round-large w3-small"><i class="fa fa-download"></i> CSV</button>
            <button onclick="exportToPDF()" class="w3-button w3-red w3-round-large w3-small"><i class="fa fa-file-pdf-o"></i> PDF</button>
        </div>

        <div class="w3-responsive">
            <table id="revenueTable" class="w3-table-all w3-hoverable w3-card">
                <thead>
                    <tr class="w3-orange">
                        <th>#</th>
                        <th>Clinic Name</th>
                        <th>Date</th>
                        <th>In-charge</th>
                        <th>Interns</th>
                        <th>Staff Cons.</th>
                        <th>PG Cons.</th>
                        <th>Total Amount</th>
                    </tr>
                    <tr>
                        <th></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(1,this.value)" placeholder="Filter"></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(2,this.value)" placeholder="Filter"></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(3,this.value)" placeholder="Filter"></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(4,this.value)" placeholder="Filter"></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(5,this.value)" placeholder="Filter"></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(6,this.value)" placeholder="Filter"></th>
                        <th><input class="w3-input w3-border w3-round" type="text" onkeyup="filterTable(7,this.value)" placeholder="Filter"></th>
                    </tr>
                </thead>
                <tbody></tbody> 
            </table>
        </div>
    </div>

<script>


function loadMonthly() {
    showLoader(); // START SPINNER
    
    document.getElementById('fromDate').value = ""; 
    document.getElementById('toDate').value = "";  
    
    fetch("getRevenueFile.php?key=monthRange&month=" + monthFilter.value)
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
    
    fetch(`getRevenueFile.php?key=dateRange&fromDate=${from}&toDate=${to}`)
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

function showData(html){
    document.querySelector("#revenueTable tbody").innerHTML = html;
    recalculateIndices();
    calculateTotal();
}

function recalculateIndices() {
    let count = 1;
    document.querySelectorAll("#revenueTable tbody tr").forEach(row => {
        if (row.style.display !== "none") {
            row.cells[0].innerText = count++; 
        }
    });
}

function filterTable(col,val){
    val=val.toUpperCase();
    document.querySelectorAll("#revenueTable tbody tr").forEach(r=>{
        let c=r.cells[col];
        r.style.display=c && c.innerText.toUpperCase().includes(val)?"":"none";
    });
    recalculateIndices();
    calculateTotal();
}

function calculateTotal(){
    let incharge = 0, intern = 0, staff = 0, pg = 0, grand = 0;

    document.querySelectorAll("#revenueTable tbody tr").forEach(row => {
        if (row.style.display !== "none") {
            incharge += parseFloat(row.querySelector(".inv_incharge")?.innerText) || 0;
            intern   += parseFloat(row.querySelector(".inv_intern")?.innerText) || 0;
            staff    += parseFloat(row.querySelector(".inv_staff")?.innerText) || 0;
            pg       += parseFloat(row.querySelector(".inv_pg")?.innerText) || 0;
            grand    += parseFloat(row.querySelector(".amount")?.innerText) || 0;
        }
    });

    document.getElementById("sumIncharge").innerText = "₹ " + incharge.toLocaleString();
    document.getElementById("sumIntern").innerText   = "₹ " + intern.toLocaleString();
    document.getElementById("sumStaff").innerText    = "₹ " + staff.toLocaleString();
    document.getElementById("sumPG").innerText       = "₹ " + pg.toLocaleString();
    document.getElementById("totalAmount").innerText = "₹ " + grand.toLocaleString();
}

// Initial Load
let d = new Date();
document.getElementById('monthFilter').value = d.toISOString().slice(0,7);
loadMonthly();

// Export Logic
function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("#revenueTable tr");
    for (let i = 0; i < rows.length; i++) {
        if (i === 1 || rows[i].style.display === "none") continue;
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j <= 7; j++) {
            let data = cols[j] ? cols[j].innerText.replace(/,/g, ";") : "";
            row.push('"' + data + '"');
        }
        csv.push(row.join(","));
    }
    let csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    let downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.click();
}

function exportToPDF() {
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4'); 

        // 1. Helper function to clean the "small 1" and Rupee symbols
        const cleanVal = (id) => {
            let val = document.getElementById(id).innerText;
            // This regex removes the ₹ and any weird superscript characters
            return val.replace(/[^\d.,]/g, '').trim(); 
        };

        // 2. Get Cleaned Summary Values
        const sIncharge = cleanVal('sumIncharge');
        const sIntern    = cleanVal('sumIntern');
        const sStaff     = cleanVal('sumStaff');
        const sPG        = cleanVal('sumPG');
        const sGrand     = cleanVal('totalAmount');
        
        const generatedOn = new Date().toLocaleDateString('en-GB');

        // 3. Header Styling
        doc.setFontSize(18);
        doc.setTextColor(40);
        doc.text("Revenue Generation Report", 14, 15);

        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text("Generated on: " + generatedOn, 230, 22);

        // 4. Draw the Summary Box (Cleaned)
        doc.setDrawColor(200);
        doc.setFillColor(245, 245, 245);
        doc.roundedRect(14, 25, 268, 12, 2, 2, 'F');
        
        doc.setFont(undefined, 'bold');
        doc.setTextColor(60);
        doc.setFontSize(9);
        
        // Using "INR" instead of the symbol to prevent encoding errors
        doc.text(`In-charge: ${sIncharge} INR`, 20, 32);
        doc.text(`Interns: ${sIntern} INR`, 75, 32);
        doc.text(`Staff: ${sStaff} INR`, 130, 32);
        doc.text(`PG: ${sPG} INR`, 185, 32);
        
        doc.setTextColor(76, 175, 80); 
        doc.text(`GRAND TOTAL: ${sGrand} INR`, 235, 32);

        // 5. Generate Table
        doc.autoTable({
            html: '#revenueTable',
            startY: 42,
            columns: [0, 1, 2, 3, 4, 5, 6, 7],
            didParseCell: function(data) {
                // Remove the filter row from the PDF output
                if (data.section === 'head' && data.row.index === 1) {
                    data.cell.styles.fontSize = 0;
                    data.cell.styles.cellPadding = 0;
                }
                // Clean Rupee symbols from table cells too
                if (data.section === 'body') {
                    data.cell.text = data.cell.text.map(t => t.replace('₹', '').replace('¹', '').trim());
                }
            },
            headStyles: { fillColor: [255, 152, 0] },
            styles: { fontSize: 8, cellPadding: 2 },
            margin: { left: 14, right: 14 }
        });

        doc.save(`Revenue_Report_${generatedOn.replace(/\//g, '-')}.pdf`);

    } catch (error) {
        console.error("PDF Error:", error);
        alert("Export failed. Check console for details.");
    }
}
</script>
     <br><br>
        <?php require 'footer.php'; ?>
    </body>
</html>