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
<title>Clinic Dashboard</title>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<style>
.dashboard-box {
    padding: 10px 5px; /* Reduced vertical and horizontal padding */
    border-radius: 8px;
    color: white;
    text-align: center;
    min-height: 80px; /* Consistent height for alignment */
}
.dashboard-box h5 {
    font-size: 0.85rem; /* Smaller titles */
    margin: 5px 0;
    font-weight: bold;
    text-transform: uppercase;
}
.dashboard-box h3 {
    font-size: 1.2rem; /* More compact numbers */
    margin: 5px 0;
}
.feed-card {
        background: #fff;
        border: 1px solid #e0e6ed;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        min-height: 400px;
        display: flex;
        flex-direction: column;
    }
    .feed-header {
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        background-color: #f8f9fa;
        border-radius: 12px 12px 0 0;
    }
    .feed-header h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: #334155;
    }
    /* Scrollable areas so the dashboard stays compact */
    #alertsArea, #notificationArea {
        padding: 15px;
        flex-grow: 1;
        max-height: 350px; 
        overflow-y: auto;
    }
    /* Custom Scrollbar for a pro look */
    #alertsArea::-webkit-scrollbar, #notificationArea::-webkit-scrollbar {
        width: 6px;
    }
    #alertsArea::-webkit-scrollbar-thumb, #notificationArea::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
</style>
</head>
<body>

<div class="w3-main w3-container" style="margin-left:200px;">

    <div class="w3-container w3-light-grey w3-padding w3-round-xlarge">

        <div class="w3-row-padding">

            <!-- Month -->
            <div class="w3-quarter">
                <label><b>Select Month</b></label>
                <input type="month" id="monthFilter" class="w3-input">
            </div>

            <?php if($_SESSION['role_id'] == 6 || $_SESSION['role_id'] == 7){ ?>
            <!-- Clinic Dropdown (Admin Only) -->
            <div class="w3-quarter">
                <label><b>Select Clinic</b></label>
                <select id="clinicFilter" class="w3-select">
                    <option value="ALL">All Clinics</option>
                    <?php
                    include 'dbcon.php';
                    $res = mysqli_query($conn,"SELECT cluster_name FROM cluster ORDER BY cluster_name");
                    while($row = mysqli_fetch_assoc($res)){
                        echo "<option value='".$row['cluster_name']."'>".$row['cluster_name']."</option>";
                    }
                    mysqli_close($conn);
                    ?>
                </select>
            </div>
            <?php } ?>

        </div>

    </div>

    
    <!-- 7 Summary Boxes -->
    <div class="w3-row-padding">

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-blue">
                <h5>Total OP</h5>
                <h3 id="totalOP">0</h3>
            </div>
        </div>
        
        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-teal">
                <h5>New OP</h5>
                <h3 id="totalNewOP">0</h3>
            </div>
        </div>
        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-amber">
                <h5>Revisits</h5>
                <h3 id="totalRevisits">0</h3>
            </div>
        </div>
        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-deep-purple">
                <h5>Treated</h5>
                <h3 id="totalTreated">0</h3>
            </div>
        </div>
        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-green">
                <h5> Revenue</h5>
                <h3 id="totalRevenue">₹ 0</h3>
            </div>
        </div>

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-light-blue">
                <h5> QR</h5>
                <h3 id="totalQR">₹ 0</h3>
            </div>
        </div>

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-blue">
                <h5> Procedures</h5>
                <h3 id="totalProcedures">0</h3>
            </div>
        </div>

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-light-green">
                <h5> Cash</h5>
                <h3 id="totalCash">₹ 0</h3>
            </div>
        </div>

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-red">
                <h5>Expenditure</h5>
                <h3 id="totalExpenditure">₹ 0</h3>
            </div>
        </div>

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-orange">
                <h5> Deposits</h5>
                <h3 id="totalDeposits">₹ 0</h3>
            </div>
        </div>

        <div class="w3-col l2 m4 s6 w3-margin-top">
            <div class="dashboard-box w3-yellow">
                <h5>Balance</h5>
                <h3 id="cashBalance">₹ 0</h3>
            </div>
        </div>

    </div>

    
   <div class="w3-row-padding w3-padding-24">

    <div class="w3-half w3-margin-bottom">
        <div class="w3-card w3-round-xlarge feed-card">
            <div class="feed-header">
                <h4><i class="fa fa-history"></i> Alerts / Edit Logs</h4>
            </div>
            <div id="alertsArea">
                <p class="w3-text-grey w3-center">No recent activity logs.</p>
            </div>
        </div>
    </div>

    <div class="w3-half w3-margin-bottom">
        <div class="w3-card w3-round-xlarge feed-card">
            <div class="feed-header w3-display-container">
                <h4><i class="fa fa-bell"></i> Notifications</h4>
            </div>
            
            <div class="w3-row w3-padding w3-light-grey" style="border-bottom:1px solid #eee">
                <div class="w3-col s7">
                    <input type="date" id="notificationDate" class="w3-input w3-border w3-round">
                </div>
                <div class="w3-col s5 w3-container">
                    <button onclick="loadNotifications()" 
                            class="w3-button w3-blue w3-round w3-block">
                        <i class="fa fa-search"></i> Check
                    </button>
                </div>
            </div>

            <div id="notificationArea">
                <p class="w3-text-grey w3-center">Filter by date to see notifications.</p>
            </div>
        </div>
    </div>

