<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php require './sidebar.php'; ?>
<div class="w3-mobile w3-main w3-container" style="margin-left:200px;">
    <button onclick="document.getElementById('id02').style.display='block'" class="w3-button w3-green w3-round-xlarge">New?</button>

</div>
<br>
<div class="w3-container w3-main w3-responsive" style="margin-left:200px;">

  <div class="w3-container w3-center w3-green"> <h4>Clinics</h4></div>
  <table id="clinicTable" class="w3-table-all w3-hoverable w3-card w3-round-xlarge">
    <thead>
      <tr class="w3-orange w3-mobile">
        <th>S.No</th>
        <th>Clinic Name</th>
        <th>Address</th>
        <th>Incharge</th>
        <th>Nurse</th>
        <th>Clinic Lead</th>
        <th>Contact Number</th>
        <th>Establd</th>
        <th>Closure Date</th>
        <th>Google Coordinates</th>
        <th>Rent</th>
        <th>Attender</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>

      
      <tr class="w3-mobile">
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(0,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(1,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(2,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(3,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(4,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(5,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(6,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(7,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(8,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge"  onkeyup="filterTable(9,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(10,this.value)" placeholder="Filter"></th>
            <th><input type="text" class="w3-input w3-border  w3-round-xxlarge" onkeyup="filterTable(11,this.value)" placeholder="Filter"></th>
        <th></th>
        <th></th>
      </tr>
    </thead>
    <?php include 'dbcon.php';?>		

<?php  
    error_reporting(0);

    $sql = "SELECT * from cluster order by cluster_id";
    $result = mysqli_query($conn, $sql);
    $count=0;
    while($row = mysqli_fetch_assoc($result)) {
        $cluster_id=$row["cluster_id"];
?>        
        <tr class="w3-mobile">
            <td><?php echo  ++$count;?></td>
            <td><?php $cname=$row["cluster_name"]; echo $cname;?></td>
            <td><?php $cbranch=$row["address"]; echo $cbranch; ?></td>
            <td><?php $incharge=$row["incharge"]; echo $incharge; ?></td>
            <td><?php $nurse=$row["nurse"]; echo $nurse; ?></td>
            <td><?php $clinic_lead=$row["clinic_lead"]; echo $clinic_lead; ?></td>
            <td><?php $contact_number=$row["contact_number"]; echo $contact_number; ?></td>
            <td><?php $establishment_date=$row["establishment_date"]; echo $establishment_date; ?></td>
            <td><?php $closure_date=$row["closure_date"]; echo $closure_date; ?></td>
            <td><?php $google_cordinates=$row["google_cordinates"]; echo $google_cordinates; ?></td>
            <td><?php $rent=$row["rent"]; echo $rent; ?></td>
            <td><?php $attender=$row["attender"]; echo $attender; ?></td>
            
<!--            <td><button class="w3-button" onclick="document.getElementById('id03').style.display='block'" value="<?php echo $cluster_id ;?>"
                        name="cluster_id"><i class='fa fa-edit w3-text-blue w3-large'></i></button></td> -->
            <td><button id="btnid" value="<?php $cid=$row["cluster_id"]; echo $cid;?>" onclick="yourFunction('<?php echo $cid;?>','<?php echo $cname;?>','<?php echo $cbranch;?>','<?php echo $incharge;?>','<?php echo $nurse;?>','<?php echo $clinic_lead;?>','<?php echo $contact_number;?>','<?php echo $establishment_date;?>','<?php echo $closure_date;?>','<?php echo $google_cordinates;?>','<?php echo $attender;?>','<?php echo $rent;?>','<?php echo $attender;?>'); document.getElementById('id03').style.display='block'" class="w3-button w3-text-green"><i class='fa fa-edit'></i></button></td> 
            <td><a class="w3-button w3-text-red" href="deleteCreditor.php?cid=<?php echo $row["cluster_id"]*28;?>" onclick="return confirm('Are you sure you want to delete this data?');"><i class='fa fa-trash'></i></a></td> 
            
       </tr>
<?php
    }
    // echo "ERROR: Could not execute query: $sql. " . mysqli_error($conn);
                  
    mysqli_close($conn);

?>
    
   
  </table>
</div>

<div id="id02" class="w3-container w3-modal">
    <div class="w3-modal-content w3-card-4 w3-animate-zoom w3-round-xlarge" style="max-width:700px">
  
      <div class="w3-center"><br>
        <span onclick="document.getElementById('id02').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
      </div>

        <form class="w3-container" action="addClinicProcess.php" method="post">
        <div class="w3-section">
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge" type="text" placeholder="Clinic Name" name="cluster_name" required>
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge" type="date" placeholder="Date of Establishment" name="establishment_date" required>
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge" type="date" placeholder="Date of Closure (IF CLOSED)" name="closure_date">
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge"  type="text" placeholder="Address" name="address" required>
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge" maxlength="10" type="text" placeholder="Contact Number" name="contact_number" required>
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge" maxlength="200" type="text" placeholder="Google Map Location coordinates" name="google_cordinates">
          <input class="w3-half w3-input w3-border w3-margin-bottom w3-round-xlarge" maxlength="50" type="text" placeholder="Rent of Clinic Premises" name="rent" required>
<?php include 'dbcon.php';?>		
<?php  
    error_reporting(0);

    $sql = "SELECT full_name from employee";
    $result = mysqli_query($conn, $sql);
    // Store the entire result set in an array
    $options = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $options[] = $row["full_name"];
    }
    mysqli_close($conn);
?>

    <select class="w3-select w3-half w3-round-xlarge" name="incharge" id="incharge" required>
        <option value="" selected>Select Current Incharge</option>
        <?php foreach ($options as $email): ?>
            <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
        <?php endforeach; ?>
    </select>

    <select class="w3-select w3-half w3-round-xlarge" name="nurse" id="nurse" required>
        <option value=""  selected>Select Current Nurse</option>
        <?php foreach ($options as $email): ?>
            <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
        <?php endforeach; ?>
    </select>

    <select class="w3-select w3-half w3-round-xlarge" name="attender" id="attender" required>
        <option value=""  selected>Select Current Attender</option>
        <?php foreach ($options as $email): ?>
            <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
        <?php endforeach; ?>
    </select>

    <select class="w3-select w3-half w3-round-xlarge" name="clinic_lead" id="clinic_lead" required>
        <option value=""  selected>Select Cluster Lead (if exists)</option>
        <?php foreach ($options as $email): ?>
            <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
        <?php endforeach; ?>
    </select>
          <button class="w3-button w3-block w3-green w3-section w3-padding w3-round-xlarge" type="submit">Add</button>
        </div>
      

      <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
        <button onclick="document.getElementById('id02').style.display='none'" type="button" class="w3-button w3-red w3-round-xlarge">Cancel</button>
      </div>
      </form>      
    </div>
</div>
<div id="id03" class="w3-container w3-modal">
    <div class="w3-modal-content w3-card-4 w3-animate-zoom w3-round-xlarge" style="max-width:700px">
       
 
      <div class="w3-center"><br>
        <span onclick="document.getElementById('id03').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
      </div>

        <form class="w3-container" action="clinicUpdate.php" method="post">
        <?php   
           include 'dbcon.php';	

                $sql = "SELECT full_name from employee";
                $result = mysqli_query($conn, $sql);
                // Store the entire result set in an array
                $options = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $options[] = $row["full_name"];
                }
                mysqli_close($conn);
       
        ?> 
             
            <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" type="hidden" name="cid" id="cid" required>
            <div class="w3-half">
              <label>Address</label> 
              <input class=" w3-input w3-border w3-margin-bottom w3-round-xlarge" type="text" placeholder="Clinic Name" name="clinic_name" id="cname" required>
            </div>

            <div class="w3-half">
                <label>Date of Establishment</label> 
                <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" type="date" placeholder="Date of Establishment" name="establishment_date" id="establishment_date" required>
            </div>
            <div class="w3-half">
                <label>Date of Closure (IF CLOSED)</label>
                <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" type="date" placeholder="Date of Closure (IF CLOSED)" name="closure_date" id="closure_date">
            </div>
            <div class="w3-half">
                <label>Address</label> 
                <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge"  type="text" placeholder="Address" name="address" id="cbranch" required>
            </div>
            <div class="w3-half">
                <label>Contact Number</label> 
                <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" maxlength="12" type="text" placeholder="Contact Number" name="contact_number" id="contact_number" required>
            </div>
            <div class="w3-half">
                <label>Google Map Location coordinates</label> 
                <input class=" w3-input w3-border w3-margin-bottom w3-round-xlarge" maxlength="200" type="text" placeholder="Google Map Location coordinates" name="google_cordinates" id="google_cordinates">
            </div>
            <div class="w3-half">
                <label>Rent of Clinic Premises</label> 
                <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" maxlength="50" type="text" placeholder="Rent of Clinic Premises" name="rent" id="rent" required>
            </div>
            <div class="w3-half">
                <label>Incharge</label> 
                <select class="w3-select w3-round-xlarge" name="incharge" id="incharge_1" required>
                    <?php foreach ($options as $email): ?>
                        <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="w3-half">
                <label>Nurse</label> 
                <select class="w3-select  w3-round-xlarge" name="nurse" id="nurse_1" required>
                    <?php foreach ($options as $email): ?>
                        <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>    
            <div class="w3-half">
                <label>Attender</label> 
                <select class="w3-select w3-round-xlarge" name="attender" id="attender_1" required>
                    <?php foreach ($options as $email): ?>
                        <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="w3-half">
                <label>Clinic Lead</label> 
                <select class="w3-select w3-round-xlarge" name="clinic_lead" id="clinic_lead_1" required>
                    <?php foreach ($options as $email): ?>
                        <option value="<?php echo $email; ?>"><?php echo $email; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>    
          <button class="w3-button w3-block w3-green w3-section w3-padding w3-round-xlarge" type="submit">Update</button>
      

      <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
        <button onclick="document.getElementById('id03').style.display='none'" type="button" class="w3-button w3-red w3-round-xlarge">Cancel</button>
      </div>
<script type="text/javascript">
    
  function yourFunction(cid, cname, cbranch, incharge, nurse, clinic_lead, contact_number, establishment_date, closure_date, google_cordinates, attender, rent) {
    document.getElementById('cid').value = cid;
    document.getElementById('cname').value = cname;
    document.getElementById('cbranch').value = cbranch;
    document.getElementById('contact_number').value = contact_number;
    document.getElementById('google_cordinates').value = google_cordinates;
    document.getElementById('rent').value = rent;

    // Utility to set dropdown value and append if not present
    function setDropdownValue(id, value) {
        let dropdown = document.getElementById(id);
        console.log(dropdown.options);
        if (!value || !dropdown) return;

        let exists = Array.from(dropdown.options).some(opt => opt.value === value);
        console.log(`Exists: ${exists}`);

        if (!exists) {
            let option = document.createElement("option");
            option.value = value;
            option.text = value;
            dropdown.appendChild(option);
        }
        let selectedIndex;
        for(let i=0;i<dropdown.options.length;i++)
            if(dropdown.options[i].value === value)
                selectedIndex = i;
        console.log(selectedIndex, value);
//        dropdown.value = value; 
        dropdown.selectedIndex = selectedIndex;// This selects the option
    }


    setDropdownValue('incharge_1', incharge);
    setDropdownValue('nurse_1', nurse);
    setDropdownValue('attender_1', attender);
    setDropdownValue('clinic_lead_1', clinic_lead);
    document.getElementById('establishment_date').value = establishment_date;
    document.getElementById('closure_date').value = closure_date;
}

</script>
     
      </form>      
    </div>
 </div>

<script>
// JS function to filter by column index and value
function filterTable(col, val) {
  var table = document.getElementById("clinicTable");
  var rows = table.getElementsByTagName("tr");

  val = val.toUpperCase();

  for (var i = 2; i < rows.length; i++) { // start from row 2 (skip header and filter)
    var cell = rows[i].getElementsByTagName("td")[col];
    if (cell) {
      var txt = cell.textContent || cell.innerText;
      rows[i].style.display = (txt.toUpperCase().indexOf(val) > -1 || val == "") ? "" : "none";
    }
  }
}
</script>
<br><br><br><br><br><br>

<?php require './footer.php'; ?>




     
</body>
</html> 
<?php
}else{
    echo header("Location:index.php");
}
?>