<?php

include("dbcon.php");

$id = $_GET['id'];
$table = $_GET['table'];

$query = "SELECT * FROM $table WHERE id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

echo "<table class='w3-table-all w3-hoverable' style='width:90%;margin:auto;'>";

foreach($row as $key => $value)
{
   $label = ucwords(str_replace("_", " ", $key));

    if($label == "Id") $label = "ID";
    if($label == "Treatment Done") $label = "Treatments Done (Mention Tooth Number)";
    if($label == "Op Number") $label = "OP Number";
    if($label == "Hq Quality Check") $label = "HQ Quality Check";

    echo "<tr>";

    echo "<th style='width:32%;padding:8px 15px;'>".$label."</th>";
    echo "<td style='width:68%;padding:8px 30px;'>".$value."</td>";

    echo "</tr>";
}

echo "</table>";

?>