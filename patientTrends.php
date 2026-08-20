<?php
session_start();
if (!isset($_SESSION["uname"]) || $_SESSION["uname"] == "") {
    header("Location: index");
    exit();
}
?>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<?php require 'sidebar.php'; ?>
        <div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
            <div class="w3-row-padding w3-light-grey w3-round-xlarge w3-padding-small">

                <div class="w3-quarter">
                    <a class="w3-button w3-green w3-round-xxlarge w3-block" style="display: inline-block; margin-top: 8px" href="ptRegister.php">New Procedure</a>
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

            <div class="w3-row w3-margin-top w3-center">

                <div class="w3-third">
                    <div class="w3-card  w3-round-xlarge w3-light-grey">
                        <b>Total Procedures</b><br>
                        <span class="w3-xlarge w3-text-blue" id="totalProcedures">0</span>
                    </div>
                </div>

                <div class="w3-third">
                    <div class="w3-card  w3-round-xlarge w3-light-grey">
                        <b>Total Income</b><br>
                        <span class="w3-xlarge w3-text-green" id="totalAmount">₹ 0</span>
                    </div>
                </div>
                <div class="w3-third">
                    <div class=" w3-round-xlarge">
                            <button onclick="exportTableToCSV('procedures_summary.csv')" 
                                    class="w3-button w3-blue w3-round-large w3-small" title="Download CSV">
                              <i class="fa fa-download"></i> CSV
                            </button> 
                            <button onclick="exportToPDF()" 
                                    class="w3-button w3-red w3-round-large w3-small" title="Download PDF">
                              <i class="fa fa-file-pdf-o"></i> PDF
                            </button>
                            
                    </div>
                </div>
            </div>

        </div>

<div class="w3-container w3-main  w3-responsive" style="margin-left:200px; ">
   <div class="w3-container w3-center w3-green" style="padding: 0"> <h4>Daily Procedures Summary</h4></div>
<!-- <div class="w3-container w3-mobile w3-center w3-hover-text-green" style="margin-bottom:10px;">
    <button class="w3-button w3-card w3-green w3-center w3-round-xxlarge" type="submit" style="width:300px; padding:2px 0;"><h4>Daily Procedures Summary</h4></button>
    <div class="w3-container w3-center" style="padding: 0"><b>(Last Two Days Data)</b></div>
