<?php
session_start();// Starting Session
?>

<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        
    </head>
    <body>
        <?php
            $login_mail_id=$_POST["login_mail_id"];
            $password=$_POST["password"];
            $role_id=$_POST["role"];
            $login_id=$_POST["login_id"];
            $active_status=$_POST["active_status"];
            if($_POST["login_mail_id"]=="" || $_POST["password"]=="" || $_POST["role"]==""){  
                 echo "<script>alert('Registration  Fail - Please try again');window.location = 'users'</script>"; 
            }else{
                  include 'dbcon.php';
                  $sql="update user set login_mail_id=?,password=?,role_id=?,active_status=? where login_id=?";
                  //  echo "ERROR: Could not execute query:" . mysqli_error($conn);
                  
                  $stmt = mysqli_prepare($conn, $sql);
                          mysqli_stmt_bind_param($stmt, "sssss", $login_mail_id,$password,$role_id,$active_status,$login_id);  
                  if(mysqli_stmt_execute($stmt)){
                    echo "<script>alert('Updation is Successful');window.location = 'users'</script>"; 
                      
                  } 
                 mysqli_close($conn);
      
            }  
        ?>
    </body>
</html>
