<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>

<style>
table {
  width: 100%;
  border-collapse: collapse;
}

table, td, th {
  border: 1px solid black;
  padding: 5px;
}

th {text-align: left;}
</style>
<script>
    var request=new XMLHttpRequest();  
  function searchFileInfo(){  
    var name=document.registryForm.fileSearch.value;  
    var url="getInwardFile.php?fileNumber="+name+"&key=afileSearch";  

    try{  
      request.onreadystatechange=function(){  
          if(request.readyState==4){  
              var val=request.responseText;  
              document.getElementById('txtHint').innerHTML=val;  
          }  
      }//end of function  
      request.open("GET",url,true);  
      request.send();  
    }catch(e){alert("Unable to connect to server");}  
  }  
  
  var request1=new XMLHttpRequest(); 
  function searchVillageInfo(){  
    var name=document.registryForm.villageSearch.value;  
    var url="getInwardFile.php?village="+name+"&key=villageSearch";  

    try{  
      request1.onreadystatechange=function(){  
          if(request1.readyState==4){  
              var val=request1.responseText;  
              document.getElementById('txtHint').innerHTML=val;  
          }  
      }//end of function  
      request1.open("GET",url,true);  
      request1.send();  
    }catch(e){alert("Unable to connect to server");}  
  } 
  
  
    function showFile(str,person) {
      if (str=="") {
        var str=document.registryForm.dateFilter.value;  
        document.getElementById("txtHint").innerHTML="";
        return;
      }
     
      var xmlhttp=new XMLHttpRequest();
      xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {
          document.getElementById("txtHint").innerHTML=this.responseText;
        }
      }
      xmlhttp.open("GET","getInwardFile.php?date="+str+"&key="+person,true);
      xmlhttp.send();
    }
    

</script>    
<?php require './sidebar.php'; ?>
<div class="w3-main w3-mobile w3-container" style="margin-left:200px;">
    <br>
    <form name="registryForm">
    <input class="w3-input w3-border w3-round-xlarge" style="display: inline-block; width: auto;" type="text"  name="fileSearch" placeholder="Search by OP NUmber"  maxlength="50" onkeyup="searchFileInfo()">
    
    <input class="w3-input w3-border w3-round-xlarge" style="display: inline-block; width: auto;" type="text"  name="villageSearch" placeholder="Search by Village"  maxlength="50" onkeyup="searchVillageInfo()">
    <input class="w3-input w3-border w3-round-xlarge" style="display: inline-block; width: auto;" type="date"  name="dateFilter" placeholder="Search by Date" onchange='showFile(this.value,"date")'>
    
    <a class=" w3-button w3-green w3-round-xlarge" style="display: inline-block; width: auto;" href="inwardRegister.php"> New?</a>
    
    </form>
</div>

<div id="txtHint" class="w3-container w3-main  w3-responsive" style="margin-left:200px; ">
    <div class="w3-container w3-center" style="padding: 0"> <h4>Patient Inward Registry</h4>(last two days data)</div>

  <table class="w3-table-all w3-hoverable w3-card">
    <thead>
      <tr class="w3-mobile w3-orange">
        
        <th >SNo</th>
        <th >OP Number</th>
        <th >Patient Name</th>
        <th >Inward Date</th>
        <th >Age</th>
        <th >Amount</th>
        <th >Cluster</th>
      </tr>
    </thead>
    
    <?php include 'dbcon.php';?>		

<?php  
    error_reporting(0);

    //$sql = "SELECT ir.fileNumber, ir.customer_name, ir.property_type, ir.file_status, ir.datasheet, count(*) files from inward_register ir,inward_file_attachments ifa where ir.fileNumber=ifa.fileNumber group by ifa.fileNumber";
    $sql = "SELECT ir.op_number, ir.patient_name, ir.inward_date, ir.age, ir.amount,ir.cluster  from patient_details ir  where STR_TO_DATE(inward_date, '%d/%m/%Y') > DATE_SUB(CURDATE(), INTERVAL 10 DAY) AND STR_TO_DATE(inward_date, '%d/%m/%Y') <= CURDATE() order by inward_date desc";
    $result = mysqli_query($conn, $sql);
    $count=0;
    while($row = mysqli_fetch_assoc($result)) {
        $count++;
?>        
        <tr class="w3-mobile">
            <td><?php echo $count ;?></td>
            <td><form action="regView" method="post">
                    <button class="w3-text-blue w3-button" style="border: none; padding: 0; background: none"  value="<?php echo $row["op_number"] ;?>"
                            name="op_number"><?php echo $row["op_number"] ;?> </button></form>
            </td>
            <td> <?php echo $row["patient_name"] ;?></td>
            <td><?php echo $row["inward_date"] ;?></td>
            <td><?php echo $row["age"] ;?></td>
            <td><?php echo $row["amount"] ;?></td>
            <td><?php echo $row["cluster"] ;?></td>
              
       </tr>
<?php
    }
   //  echo "ERROR: Could not execute query: $sql. " . mysqli_error($conn);
                 
    mysqli_close($conn);

?>
    
   
  </table>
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