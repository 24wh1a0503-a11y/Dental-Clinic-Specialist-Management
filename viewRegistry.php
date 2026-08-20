<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<?php require './sidebar.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   
<div class="w3-main w3-container " style="margin-left:200px;">
    
        <?php include 'dbcon.php';?>		

<?php  
    error_reporting(0);
    $op_number=filter_input(INPUT_POST, "op_number"); 
    if($op_number==""){
        $op_number=filter_input(INPUT_GET, "op_number"); 
    } 
    //$sql = "SELECT * from inward_register ir, Customer c, Property p where ir.fileNumber=p.fileNumber and c.Customer_ID=p.Customer_ID and  fileNumber='$fileNumber'";
    $sql = "SELECT * from patient_details  where  op_number='$op_number'";
    
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
?>      <div class="w3-container w3-center w3-amber w3-card" >
            <h4><?php echo $op_number=$row["op_number"] ;?> Inward</h4>
        </div>
         <br>
            <div class="w3-mobile w3-text-blue" >
                <span><b>Inward Details:</b></span>
                <span class="w3-right">
                    <button class="w3-round-xxlarge w3-small w3-button" onclick="document.getElementById('cust01').style.display='block'" value="<?php echo $op_number ;?>"
                            name="op_number"><i class='fa fa-edit'></i></button>
                </span>
            </div>
            <br>
            <div class="w3-half w3-hover-text-green" >
                <label>Patient Name:</label>
                <b><?php echo $row["patient_name"] ;?></b>
            </div>
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label>Age:</label>
                <b><?php echo $row["age"] ;?></b>
            </div> 
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label>Gender:</label>
                <b><?php echo $row["gender"] ;?></b>
            </div>
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label>Address:</label>
                <b><?php echo $row["address"] ;?></b>
            </div>
            
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label>Mobile Number:</label>
                <b><?php echo $row["mobile_number"] ;?></b>
            </div> 
            
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label>Cluster:</label>
                <b><?php echo $row["cluster"] ;?></b>
            </div>
    
<?php 
    }
    $sql = "SELECT * from findings  where  op_number='$op_number'";
    
    $result = mysqli_query($conn, $sql);        
    while($row = mysqli_fetch_assoc($result)) {   
?>        
  
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label class="w3-text-deep-orange w3-center"><b>Findings</b></label>
                 <span class="w3-right">
                    <button class="w3-round-xxlarge w3-small w3-button" onclick="document.getElementById('cust01').style.display='block'" value="<?php echo $op_number ;?>"
                            name="op_number"><i class='fa fa-edit'></i></button>
                </span>
                <b><?php echo $row["abrasion"] ;?></b>
            </div> 
            
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label class="w3-text-deep-orange w3-center"><b>Findings</b></label>
                <b><?php echo $row["abrasion"] ;?></b>
            </div> 
           
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label class="w3-text-deep-orange w3-center"><b>Findings</b></label>
                <b><?php echo $row["abrasion"] ;?></b>
            </div> 
           
            <div class="w3-half w3-mobile w3-hover-text-green">
                <label class="w3-text-deep-orange w3-center"><b>Treatment</b></label>
                <b><?php echo $row["abrasion"] ;?></b>
            </div> 
           
            
            <div class="w3-half w3-hover-text-green">
                <label>&nbsp;</label>				
                <b>&nbsp;</b>
            </div>
         
         <?php
    }
    // echo $sql. mysqli_error($conn);

mysqli_close($conn);  
      //echo  mysqli_error($conn);
?>    
        
</div>    
        
