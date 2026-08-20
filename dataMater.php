<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<?php require './sidebar.php'; ?>

<br>

<div class="w3-container w3-main" style="margin-left:200px;">
    <div class="w3-container w3-center w3-green">
            <h4>Data Master</h4>
    </div>
    
    <div class="w3-half w3-mobile"><a href="https://dpms.ghmc.telangana.gov.in/AutoDCR.Common2/CitizenSearch/publicsearch.aspx?dec=19CAw/O45aagMHpeiihMOhyP3sw2BkJcIt7kwU0/JYbnV7TKOV5I8Kd8YE6ocrbpzLDOPlCUnIIZiHwKZwNYdto6suIHu+NoH4PKhm/7AEfsoYQkFTdmo3qE7gCsB0Ux8z7wokRlKuYjex7KKklm7g==&dgst=pYuoSeMW6TuRjKcGWhjBXw" target='_blank' class='w3-text-blue w3-button'>GHMC public search</a>  <br></div>
      
    <div class="w3-half w3-mobile"><a href="https://dpms.hmda.gov.in/AutoDCR.Common2/CitizenSearch/publicsearch.aspx" target='_blank' class='w3-text-blue w3-button'>HMDA public search</a> <br></div>
      
    <div class="w3-half w3-mobile"><a href="http://13.234.218.27/AutoDCR.Common2/CitizenSearch/publicsearch.aspx?sName=TSbPASS&edFlag=0&iVal=1&iRowCount=100" target='_blank' class='w3-text-blue w3-button'>TS-bPASS public search - Single window</a> <br></div>
      
    
    <div class="w3-half w3-mobile"><a href="https://tsbpass.telangana.gov.in/application-tracker" target='_blank' class='w3-text-blue w3-button'>TS-bPASS application search</a> <br></div>
    
    <div class="w3-half w3-mobile"><a href="https://ghmc1.ghmc.gov.in/LRS/Lrs_Status_Ctzn.aspx" target='_blank' class='w3-text-blue w3-button'>GHMC - LRS status</a> <br></div>
  
    <div class="w3-half w3-mobile"><a href="https://lrsbrs.hmda.gov.in/hmdaLMS/login?tid=0.18164300363558117" target='_blank' class='w3-text-blue w3-button'>HMDA - LRS status</a> <br></div>
  
    <div class="w3-half w3-mobile"><a href="https://cdma.cgg.gov.in/cdma_arbs/CDMA_PG/PTMenu" target='_blank' class='w3-text-blue w3-button'>GHMC - CDMA property tax receipts</a> <br></div>
 
    <div class="w3-half w3-mobile"><a href="https://www.ghmc.gov.in/Search.aspx" target='_blank' class='w3-text-blue w3-button'>GHMC - Property tax search</a> <br></div>
  
    <div class="w3-half w3-mobile"><a href="https://registration.telangana.gov.in/EncumbranceSearch.htm#!" target='_blank' class='w3-text-blue w3-button'>TS - IGRS - Encumbrance certificate</a> <br></div>
  
   <div class="w3-half w3-mobile"><a href="https://registration.telangana.gov.in/openProhibitedProperties.htm" target='_blank' class='w3-text-blue w3-button'>TS - IGRS - Prohibited properties</a> <br></div>
   
   <div class="w3-half w3-mobile"><a href="https://registration.telangana.gov.in/UnitRateMV/getDistrictList.htm" target='_blank' class='w3-text-blue w3-button'>TS - IGRS - Market value search (Land / Apartment)</a> <br></div>
  
   <div class="w3-half w3-mobile"><a href="https://bhuvan-app1.nrsc.gov.in/bhuvan2d2.0/" target='_blank' class='w3-text-blue w3-button'>Bhuvan 2nd search</a> <br></div>
  
   <div class="w3-half w3-mobile"><a href="https://dharani.telangana.gov.in/gis/" target='_blank' class='w3-text-blue w3-button'>Dharani gis</a> <br></div>
   
   <div class="w3-half w3-mobile"><a href="https://dharani.telangana.gov.in/knowLandStatus" target='_blank' class='w3-text-blue w3-button'>Dharani Land Status</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://dharani.telangana.gov.in/prohibitedPropertySearchAgri" target='_blank' class='w3-text-blue w3-button'>Dharani Prohibited</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://www.99acres.com/" target='_blank' class='w3-text-blue w3-button'>99 Acres</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://www.magicbricks.com/" target='_blank' class='w3-text-blue w3-button'>Magicbricks</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://housing.com/" target='_blank' class='w3-text-blue w3-button'>Housing</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://www.squareyards.com/" target='_blank' class='w3-text-blue w3-button'>Squareyards</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://www.commonfloor.com/" target='_blank' class='w3-text-blue w3-button'>Commonfloor</a> <br></div>

   <div class="w3-half w3-mobile"><a href="https://www.nobroker.in/" target='_blank' class='w3-text-blue w3-button'>Nobroker</a> <br></div>
   
</div>


<br>

<?php require './footer.php'; ?>




     
</body>
</html> 
<?php
}else{
    echo header("Location:index.php");
}
?>