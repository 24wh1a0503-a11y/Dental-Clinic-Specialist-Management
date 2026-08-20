<?php
session_start();
include 'dbcon.php';

$clinic = explode('@', $_SESSION['uname'])[0];
$role   = $_SESSION['role_id'];

$where = ($role==6 || $role==7) ? "1" : "clinic_name='$clinic'";

// FIX: Filter by the "Business Month" rather than the Entry Date
if($_GET['key']=="monthRange"){
  $m = mysqli_real_escape_string($conn, $_GET['month']);
  // We use amount_for_month here because that represents the targeted business month
  $where .= " AND amount_for_month='$m'";
}

if($_GET['key']=="dateRange"){
  $fromDate = mysqli_real_escape_string($conn, $_GET['fromDate']);
  $toDate = mysqli_real_escape_string($conn, $_GET['toDate']);
  
  if($fromDate) $where .= " AND deposit_date >= '$fromDate'";
  if($toDate)   $where .= " AND deposit_date <= '$toDate'";
}

$sql = "SELECT * FROM deposits WHERE $where ORDER BY deposit_date DESC";
$res = mysqli_query($conn, $sql);

//$i = 1;
while($r = mysqli_fetch_assoc($res)){
 echo "<tr>
   <td></td>
   <td>{$r['clinic_name']}</td>
   <td>".date('d/m/Y', strtotime($r['deposit_date']))."</td>
   <td>{$r['deposit_type']}</td>
   <td class='amount'>{$r['amount']}</td>
   <td>{$r['amount_for_month']}</td>
       
   <td>";
   
    if ($r['bill'] != "") {
        echo "<a href='uploads/" . $r['bill'] . "' target='_blank'>
                <i class='fa fa-solid fa-eye' style='color: blue;'></i>
              </a>";
    }

echo "</td>    
   <td>
    <button class='w3-button w3-text-green' 
        onclick='openEditDeposit(" . htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8') . ")'>
        <i class='fa fa-edit'></i>
    </button>
   </td>
   <td>
     <a class='w3-button w3-text-red'
        href='deleteDeposit.php?id=".($r['id']*28)."'
        onclick='return confirm(\"Delete?\")'>
        <i class='fa fa-trash'></i>
     </a>
   </td>
 </tr>";
}
?>