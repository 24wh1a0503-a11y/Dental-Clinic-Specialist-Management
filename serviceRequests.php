<?php
session_start();
if (!isset($_SESSION["uname"])) {
    header("Location:index");
    exit;
}
require './sidebar.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Service Requests</title>
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
    <body>

        <!-- Filters + New -->
        <div class="w3-container w3-main w3-mobile" style="margin-left:200px;">
            <div class="w3-row-padding w3-light-grey w3-round-xlarge w3-padding-small">

                <div class="w3-quarter">
                    <button onclick="openAddRequest()" class="w3-button w3-green w3-round-xlarge w3-block" style="display: inline-block; margin-top: 8px">
                        New Request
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
                <b>Total Requests:</b>
                <span class="w3-large w3-text-blue" id="totalRequests">0</span>
            </div>
        </div>

        <br>

        <!-- Summary Table -->
        <div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
            <div class="w3-container w3-green w3-center"><h4>Service Requests Summary</h4></div>

            <table id="requestTable" class="w3-table-all w3-hoverable w3-card w3-round-xlarge">
                <thead>
                    <tr class="w3-orange w3-mobile">
                        <th>#</th>
                        <th>Clinic</th>
                        <th>Reported Date</th>
                        <th>Equipment</th>
                        <th>Problem</th>
                        <th>Status</th>
                        <th>Technician Comments</th>
                        <th>Image</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                     <tr class="w3-mobile">
                    <th></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(1, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(2, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(3, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(4, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(5, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(6, this.value)" placeholder="Filter"></th>
                    
                    <th></th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

 <div id="requestModal" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-round-xlarge w3-animate-top" style="max-width:650px">
        
        <header class="w3-container w3-blue-grey w3-round-xlarge">
            <span onclick="document.getElementById('requestModal').style.display='none'" 
                  class="w3-button w3-display-topright w3-round-xlarge w3-hover-red">&times;</span>
            <h4 class="w3-padding-small"><b>Service / Maintenance Request</b></h4>
        </header>

        <form id="requestForm" class="w3-container w3-padding-24" 
              action="addServiceRequestProcess.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="mode" id="mode">
            <input type="hidden" name="id" id="id">
            <input type="hidden" name="old_picture" id="old_picture">

            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-half w3-section">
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
                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">Reported Date</label>
                    <input type="date" class="w3-input w3-border w3-round-large" name="reported_date" id="reported_date" onclick="this.showPicker()" required>
                </div>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">Equipment *</label>
                    <select name="equipment" id="equipment" class="w3-select w3-border w3-round-large" required>
                        <option value="" disabled selected>Select Equipment</option>
                        <optgroup label="Dental Equipment">
                            <option>Dental Chair</option>
                            <option>RVG</option>
                            <option>X-Ray Machine Stand</option>
                            <option>X-Ray Machine Portable</option>
                            <option>Intra Oral Camera</option>
                            <option>Ultrasonic Scaler</option>
                            <option>Light Cure Unit</option>
                            <option>Autoclave</option>
                            <option>Autoclave B-Class</option>
                        </optgroup>
                        <optgroup label="Handpieces & Motors">
                            <option>Aerator Handpiece-1</option>
                            <option>Straight Handpiece</option>
                            <option>Contra-angle Handpiece</option>
                            <option>Micromotor Control Box M4</option>
                        </optgroup>
                        <optgroup label="Clinic Infrastructure">
                            <option>Air Compressor-1</option>
                            <option>Suction Unit</option>
                            <option>Inverter</option>
                            <option>Stabilizer 5KV</option>
                            <option>AC-1</option>
                            <option>Refrigerator</option>
                        </optgroup>
                        <optgroup label="IT / Electronics">
                            <option>Computer Monitor</option>
                            <option>CPU</option>
                            <option>Webcam</option>
                            <option>TV</option>
                        </optgroup>
                        <option>OTHER</option>
                    </select>
                </div>
                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">Serial Number</label>
                    <input type="text" class="w3-input w3-border w3-round-large" name="serial_number" id="serial_number" placeholder="S/N No.">
                </div>
            </div>

            <div class="w3-section">
                <label class="w3-text-grey w3-small">Problem Description *</label>
                <textarea class="w3-input w3-border w3-round-large" name="problem" id="problem" 
                          style="height:80px" placeholder="Describe the issue in detail..." required></textarea>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-third w3-section">
                    <label class="w3-text-grey w3-small">Priority</label>
                    <select name="priority" id="priority" class="w3-select w3-border w3-round-large" required>
                        <option value="">Select</option>
                        <option value="P1">P1 (Urgent)</option>
                        <option value="P2">P2 (Normal)</option>
                    </select>
                </div>
                <div class="w3-third w3-section">
                    <label class="w3-text-grey w3-small">Status</label>
                    <select name="status" id="status" class="w3-select w3-border w3-round-large">
                        <option>Open</option>
                        <option>Complaint Received</option>
                        <option>Resolved</option>
                        <option>Reopen</option>
                    </select>
                </div>
                <div class="w3-third w3-section">
                    <label class="w3-text-grey w3-small">Attach Photo</label>
                    <input type="file" class="w3-input w3-border w3-round-large" name="picture" id="fileInput" onchange="validateFile(this)">
                </div>
            </div>

            <div class="w3-row-padding" style="margin:0 -16px">
                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">Incharge Comments</label>
                    <textarea class="w3-input w3-border w3-round-large" name="incharge_comments" id="incharge_comments" style="height:60px"></textarea>
                </div>
                <div class="w3-half w3-section">
                    <label class="w3-text-grey w3-small">Technician Comments</label>
                    <textarea class="w3-input w3-border w3-round-large" name="technician_comments" id="technician_comments" style="height:60px"></textarea>
                </div>
            </div>

            <button type="submit" class="w3-button w3-blue-grey w3-block w3-round-large w3-margin-top w3-padding-large">
                <b>SUBMIT SERVICE REQUEST</b>
            </button>
        </form>
    </div>
</div>

<script>

function openAddRequest(){
    document.getElementById("requestForm").reset();
    document.getElementById("mode").value = "add";
    document.getElementById("id").value = "";
    document.getElementById("requestModal").style.display = "block";
}

//function loadMonthly(){
//  document.getElementById('fromDate').value = ""; // Clear date range
//  document.getElementById('toDate').value = "";   // Clear date range
//  fetch("getServiceRequests.php?key=monthRange&month="+monthFilter.value)
//  .then(r=>r.text()).then(showData);
//}
//
//function loadDateRange(){
//  document.getElementById('monthFilter').value = ""; // Clear month filter
//  fetch("getServiceRequests.php?key=dateRange&fromDate="+fromDate.value+"&toDate="+toDate.value)
//  .then(r=>r.text()).then(showData);
//}

function loadMonthly() {
    showLoader(); // START SPINNER
    
    document.getElementById('fromDate').value = ""; 
    document.getElementById('toDate').value = "";  
    
    fetch("getServiceRequests.php?key=monthRange&month=" + monthFilter.value)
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
    
    fetch(`getServiceRequests.php?key=dateRange&fromDate=${from}&toDate=${to}`)
    .then(r => r.text())
    .then(html => {
        showData(html);
        hideLoader(); // STOP SPINNER
    })
    .catch(err => {
        hideLoader();
    });
}

function showData(html){
    document.querySelector("#requestTable tbody").innerHTML = html;
    recalculateIndices(); // New: Number them as soon as they appear
    calculateTotal();
}

function recalculateIndices() {
    let visibleRows = document.querySelectorAll("#requestTable tbody tr");
    let count = 1;
    
    visibleRows.forEach(row => {
        if (row.style.display !== "none") {
            // Assumes the '#' column is the first cell (index 0)
            row.cells[0].innerText = count; 
            count++;
        }
    });
}

function calculateTotal(){
    let count = 0;

    document.querySelectorAll("#requestTable tbody tr").forEach(row => {
        if(row.style.display !== "none"){
            count++;
        }
    });

    document.getElementById("totalRequests").innerText = count;
}

function openEditRequest(data){
    document.getElementById("requestForm").reset();
    document.getElementById("mode").value = "edit";
    document.getElementById("id").value = data.id;
    document.getElementById("old_picture").value = data.picture;

    for(let k in data){
        if(document.getElementById(k) && k !== "picture"){
            document.getElementById(k).value = data[k];
        }
    }

    document.getElementById("requestModal").style.display = "block";
}

/* Default Load Current Month */
let d = new Date();
document.getElementById("monthFilter").value = d.toISOString().slice(0,7);
loadMonthly();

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

// JS function to filter by column index and value
        function filterTable(col, val) {
            var table = document.getElementById("requestTable");
            var rows = table.getElementsByTagName("tr");

            val = val.toUpperCase();

            for (var i = 2; i < rows.length; i++) { // start from row 2 (skip header and filter)
                var cell = rows[i].getElementsByTagName("td")[col];
                if (cell) {
                    var txt = cell.textContent || cell.innerText;
                    rows[i].style.display = (txt.toUpperCase().indexOf(val) > -1 || val == "") ? "" : "none";
                }
            }
           recalculateIndices();
        }

</script>
<br><br>
<?php require './footer.php'; ?>
    </body>
</html>