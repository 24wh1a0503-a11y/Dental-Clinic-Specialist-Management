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
            $errors= array();
            $date=$_POST["date"];
            $reason=$_POST["reason"];
            $amount=$_POST["amount"];
            $expense_type=$_POST["expense_type"];
            $type=$_POST["type"];
            $clinic_name = $_POST["clinic_name"];
            
            function uploadFile($fileName,$tmpFile,$fileSize) {
                date_default_timezone_set("Asia/Kolkata");
                $target_dir = "uploads/";
                $time=date("d.m.y_G.i.s");
                $fileType = strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
                $target_file =  "bill".rand(1,2000)."_".$time.".".$fileType;
                $extensions= array("jpeg","jpg","png","pdf");
                if(in_array($fileType,$extensions)=== false){
                   $errors[]="extension not allowed, please choose a JPEG/JPG/PNG file.";
                }
                
                if(empty($errors)==true){
                    if(move_uploaded_file($tmpFile,$target_dir.$target_file)){
                        return $target_file;
                    }
                }else{
                    print_r($errors);
                }
            }
            $uploaded_file_name_file = $_FILES['bill']['name'];
            
            if($uploaded_file_name_file==""){
                $uploaded_file_name_file="NA";
            }else{
                $uploaded_file_name_size =$_FILES['bill']['size'];
                $uploaded_file_name_tmp =$_FILES['bill']['tmp_name'];
                $uploadedFile= uploadFile($uploaded_file_name_file,$uploaded_file_name_tmp,$uploaded_file_name_size);
               // echo $uploadedFile;
            }
            include 'dbcon.php';
            if($type!="edit"){
                if(empty($errors)==true || $uploadedFile!=""){
                   
                   // echo "ERROR: Could not execute query:" . mysqli_error($conn);
                    $sql1="insert into  expenditure(date,clinic_name,reason,expense_type,bill,amount) values(?,?,?,?,?,?)";
                    $stmt1 = mysqli_prepare($conn, $sql1);
                    mysqli_stmt_bind_param($stmt1, "ssssss", $date,$clinic_name,$reason,$expense_type,$uploadedFile,$amount); 
                    mysqli_stmt_execute($stmt1);
                    
                   // echo "ERROR: Could not execute query: $sql1. " . mysqli_error($conn);
                   //echo "<br>success";
                   echo "<script>alert('Submitted succesfully'); window.location = 'expenditure.php'</script>"; 
                }else{
                    echo "<script>alert('Failed... Pls Try Again...');window.location = 'expenditure.php'</script>"; 
                }
            }else{
                // echo "ERROR: Could not execute query:" . mysqli_error($conn);
                    $expenditure_id = $_POST["exp_id"];
                    $sql1="update  expenditure set date=?,reason=?,expense_type=?,bill=?, amount=? where expenditure_id=?";
                    $stmt1 = mysqli_prepare($conn, $sql1);
                    mysqli_stmt_bind_param($stmt1, "sssssi", $date,$reason,$expense_type,$uploadedFile,$amount,$expenditure_id); 
                    mysqli_stmt_execute($stmt1);
                    
                    //echo "ERROR: Could not execute query: $sql1. " . mysqli_error($conn);
                   //echo "<br>success";
                   echo "<script>alert('Updated succesfully'); window.location = 'expenditure.php'</script>"; 
            }    
                
            mysqli_close($conn);
        ?>
    </body>
</html>
