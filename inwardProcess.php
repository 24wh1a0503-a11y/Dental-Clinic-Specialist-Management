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
        include 'dbcon.php';
        $sql3 = "SELECT op_number from patient_details where op_number='".$op_number."'";
       
        if(mysqli_num_rows(mysqli_query($conn, $sql3))>0) {
            echo "<script>alert('This file alredy exists...');window.location = 'registry'</script>"; 
        }else{
            
            $patient_name=$_POST["patient_name"];
            
            $age=$_POST["age"];
            $gender=$_POST["gender"];
            $address=$_POST["address"];
            $mobile_number=$_POST["mobile_number"];
            $cluster=$_POST["cluster"];
            $speciality=$_POST["speciality"];
            $procedure=$_POST["procedure"];
            $doneby=$_POST["doneby"];
            $amount=$_POST["amount"];
            $bill_number=$_POST["bill_number"];
            $bill=$_POST["bill"];
            $cash=$_POST["cash"];
            $upi=$_POST["upi"];
            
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
            $class3=$_POST["class3"];
            
               
                $sql="INSERT INTO patient_details(patient_name,cluster,age,gender,address,mobile_number,inward_date,bill_number,bill,cash,upi) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssssssssss", $patient_name,$cluster,$age,$gender,$address,$mobile_number,date("d/m/Y"),$bill_number,$bill,$cash,$upi);  
                $q1=mysqli_stmt_execute($stmt);
                echo  mysqli_error($conn);
                //echo "ERROR: Could not execute query:" . mysqli_error($conn);
                
                $sql2="INSERT INTO findings(abrasion_check,abrasion,crowding_check,crowding,class1_check,class1,attrition_check,attrition,open_bite_check,open_bite,class2_check,class2,erosion_check,erosion,spacings_check,spacings,class3_check,class3) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                  $stmt2 = mysqli_prepare($conn, $sql2);
                  mysqli_stmt_bind_param($stmt2, "sssssssssssiisssss",$abrasion_check,$abrasion,$crowding_check,$crowding,$class1_check,$class1,$attrition_check,$attrition,$open_bite_check,$open_bite,$class2_check,$class2,$erosion_check,$erosion,$spacings_check,$spacings,$class3_check,$class3);  
                 // echo "ERROR: Could not execute query: $sql2. " . mysqli_error($conn);
                  $check2=mysqli_stmt_execute($stmt2);
                  
                 
                
                
                
//                $sql2="INSERT INTO treatment(fileNumber,doc_num,registered_doc_type,doc_date,total_sale,doc_reg_year,construction_guideline_value,land_guideline_value,sro,infavorof,remarks) values(?,?,?,?,?,?,?,?,?,?,?)";
//                $stmt2 = mysqli_prepare($conn, $sql2);
//                for($i=0; $i<count($_POST["registered_doc_type"]);$i++){
//                   mysqli_stmt_bind_param($stmt2, "sssssssssss", $file_number,$_POST["doc_num"][$i],$_POST["registered_doc_type"][$i],$_POST["doc_date"][$i],$_POST["total_sale"][$i],$_POST["doc_reg_year"][$i],$_POST["construction_guideline_value"][$i],$_POST["land_guideline_value"][$i],$_POST["sro"][$i],$_POST["infavorof"][$i],$_POST["remarks"][$i]);  
//                   //echo $_POST["registered_doc_type"][$i];
//                   $q2=mysqli_stmt_execute($stmt2);
//                } 
//                echo mysqli_error($conn); 
//                
                if($q1==true){
                    echo "<script>alert('Inward is Success'); window.location = 'registry'</script>"; 
                }else{
                    echo "<script>alert('Failed... Pls Try Again...');window.location = 'registry'</script>"; 
                }
        }   
            mysqli_close($conn);
            
           
    ?> 
    </body>
</html>
