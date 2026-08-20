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
        
    </head>
    <body> 
       <?php
            $op_number=$_POST["op_number"];
            $abrasion_check=$_POST["abrasion_check"];
            $abrasion=$_POST["abrasion"];
            $crowding_check=$_POST["crowding_check"];
            $crowding=$_POST["crowding"];
            $class1_check=$_POST["class1_check"];
            $class1=$_POST["class1"];
            $attrition_check=$_POST["attrition_check"];
            $attrition=$_POST["attrition"];
            $open_bite_check=$_POST["open_bite_check"];
            $open_bite=$_POST["open_bite"];
            $class2_check=$_POST["class2_check"];
            $class2=$_POST["class2"];
            $erosion_check=$_POST["erosion_check"];
            $erosion=$_POST["erosion"];
            $spacings_check=$_POST["spacings_check"];
            $spacings=$_POST["spacings"];
            $class3_check=$_POST["class3_check"];
            
            include 'dbcon.php';
                $sql="update abrasion set abrasion_check=?,abrasion=?,crowding_check=?,crowding=?,class1_check=?,class1=?,attrition_check=?,attrition=?,open_bite_check=?,open_bite=?,class2_check=?,class2=?,erosion_check=?,erosion=?,spacings_check=?,spacings=?,class3_check=?,class3=? where op_number=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssssssssssss", $abrasion_check,$abrasion,$crowding_check,$crowding,$class1_check,$class1,$attrition_check,$attrition,$open_bite_check,$open_bite,$class2_check,$class2,$erosion_check,$erosion,$spacings_check,$spacings,$class3_check,$class3, $op_number);  
                $stmt1=mysqli_stmt_execute($stmt);
               
                // echo "ERROR: Could not execute query: $sql1. " . mysqli_error($conn);
                // echo "<br>success";
                if($stmt1){
                    echo "<script>alert('Inward Updation is Success'); window.location = 'regView?fileNumber=$file_number'</script>"; 
                }else{
                    echo "<script>alert('Failed... Pls Try Again...');window.location = 'regView?fileNumber=$file_number'</script>"; 
                }  
                mysqli_close($conn);
          
        ?>
    </body>
</html>
                