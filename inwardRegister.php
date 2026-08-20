<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php require './sidebar.php'; ?>
<script type="text/javascript">
        function check(checkbox,selectField){
            if (checkbox.checked) {
                selectField.disabled = false; // Enable the select field
                selectField.required = true;  // Make the field mandatory
            } else {
                selectField.disabled = true; // Disable the select field
                selectField.required = false; // Remove the mandatory requirement
                selectField.selectedIndex = 0; // Reset to the first option
            }
        }
        function toggleAbrasionField() {
            var checkbox = document.getElementById("abrasion_check");
            var selectField = document.getElementById("abrasion");
            check(checkbox,selectField);
        }
        function toggleCrowdingField() {
            var checkbox = document.getElementById("crowding_check");
            var selectField = document.getElementById("crowding");
            check(checkbox,selectField);
        }
        function toggleClass1Field() {
            var checkbox = document.getElementById("class1_check");
            var selectField = document.getElementById("class1");
            check(checkbox,selectField);
        }
        function toggleAttritionField() {
            var checkbox = document.getElementById("attrition_check");
            var selectField = document.getElementById("attrition");
            check(checkbox,selectField);
        }
        function toggleOpenBiteField() {
            var checkbox = document.getElementById("open_bite_check");
            var selectField = document.getElementById("open_bite");
            check(checkbox,selectField);
        }
        function toggleClass2Field() {
            var checkbox = document.getElementById("class2_check");
            var selectField = document.getElementById("class2");
            check(checkbox,selectField);
        }
        function toggleErosionField() {
            var checkbox = document.getElementById("erosion_check");
            var selectField = document.getElementById("erosion");
            check(checkbox,selectField);
        }
        function toggleSpacingsField() {
            var checkbox = document.getElementById("spacings_check");
            var selectField = document.getElementById("spacings");
            check(checkbox,selectField);
        }
        function toggleClass3Field() {
            var checkbox = document.getElementById("class3_check");
            var selectField = document.getElementById("class3");
            check(checkbox,selectField);
        }
        

</script>

