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
       $clinic_name=$_POST["clinic_name"];
//        date_default_timezone_set('Asia/Kolkata');
//        $inward_date=date('d/m/Y');
          $inward_date=date("d/m/Y", strtotime($_POST["inward_date"]));
        
        include 'dbcon.php';
        $sql3 = "SELECT clinic_name from revenue_generation_trends where clinic_name='".$clinic_name."' and inward_date='".$inward_date."' ";
       
        if(mysqli_num_rows(mysqli_query($conn, $sql3))>0) {
            echo "<script>alert('This record alredy exists...');window.location = 'rgRegister.php'</script>"; 
        }else{
            
            $clinic_name=$_POST["clinic_name"];
            
            $incharge_name=$_POST["incharge_name"];
            $incharge_amount=$_POST["incharge_amount"];
            $intern1_name=$_POST["intern1_name"];
            $intern2_amount=$_POST["intern2_amount"];
            $staff_endo_name=$_POST["staff_endo_name"];
            $staff_endo_amount=$_POST["staff_endo_amount"];
            $staff_prostho_name=$_POST["staff_prostho_name"];
            $staff_prostho_amount=$_POST["staff_prostho_amount"];
            $staff_ortho_name=$_POST["staff_ortho_name"];
            $staff_ortho_amount=$_POST["staff_ortho_amount"];
            $staff_omfs_name=$_POST["staff_omfs_name"];
            $staff_omfs_amount=$_POST["staff_omfs_amount"];
            $pg_endo_name=$_POST["pg_endo_name"];
            $pg_endo_amount=$_POST["pg_endo_amount"];
            $pg_prostho_name=$_POST["pg_prostho_name"];
            $pg_prostho_amount=$_POST["pg_prostho_amount"];
            $pg_pedo_name=$_POST["pg_pedo_name"];
            $pg_pedo_amount=$_POST["pg_pedo_amount"];
            $pg_perio_name=$_POST["pg_perio_name"];
            $pg_perio_amount=$_POST["pg_perio_amount"];
            $pg_omfs_name=$_POST["pg_omfs_name"];
            $pg_omfs_amount=$_POST["pg_omfs_amount"];
            $revenue_total_amount=$_POST["revenue_total_amount"];
            $cash_payment=$_POST["cash_payment"];
            $qr_payment=$_POST["qr_payment"];
            
            
                $sql="INSERT INTO revenue_generation_trends(clinic_name,incharge_name,incharge_amount,intern1_name,intern2_amount,"
                        . "staff_endo_name,staff_endo_amount,staff_prostho_name,staff_prostho_amount,staff_ortho_name,staff_ortho_amount,"
                        . "staff_omfs_name,staff_omfs_amount,pg_endo_name,pg_endo_amount,pg_prostho_name,pg_prostho_amount,"
                        . "pg_pedo_name,pg_pedo_amount,pg_perio_name,pg_perio_amount,pg_omfs_name,pg_omfs_amount,inward_date,revenue_total_amount,cash_payment,qr_payment) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssssssssssssssssssssssssss", $clinic_name,$incharge_name,$incharge_amount,$intern1_name,$intern2_amount,$staff_endo_name,$staff_endo_amount,$staff_prostho_name,$staff_prostho_amount,$staff_ortho_name,$staff_ortho_amount,$staff_omfs_name,$staff_omfs_amount,$pg_endo_name,$pg_endo_amount,$pg_prostho_name,$pg_prostho_amount,$pg_pedo_name,$pg_pedo_amount,$pg_perio_name,$pg_perio_amount,$pg_omfs_name,$pg_omfs_amount,$inward_date,$revenue_total_amount,$cash_payment,$qr_payment);  
                $q1=mysqli_stmt_execute($stmt);
                echo  mysqli_error($conn);
              
                if($q1==true){
                    echo "<script>alert('Submitted succesfully'); window.location = 'revenueGeneration'</script>"; 
                }else{
                    echo "<script>alert('Failed... Pls Try Again...');window.location = 'revenueGeneration.php'</script>"; 
                }
        }   
            mysqli_close($conn);
            
           
    ?> 
    </body>
</html>
