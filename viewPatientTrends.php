<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<?php require 'sidebar.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   
<div class="w3-main w3-container " style="margin-left:200px;">
    
        <?php include 'dbcon.php';?>		

<?php  
    error_reporting(0);
    $sno = filter_input(INPUT_POST, "sno", FILTER_VALIDATE_INT);
    if ($sno === false || $sno === null) {
        $sno = filter_input(INPUT_GET, "sno", FILTER_VALIDATE_INT);
    }
    
//$sql = "SELECT * from inward_register ir, Customer c, Property p where ir.fileNumber=p.fileNumber and c.Customer_ID=p.Customer_ID and  fileNumber='$fileNumber'";
    $sql = "SELECT * from procedures_summary  where  sno=$sno";
    
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
        $sno=$row["sno"];
?>      
        <div class="w3-container w3-center w3-amber w3-card" >
            <h4><?php echo $clinic_name=$row["clinic_name"] ."-".$row["inward_date"] ;?> </h4>
        </div>
         <br>
            <div class="w3-mobile w3-text-blue" >
                <span><b>Patient Trends (Daily Summary):</b></span>
                <span class="w3-right">
                    <button class="w3-round-xxlarge w3-small w3-button" onclick="document.getElementById('cust01').style.display='block'" value="<?php echo $op_number ;?>"
                            name="op_number"><i class='fa fa-edit'></i></button>
                </span>
            </div>
             <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Consultant Visit Day : </label>
                <?php echo $row["consultant_visit_day"] ;?>
            </div>
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Total OP : </label>
                <?php echo $row["total_op"] ;?>
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>New OP : </label>
                <?php echo $row["new_op"] ;?>
            </div>
            
           
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Consultation Fee : </label>
                <?php echo $row["consultation_fee"] ;?>
            </div>
             
            <div class="w3-third w3-hover-text-green" >
                <label>Revisits : </label>
                <?php echo $row["revisits"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Treated : </label>
                <?php echo $row["treated"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RVGs : </label>
                <?php echo $row["rvgs"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RVGs Amount : </label>
                <?php echo $row["rvgs_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Normal Extractions : </label>
                <?php echo $row["normal_extractions"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Impactions : </label>
                <?php echo $row["impactions"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Surgical Amount : </label>
                <?php echo $row["surgical_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations Composite : </label>
                <?php echo $row["restorations_composite"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations GIC : </label>
                <?php echo $row["restorations_gic"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations Amount : </label>
                <?php echo $row["restorations_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Scalings : </label>
                <?php echo $row["scalings"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Scalings Amount : </label>
                <?php echo $row["scalings_amount"] ;?>
            </div>
            
         
           <div class="w3-third w3-hover-text-green" >
                <label>Ultra Scaling : </label>
                <?php echo $row["ultra_scaling"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Abcess Drainage : </label>
                <?php echo $row["abcess_drainage"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Root Planning : </label>
                <?php echo $row["root_planning"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crown Lenghtening : </label>
                <?php echo $row["crown_lenghtening"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Perio Flap : </label>
                <?php echo $row["perio_flap"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Perio Amount : </label>
                <?php echo $row["perio_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT_AO : </label>
                <?php echo $row["rct_ao"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT BMP : </label>
                <?php echo $row["rct_bmp"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Obtns : </label>
                <?php echo $row["rct_obtns"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Posts : </label>
                <?php echo $row["rct_posts"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT PostEndo : </label>
                <?php echo $row["rct_post_endo"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Amount : </label>
                <?php echo $row["rct_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns TP : </label>
                <?php echo $row["crowns_tp"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns Cementations : </label>
                <?php echo $row["crowns_delivered"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns Amount : </label>
                <?php echo $row["crowns_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Prepared : </label>
                <?php echo $row["fpd_prepared"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Cementation : </label>
                <?php echo $row["fpd_cementation"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Amount : </label>
                <?php echo $row["fpd_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Steps : </label>
                <?php echo $row["rpd_steps"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Insertions : </label>
                <?php echo $row["rpd_insertions"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Amount : </label>
                <?php echo $row["rpd_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>CD Steps : </label>
                <?php echo $row["cd_steps"] ;?>
            </div>
            
            <div class="w3-third w3-hover-text-green" >
                <label>CD Insertions : </label>
                <?php echo $row["cd_insertions"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>CD Amount : </label>
                <?php echo $row["cd_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Started : </label>
                <?php echo $row["ortho_new_cases"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Sittings : </label>
                <?php echo $row["ortho_sittings"] ;?>
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label>Ortho Completed : </label>
                <?php echo $row["ortho_completed"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Amount : </label>
                <?php echo $row["ortho_amount"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implants Placed : </label>
                <?php echo $row["implants_placed"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implant Crown Cementation : </label>
                <?php echo $row["implant_crown_cementation"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implant Follow-up : </label>
                <?php echo $row["implant_followup"] ;?>
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implants Amount : </label>
                <?php echo $row["implant_amount"] ;?>
            </div>
            
             <div class="w3-half w3-center w3-hover-text-green" >
                <label>Total Procedures : </label>
                <?php echo $row["procedures_total"] ;?>
            </div>
             <div class="w3-half w3-center w3-hover-text-green" >
                <label>Total Amount : </label>
                <?php echo $row["procedures_total_amount"] ;?>
            </div>
    
<?php 
    }
     mysqli_close($conn); 
?>        
  
        
</div>    
        
<div id="cust01" class="w3-modal">
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    function calculateRevenueTotal() {
        // Safely convert all inputs to numbers (default to 0 if empty)
        let consultation_fee_amount = parseFloat($("#consultation_fee_amount").val()) || 0;
        let rvgs_amount  = parseFloat($("#rvgs_amount").val()) || 0;
        let surgical_amount  = parseFloat($("#surgical_amount").val()) || 0;
        let restorations_amount = parseFloat($("#restorations_amount").val()) || 0;
        let scalings_amount = parseFloat($("#scalings_amount").val()) || 0;
        let rct_amount = parseFloat($("#rct_amount").val()) || 0;
        let crowns_amount = parseFloat($("#crowns_amount").val()) || 0;
        let fpd_amount = parseFloat($("#fpd_amount").val()) || 0;
        let rpd_amount = parseFloat($("#rpd_amount").val()) || 0;
        let cd_amount = parseFloat($("#cd_amount").val()) || 0;
        let ortho_amount = parseFloat($("#ortho_amount").val()) || 0;
        let implant_amount = parseFloat($("#implant_amount").val()) || 0;
        let perio_amount = parseFloat($("#perio_amount").val()) || 0;
        
        // Sum all
        let total = consultation_fee_amount + rvgs_amount + surgical_amount + restorations_amount + scalings_amount + rct_amount + crowns_amount + fpd_amount + rpd_amount + cd_amount + ortho_amount + implant_amount + perio_amount;

        // Put result into total field (2 decimal places)
        $("#procedures_total_amount").val(total.toFixed(2));
    }

    // Attach event listener to all inputs ending with _amount
    $("input[id$='_amount']").on("input", calculateRevenueTotal);
    
     function calculateProcedureTotal() {
        // Safely convert all inputs to numbers (default to 0 if empty)
          let new_op_procedure = parseFloat($("#new_op_procedure").val()) || 0;
        let rvgs_procedure  = parseFloat($("#rvgs_procedure").val()) || 0;
        let normal_extractions_procedure  = parseFloat($("#normal_extractions_procedure").val()) || 0;
        let impactions_procedure = parseFloat($("#impactions_procedure").val()) || 0;
        let restorations_composite_procedure = parseFloat($("#restorations_composite_procedure").val()) || 0;
        let restorations_gic_procedure = parseFloat($("#restorations_gic_procedure").val()) || 0;
        let scalings_procedure = parseFloat($("#scalings_procedure").val()) || 0;
        let rct_obtns_procedure = parseFloat($("#rct_obtns_procedure").val()) || 0;
        let rct_posts_procedure = parseFloat($("#rct_posts_procedure").val()) || 0;
        let crowns_cementations_procedure = parseFloat($("#crowns_cementations_procedure").val()) || 0;
        let fpd_cementation_procedure = parseFloat($("#fpd_cementation_procedure").val()) || 0;
        let rpd_insertions_procedure = parseFloat($("#rpd_insertions_procedure").val()) || 0;
        let cd_insertions_procedure = parseFloat($("#cd_insertions_procedure").val()) || 0;
        let ortho_completed_procedure = parseFloat($("#ortho_completed_procedure").val()) || 0;
        let implants_placed_procedure = parseFloat($("#implants_placed_procedure").val()) || 0;
        let implant_crown_cementation_procedure = parseFloat($("#implant_crown_cementation_procedure").val()) || 0;
        
        let ultra_scaling_procedure = parseFloat($("#ultra_scaling_procedure").val()) || 0;
        let abcess_drainage_procedure = parseFloat($("#abcess_drainage_procedure").val()) || 0;
        let root_planning_procedure = parseFloat($("#root_planning_procedure").val()) || 0;
        let crown_lenghtening_procedure = parseFloat($("#crown_lenghtening_procedure").val()) || 0;
        let perio_flap_procedure = parseFloat($("#perio_flap_procedure").val()) || 0;
       
       // let total_op = parseFloat($("#total_op").val()) || 0;
       // let revisits = parseFloat($("#revisits").val()) || 0;

        // Sum all
        let total = new_op_procedure + rvgs_procedure + normal_extractions_procedure + impactions_procedure + restorations_composite_procedure + 
                restorations_gic_procedure + scalings_procedure + rct_obtns_procedure + rct_posts_procedure + crowns_cementations_procedure +
                    fpd_cementation_procedure + rpd_insertions_procedure + cd_insertions_procedure + ortho_completed_procedure + 
                    implants_placed_procedure + implant_crown_cementation_procedure +  ultra_scaling_procedure + abcess_drainage_procedure + 
                    root_planning_procedure + crown_lenghtening_procedure + perio_flap_procedure; // - total_op - revisits;


        // Put result into total field (2 decimal places)
        $("#procedures_total").val(total);
    }

    // Attach event listener to all inputs ending with _amount
    $("input[id$='_procedure']").on("input", calculateProcedureTotal);
});

function validateProcedures(event) {
    // 1. Fetch values from the form
    const newOp = parseInt(document.getElementById('new_op_procedure').value) || 0;
    const revisits = parseInt(document.getElementById('revisits').value) || 0;
    const totalOp = parseInt(document.getElementById('total_op').value) || 0;

    // 2. Perform the logic check
    const calculatedTotal = newOp + revisits;

    if (calculatedTotal !== totalOp) {
        // Show error alert and stop submission
        alert("⚠️ MATH ERROR!\n\n" + 
              "New OP (" + newOp + ") + Revisits (" + revisits + ") = " + calculatedTotal + ".\n" +
              "But you entered Total OP as " + totalOp + ".\n\n" +
              "Please correct these numbers before submitting.");
        
        event.preventDefault(); // This stops the form from submitting
        return false;
    }

    // 3. Optional: Final confirmation if math is correct
    return confirm("Math check passed! Do you want to save this Procedure Summary?");
}
</script>
    <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:850px">
      <div class="w3-center"><br>
        <span onclick="document.getElementById('cust01').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
      </div>
        <form class="w3-container" action="updatePtRegister.php" method="post" onsubmit="return validateProcedures(event)">
       <div class="w3-section"> 
         <?php   
           include 'dbcon.php';		
           $sql1 = "SELECT * from procedures_summary  where  clinic_name='$clinic_name' and inward_date='$inward_date' and sno='$sno'";
    
           $result1 = mysqli_query($conn, $sql1);
            echo mysqli_error($conn);
           $result1 = mysqli_query($conn, $sql);
           if($row1 = mysqli_fetch_assoc($result1))  {
        ?>       
        
        <div class="w3-row-padding">
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <input class="w3-input" type="hidden" name="clinic_name"  value="<?php echo $row1["clinic_name"] ;?>" readonly="">
                <input class="w3-input" type="hidden" name="sno"  value="<?php echo $row1["sno"] ;?>">
                <input class="w3-input" type="hidden" name="inward_date"  value="<?php echo $row1["inward_date"] ;?>">
                <input class="w3-check" type="checkbox" name="consultant_visit_day" <?php if($row1["consultant_visit_day"] == "Yes") echo "checked"; ?> id="consultant_visit_day" ><br>Is it a Consultant Visit Day? <br>(Yes/No)
            </div>
            
             <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Total OP</label>
                <input class="w3-input" type="number" name="total_op" id="total_op" value="<?php echo $row1["total_op"] ;?>">
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>New OP</label>
                <input class="w3-input" type="number" name="new_op" id="new_op_procedure" value="<?php echo $row1["new_op"] ;?>">
            </div>
            
           
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Consultation Fee</label>
                <input class="w3-input" type="number" name="consultation_fee" value="<?php echo $row1["consultation_fee"] ;?>" id="consultation_fee_amount">
            </div>
             
            <div class="w3-third w3-hover-text-green" >
                <label>Revisits</label>
                <input class="w3-input" type="number"  name="revisits" id="revisits" value="<?php echo $row1["revisits"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Treated</label>
                <input class="w3-input" type="number"  name="treated" value="<?php echo $row1["treated"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RVGs</label>
                <input class="w3-input" type="number"  name="rvgs" id="rvgs_procedure" value="<?php echo $row1["rvgs"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RVGs Amount</label>
                <input class="w3-input" type="number"  name="rvgs_amount" id="rvgs_amount" value="<?php echo $row1["rvgs_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Normal Extractions</label>
                <input class="w3-input" type="number"  name="normal_extractions" id="normal_extractions_procedure" value="<?php echo $row1["normal_extractions"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Impactions</label>
                <input class="w3-input" type="number"  name="impactions" id="impactions_procedure" value="<?php echo $row1["impactions"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Surgical Amount</label>
                <input class="w3-input" type="number"  name="surgical_amount" id="surgical_amount" value="<?php echo $row1["surgical_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations Composite</label>
                <input class="w3-input" type="number"  name="restorations_composite" id="restorations_composite_procedure" value="<?php echo $row1["restorations_composite"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations GIC</label>
                <input class="w3-input" type="number"  name="restorations_gic" id="restorations_gic_procedure" value="<?php echo $row1["restorations_gic"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations Amount</label>
                <input class="w3-input" type="number"  name="restorations_amount" id="restorations_amount" value="<?php echo $row1["restorations_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Scalings</label>
                <input class="w3-input" type="number"  name="scalings" id="scalings_procedure" value="<?php echo $row1["scalings"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Scalings Amount</label>
                <input class="w3-input" type="number"  name="scalings_amount" id="scalings_amount" value="<?php echo $row1["scalings_amount"] ;?>">
            </div>
            
             <div class="w3-third w3-hover-text-green" >
                <label>Ultra Scaling</label>
                <input class="w3-input" type="number"  name="ultra_scaling" value="<?php echo $row1["ultra_scaling"] ;?>" id="ultra_scaling_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Abcess Drainage</label>
                <input class="w3-input" type="number"  name="abcess_drainage" value="<?php echo $row1["abcess_drainage"] ;?>" id="abcess_drainage_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Root Planning</label>
                <input class="w3-input" type="number"  name="root_planning" value="<?php echo $row1["root_planning"] ;?>" id="root_planning_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crown Lenghtening</label>
                <input class="w3-input" type="number"  name="crown_lenghtening" value="<?php echo $row1["crown_lenghtening"] ;?>" id="crown_lenghtening_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Perio Flap</label>
                <input class="w3-input" type="number"  name="perio_flap" value="<?php echo $row1["perio_flap"] ;?>" id="perio_flap_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Perio Amount</label>
                <input class="w3-input" type="number"  name="perio_amount" value="<?php echo $row1["perio_amount"] ;?>" id="perio_amount">
            </div>
            
            <div class="w3-third w3-hover-text-green" >
                <label>RCT_AO</label>
                <input class="w3-input" type="number"  name="rct_ao" value="<?php echo $row1["rct_ao"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT BMP</label>
                <input class="w3-input" type="number"  name="rct_bmp" value="<?php echo $row1["rct_bmp"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Obtns</label>
                <input class="w3-input" type="number"  name="rct_obtns" id="rct_obtns_procedure" value="<?php echo $row1["rct_obtns"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Posts</label>
                <input class="w3-input" type="number"  name="rct_posts" id="rct_posts_procedure" value="<?php echo $row1["rct_posts"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT PostEndo</label>
                <input class="w3-input" type="number"  name="rct_post_endo" value="<?php echo $row1["rct_post_endo"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Amount</label>
                <input class="w3-input" type="number"  name="rct_amount" id="rct_amount" value="<?php echo $row1["rct_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns TP</label>
                <input class="w3-input" type="number"  name="crowns_tp" value="<?php echo $row1["crowns_tp"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns Cementations</label>
                <input class="w3-input" type="number"  name="crowns_delivered" id="crowns_cementations_procedure" value="<?php echo $row1["crowns_delivered"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns Amount</label>
                <input class="w3-input" type="number"  name="crowns_amount" id="crowns_amount" value="<?php echo $row1["crowns_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Prepared</label>
                <input class="w3-input" type="number"  name="fpd_prepared" value="<?php echo $row1["fpd_prepared"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Cementation</label>
                <input class="w3-input" type="number"  name="fpd_cementation" id="fpd_cementation_procedure" value="<?php echo $row1["fpd_cementation"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Amount</label>
                <input class="w3-input" type="number"  name="fpd_amount" id="fpd_amount" value="<?php echo $row1["fpd_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Steps</label>
                <input class="w3-input" type="number"  name="rpd_steps" value="<?php echo $row1["rpd_steps"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Insertions</label>
                <input class="w3-input" type="number"  name="rpd_insertions" id="rpd_insertions_procedure" value="<?php echo $row1["rpd_insertions"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Amount</label>
                <input class="w3-input" type="number"  name="rpd_amount" id="rpd_amount" value="<?php echo $row1["rpd_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>CD Steps</label>
                <input class="w3-input" type="number"  name="cd_steps" value="<?php echo $row1["cd_steps"] ;?>">
            </div>
            
            <div class="w3-third w3-hover-text-green" >
                <label>CD Insertions</label>
                <input class="w3-input" type="number"  name="cd_insertions" id="cd_insertions_procedure" value="<?php echo $row1["cd_insertions"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>CD Amount</label>
                <input class="w3-input" type="number"  name="cd_amount" id="cd_amount" value="<?php echo $row1["cd_amount"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Started</label>
                <input class="w3-input" type="number"  name="ortho_new_cases" value="<?php echo $row1["ortho_new_cases"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Sittings</label>
                <input class="w3-input" type="number"  name="ortho_sittings" value="<?php echo $row1["ortho_sittings"] ;?>">
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label>Ortho Completed</label>
                <input class="w3-input" type="number"  name="ortho_completed" id="ortho_completed_procedure" value="<?php echo $row1["ortho_completed"] ;?>">
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label>Ortho Amount</label>
                <input class="w3-input" type="number"  name="ortho_amount" id="ortho_amount" value="<?php echo $row1["ortho_amount"] ;?>">
            </div>
            
             <div class="w3-third w3-hover-text-green" >
                <label>Implants Placed</label>
                <input class="w3-input" type="number"  name="implants_placed" id="implants_placed_procedure" value="<?php echo $row1["implants_placed"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implant Crown Cementation</label>
                <input class="w3-input" type="number"  name="implant_crown_cementation" id="implant_crown_cementation_procedure" value="<?php echo $row1["implant_crown_cementation"] ;?>">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implant Follow-up</label>
                <input class="w3-input" type="number"  name="implant_followup" id="implant_followup" value="<?php echo $row1["implant_followup"] ;?>">
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label>Implants Amount</label>
                <input class="w3-input" type="number"  name="implant_amount" id="implant_amount" value="<?php echo $row1["implant_amount"] ;?>" >
            </div>
            <div class="w3-container w3-row-padding">
                <div class="w3-half w3-center w3-hover-text-green" >
                    <label>Total Procedures</label>
                    <input class="w3-input" type="text"  name="procedures_total" value="<?php echo $row1["procedures_total"] ;?>" id="procedures_total" readonly="">
                </div>
                 <div class="w3-half w3-center w3-hover-text-green" >
                    <label>Total Income</label>
                    <input class="w3-input" type="text"  name="procedures_total_amount"  value="<?php echo $row1["procedures_total_amount"] ;?>"  id="procedures_total_amount" readonly="">
                </div>

                <div class=" w3-mobile w3-center w3-hover-text-green">
                    <button class="w3-button w3-card w3-yellow w3-card w3-round-xlarge" type="submit"><b>Update</b></button>
                </div>


            </div>
           
            <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
              <button onclick="document.getElementById('cust01').style.display='none'" type="button" class="w3-button w3-red">Cancel</button>
            </div>
       </div>
           <?php 
                 } 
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