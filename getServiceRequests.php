<?php
session_start();
include 'dbcon.php';

$clinic_name = explode('@', $_SESSION['uname'])[0];
$role_id     = $_SESSION['role_id'];
$key         = $_GET['key'] ?? "";

$whereClinic = "";
//if (!($role_id == 6 || $role_id == 7)) {
//    $whereClinic = " AND clinic_name='$clinic_name' ";
//}

$sql = "SELECT * FROM service_requests WHERE 1=1 ";

if ($key == "monthRange") {
    $month = $_GET['month'];
    $sql .= " AND DATE_FORMAT(reported_date,'%Y-%m')='$month' ";
}

if ($key == "dateRange") {
    $from = $_GET['fromDate'];
    $to   = $_GET['toDate'];
    $sql .= " AND reported_date BETWEEN '$from' AND '$to' ";
}

$sql .= $whereClinic;
$sql .= " ORDER BY reported_date DESC";

$result = mysqli_query($conn,$sql);
$i=1;

while($r=mysqli_fetch_assoc($result)){

$statusColor = "w3-grey";
if($r['status']=="Open") $statusColor="w3-red";
if($r['status']=="Complaint Received") $statusColor="w3-orange";
if($r['status']=="Resolved") $statusColor="w3-green";
if($r['status']=="Reopen") $statusColor="w3-purple";

echo "<tr class='w3-mobile'>
<td>".$i++."</td>
<td>{$r['clinic_name']}</td>
<td>" . date("d/m/Y", strtotime($r['reported_date'])) . "</td>
<td>{$r['equipment']}</td>
<td>{$r['problem']}</td>
<td><span class='w3-tag $statusColor'>{$r['status']}</span></td>
<td>{$r['technician_comments']}</td>
<td>";

    // Logic: Only show the link if 'picture' is not empty
    if ($r['picture'] != "") {
        echo "<a href='uploads/" . $r['picture'] . "' target='_blank'>
                <i class='fa fa-solid fa-eye' style='color: blue;'></i>
              </a>";
    }

echo "</td>
<td>
<button class='w3-button w3-text-green'
onclick='openEditRequest(" . json_encode($r) . ")'>
<i class='fa fa-edit'></i>
</button>
</td>

<td>
<a class='w3-button w3-text-red'
href='deleteServiceRequest.php?id=" . $r['id'] . "'
onclick='return confirm(\"Delete?\")'>
<i class='fa fa-trash'></i>
</a>
</td>

</tr>";

}

mysqli_close($conn);
?>