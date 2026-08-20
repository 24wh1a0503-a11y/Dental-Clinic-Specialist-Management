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
            $cid=$_POST["cid"];
            $cname=$_POST["clinic_name"];
            $address=$_POST["address"];
            $establishment_date=$_POST["establishment_date"];
            $closure_date=$_POST["closure_date"];
            $contact_number=$_POST["contact_number"];
            $google_cordinates=$_POST["google_cordinates"];
            $rent=$_POST["rent"];
            $incharge=$_POST["incharge"];
            $nurse=$_POST["nurse"];
            $attender=$_POST["attender"];
            $clinic_lead=$_POST["clinic_lead"];
      
            if($_POST["cid"]=="" || $_POST["clinic_name"]=="" || $_POST["address"]==""){  
                 echo "<script>alert('Registration  Fail - Please try again');window.location = 'clinics.php'</script>"; 
            }else{
                include 'dbcon.php';
//                $sql3 = "SELECT cluster_name,address,establishment_date from cluster where UPPER(cluster_name) LIKE '%".strtoupper($cname)."%' and UPPER(address) LIKE '%".strtoupper($address)."%'";
//       
//                if(mysqli_num_rows(mysqli_query($conn, $sql3))>0) {
//                    echo "<script>alert('Failed... This bank alredy exists... pls check the list');window.location = 'clinics.php'</script>"; 
//                }else{  
                  $sql="update cluster set cluster_name=?,address=?,establishment_date=?,closure_date=?,contact_number=?,google_cordinates=?,rent=?,incharge=?,nurse=?,attender=?,clinic_lead=? where cluster_id=?";
                  
                  $stmt = mysqli_prepare($conn, $sql);
                  mysqli_stmt_bind_param($stmt, "sssssssssssi", $cname,$address,$establishment_date,$closure_date,$contact_number,$google_cordinates,$rent,$incharge,$nurse,$attender,$clinic_lead,$cid);  
                    
                  if(mysqli_stmt_execute($stmt)){
                  //  echo 'hell3';  
                    echo "<script>alert('Updation is Successful');window.location = 'clinics.php'</script>"; 
                 // } 
                 // echo "ERROR: Could not execute query:" . mysqli_error($conn).$sql;
                }
                mysqli_close($conn);
            }  
        ?>
    </body>
</html>
