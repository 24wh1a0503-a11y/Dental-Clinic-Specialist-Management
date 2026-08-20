<?php
include 'dbcon.php';
$id=$_GET['id'];

$sql="SELECT picture FROM service_requests WHERE id=?";
$stmt=mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$res=mysqli_stmt_get_result($stmt);
$row=mysqli_fetch_assoc($res);

if($row['picture']!="" && file_exists("uploads/".$row['picture'])){
unlink("uploads/".$row['picture']);
}

mysqli_query($conn,"DELETE FROM service_requests WHERE id='$id'");
header("Location: service_requests");
?>