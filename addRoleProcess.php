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
            $lrole_id=$_POST["role_id"];
            $role_name=$_POST["role_name"];
            
           if($_POST["role_id"]=="" && $_POST["role_name"]==""){  
                 echo "<script>alert('Please try again');window.location = 'roles.php'</script>"; 
           }else{
                  //  echo "ERROR: Could not execute query: $sql. " . mysqli_error($conn);
                  include 'dbcon.php';
                  $sql="INSERT INTO role (role_id,role_name) VALUES (?,?)";
         
                  $stmt = mysqli_prepare($conn, $sql);
                          mysqli_stmt_bind_param($stmt, "ss", $lrole_id,$role_name);  
                  if(mysqli_stmt_execute($stmt)){
                    echo "<script>alert('Role is created');window.location = 'roles.php'</script>"; 
                      
                  } 
                 mysqli_close($conn);
      
            }
        ?>
    </body>
</html>
