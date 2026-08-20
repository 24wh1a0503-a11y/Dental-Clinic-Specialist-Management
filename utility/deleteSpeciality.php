<?php
include("../dbcon.php");

$id = $_GET['id'];
$speciality = $_GET['speciality'];

$tableMap = [
    "Endodontics" => "endodontics",
    "Prosthodontics" => "prosthodontics",
    "Oral_Surgery" => "oral_surgery",
    "Pedodontics" => "pedodontics",
    "Periodontics" => "periodontics",
    "Orthodontics" => "orthodontics",
    "Implant" => "implant"
];

if(isset($tableMap[$speciality]))
{
    $table = $tableMap[$speciality];

    mysqli_query(
        $conn,
        "DELETE FROM $table WHERE id='$id'"
    );

    echo "<script>
            alert('Record Deleted Successfully');
            window.location='../specialityRecords.php';
          </script>";
}
else
{
    echo "Invalid Speciality";
}
?>