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
            
            $patient_name=$_POST["patient_name"];
            $age=$_POST["age"];
            $gender=$_POST["gender"];
            $address=$_POST["address"];
            $mobile_number=$_POST["mobile_number"];
            $cluster=$_POST["cluster"];
            $abrasion=$_POST["abrasion"];
            $class1=$_POST["class1"];
            $attrition=$_POST["attrition"];
            $crowding=$_POST["crowding"];
            $open_bite=$_POST["open_bite"];
            $class2=$_POST["class2"];
            $erosion=$_POST["erosion"];
            $spacings=$_POST["spacings"];
            $class3=$_POST["class3"];
            $speciality=$_POST["speciality"];
            $procedure=$_POST["procedure"];
            $doneby=$_POST["doneby"];
            $amount=$_POST["amount"];
            $bill_number=$_POST["bill_number"];
            $bill=$_POST["bill"];
            $cash=$_POST["cash"];
            $upi=$_POST["upi"];
           
            
            include 'dbcon.php';
                $sql="update patient_details set patient_name=?,age=?,cluster=?,gender=?,address=?,mobile_number=?,inward_date=?,bill_number=?,bill=?,cash=?,upi=? where op_number=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssssssssssss", $patient_name,$age,$cluster,$gender,$address,$mobile_number,$inward_date,$bill_number,$bill,$cash,$upi,$op_number);  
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
                