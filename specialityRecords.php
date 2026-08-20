<?php
session_start();

if(!isset($_SESSION["uname"]))
{
    header("Location:index");
    exit;
}

include("dbcon.php");
require './sidebar.php';

$sql = "

SELECT id,date,doctor_name,op_number,income,
'Endodontics' AS speciality,
'endodontics' AS table_name
FROM endodontics

UNION ALL

SELECT id,date,doctor_name,op_number,income,
'Implant' AS speciality,
'implant' AS table_name
FROM implant

UNION ALL

SELECT id,date,doctor_name,op_number,income,
'Orthodontics' AS speciality,
'orthodontics' AS table_name
FROM orthodontics

UNION ALL

SELECT id,date,doctor_name,op_number,income,
'Pedodontics' AS speciality,
'pedodontics' AS table_name
FROM pedodontics

UNION ALL

SELECT id,date,doctor_name,op_number,income,
'Periodontics' AS speciality,
'periodontics' AS table_name
FROM periodontics

UNION ALL

SELECT id,date,doctor_name,op_number,income,
'Prosthodontics' AS speciality,
'prosthodontics' AS table_name
FROM prosthodontics

UNION ALL

SELECT id,date,doctor_name,op_number,income,
'Oral_Surgery' AS speciality,
'oral_surgery' AS table_name
FROM oral_surgery

ORDER BY date DESC
";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>
<title>Specialists</title>

<link rel="stylesheet"
href="https://www.w3schools.com/w3css/4/w3.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>


<div class="w3-main" style="margin-left:200px">
<div class="w3-container" style="padding:16px">

<div class="w3-row">
    <div class="w3-col l3 m4 s12">
        <button
            onclick="window.location='utilities/specialityRegister.php'"
            class="w3-button w3-green w3-round-large w3-block">
            New Specialist
        </button>
    </div>
</div>

<br>
<div class="w3-container w3-green">
    <h3 class="w3-center">Specialists</h3>
</div>
<table class="w3-table-all w3-hoverable">

<thead>

<tr style="background:#ff9800;">
    <th>#</th>
    <th>Date</th>
    <th>Doctor</th>
    <th>Specialist</th>
    <th>OP Number</th>
    <th>Income</th>
    <th>View</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>
<tr>

<th></th>

<th>
<input class="w3-input w3-border w3-round-large" placeholder="Date">
</th>

<th>
<input class="w3-input w3-border w3-round-large" placeholder="Doctor">
</th>
<th>
<input class="w3-input w3-border w3-round-large" placeholder="Specialist">
</th>


<th>
<input class="w3-input w3-border w3-round-large" placeholder="OP Number">
</th>

<th>
<input class="w3-input w3-border w3-round-large" placeholder="Income">
</th>

<th></th>
<th></th>
<th></th>

</tr>

</thead>

<tbody>

<?php
$i = 1;
while($row=mysqli_fetch_assoc($result))
{
?>

<tr style="background-color:<?php echo ($i%2==0)?'#f2f2f2':'#ffffff'; ?>">

<td><?php echo $i++; ?></td>

<td><?php echo $row['date']; ?></td>

<td><?php echo $row['doctor_name']; ?></td>


<td><?php echo $row['speciality']; ?></td>

<td><?php echo $row['op_number']; ?></td>

<td><?php echo moneyFormatIndia($row['income']); ?></td>

<td align="center">
    <a href="javascript:void(0)"
       onclick="showRecord('<?php echo $row['id']; ?>',
                           '<?php echo $row['table_name']; ?>')">

        <i class="fa fa-eye" style="color:blue"></i>

    </a>
</td>
<td align="center">
    <a href="utilities/specialityRegister.php?id=<?php echo $row['id']; ?>&speciality=<?php echo urlencode($row['speciality']); ?>">
        <i class="fa fa-pencil" style="color:green"></i>
    </a>
</td>

<td align="center">

<a href="utilities/deleteSpeciality.php?id=<?php echo $row['id']; ?>&speciality=<?php echo urlencode($row['speciality']); ?>"
   onclick="return confirm('Are you sure you want to delete this record?');">

<i class="fa fa-trash" style="color:red"></i>

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>
</div>

<div id="viewModal"
     class="w3-modal">

    <div class="w3-modal-content w3-card-4">

        <header class="w3-container w3-green">
            <span onclick="document.getElementById('viewModal').style.display='none'"
                  class="w3-button w3-display-topright">&times;</span>

            <h3>Specialist Record</h3>
        </header>

        <div class="w3-container" id="modalBody" style="padding:20px;">

            Loading...

        </div>

    </div>

</div>

<script>

function showRecord(id,table)
{
    document.getElementById("viewModal").style.display="block";

    fetch(
        "getSpecialityDetails.php?id="+id+"&table="+table
    )
    .then(response => response.text())
    .then(data => {
        document.getElementById("modalBody").innerHTML = data;
    });
}

</script>
</body>

</html>