</div>
</div>
<script>

let trendChart;

function loadDashboard(){

    let month = document.getElementById("monthFilter").value;

    let clinic = "SELF";

    if(document.getElementById("clinicFilter")){
        clinic = document.getElementById("clinicFilter").value;
    }

    fetch("getClinicDashboardData.php?month="+month+"&clinic="+clinic)
        .then(res => res.json())
        .then(data => {
            totalOP.innerText = data.totalOP;
            totalNewOP.innerText = data.totalNewOP;
            totalRevisits.innerText = data.totalRevisits;
            totalTreated.innerText = data.totalTreated;
            totalRevenue.innerText = "₹ "+data.totalRevenue;
            totalQR.innerText = "₹ "+data.totalQR;
            totalProcedures.innerText = data.totalProcedures;
            totalCash.innerText = "₹ "+data.totalCash;
            totalExpenditure.innerText = "₹ "+data.totalExpenditure;
            totalDeposits.innerText = "₹ "+data.totalDeposits;
            cashBalance.innerText = "₹ "+data.cashBalance;
            alertsArea.innerHTML = data.alerts;

            if(trendChart){
                trendChart.destroy();
            }

            const ctx = document.getElementById('trendChart').getContext('2d');

            trendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.chartLabels,
                    datasets: [
                        {
                            label: 'Revenue',
                            data: data.chartRevenue,
                            borderColor: 'green',
                            fill: false
                        },
                        {
                            label: 'Procedures',
                            data: data.chartProcedures,
                            borderColor: 'blue',
                            fill: false
                        }
                    ]
                }
            });

            if(data.hasAlert){
                document.getElementById("alertBadge").style.display="inline-block";
            }else{
                document.getElementById("alertBadge").style.display="none";
            }

        });
}

let d = new Date();
monthFilter.value = d.toISOString().slice(0,7);

monthFilter.addEventListener("change", loadDashboard);

if(document.getElementById("clinicFilter")){
    clinicFilter.addEventListener("change", loadDashboard);
}

loadDashboard();

function loadNotifications(){

    let date = document.getElementById("notificationDate").value;
    let clinic = "SELF";

    if(document.getElementById("clinicFilter")){
        clinic = document.getElementById("clinicFilter").value;
    }

    fetch("getDashboardNotifications.php?date="+date+"&clinic="+clinic)
        .then(res => res.json())
        .then(data => {

            let html = "";

            if(data.procedureMissing.length > 0){
                html += "<div class='w3-text-orange'><b>Procedures NOT Submitted:</b><ul>";
                data.procedureMissing.forEach(d=>{
                    html += ""+d+", ";
                });
                html += "</div>";
            }

            if(data.revenueMissing.length > 0){
                html += "<div class='w3-text-orange'><b>Revenue NOT Submitted:</b><ul>";
                data.revenueMissing.forEach(d=>{
                    html += ""+d+", ";
                });
                html += "</div>";
            }

            if(data.mismatch.length > 0){
                html += "<div class='w3-text-red'><b>Amount Mismatch:</b><ul>";
                data.mismatch.forEach(d=>{
                    html += ""+d+", ";
                });
                html += "</div>";
            }

            if(html === ""){
                html = "<div class='w3-text-green'>All records are correct ✔</div>";
            }

            document.getElementById("notificationArea").innerHTML = html;

        });
}
</script>
    

</script>
<br><br>
<?php require './footer.php'; ?>
</body>
</html>