<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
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
<?php require './sidebar.php'; ?>

<div class="w3-main w3-container" style="margin-left:200px;">
    <form  name="myForm" id="myForm" action="ptRegisterProcess.php" method="post" onsubmit="return validateProcedures(event)">
        <div class="w3-container w3-center w3-orange">
            <h4>Enter Daily Procedures Summary</h4>
        </div>
        <div class="w3-container w3-row-padding ">
            
            <div class="w3-third w3-center w3-mobile w3-hover-text-green" >
                <input class="w3-check" type="checkbox" name="consultant_visit_day" value="Yes" id="consultant_visit_day" ><br>Is it a Consultant Visit Day? <br>(Yes/No)
                
            </div>
            <div class="w3-third w3-mobile w3-hover-text-green" >
                
                <?php if($_SESSION['role_id']==6 || $_SESSION['role_id']==7){ ?>
                    
                        <label class="w3-small">Select Clinic</label>
                        <select class="w3-select w3-border w3-round-xlarge"
                                name="clinic_name" id="clinic_name" required>
                          <option value="">Select Clinic</option>
                          <?php
                            include 'dbcon.php';
                            $r = mysqli_query($conn,"SELECT cluster_name FROM cluster");
                            while($c=mysqli_fetch_assoc($r)){
                              echo "<option>{$c['cluster_name']}</option>";
                            }
                            mysqli_close($conn);
                          ?>
                        </select>
                      
                <?php }else{ ?>
                    <input class="w3-input" type="hidden" name="clinic_name" id="clinic_name" value="<?= explode('@', $_SESSION['uname'])[0]; ?>" readonly="" required="">
                <?php }?>    
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label class="w3-small">Date</label>
                <input class="w3-input" type="date" name="inward_date" required="" id="reportDate" onclick="this.showPicker()">
            </div>
             <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Total OP</label>
                <input class="w3-input" type="number" name="total_op" id="total_op">
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>New OP</label>
                <input class="w3-input" type="number" name="new_op" id="new_op_procedure">
            </div>
            
           
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Consultation Fee</label>
                <input class="w3-input" type="number" name="consultation_fee" id="consultation_fee_amount">
            </div>
             
            <div class="w3-third w3-hover-text-green" >
                <label>Revisits</label>
                <input class="w3-input" type="number"  name="revisits" id="revisits">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Treated</label>
                <input class="w3-input" type="number"  name="treated" id="treated">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RVGs</label>
                <input class="w3-input" type="number"  name="rvgs" id="rvgs_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RVGs Amount</label>
                <input class="w3-input" type="number"  name="rvgs_amount" id="rvgs_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Normal Extractions</label>
                <input class="w3-input" type="number"  name="normal_extractions" id="normal_extractions_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Impactions</label>
                <input class="w3-input" type="number"  name="impactions" id="impactions_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Surgical Amount</label>
                <input class="w3-input" type="number"  name="surgical_amount" id="surgical_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations Composite</label>
                <input class="w3-input" type="number"  name="restorations_composite" id="restorations_composite_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations GIC</label>
                <input class="w3-input" type="number"  name="restorations_gic" id="restorations_gic_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Restorations Amount</label>
                <input class="w3-input" type="number"  name="restorations_amount" id="restorations_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Scalings</label>
                <input class="w3-input" type="number"  name="scalings" id="scalings_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Scalings Amount</label>
                <input class="w3-input" type="number"  name="scalings_amount" id="scalings_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ultra Scaling</label>
                <input class="w3-input" type="number"  name="ultra_scaling" id="ultra_scaling_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Abcess Drainage</label>
                <input class="w3-input" type="number"  name="abcess_drainage" id="abcess_drainage_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Root Planning</label>
                <input class="w3-input" type="number"  name="root_planning" id="root_planning_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crown Lenghtening</label>
                <input class="w3-input" type="number"  name="crown_lenghtening" id="crown_lenghtening_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Perio Flap</label>
                <input class="w3-input" type="number"  name="perio_flap" id="perio_flap_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Perio Amount</label>
                <input class="w3-input" type="number"  name="perio_amount" id="perio_amount">
            </div>
            
            <div class="w3-third w3-hover-text-green" >
                <label>RCT_AO</label>
                <input class="w3-input" type="number"  name="rct_ao" id="rct_ao">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT BMP</label>
                <input class="w3-input" type="number"  name="rct_bmp" id="rct_bmp">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Obtns</label>
                <input class="w3-input" type="number"  name="rct_obtns"  id="rct_obtns_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Posts</label>
                <input class="w3-input" type="number"  name="rct_posts" id="rct_posts_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT PostEndo</label>
                <input class="w3-input" type="number"  name="rct_post_endo" id="rct_post_endo">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RCT Amount</label>
                <input class="w3-input" type="number"  name="rct_amount" id="rct_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns TP</label>
                <input class="w3-input" type="number"  name="crowns_tp" id="crowns_tp">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crown Cementations</label>
                <input class="w3-input" type="number"  name="crowns_delivered" id="crowns_cementations_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Crowns Amount</label>
                <input class="w3-input" type="number"  name="crowns_amount" id="crowns_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Prepared</label>
                <input class="w3-input" type="number"  name="fpd_prepared" id="fpd_prepared">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Cementation</label>
                <input class="w3-input" type="number"  name="fpd_cementation" id="fpd_cementation_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>FPD Amount</label>
                <input class="w3-input" type="number"  name="fpd_amount" id="fpd_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Steps</label>
                <input class="w3-input" type="number"  name="rpd_steps">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Insertions</label>
                <input class="w3-input" type="number"  name="rpd_insertions" id="rpd_insertions_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>RPD Amount</label>
                <input class="w3-input" type="number"  name="rpd_amount" id="rpd_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>CD Steps</label>
                <input class="w3-input" type="number"  name="cd_steps">
            </div>
            
            <div class="w3-third w3-hover-text-green" >
                <label>CD Insertions</label>
                <input class="w3-input" type="number"  name="cd_insertions" id="cd_insertions_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>CD Amount</label>
                <input class="w3-input" type="number"  name="cd_amount" id="cd_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Started</label>
                <input class="w3-input" type="number"  name="ortho_new_cases">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Ortho Sittings</label>
                <input class="w3-input" type="number"  name="ortho_sittings">
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label>Ortho Completed</label>
                <input class="w3-input" type="number"  name="ortho_completed" id="ortho_completed_procedure">
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label>Ortho Amount</label>
                <input class="w3-input" type="text"  name="ortho_amount" id="ortho_amount">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implants Placed</label>
                <input class="w3-input" type="number"  name="implants_placed" id="implants_placed_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implant Crown Cementation</label>
                <input class="w3-input" type="number"  name="implant_crown_cementation" id="implant_crown_cementation_procedure">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implant Follow-up</label>
                <input class="w3-input" type="number"  name="implant_followup" id="implant_followup">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Implants Amount</label>
                <input class="w3-input" type="number"  name="implant_amount" id="implant_amount">
            </div>
        </div>    
        <div class="w3-container w3-row-padding" style="width: auto">
            <div class="w3-third  w3-hover-text-green" >
                <label class="w3-text-deep-purple">Total No. of Procedures</label>
                <input class="w3-input" type="number"   name="procedures_total" id="procedures_total" readonly="">
            </div>
             <div class="w3-third w3-hover-text-green" >
                <label class="w3-text-deep-purple">Total Amount</label>
                <input class="w3-input" type="number"  name="procedures_total_amount" id="procedures_total_amount" readonly="">
            </div>
            
            <div class=" w3-third w3-center w3-hover-text-green">
                <button class="w3-button w3-card w3-yellow w3-card w3-round-xlarge" type="submit"><b>Register</b></button>
            </div>
         
       
        </div>
    </form> 
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get today's date in local time (important to avoid timezone offsets)
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');

            const maxDate = yyyy + '-' + mm + '-' + dd;

            // Select by ID
            const dateInput = document.getElementById('reportDate');

            if(dateInput) {
                dateInput.setAttribute("max", maxDate);
                // Optional: Set default value to today
                dateInput.value = maxDate; 
            }
        });
    </script>
</div>    


<br><br><br>
    
<?php require './footer.php'; ?>


     
</body>
</html> 
<?php
}else{
    echo header("Location:index");
}
?>