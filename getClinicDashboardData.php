<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0); // Set to 1 only for active debugging

// 1. Define your secret key
$secret_key = "MyDantaSecure123"; 

// 2. AUTHENTICATION CHECK
// Access allowed if: Logged in OR Valid Secret Key provided
$is_logged_in = isset($_SESSION["uname"]);
$has_valid_key = (isset($_GET['key']) && $_GET['key'] === $secret_key);

if (!$is_logged_in && !$has_valid_key) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Unauthorized Access"]);
    exit;
}

include 'dbcon.php';

// 3. INPUT PARSING
$selectedClinic = $_GET['clinic'] ?? 'ALL';
$month = $_GET['month'] ?? date('Y-m');

// 4. ROLE & PERMISSION LOGIC
$is_admin = false;
$loginClinic = "";

if ($is_logged_in) {
    // If logged in via session
    $role_id = $_SESSION['role_id'];
    $loginClinic = explode('@', $_SESSION['uname'])[0];
    if ($role_id == 6 || $role_id == 7) {
        $is_admin = true;
    }
} elseif ($has_valid_key) {
    // If accessing via Secret Key, we treat it as Admin level
    $is_admin = true;
}

// Build the Clinic Filter
$whereClinic = "";
if ($is_admin) {
    if ($selectedClinic !== "ALL") {
        $whereClinic = " AND clinic_name = '$selectedClinic'";
    }
} else {
    // Regular user: can only see their own clinic
    $whereClinic = " AND clinic_name = '$loginClinic'";
}

// Initialize variables to prevent "null" errors in JSON
$chartLabels = []; $chartRevenue = []; $chartProcedures = []; $hasAlert = false;

/* ===============================
   TOTAL REVENUE
================================ */
$revQuery = "
SELECT SUM(revenue_total_amount) as totalRevenue, SUM(cash_payment) as cash
FROM revenue_generation_trends
WHERE DATE_FORMAT(STR_TO_DATE(inward_date,'%d/%m/%Y'),'%Y-%m')='$month'
$whereClinic
";
$revResult = mysqli_query($conn, $revQuery);
$rev = mysqli_fetch_assoc($revResult);
$totalRevenue = $rev['totalRevenue'] ?? 0;
$totalCash = $rev['cash'] ?? 0;

/* ===============================
   TOTAL PROCEDURES / OP
================================ */
$procQuery = "
SELECT SUM(procedures_total) as totalProcedures,
       SUM(procedures_total_amount) as totalProcAmount,
       SUM(total_op) as totalOP,
       SUM(new_op) as totalNewOP,
       SUM(revisits) as totalRevisits,
       SUM(treated) as totalTreated
FROM procedures_summary
WHERE DATE_FORMAT(STR_TO_DATE(inward_date,'%d/%m/%Y'),'%Y-%m')='$month'
$whereClinic
";
$procResult = mysqli_query($conn, $procQuery);
$proc = mysqli_fetch_assoc($procResult);
$totalProcedures = $proc['totalProcedures'] ?? 0;
$totalOP = $proc['totalOP'] ?? 0;
$totalNewOP = $proc['totalNewOP'] ?? 0;
$totalRevisits = $proc['totalRevisits'] ?? 0;
$totalTreated = $proc['totalTreated'] ?? 0;

/* ===============================
   EXPENDITURE
================================ */
// Note: Assuming 'date' column in expenditure is standard SQL DATE (YYYY-MM-DD)
$expQuery = "
SELECT SUM(amount) as totalExpenditure
FROM expenditure
WHERE DATE_FORMAT(date,'%Y-%m')='$month'
$whereClinic
";
$expResult = mysqli_query($conn, $expQuery);
$exp = mysqli_fetch_assoc($expResult);
$totalExpenditure = $exp['totalExpenditure'] ?? 0;

/* ===============================
   DEPOSITS
================================ */
$depQuery = "
SELECT SUM(amount) as totalDeposits
FROM deposits
WHERE amount_for_month='$month'
$whereClinic
";
$depResult = mysqli_query($conn, $depQuery);
$dep = mysqli_fetch_assoc($depResult);
$totalDeposits = $dep['totalDeposits'] ?? 0;

