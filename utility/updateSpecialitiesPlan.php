<?php
session_start();// Starting Session
?>
<html>
    <head>
        <meta charset="UTF-8">
        
    </head>
    <body> 
       <?php
           
           $file_number=$_POST["fileNumber"];
           $key=$_GET["key"];
            
               include 'dbcon.php';
               if($key=="new"){
                   
                $plan_sql2="INSERT INTO utilities_plan(fileNumber,plan_issued_by,plan_file_lr_perm_num,plan_issue_date,plan_property_type,plan_type,plan_valid_date,plan_date_of_commencement) values(?,?,?,?,?,?,?,?)";
                $plan_stmt2 = mysqli_prepare($conn, $plan_sql2);
                for($i=0; $i<count($_POST["plan_file_lr_perm_num"]);$i++){
                   mysqli_stmt_bind_param($plan_stmt2, "ssssssss", $file_number,$_POST["plan_issued_by"][$i],$_POST["plan_file_lr_perm_num"][$i],$_POST["plan_issue_date"][$i],$_POST["plan_property_type"][$i],$_POST["plan_type"][$i],$_POST["plan_valid_date"][$i],$_POST["plan_date_of_commencement"][$i]);  
                   echo $_POST["plan"][$i];
                   $q2=mysqli_stmt_execute($plan_stmt2);
                } 
               echo mysqli_error($conn); 
           
           // echo mysqli_error($conn); 
                    
               }else{
                     $plan_sql2="update utilities_plan set plan_issued_by=?,plan_file_lr_perm_num=?,plan_issue_date=?,plan_property_type=?,plan_type=?,plan_valid_date=?,plan_date_of_commencement=? where fileNumber=? and sno=?";
                     $plan_stmt2 = mysqli_prepare($conn,$plan_sql2);
                    for($i=0; $i<count($_POST["plan_file_lr_perm_num"]);$i++){
                        mysqli_stmt_bind_param($plan_stmt2, "ssssssssi", $_POST["plan_issued_by"][$i],$_POST["plan_file_lr_perm_num"][$i],$_POST["plan_issue_date"][$i],$_POST["plan_property_type"][$i],$_POST["plan_type"][$i],$_POST["plan_valid_date"][$i],$_POST["plan_date_of_commencement"][$i],$file_number,$_POST["sno"][$i]);  
                        mysqli_stmt_execute($plan_stmt2);
                    }
                }
                echo  mysqli_error($conn);
                echo "<script>alert('Utilities Plan Info updated Successfully'); window.location = 'viewUtilitiesNew.php?fileNumber=$file_number'</script>"; 
                
            mysqli_close($conn);
            
           
    ?> 
    </body>
</html>
