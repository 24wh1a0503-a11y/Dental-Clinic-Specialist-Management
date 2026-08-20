<?php
session_start();
// Security check for role access
if ($_SESSION['role_id'] != 6 && $_SESSION['role_id'] != 7) {
    header("Location:index");
    exit;
}
require './sidebar.php';
?>

<div class="w3-container w3-main" style="margin-left:200px;">
    <h3>Admin Reports</h3>

    <div id="loader-overlay"><div class="spinner"></div></div>

    <div class="w3-row-padding w3-light-grey w3-round-xlarge w3-padding">
        <div class="w3-quarter">
            <label>Select Date</label>
            <input type="date" id="reportDate" class="w3-input w3-border w3-round">
        </div>

        <div class="w3-quarter">
            <label>Report Type</label>
            <select id="reportType" class="w3-select w3-border w3-round">
                <option value="kpi">Day-wise KPI Report</option>
                <option value="productivity">Productivity Report</option>
                <option value="revenue">Revenue Report</option>
                <option value="cash">Cash Report</option>
                <option value="deposits">Deposits Report</option>
                <option value="upi">UPI Report</option>
                <option value="expenditure">Expenditure Report</option>
            </select>
        </div>

        <div class="w3-quarter">
            <label>Scope</label>
            <select id="reportScope" class="w3-select w3-border w3-round">
                <option value="day">Selected Day Only</option>
                <option value="mtd">MTD (Month to Date)</option>
            </select>
        </div>

        <div class="w3-quarter">
            <label>&nbsp;</label>
            <button onclick="processReport()" class="w3-button w3-green w3-block w3-round">
                Generate Report
            </button>
        </div>
    </div>
    <div id="kpiContainer" class="w3-margin-top"></div>
</div>

<script>
/**
 * Fetches the report from the API via AJAX
 */
function processReport() {
    let type = document.getElementById("reportType").value;
    let date = document.getElementById("reportDate").value;
    let scope = document.getElementById("reportScope").value;

    if (!date) { alert("Please select a date first."); return; }

    if (type === "kpi") {
        // KPI is usually just a Day View, but we pass date anyway
        showLoader();
        fetch("getDayWiseKPI.php?date=" + date)
            .then(res => res.text())
            .then(data => { document.getElementById("kpiContainer").innerHTML = data; hideLoader(); })
            .catch(err => { alert(err); hideLoader(); });
    } else {
        // Redirect to CSV download with Type, Date, and Scope
        window.location = "downloadOtherReports.php?type=" + type + "&date=" + date + "&scope=" + scope;
    }
}

/**
 * Filter table rows based on Clinic Name search input
 */
function filterClinics() {
    let input = document.getElementById("clinicSearch");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("kpiTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        // Never hide the 'Grand Total' row
        if (tr[i].id === "totalRow") {
            tr[i].style.display = "";
            continue;
        }
        
        let td = tr[i].getElementsByTagName("td")[0]; // Column 0 is Clinic Name
        if (td) {
            let txtValue = td.textContent || td.innerText;
            // Toggle visibility based on search match
            tr[i].style.display = (txtValue.toUpperCase().indexOf(filter) > -1) ? "" : "none";
        }
    }
}

/**
 * Converts the current visible table data into a CSV file
 */
function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("#kpiTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        // Only export rows that are currently visible to the user
        if (rows[i].style.display === "none") continue;

        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length; j++) {
            // Remove currency symbols and commas to prevent breaking CSV format
            let data = cols[j].innerText.replace(/[₹,]/g, "").trim();
            row.push('"' + data + '"');
        }
        csv.push(row.join(","));
    }
    
    let csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    let downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
</script>