<?php
session_start();// Starting Session
?>



        <?php
            $cluster_name=$_POST["cluster_name"];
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
            
           if($_POST["cluster_name"]=="" && $_POST["address"]==""){  
                 echo "<script>alert('Registration  Fail - Please try again');window.location = 'clinics.php'</script>"; 
           }else{
                include 'dbcon.php';
                $sql3 = "SELECT cluster_name,address from cluster where UPPER(cluster_name) LIKE '%".strtoupper($cluster_name)."%' and UPPER(address) LIKE '%".strtoupper($address)."%'";
       
                if(mysqli_num_rows(mysqli_query($conn, $sql3))>0) {
                    echo "<script>alert('Failed This cluster alredy exists... pls check the list');window.location = 'clinics.php'</script>"; 
                }else{
                  $sql="INSERT INTO cluster (cluster_name,address,establishment_date,closure_date,contact_number,google_cordinates,rent,incharge,nurse,attender,clinic_lead) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
               //    echo "ERROR: Could not execute query: $sql. " . mysqli_error($conn);
                  $stmt = mysqli_prepare($conn, $sql);
                          mysqli_stmt_bind_param($stmt, "sssssssssss", $cluster_name,$address,$establishment_date,$closure_date,$contact_number,$google_cordinates,$rent,$incharge,$nurse,$attender,$clinic_lead);  
                          
                  if(mysqli_stmt_execute($stmt)){
                     //  $last_id = mysqli_insert_id($conn);
                      // echo "the id is".$last_id;
                    echo "<script>alert('Submitted succesfully');window.location = 'clinics'</script>"; 
                  } 
                }
                mysqli_close($conn);
      
            }
        ?>