<div id="cust01" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:850px">
      <div class="w3-center"><br>
        <span onclick="document.getElementById('cust01').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
      </div>
        <form class="w3-container" action="updateInwardProcess.php" method="post">
       <div class="w3-section"> 
         <?php   
           include 'dbcon.php';		
          // $sql1 = "SELECT * from inward_register where fileNumber='$fileNumber'";
           $sql1 = "SELECT * from inward_register ir, creditor c where  c.creditor_ID=ir.bank and  ir.fileNumber='$fileNumber'";
    
           $result1 = mysqli_query($conn, $sql1);
             echo mysqli_error($conn);
    
           if($row1 = mysqli_fetch_assoc($result1))  {
        ?>       
        
        <div class="w3-row-padding">
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>File Number</label>
                <input class="w3-input" type="text" min="0" name="file_number" id="file_number" value="<?php echo $row1["fileNumber"] ;?>" maxlength="98" required="">
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Data Sheet Number</label>
                <input class="w3-input" type="text" name="data_sheet_number" value="<?php echo $row1["datasheet"] ;?>">
            </div>
            
           
          <!--  <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Customer Name</label>
                <input class="w3-input" type="text" name="customer_name" maxlength="98" required="">
            </div>  -->
             <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Bank name</label>
                <select class="w3-select" name="creditor_id"  required="">
                    <option value='<?php echo $row1["creditor_id"];?>' selected=""><?php echo $row1["creditor_name"] ;?>-<?php echo $row1["branch"] ;?></option>  						
           
            <?php include 'dbcon.php';?>		
            <?php  
                error_reporting(0);
                $sql = "SELECT creditor_id,creditor_name,branch from creditor order by branch";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)) {
             ?>        
                    <option value='<?php echo $row["creditor_id"];?>'><?php echo $row["branch"] ;?>-<?php echo $row["creditor_name"] ;?></option>  						
            <?php
                }
                mysqli_close($conn);

            ?>
                </select>
            </div> 
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Valuation Type</label>
                <select class="w3-select" name="valuation_type">
                    <option value='<?php echo $row1["valuation_type"] ;?>' selected><?php echo $row1["valuation_type"] ;?></option>  						
                    <option value="Fresh Valuation">Fresh Valuation</option>  						
                    <option value="ReValuation">ReValuation</option>
                    <option value="Stage Completion Certificate">Stage Completion Certificate</option>
                    <option value="Estimation">Estimation</option>
                    <option value="Structural Stability Certificate">Structural Stability Certificate</option>
                    <option value="Private Valuation">Private Valuation</option>
                    <option value="Revised Valuation">Revised Valuation</option>
                    <option value="STAGE">STAGE</option>
                    <option value="Mater Valuation/Tie-up report">Mater Valuation/Tie-up report</option>
                    <option value="Visa Valuations">Visa Valuations</option>
                    <option value="IBBI Valuation">IBBI Valuation</option>
                    <option value="NCLT Valuation">NCLT Valuation</option>
                    <option value="Incontinuation Letters">Incontinuation Letters</option>
                     <option value="Capital Gains">Capital Gains</option>
                   
                </select>
            </div>
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Property Type</label>
                <select class="w3-select" name="Property_Type" id="Property_Type">
                    <option value='<?php echo $row1["property_type"] ;?>' selected=""><?php echo $row1["property_type"] ;?></option>
                    <option value="New_Land_and_Building">New_Land_and_Building</option>  
                    <option value="Old_Land_and_Building">Old_Land_and_Building</option>  
                    <option value="Land_and_Building">Land_and_Building</option>  
                    <option value="Open_Plot">Open_Plot</option>
                    <option value="New_Flat">New_Flat</option>
                    <option value="Old_Flat">Old_Flat</option>
                    <option value="Flat">Flat</option>
                    <option value="Semi_Finished_L&B">Semi_Finished_L&B</option>
                    <option value="Semi_Finished_Flat">Semi_Finished_Flat</option>
                    <option value="Commercial">Commercial</option>
                    <option value="Industrial">Industrial</option>
                    <option value="Villa">Villa</option>
                 </select>
            </div>
           
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Purpose of Valuation</label>
                <select class="w3-select" name="purpose" id="Property_Type">
                    <option value='<?php echo $row1["purpose"] ;?>' selected=""><?php echo $row1["purpose"] ;?></option>
                    <option value="Housing loan">Housing loan</option>  
                    <option value="For bank Security lending purpose">For bank Security lending purpose</option>  
                    <option value="Wetting Certificate">Wetting Certificate</option>
                    <option value="Education loan">Education loan</option>
                    <option value="Improvements/Renovation works">Improvements/Renovation works</option>
                    <option value="Top-up">Top-up</option>
                    <option value="Self Construction">Self Construction</option>
                    <option value="New Face Lift(NFL)">New Face Lift(NFL)</option>
                    <option value="Take Over">Take Over</option>
                    <option value="Take over and Top-up">Take over and Top-up</option>
                    <option value="Resale or Purchase">Resale or Purchase</option>
                    <option value="Gruha Vikas/Mortgage loan">Gruha Vikas/Mortgage loan</option>
                    <option value="Purchase of New House">Purchase of New House</option>
                    <option value="Subsequent">Subsequent</option>
                    <option value="Internal Take over">Internal Take over</option>
                    <option value="Purchase of New flat">Purchase of New flat</option>
                </select>
            </div>
             
            
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Scheme</label>				
                <select class="w3-select" name="scheme">
                    <option value='<?php echo $row1["scheme"] ;?>' selected=""><?php echo $row1["scheme"] ;?></option>
                    <option value="PVR1">PVR1</option>  						
                    <option value="PVR2">PVR2</option>  						
                    <option value="PVR3">PVR3</option>  						
                    <option value="PVR4">PVR4</option>  						
                    <option value="PVR5">PVR5</option> 
                    <option value="PVR6">PVR6</option> 
                    <option value="RACPC">RACPC</option> 
                    <option value="SME">SME</option> 
                    <option value="Others">Others</option>   						
                    
                 </select>
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>To Whom it was issued</label>
                <select class="w3-select" name="issuer">
                   <option value='<?php echo $row1["to_whome_it_was_issued"] ;?>' selected=""><?php echo $row1["to_whome_it_was_issued"] ;?></option>
                    <?php include 'dbcon.php';?>		
                    <?php  
                        error_reporting(0);
                        $sql = "SELECT login_mail_id from user";
                        $result = mysqli_query($conn, $sql);
                        
                        while($row = mysqli_fetch_assoc($result)) {
                     ?>        
                            <option value='<?php echo $row["login_mail_id"];?>'><?php echo $row["login_mail_id"] ;?></option>  						
                    <?php
                        }
                        mysqli_close($conn);

                    ?>
                </select>
            </div> 
            
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Field Engineer</label>
                <select class="w3-select" name="field_engineer">
                    <option value='<?php echo $row1["field_engineer"] ;?>' selected=""><?php echo $row1["field_engineer"] ;?></option>
                    <?php include 'dbcon.php';?>		
                    <?php  
                        error_reporting(0);
                        $sql = "SELECT login_mail_id from user";
                        $result = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($result)) {
                     ?>        
                            <option value='<?php echo $row["login_mail_id"];?>'><?php echo $row["login_mail_id"] ;?></option>  						
                    <?php
                        }
                        mysqli_close($conn);

                    ?>
                </select>
            </div> 
            
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>Report Prepared By</label>
                <select class="w3-select" name="report_prepared_by">
                    <option value='<?php echo $row1["report_prepared_by"] ;?>' selected=""><?php echo $row1["report_prepared_by"] ;?></option>
                    <?php include 'dbcon.php';?>		
                    <?php  
                        error_reporting(0);
                        $sql = "SELECT login_mail_id from user";
                        $result = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($result)) {
                     ?>        
                            <option value='<?php echo $row["login_mail_id"];?>'><?php echo $row["login_mail_id"] ;?></option>  						
                    <?php
                        }
                        mysqli_close($conn);

                    ?>
                </select>
            </div> 
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Documents Received Date</label>
                <input class="w3-input" type="date" name="docs_received_date" value='<?php echo $row1["docs_received_date"];?>'>
            </div>
            
             
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label>File Status</label>				
                <select class="w3-select" name="file_status" required="">
                    <option value='<?php echo $row1["file_status"];?>'  selected><?php echo $row1["file_status"];?></option>
                    <option value="Pending">Pending</option>  						
                    <option value="Completed">Completed</option>
                    <option value="Assigned">Assigned</option>
                    <option value="Checking">Checking</option>
                    <option value="Pending">Pending</option>
                    <option value="Draft completed">Draft completed</option>
                    <option value="Rejected">Rejected</option>
                    <option value="Sample file">Sample file</option>
                </select>
            </div>
            <div class="w3-third w3-hover-text-green">
                <label>Listed in Prohibited zone?</label>				
                <select class="w3-select" name="prohibited_status">
                    <option value='<?php echo $row1["prohibited_status"];?>'  selected><?php echo $row1["prohibited_status"];?></option>
                    <option value="Yes">Yes</option>  						
                    <option value="No">No</option>  						
                </select>
            </div>
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Date of Inspection</label>
                <input class="w3-input" type="date" name="inspection_date" value="<?php echo $row1["inspection_date"];?>">
            </div>
             
            <div class="w3-third w3-hover-text-green">
                <label>Plan Approval Authority</label>				
                <select class="w3-select" name="plan_approval_authority">
                    <option value="<?php echo $row1["plan_approval_authority"];?>"  selected><?php echo $row1["plan_approval_authority"];?></option>
                    <option value="HMDA">HMDA</option>  						
                    <option value="GHMC">GHMC</option>  
                    <option value="GRAM PANCHAYAT">GRAM PANCHAYAT</option>  						
                    <option value="MCH">MCH</option> 
                    <option value="TS-bPASS">TS-bPASS</option> 
                    <option value="TS-iPASS">TS-iPASS</option> 
                    <option value="MUNCIPAL CORPORATION">MUNCIPAL CORPORATION</option>
                    <option value="HUDA">HUDA</option>
                    <option value="Muncipality">Muncipality</option>
                    <option value="Director of Factories">Director of Factories</option>
                </select>
            </div>
            
            
            <div class="w3-third w3-hover-text-green" >
                <label>Door Number</label>
                <input class="w3-input" type="text" value="<?php echo $row1["door_num"];?>" name="door_num" maxlength="100" >
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ward Number</label>
                <input class="w3-input" type="text" value="<?php echo $row1["ward_num"];?>" name="ward_num" maxlength="100">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Block Number</label>
                <input class="w3-input" type="text" value="<?php echo $row1["block_num"];?>" name="block_num" maxlength="100">
            </div> 
            <div class="w3-third w3-hover-text-green" >
                <label>Plot Number</label>
                <input class="w3-input" type="text" value="<?php echo $row1["plot_num"];?>" name="plot_num" maxlength="100">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Name of the building / Apartment</label>
                <input class="w3-input" type="text"  name="building_name" value="<?php echo $row1["building_name"];?>" maxlength="200">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Survey Number</label>
                <input class="w3-input" type="text" value="<?php echo $row1["survey_num"];?>" name="survey_num">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Village</label>
                <input class="w3-input" type="text" value="<?php echo $row1["village"];?>" name="village" maxlength="100">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Mandal</label>
                <input class="w3-input" type="text" value="<?php echo $row1["mandal"];?>" name="mandal" maxlength="100">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>District</label>
                <input class="w3-input" type="text" value="<?php echo $row1["district"];?>" name="district" maxlength="100">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>State</label>
                <input class="w3-input" type="text" value="<?php echo $row1["state"];?>" name="state" maxlength="50">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>PinCode</label>
                <input class="w3-input" type="text" value="<?php echo $row1["pincode"];?>" name="pincode" maxlength="6">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Remarks</label>
                <input class="w3-input" type="text"  name="remarks" value="<?php echo $row1["remarks"];?>" maxlength="400">
            </div>
          <div class="w3-third w3-hover-text-green" >
                <label>Customer Details</label>
                <input class="w3-input" type="text"  name="customer_details" value="<?php echo $row1["customer_details"];?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Agent/Banker Details</label>
                <input class="w3-input" type="text"  name="agent_banker_details" value="<?php echo $row1["agent_banker_details"];?>">
            </div>
          <button class="w3-button w3-block w3-green w3-section w3-padding" type="submit">Update</button>
        <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
          <button onclick="document.getElementById('cust01').style.display='none'" type="button" class="w3-button w3-red">Cancel</button>
        </div>
       </div>
           <?php } 
                mysqli_close($conn);
           ?>      
       </div>     
    </form>      
  </div>
</div>    



<br><br><br><br><br><br>
    
<?php require './footer.php'; ?>
</body>
</html> 
<?php
     
}else{
    echo header("Location:index");
}
?>