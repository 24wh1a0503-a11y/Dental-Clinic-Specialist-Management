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

  function num(v){
    return parseFloat(v) || 0;
  }

  /* =============================
     REVENUE TOTAL (already yours)
     ============================= */

  function calculateRevenueTotal() {

    let total =
      num($("#incharge_amount").val()) +
      num($("#intern1_amount").val()) +
      num($("#intern2_amount").val()) +
      num($("#staff_endo_amount").val()) +
      num($("#staff_prostho_amount").val()) +
      num($("#staff_ortho_amount").val()) +
      num($("#staff_omfs_amount").val()) +
      num($("#pg_endo_amount").val()) +
      num($("#pg_prostho_amount").val()) +
      num($("#pg_pedo_amount").val()) +
      num($("#pg_perio_amount").val()) +
      num($("#pg_omfs_amount").val());

    $("#revenue_total_amount").val(total.toFixed(2));

    validatePayments();
  }

  $("input[id$='_amount']").on("input", calculateRevenueTotal);


  /* =============================
     CASH + QR TOTAL
     ============================= */

  function calculatePayments(){

    let totalPay =
      num($("#cash_payment").val()) +
      num($("#qr_payment").val());

    $("#payments_total").val(totalPay.toFixed(2));

    validatePayments();
  }

  $("#cash_payment, #qr_payment").on("input", calculatePayments);


  /* =============================
     VALIDATION
     ============================= */

  function validatePayments() {
    let revenue = num($("#revenue_total_amount").val());
    let payments = num($("#payments_total").val());

    // Checks if they are equal and not negative
    const isValid = (revenue >= 0) && (Math.abs(revenue - payments) < 0.01);

    if (isValid) {
        $("#submitBtn").prop("disabled", false)
                       .removeClass("w3-grey")
                       .addClass("w3-yellow");
    } else {
        $("#submitBtn").prop("disabled", true)
                       .removeClass("w3-yellow")
                       .addClass("w3-grey");
    }
  }

});
</script>



<?php require './sidebar.php'; ?>

<div class="w3-main w3-container" style="margin-left:200px;">
    <form  name="myForm" id="myForm" action="rgRegisterProcess.php" method="post">
        <div class="w3-container w3-center w3-orange">
            <h4>Revenue Generation Trends (Enter Daily Summary)</h4>
        </div>
        <div class="w3-container w3-row-padding w3-card">
            
            <div class="w3-half w3-mobile w3-hover-text-green" >
                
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
                <div class="w3-half  w3-mobile w3-hover-text-green" >
                    <label class="w3-small">Date</label>
                    <input class="w3-input" type="date" name="inward_date" required="" id="reportDate" onclick="this.showPicker()">
                </div>
            
            <table class="w3-table">
                
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Incharge</td>
                    <td><input class="w3-input" type="text" name="incharge_name" placeholder="Incharge Name"></td>
                    <td><input class="w3-input" type="text" name="incharge_amount" id="incharge_amount" placeholder="Incharge Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Intern1</td>
                    <td><input class="w3-input" type="text" name="intern1_name" placeholder="Intern1 Name"></td>
                    <td><input class="w3-input" type="text" name="intern1_amount" id="intern1_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Intern2</td>
                    <td><input class="w3-input" type="text" name="intern2_name" placeholder="Intern2 Name"></td>
                    <td><input class="w3-input" type="text" name="intern2_amount" id="intern2_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Endo</td>
                    <td><input class="w3-input" type="text" name="staff_endo_name" placeholder="Staff Endo Name"></td>
                    <td><input class="w3-input" type="text" name="staff_endo_amount" id="staff_endo_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Prostho</td>
                    <td><input class="w3-input" type="text" name="staff_prostho_name" placeholder="Staff Prostho Name"></td>
                    <td><input class="w3-input" type="text" name="staff_prostho_amount" id="staff_prostho_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Ortho</td>
                    <td><input class="w3-input" type="text" name="staff_ortho_name" placeholder="Staff Ortho Name"></td>
                    <td><input class="w3-input" type="text" name="staff_ortho_amount" id="staff_ortho_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff OMFS</td>
                    <td><input class="w3-input" type="text" name="staff_omfs_name" placeholder="Staff OMFS Name"></td>
                    <td><input class="w3-input" type="text" name="staff_omfs_amount" id="staff_omfs_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Endo</td>
                    <td><input class="w3-input" type="text" name="pg_endo_name" placeholder="PG Endo Name"></td>
                    <td><input class="w3-input" type="text" name="pg_endo_amount" id="pg_endo_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Prostho</td>
                    <td><input class="w3-input" type="text" name="pg_prostho_name" placeholder="PG Prostho Name"></td>
                    <td><input class="w3-input" type="text" name="pg_prostho_amount" id="pg_prostho_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Pedo</td>
                    <td><input class="w3-input" type="text" name="pg_pedo_name" placeholder="PG Pedo Name"></td>
                    <td><input class="w3-input" type="text" name="pg_pedo_amount" id="pg_pedo_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Perio</td>
                    <td><input class="w3-input" type="text" name="pg_perio_name" placeholder="PG Perio Name"></td>
                    <td><input class="w3-input" type="text" name="pg_perio_amount" id="pg_perio_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG OMFS</td>
                    <td><input class="w3-input" type="text" name="pg_omfs_name" placeholder="PG OMFS Name"></td>
                    <td><input class="w3-input" type="text" name="pg_omfs_amount" id="pg_omfs_amount" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td><label  class="w3-text-deep-purple w3-small"><b>Total Cash*</b></label><input class="w3-input" type="text" name="cash_payment" id="cash_payment" placeholder="Cash Payment" required=""></td>
                    <td><label  class="w3-text-deep-purple w3-small"><b>Total QR*</b></label><input class="w3-input" type="text" name="qr_payment" id="qr_payment" placeholder="QR payment" required=""></td>
                    <td><label  class="w3-text-deep-purple w3-small"><b>Total Payment</b></label><input class="w3-input w3-text-deep-purple" type="text" name="payments_total" id="payments_total" placeholder="Total(Cash+QR)" readonly=""></td>
                </tr>
            </table>
           
           <div class="w3-half w3-right w3-hover-text-green" style="display:flex; align-items:center; gap:10px;">
                   <label for="revenue_total_amount" class="w3-text-deep-purple"><b>Total Income</b></label>
                   <input class="w3-input w3-border"  style="flex:1;" type="text" id="revenue_total_amount" name="revenue_total_amount" placeholder="Total Amount" readonly="">
            </div>
                 <br><br>
            <div class=" w3-mobile w3-center w3-hover-text-green">
                <button id="submitBtn" class="w3-submit w3-card w3-grey w3-round-xlarge w3-button" type="submit" disabled>Register</button>
            </div>
                 <br><br>
       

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
<br><br>
    
<?php require './footer.php'; ?>


     
</body>
</html> 
<?php
}else{
    echo header("Location:index");
}
?>