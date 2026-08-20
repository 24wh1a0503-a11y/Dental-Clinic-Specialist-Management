<?php
session_start();
include 'dbcon.php';

$clinic = explode('@', $_SESSION['uname'])[0];
$role   = $_SESSION['role_id'];

$where = ($role==6 || $role==7) ? "1" : "clinic_name='$clinic'";

if($_GET['key']=="monthRange"){
  $m=$_GET['month'];
  $where.=" AND DATE_FORMAT(`date`,'%Y-%m')='$m'";
}

if($_GET['key']=="dateRange"){
  if($_GET['fromDate']) $where.=" AND `date`>='{$_GET['fromDate']}'";
  if($_GET['toDate'])   $where.=" AND `date`<='{$_GET['toDate']}'";
}

$sql="SELECT * FROM expenditure WHERE $where ORDER BY `date` DESC";
$res=mysqli_query($conn,$sql);

//$i=1;
while($r=mysqli_fetch_assoc($res)){
 echo "<tr>
  <td></td>
  <td>{$r['clinic_name']}</td>
  <td>".date('d/m/Y',strtotime($r['date']))."</td>    
  <td>{$r['reason']}</td>
  <td>{$r['expense_type']}</td>
  <td class='amount'>{$r['amount']}</td>
  <td>";
    // Logic: Only show the link if 'bill' is not empty
    if ($r['bill'] != "") {
        echo "<a href='uploads/" . $r['bill'] . "' target='_blank'>
                <i class='fa fa-solid fa-eye' style='color: blue;'></i>
              </a>";
    }

echo "</td>
  <td>
    <button class='w3-button w3-text-green'
    onclick='editRow(".json_encode([
      "expenditure_id"=>$r["expenditure_id"],
      "clinic_name"=>$r["clinic_name"],
      "date"=>date("Y-m-d",strtotime($r["date"])),
      "reason"=>$r["reason"],
      "expense_type"=>$r["expense_type"],
      "amount"=>$r["amount"]
    ]).")'>
    <i class='fa fa-edit'></i>
   </button>
  </td>
  <td>
    <a class='w3-button w3-text-red'
       href='deleteExpenditure.php?id=".($r['expenditure_id']*28)."'
       onclick='return confirm(\"Delete?\")'>
       <i class='fa fa-trash'></i>
    </a>
  </td>
 </tr>";

}
?>