<div class="w3-main w3-container" style="margin-left:200px;">
    <form  name="myForm" id="myForm" action="inwardProcess.php" method="post">
        <div class="w3-container w3-center w3-yellow">
            <h4>Inward Register</h4>
        </div>
        <div class="w3-container w3-row-padding w3-card">
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>OP Number</label>
                <input class="w3-input" type="text" min="0" name="op_number" id="op_number" required="">
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Patient Name</label>
                <input class="w3-input" type="text" name="patient_name">
            </div>
            
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Age</label>
                <input class="w3-input" type="text" name="age">
            </div>
            <div class="w3-third w3-mobile w3-hover-text-green" >
                <label>Gender</label>
                <input class="w3-input" type="text" name="gender">
            </div>
             
            <div class="w3-third w3-hover-text-green" >
                <label>Address</label>
                <input class="w3-input" type="text"  name="address">
            </div>
            <div class="w3-third w3-hover-text-green" >
                <label>Mobile Number</label>
                <input class="w3-input" type="text"  name="mobile_number">
            </div>
            <div class="w3-third w3-mobile w3-hover-text-green">
                <label for="cluster">Cluster</label>
                <select class="w3-select" name="cluster" id="cluster" required="">
                    <option value="" disabled selected>Select cluster</option>
                   
            <?php include 'dbcon.php';?>		
            <?php  
                error_reporting(0);
                $sql = "SELECT cluster_id,cluster_name,address from cluster order by cluster_id";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)) {
             ?>        
                    <option value='<?php echo $row["cluster_id"];?>'><?php echo $row["cluster_name"] ;?>-<?php echo $row["address"] ;?></option>  						
            <?php
                }
                mysqli_close($conn);

            ?>
                </select>
            </div>
        </div>   
            <br>
            <div class="w3-container w3-row-padding w3-card">
                <div class="w3-center">
                    <label class="w3-text-deep-orange w3-center"><b>Findings</b></label>
                </div>
                <div class="w3-third w3-hover-text-green " >
                    <input class="w3-check" type="checkbox" id="abrasion_check"  name="abrasion_check" onclick="toggleAbrasionField()">
                    <label>Abrasion</label>
                    <select class="w3-select w3-border w3-round-large" name="abrasion" id="abrasion" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="crowding_check"  name="crowding_check" onclick="toggleCrowdingField()">
                    <label>Crowding</label>
                    <select class="w3-select w3-border w3-round-large" name="crowding" id="crowding" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="class1_check"  name="class1_check" onclick="toggleClass1Field()">
                    <label>Class I</label>
                    <select class="w3-select w3-border w3-round-large" name="class1" id="class1" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="attrition_check"  name="attrition_check" onclick="toggleAttritionField()">
                    <label>Attrition</label>
                    <select class="w3-select w3-border w3-round-large" name="attrition" id="attrition" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="open_bite_check"  name="open_bite_check" onclick="toggleOpenBiteField()">
                    <label>Open bite</label>
                    <select class="w3-select w3-border w3-round-large" name="open_bite" id="open_bite" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="class2_check"  name="class2_check" onclick="toggleClass2Field()">
                    <label>Class II</label>
                    <select class="w3-select w3-border w3-round-large" name="class2" id="class2" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="erosion_check"  name="erosion_check" onclick="toggleErosionField()">
                    <label>Erosion</label>
                    <select class="w3-select w3-border w3-round-large" name="erosion" id="erosion" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="spacings_check"  name="spacings_check" onclick="toggleSpacingsField()">
                    <label>Spacings</label>
                    <select class="w3-select w3-border w3-round-large" name="spacings" id="spacings" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
                <div class="w3-third w3-hover-text-green" >
                    <input class="w3-check" type="checkbox" id="class3_check"  name="class3_check" onclick="toggleClass3Field()">
                    <label>Class III</label>
                    <select class="w3-select w3-border w3-round-large" name="class3" id="class3" style="display: inline-block; width: auto;" disabled>
                        <option value="" disabled selected>Select value</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                    </select>
                </div>
            </div>
            <br>
            <div id="treatmentMainContainer " class="w3-row-padding w3-card">
                <div class="w3-center">
                    <label class="w3-text-deep-orange w3-center"><b>Treatment</b></label>
                </div>
                <div id="treatmentContainer">
                
                    <div id="treatment" class="w3-margin w3-padding-16">
                        <div class="w3-quarter w3-hover-text-green" >
                            <select class="w3-select w3-border w3-round-large" name="speciality[]" id="speciality"  style="display: inline-block; width: auto;">
                                <option value="" disabled selected>Speciality</option>
                                <option value="Periodontics">Periodontics</option>
                                <option value="Oral Surgery">Oral Surgery</option>
                                <option value="Endodontics">Endodontics</option>
                            </select>
                        </div>
                        <div class="w3-quarter w3-hover-text-green" >
                            <select class="w3-select w3-border w3-round-large" name="procedure[]" id="procedure" style="display: inline-block; width: auto;">
                                <option value="" disabled selected>Procedure</option>
                                <option value="Scaling">Scaling</option>
                                <option value="Extraction">Extraction</option>
                                <option value="Restoratons">Restoratons</option>
                            </select>
                        </div>

                        <div class="w3-quarter w3-mobile w3-hover-text-green">
                            <select class="w3-select w3-border w3-round-large" name="doneby[]" id="doneby" required="" style="display: inline-block; width: auto;">
                                <option value="" disabled selected>Done By</option>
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
                        <div class="w3-quarter w3-mobile w3-hover-text-green">
                            <span>
                                <input class="w3-input w3-border w3-round-large" type="text" placeholder="Amount"  name="amount[]" style="display: inline-block; width: auto;">
                            </span>
                            <span>
                                <button class="deleteButton w3-text-red w3-large" style="display: inline-block; width: auto;"><i class='fa fa-trash'></i></button>
                            </span>
                        </div>
                    </div>
                </div>
                 <div class=" w3-mobile w3-center w3-hover-text-green">
                    <button class="w3-mobile  w3-text-green w3-large w3-right " type="button" id="repeatButton"><i class='fa fa-plus-square'></i></button>
                </div>
            </div> 
           
            <br>
            <div class="w3-container w3-row-padding w3-card">
                <div class="w3-half w3-mobile w3-hover-text-green" >
                    <label>Bill No</label>
                    <input class="w3-input" type="text" name="bill_number" required="" style="display: inline-block; width: auto;">
                </div>

                <div class="w3-half w3-mobile w3-hover-text-green" >
                    <label>Bill</label>
                    <input class="w3-input" type="text" name="bill" id="bill" style="display: inline-block; width: auto;">
                </div>
                
                <div class="w3-half w3-mobile w3-hover-text-green" >
                    <label>Cash</label>
                    <input class="w3-input" type="text" name="cash" required="" style="display: inline-block; width: auto;">
                </div>

                <div class="w3-half w3-mobile w3-hover-text-green" >
                    <label>UPI</label>
                    <input class="w3-input" type="text" name="upi" id="bill" style="display: inline-block; width: auto;">
                </div>
            </div>
            <br>
            <div class=" w3-mobile w3-center w3-hover-text-green">
                <button class="w3-submit w3-card w3-yellow w3-card w3-round-xlarge" type="submit"><b>Register</b></button>
            </div>
         
    </form>    
</div>

<script type="text/javascript">
    document.getElementById('repeatButton').addEventListener('click', function() {
            
            // Get the first select-container div
      const originalDiv = document.getElementById("treatment");
      console.log("clicked");
      
      // Clone the div (deep clone to include child elements)
      const clonedDiv = originalDiv.cloneNode(true);
      
      const deleteButton = clonedDiv.querySelector(".deleteButton");
        deleteButton.addEventListener("click", function() {
          // Remove the entire select-container div when the delete button is clicked
          clonedDiv.remove();
        });
      // Append the cloned div to the container
      document.getElementById("treatmentContainer").appendChild(clonedDiv);
    });
    
     // Initial delete button functionality for the first div
    document.querySelectorAll(".deleteButton").forEach(button => {
      button.addEventListener("click", function() {
        // Remove the entire select-container div when the delete button is clicked
        button.closest(".select-container").remove();
      });
    });
        
</script>

<br><br><br><br><br><br>
    
<?php require './footer.php'; ?>


     
</body>
</html> 
<?php
}else{
    echo header("Location:index");
}
?>