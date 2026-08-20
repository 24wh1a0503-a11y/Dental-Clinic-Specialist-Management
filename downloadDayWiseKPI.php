<?php
include 'dbcon.php';

$date = $_GET['date'];
$type = $_GET['type'];
$formattedDate = date('d/m/Y', strtotime($date));
$month = date('Y-m', strtotime($date));

$sql = " SAME QUERY AS ABOVE ";
$result = mysqli_query($conn,$sql);

if($type=="csv"){

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=DayWiseKPI.csv");

$output=fopen("php://output","w");

fputcsv($output,[
"Clinic","Date of Estmt","Total OP","Treated","Income",
"Total OP (MTD)","Treated (MTD)","Income (MTD)"
]);

while($row=mysqli_fetch_assoc($result)){
    fputcsv($output,$row);
}
exit;
}

if($type=="pdf"){

require 'vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();

$html="<h3>Day-wise KPI Report</h3><table border='1' width='100%'>";

while($row=mysqli_fetch_assoc($result)){
$html.="<tr>";
foreach($row as $col){
$html.="<td>$col</td>";
}
$html.="</tr>";
}

$html.="</table>";

$mpdf->WriteHTML($html);
$mpdf->Output("DayWiseKPI.pdf","D");
exit;
}
?>