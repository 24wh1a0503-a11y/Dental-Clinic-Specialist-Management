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
  $sql = "SELECT * from revenue_generation_trends  where  sno=$sno";
    
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
       
?>      
        <div class="w3-container w3-center w3-amber w3-card" >
            <h4><?php echo $clinic_name=$row["clinic_name"] ."-".$row["inward_date"] ;?> </h4>
        </div>
         <br>
            <div class="w3-mobile w3-text-blue" >
                <span><b>Revenue Generation Trends (Daily Summary):</b></span>
                <span class="w3-right">
                    <button class="w3-round-xxlarge w3-small w3-button" onclick="document.getElementById('cust01').style.display='block'" value="<?php echo $op_number ;?>"
                            name="op_number"><i class='fa fa-edit'></i></button>
                </span>
            </div>
            <table class="w3-table w3-table-all">
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Incharge:</td>
                    <th><?php echo $row["incharge_name"] ;?></th>
                    <th><?php echo $row["incharge_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Intern1:</td>
                    <th><?php echo $row["intern1_name"] ;?></th>
                    <th><?php echo $row["intern1_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Intern2:</td>
                    <th><?php echo $row["intern2_name"] ;?></th>
                    <th><?php echo $row["intern2_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Endo:</td>
                    <th><?php echo $row["staff_endo_name"] ;?></th>
                    <th><?php echo $row["staff_endo_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Prostho:</td>
                    <th><?php echo $row["staff_prostho_name"] ;?></th>
                    <th><?php echo $row["staff_prostho_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Ortho:</td>
                    <th><?php echo $row["staff_ortho_name"] ;?></th>
                    <th><?php echo $row["staff_ortho_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff OMFS:</td>
                    <th><?php echo $row["staff_omfs_name"] ;?></th>
                    <th><?php echo $row["staff_omfs_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Endo:</td>
                    <th><?php echo $row["pg_endo_name"] ;?></th>
                    <th><?php echo $row["pg_endo_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Prostho:</td>
                    <th><?php echo $row["pg_prostho_name"] ;?></th>
                    <th><?php echo $row["pg_prostho_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Pedo:</td>
                    <th><?php echo $row["pg_pedo_name"] ;?></th>
                    <th><?php echo $row["pg_pedo_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Perio:</td>
                    <th><?php echo $row["pg_perio_name"] ;?></th>
                    <th><?php echo $row["pg_perio_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG OMFS:</td>
                    <th><?php echo $row["pg_omfs_name"] ;?></th>
                    <th><?php echo $row["pg_omfs_amount"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Payments:</td>
                    <th><?php echo $row["cash_payment"] ;?></th>
                    <th><?php echo $row["qr_payment"] ;?></th>
                </tr>
                <tr class="w3-mobile w3-right w3-hover-text-green" >
                   <td>Total:</td>
                   <th><?php echo $row["revenue_total_amount"] ;?></th>
                </tr>   
            </table>
           
            
            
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


    <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:850px">
      <div class="w3-center"><br>
        <span onclick="document.getElementById('cust01').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
      </div>
        <form class="w3-container" action="updateRgRegister.php" method="post">
       <div class="w3-section"> 
         <?php   
           include 'dbcon.php';		
           $sql1 = "SELECT * from revenue_generation_trends  where   sno=$sno";
    
           $result1 = mysqli_query($conn, $sql1);
            echo mysqli_error($conn);
           if($row1 = mysqli_fetch_assoc($result1))  {
        ?>       
        
        <div class="w3-row-padding">
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Clinic Name</label>
                <input class="w3-input" type="text" name="clinic_name"  value="<?php echo $row1["clinic_name"] ;?>" readonly="">
                <input class="w3-input" type="hidden" name="sno"  value="<?php echo $sno ;?>">
                <input class="w3-input" type="hidden" name="inward_date"  value="<?php echo $row1["inward_date"] ;?>">
                
            </div>
            
             <table class="w3-table">
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Incharge</td>
                    <td><input class="w3-input" type="text" name="incharge_name" value="<?php echo $row1["incharge_name"];?>" placeholder="Incharge Name"></td>
                    <td><input class="w3-input" type="text" name="incharge_amount" id="incharge_amount"  value="<?php echo $row1["incharge_amount"];?>" placeholder="Incharge Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Intern1</td>
                    <td><input class="w3-input" type="text" name="intern1_name" value="<?php echo $row1["intern1_name"];?>" placeholder="Intern1 Name"></td>
                    <td><input class="w3-input" type="text" name="intern1_amount" id="intern1_amount" value="<?php echo $row1["intern1_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Intern2</td>
                    <td><input class="w3-input" type="text" name="intern2_name" value="<?php echo $row1["intern2_name"];?>" placeholder="Intern2 Name"></td>
                    <td><input class="w3-input" type="text" name="intern2_amount" id="intern2_amount" value="<?php echo $row1["intern2_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Endo</td>
                    <td><input class="w3-input" type="text" name="staff_endo_name" value="<?php echo $row1["staff_endo_name"];?>" placeholder="Staff Endo Name"></td>
                    <td><input class="w3-input" type="text" name="staff_endo_amount" id="staff_endo_amount" value="<?php echo $row1["staff_endo_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Prostho</td>
                    <td><input class="w3-input" type="text" name="staff_prostho_name" value="<?php echo $row1["staff_prostho_name"];?>" placeholder="Staff Prostho Name"></td>
                    <td><input class="w3-input" type="text" name="staff_prostho_amount" id="staff_prostho_amount" value="<?php echo $row1["staff_prostho_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff Ortho</td>
                    <td><input class="w3-input" type="text" name="staff_ortho_name" value="<?php echo $row1["staff_ortho_name"];?>" placeholder="Staff Ortho Name"></td>
                    <td><input class="w3-input" type="text" name="staff_ortho_amount" id="staff_ortho_amount" value="<?php echo $row1["staff_ortho_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>Staff OMFS</td>
                    <td><input class="w3-input" type="text" name="staff_omfs_name" value="<?php echo $row1["staff_omfs_name"];?>" placeholder="Staff OMFS Name"></td>
                    <td><input class="w3-input" type="text" name="staff_omfs_amount" id="staff_omfs_amount" value="<?php echo $row1["staff_omfs_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Endo</td>
                    <td><input class="w3-input" type="text" name="pg_endo_name" value="<?php echo $row1["pg_endo_name"];?>" placeholder="PG Endo Name"></td>
                    <td><input class="w3-input" type="text" name="pg_endo_amount" id="pg_endo_amount" value="<?php echo $row1["pg_endo_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Prostho</td>
                    <td><input class="w3-input" type="text" name="pg_prostho_name" value="<?php echo $row1["pg_prostho_name"];?>" placeholder="PG Prostho Name"></td>
                    <td><input class="w3-input" type="text" name="pg_prostho_amount" id="pg_prostho_amount" value="<?php echo $row1["pg_prostho_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Pedo</td>
                    <td><input class="w3-input" type="text" name="pg_pedo_name" value="<?php echo $row1["pg_pedo_name"];?>" placeholder="PG Pedo Name"></td>
                    <td><input class="w3-input" type="text" name="pg_pedo_amount" id="pg_pedo_amount" value="<?php echo $row1["pg_pedo_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG Perio</td>
                    <td><input class="w3-input" type="text" name="pg_perio_name" value="<?php echo $row1["pg_perio_name"];?>" placeholder="PG Perio Name"></td>
                    <td><input class="w3-input" type="text" name="pg_perio_amount" id="pg_perio_amount" value="<?php echo $row1["pg_perio_amount"];?>" placeholder="Amount"></td>
                </tr>
                <tr class="w3-mobile w3-hover-text-green" >
                    <td>PG OMFS</td>
                    <td><input class="w3-input" type="text" name="pg_omfs_name" value="<?php echo $row1["pg_omfs_name"];?>" placeholder="PG OMFS Name"></td>
                    <td><input class="w3-input" type="text" name="pg_omfs_amount" id="pg_omfs_amount" value="<?php echo $row1["pg_omfs_amount"];?>" placeholder="Amount"></td>
                </tr>
                 <tr class="w3-mobile w3-hover-text-green" >
                     <td><label  class="w3-text-deep-purple w3-small"><b>Total Cash*</b></label><input class="w3-input" type="text" name="cash_payment" id="cash_payment" value="<?php echo $row1["cash_payment"];?>" placeholder="Cash Payment" required=""></td>
                     <td><label  class="w3-text-deep-purple w3-small"><b>Total QR*</b></label><input class="w3-input" type="text" name="qr_payment" id="qr_payment" value="<?php echo $row1["qr_payment"];?>" placeholder="QR payment" required=""></td>
                     <td><label  class="w3-text-deep-purple w3-small"><b>Total Payment</b></label><input class="w3-input" type="text" name="payments_total" id="payments_total" value="<?php echo $row1["payments_total"];?>" placeholder="Total(Cash+QR)" readonly=""></td>
                </tr>
            </table>
            <div class="w3-half w3-right w3-hover-text-green" style="display:flex; align-items:center; gap:10px;">
                   <label for="revenue_total_amount"><b>Total</b></label>
                   <input class="w3-input w3-border"  style="flex:1;" type="text" id="revenue_total_amount" name="revenue_total_amount" value="<?php echo $row1["revenue_total_amount"];?>" placeholder="Total Value" readonly="">
            </div>
            
          <button id="submitBtn" class="w3-submit w3-card w3-grey w3-round-xlarge w3-button" type="submit" disabled>Update</button>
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