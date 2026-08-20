<?php
session_start();
include 'dbcon.php';

$clinic=explode('@',$_SESSION['uname'])[0];
$role=$_SESSION['role_id'];

$where="";
if($role!=6 && $role!=7){
 $where=" AND clinic_name='$clinic'";
}

if($_GET['key']=="monthRange"){
 $m=$_GET['month'];
 $sql="SELECT * FROM upirecords 
       WHERE DATE_FORMAT(entry_date,'%Y-%m')='$m' $where
       ORDER BY entry_date DESC";
}

if($_GET['key']=="dateRange"){
 $f=$_GET['fromDate'];
 $t=$_GET['toDate'];
 $sql="SELECT * FROM upirecords 
       WHERE entry_date BETWEEN '$f' AND '$t' $where
       ORDER BY entry_date DESC";
}

$r=mysqli_query($conn,$sql);
//$c=0;

while($row=mysqli_fetch_assoc($r)){
?>
<tr>
  <td></td>
  <td><?=$row['clinic_name']?></td>
  <td><?=date("d/m/Y",strtotime($row['entry_date']))?></td>
  <td><?=$row['op_number']?></td>
  <td><?=$row['patient_name']?></td>
  <td class="amount"><?=$row['amount']?></td>
  <td><?=$row['upi_id']?></td>
  
  <td>
    <?php if ($row['bill'] != "" && $row['bill'] != "NA"): ?>
      <a href="uploads/<?= $row['bill'] ?>" target="_blank">
        <i class="fa fa-solid fa-eye" style="color: blue;"></i>
      </a>
    <?php endif; ?>
  </td>

  <td>
    <button class="w3-button w3-text-green"
    onclick='openEditUpi(<?=json_encode($row)?>)'>
    <i class="fa fa-edit"></i>
    </button>
  </td>

  <td>
    <a class="w3-button w3-text-red"
    href="deleteUpiRecord.php?id=<?=$row['id']*28?>"
    onclick="return confirm('Delete?')">
    <i class="fa fa-trash"></i>
    </a>
  </td>
</tr>

<?php } ?>
