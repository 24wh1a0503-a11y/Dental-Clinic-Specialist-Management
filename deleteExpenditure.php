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
            $id=$_GET["id"]/28;
           
                  include 'dbcon.php';
                  $sql="delete from expenditure where expenditure_id=?";
         
                  $stmt = mysqli_prepare($conn, $sql);
                  mysqli_stmt_bind_param($stmt, "i", $id);  
                 //echo "ERROR: Could not execute query: $sql. " . mysqli_error($conn);
                  
                  if(mysqli_stmt_execute($stmt)){
                    echo "<script>alert('Deletion is Successful');window.location = 'expenditure'</script>"; 
                  } 
                 mysqli_close($conn);
      
            
        ?>
    </body>
</html>
