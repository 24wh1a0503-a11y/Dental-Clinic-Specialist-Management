<?php
session_start();

include("dbcon.php");

$email = $_POST['loginEmail'];
$password = $_POST['pwd'];

$query = "SELECT * FROM user 
WHERE login_mail_id='$email' 
AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$row=mysqli_fetch_assoc($result);

$_SESSION['uname']=$row['login_mail_id'];
$_SESSION['role_id']=$row['role_id'];

header("Location: dashboard.php");
exit();

}
else{

echo "<script>
alert('Invalid Username or Password');
window.location='index.php';
</script>";

}

mysqli_close($conn);

?>