</div>-->
  <table id="procedureTable" class="w3-table-all w3-hoverable w3-card">
    <thead>
      <tr class="w3-mobile w3-orange">
        
        <th >#</th>
        <th >Clinic Name</th>
        <th >Date</th>
        <th >Total OP</th>
        <th >New OP</th>
        <th >Treated</th>
        <th >Total Procedures</th>
        <th >Total Income</th>
        <th >Consultant Visit</th>
        
      </tr>
      <tr class="w3-mobile">
            <th></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(1,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(2,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(3,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(4,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(5,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(6,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(7,this.value)" placeholder="Filter"></th>
            <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(8,this.value)" placeholder="Filter"></th>
      
      </tr>     
    </thead>
    <tbody>
    </tbody> 
    
  </table>
</div>


<script>
function openAddDeposit(){
 depositForm.reset();
 mode.value="add";
 id.value="";
 depositModal.style.display="block";
}

function openEditDeposit(data){
 openAddDeposit();
 mode.value="edit";
 for(let k in data){
  if(depositForm[k]) depositForm[k].value=data[k];
 }
}


//function loadMonthly(){
//  document.getElementById('fromDate').value = ""; // Clear date range
//  document.getElementById('toDate').value = "";   // Clear date range
//  fetch("getInwardFile.php?key=monthRange&month="+monthFilter.value)
//  .then(r=>r.text()).then(showData);
//}
//
//function loadDateRange(){
//  document.getElementById('monthFilter').value = ""; // Clear month filter
//  fetch("getInwardFile.php?key=dateRange&fromDate="+fromDate.value+"&toDate="+toDate.value)
//  .then(r=>r.text()).then(showData);
//}

function loadMonthly() {
    showLoader(); // START SPINNER
    
    document.getElementById('fromDate').value = ""; 
    document.getElementById('toDate').value = "";  
    
    fetch("getInwardFile.php?key=monthRange&month=" + monthFilter.value)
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
    
    fetch(`getInwardFile.php?key=dateRange&fromDate=${from}&toDate=${to}`)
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
 document.querySelector("#procedureTable tbody").innerHTML = html;
 recalculateIndices(); // New: Number them as soon as they appear
 calculateTotal();
}
function recalculateIndices() {
    let visibleRows = document.querySelectorAll("#procedureTable tbody tr");
    let count = 1;
    
    visibleRows.forEach(row => {
        if (row.style.display !== "none") {
            // Assumes the '#' column is the first cell (index 0)
            row.cells[0].innerText = count; 
            count++;
        }
    });
}

function filterTable(col,val){
 val=val.toUpperCase();
 document.querySelectorAll("#procedureTable tbody tr").forEach(r=>{
   let c=r.cells[col];
   r.style.display=c && c.innerText.toUpperCase().includes(val)?"":"none";
 });
  recalculateIndices();
 calculateTotal();
}

/* ===========================
   UPDATED CALCULATION
   =========================== */

function calculateTotal(){

 let totalIncome = 0;
 let totalProcedures = 0;

 document.querySelectorAll("#procedureTable tbody tr").forEach(row => {

   if(row.style.display !== "none"){   // ONLY visible rows

     /* ---- Income Total ---- */
     let amtCell = row.querySelector(".amount");
     if(amtCell){
       totalIncome += parseFloat(amtCell.innerText.replace(/,/g,'')) || 0;
     }

     /* ---- Procedure Total ---- */
     let procedureCell = row.querySelector(".procedureCount");
     if(procedureCell){
       totalProcedures += parseFloat(procedureCell.innerText.replace(/,/g,'')) || 0;
     }

   }
 });

 document.getElementById("totalAmount").innerText =
     "₹ " + totalIncome.toFixed(2);

 document.getElementById("totalProcedures").innerText =
     totalProcedures;
}

let d=new Date();
monthFilter.value=d.toISOString().slice(0,7);
loadMonthly();

function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("#procedureTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        // Skip the filter row (row index 1)
        if (i === 1) continue; 
        
        // Only export rows that are visible (respecting your search filters)
        if (rows[i].style.display === "none") continue;

        let row = [], cols = rows[i].querySelectorAll("td, th");
        
        // We only want columns 0 to 6 (skipping Bill, Edit, Delete buttons)
        for (let j = 0; j <= 7; j++) {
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
        const rawProcTotal = document.getElementById('totalProcedures').innerText;
        
        const cleanTotal = rawTotal.replace(/[^\d.]/g, '');
        const cleanProcTotal = rawProcTotal.replace(/[^\d.]/g, '');
        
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
        doc.text("Procudures Summary", 14, 15);

        doc.setFontSize(11);
        doc.setTextColor(100);
        
        // Left: Filter Info
        doc.text(filterText, 14, 23);
        
        // Center: Total Amount (Cleaned of the superscript '1' error)
        doc.setFont(undefined, 'bold');
        doc.setTextColor(76, 175, 80); 
        doc.text("Total Income: " + cleanTotal + " INR", 80, 23);
        doc.text("Total Procedures: " + cleanProcTotal, 140, 23);
        // Right: Generation Date
        doc.setFont(undefined, 'normal');
        doc.setTextColor(100);
        doc.text("Generated on: " + generatedOn, 220, 23);

        // 4. Generate Table
        doc.autoTable({
            html: '#procedureTable', // Ensure your table ID is 'depositTable'
            startY: 30,
            columns: [0, 1, 2, 3, 4, 5, 6, 7], 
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

        doc.save(`procedures_summary_${generatedOn.replace(/\//g, '-')}.pdf`);

    } catch (error) {
        console.error("PDF Error:", error);
        alert("Export failed. Make sure the table ID matches and libraries are loaded.");
    }
}

</script>


        <br><br>
        <?php require 'footer.php'; ?>
    </body>
</html>
