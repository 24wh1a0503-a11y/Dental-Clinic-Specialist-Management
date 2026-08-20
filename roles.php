<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<?php require './sidebar.php'; ?>
<div class="w3-mobile w3-container" style="margin-left:200px;">
    <button onclick="document.getElementById('id01').style.display='block'" class="w3-btn w3-green w3-round-xlarge">New?</button>
    
</div>
<br>

<div class="w3-container w3-main" style="margin-left:200px;">
  <div class="w3-container w3-center"> <h4>Roles</h4></div>

  <table class="w3-table-all w3-hoverable w3-card">
    <thead>
      <tr class="w3-mobile w3-orange">
        <th>Role ID</th>
        <th>Role Name</th>
        <th></th>
        
      </tr>
    </thead>
    
    <?php include 'dbcon.php';?>		

<?php  
    error_reporting(0);

    $sql = "SELECT role_id, role_name from role";
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
?>        
        <tr class="w3-mobile">
            <td><?php echo $row["role_id"] ;?></td>
            <td><?php echo $row["role_name"] ;?></td>
            <td><a class="w3-button w3-text-red" href="deleteRole.php?id=<?php echo $row["role_id"]*78;?>" onclick="return confirm('Are you sure you want to delete this data?');"><i class='fa fa-trash'></i></a></td> 
       </tr>
<?php
    }
    mysqli_close($conn);

?>
    
   
  </table>
</div>

<div id="id01" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-animate-zoom w3-round-xlarge" style="max-width:450px">
  
      <div class="w3-center"><br>
        <span onclick="document.getElementById('id01').style.display='none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
      </div>

        <form class="w3-container" action="addRoleProcess.php" method="post">
        <div class="w3-section">
          <label><b>Role Id</b></label>
          <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" type="text" placeholder="Enter Role Id" name="role_id" required>
          <label><b>Role Name</b></label>
          <input class="w3-input w3-border w3-margin-bottom w3-round-xlarge" type="text" placeholder="Enter Role Name" name="role_name" required>
         
          <button class="w3-button w3-block w3-green w3-section w3-padding w3-round-xlarge" type="submit">Add</button>
        </div>
      

      <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
        <button onclick="document.getElementById('id01').style.display='none'" type="button" class="w3-button w3-red w3-round-xlarge">Cancel</button>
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
    echo header("Location:index.php");
}
?>