/* ===============================
   MISC QR (UPI)
================================ */
$miscQuery = "
SELECT SUM(amount) as totalQR
FROM upirecords
WHERE DATE_FORMAT(entry_date,'%Y-%m')='$month'
$whereClinic
";
$miscResult = mysqli_query($conn, $miscQuery);
$misc = mysqli_fetch_assoc($miscResult);
$totalQR = $misc['totalQR'] ?? 0;

/* ===============================
   CASH BALANCE CALCULATION
================================ */
$cashBalance = $totalRevenue - $totalExpenditure - $totalQR - $totalDeposits;

/* ===============================
   DAILY ALERTS & TALLYING
================================ */
$alerts = "";

// 1. Revenue vs Procedure daily match
$dailyQuery = "
SELECT 
    r.inward_date,
    r.revenue_total_amount,
    p.procedures_total_amount,
    r.clinic_name
FROM revenue_generation_trends r
LEFT JOIN procedures_summary p
    ON r.inward_date = p.inward_date
    AND r.clinic_name = p.clinic_name
WHERE DATE_FORMAT(STR_TO_DATE(r.inward_date,'%d/%m/%Y'),'%Y-%m')='$month'
$whereClinic
";

$resDaily = mysqli_query($conn, $dailyQuery);
while($row = mysqli_fetch_assoc($resDaily)){
    $date = $row['inward_date'];
    $revAmt = (float)($row['revenue_total_amount'] ?? 0);
    $procAmt = (float)($row['procedures_total_amount'] ?? 0);
    $clinicName = $row['clinic_name'];
    
    if(!$row['procedures_total_amount']){
        $alerts .= "<div class='w3-text-orange'>Submit Procedure Summary: $clinicName ($date)</div>";
    }
    elseif(abs($revAmt - $procAmt) > 0.01){ // Using abs for float comparison
        $alerts .= "<div class='w3-text-red'>Mismatch: $clinicName ($date) - Rev: $revAmt / Proc: $procAmt</div>";
    }
}

// 2. Procedures without Revenue
$procOnlyQuery = "
SELECT inward_date, clinic_name
FROM procedures_summary
WHERE DATE_FORMAT(STR_TO_DATE(inward_date,'%d/%m/%Y'),'%Y-%m')='$month'
$whereClinic
AND inward_date NOT IN (
    SELECT inward_date 
    FROM revenue_generation_trends
)
";
$resProcOnly = mysqli_query($conn, $procOnlyQuery);
while($row = mysqli_fetch_assoc($resProcOnly)){
    $alerts .= "<div class='w3-text-orange'>Submit Revenue Generation: ".$row['clinic_name']." (".$row['inward_date'].")</div>";
}

if($alerts == ""){
    $alerts = "<div class='w3-text-green'>All records are properly submitted and tallying ✔</div>";
}

/* ===============================
   FINAL OUTPUT
================================ */
header('Content-Type: application/json');
echo json_encode([
    "totalRevenue" => number_format($totalRevenue, 2, '.', ''),
    "totalQR" => number_format($totalQR, 2, '.', ''),
    "totalProcedures" => (int)$totalProcedures,
    "totalOP" => (int)$totalOP,
    "totalNewOP" => (int)$totalNewOP,
    "totalRevisits" => (int)$totalRevisits,
    "totalTreated" => (int)$totalTreated,
    "totalCash" => number_format($totalCash, 2, '.', ''),
    "totalExpenditure" => number_format($totalExpenditure, 2, '.', ''),
    "totalDeposits" => number_format($totalDeposits, 2, '.', ''),
    "cashBalance" => number_format($cashBalance, 2, '.', ''),
    "alerts" => $alerts,
    "chartLabels" => $chartLabels,
    "chartRevenue" => $chartRevenue,
    "chartProcedures" => $chartProcedures,
    "hasAlert" => $hasAlert
]);

mysqli_close($conn);
?>