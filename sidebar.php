
<!DOCTYPE html>
<html>
<title>VDC</title>
<link rel = "icon" href = "images/logo.jpg" type = "image/x-icon">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-theme-teal.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    nav a:focus {
    outline: none; /* Removes the default focus outline */
    background-color: #f0f0f0; /* Add a background color or style to highlight */
    color: #333; /* Optional, change text color */
}
#side {
      padding: 0 8px;
  }
  /* The background overlay */
#loader-overlay {
    position: fixed;
    display: none; /* Hidden by default */
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255,255,255,0.7);
    z-index: 9999;
    cursor: wait;
}

/* The actual spinner */
.spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 50px;
    height: 50px;
    margin: -25px 0 0 -25px;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #4CAF50; /* Match your Green theme */
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<body>
<nav class="w3-sidebar w3-bar-block w3-collapse w3-light-grey w3-card somelink w3-small"
     style="z-index:13;width:200px;" id="mySidebar">

<a class="w3-bar-item w3-button w3-border-bottom w3-large w3-mobile w3-center" href="dashboard">
  <img class="w3-image" src="images/logo.png" width="80">
</a>

<a class="w3-bar-item w3-button w3-hide-large w3-large"
   href="javascript:void(0)" onclick="w3_close()">
   Close <i class="fa fa-remove"></i>
</a>

<a class="w3-bar-item w3-button w3-teal" id="wdashboard" href="dashboard">
  <i class="fa fa-home"></i>
  Welcome <?= explode('@', $_SESSION['uname'])[0]; ?>
</a>

<a class="w3-bar-item w3-button w3-teal" id="dashboard" href="dashboard">
  <i class="fa fa-dashboard"></i>
  <?php echo ($_SESSION['role_id']==6 || $_SESSION['role_id']==7) ? 'Admin ' : 'Clinic '; ?>
  Dashboard
</a>

<?php if($_SESSION['role_id']==6 || $_SESSION['role_id']==7){ ?>

<a class="w3-bar-item w3-button" id="users" href="users">
  <i class="fa fa-users"></i> Users
</a>

<a class="w3-bar-item w3-button" id="employees" href="employees">
  <i class="fa fa-id-badge"></i> Employees
</a>

<a class="w3-bar-item w3-button" id="clinics" href="clinics">
  <i class="fa fa-hospital-o"></i> Clinics
</a>

<!--<a class="w3-bar-item w3-button" id="admin_patientTrends" href="admin_patientTrends">
  <i class="fa fa-bar-chart"></i> Admin Procedures Summary
</a>

<a class="w3-bar-item w3-button" id="admin_revenueGeneration" href="admin_revenueGeneration">
  <i class="fa fa-line-chart"></i> Admin Revenue Trend
</a>

<a class="w3-bar-item w3-button" id="admin_deposits" href="admin_deposits">
  <i class="fa fa-bank"></i> Admin Deposits
</a>

<a class="w3-bar-item w3-button" id="admin_upirecords" href="admin_upirecords">
  <i class="fa fa-credit-card"></i> Admin UPI Records
</a>

<a class="w3-bar-item w3-button" id="admin_expenditure" href="admin_expenditure">
  <i class="fa fa-money"></i> Admin Expenditure
</a>-->

<a class="w3-bar-item w3-button" id="reports" href="reports">
  <i class="fa fa-file-text-o"></i> Reports
</a>    
<?php } ?>

<a class="w3-bar-item w3-button" id="patientTrends" href="patientTrends">
  <i class="fa fa-bar-chart"></i> Procedures Summary
</a>

<a class="w3-bar-item w3-button" id="revenueGeneration" href="revenueGeneration">
  <i class="fa fa-line-chart"></i> Revenue Generation
</a>

<a class="w3-bar-item w3-button" id="deposits" href="deposits">
  <i class="fa fa-university"></i> Deposits
</a>

<a class="w3-bar-item w3-button" id="upirecords" href="upirecords">
  <i class="fa fa-mobile"></i> UPI Records
</a>

<a class="w3-bar-item w3-button" id="expenditure" href="expenditure">
    <i class="fa fa-shopping-cart"></i> Expenditure
</a>
<a class="w3-bar-item w3-button" id="specialityRecords" href="specialityRecords.php">
    <i class="fa fa-user-md"></i> Specialists
</a>

<a class="w3-bar-item w3-button" id="service_requests" href="service_requests">
    <i class="fa fa-wrench"></i> Service Requests
</a>
<a class="w3-bar-item w3-button w3-teal" href="logout.php">
  <i class="fa fa-sign-out"></i> Logout
</a>

</nav>

<div id="myTop" class="w3-container  w3-theme w3-large">
        <p><i class="fa fa-bars w3-button w3-teal w3-hide-large w3-xlarge" onclick="w3_open()"></i>
        <span id="myIntro" class="w3-hide w3-hide-large">VDC</span></p>
</div>
<div id="loader-overlay">
    <div class="spinner"></div>
</div>    
<script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get all the navigation links
            const navLinks = document.querySelectorAll('nav a');

            // Get the current path

            const currentPath = window.location.pathname;
            let actualPath=currentPath.split("/")[2];  //change it to 1 in prod
            console.log(currentPath);
            console.log(actualPath);
            // Loop through the links and compare with the current path
            navLinks.forEach(function(link) {
                // Remove any existing active class and focus from all links
                link.classList.remove('active');
                link.blur();  // Remove focus from any previously focused link

                // If the link's href matches the current path, add 'active' class and focus it
                if (link.getAttribute('href').toLowerCase().match(actualPath.toLowerCase())) {
                    let element=document.getElementById(actualPath);
                    element.style.color="yellow !important";
                    element.style.fontWeight="bold";
                    element.style.textDecoration="underline";
                }
            });
        });

    
    function w3_open() {
      document.getElementById("mySidebar").style.display = "block";
      document.getElementById("myOverlay").style.display = "block";
    }

    function w3_close() {
      document.getElementById("mySidebar").style.display = "none";
      document.getElementById("myOverlay").style.display = "none";
    }

    // Change style of top container on scroll
    window.onscroll = function() {myFunction()};
    function myFunction() {
      if (document.body.scrollTop > 80 || document.documentElement.scrollTop > 80) {
        document.getElementById("myTop").classList.add("w3-card-4", "w3-animate-opacity");
        document.getElementById("myIntro").classList.add("w3-show-inline-block");
      } else {
        document.getElementById("myIntro").classList.remove("w3-show-inline-block");
        document.getElementById("myTop").classList.remove("w3-card-4", "w3-animate-opacity");
      }
    }

    // Accordions
    function myAccordion(id) {
      var x = document.getElementById(id);
      if (x.className.indexOf("w3-show") == -1) {
        x.className += " w3-show";
        x.previousElementSibling.className += " w3-theme";
      } else { 
        x.className = x.className.replace("w3-show", "");
        x.previousElementSibling.className = 
        x.previousElementSibling.className.replace(" w3-theme", "");
      }
    }
    
    $(function () {
        $(".somelink a").click(function (e) {
            // Add 'active' class to the clicked link and remove 'active' from others
            $(".somelink a").removeClass("active"); // Remove 'active' from all links
            $(this).addClass("active"); // Add 'active' to the clicked link

            // Focus the clicked link
            $(this).focus();
        });
    });
    
    function showLoader() {
    document.getElementById("loader-overlay").style.display = "block";
    }

    function hideLoader() {
        document.getElementById("loader-overlay").style.display = "none";
    }
    
</script>    
<?php
  
function moneyFormatIndia($num){  
    $explrestunits = "" ;  
    $num=floor($num);
    if(strlen($num)>3){  
        $lastthree = substr($num, strlen($num)-3, strlen($num));  
        $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits  
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.  
        $expunit = str_split($restunits, 2);  
        for($i=0; $i < sizeof($expunit);  $i++){  
            // creates each of the 2's group and adds a comma to the end  
            if($i==0)  
            {  
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer  
            }else{  
                $explrestunits .= $expunit[$i].",";  
            }  
        }  
        $thecash = $explrestunits.$lastthree;  
    } else {  
        $thecash = $num;  
    }  
    return $thecash; // writes the final format where $currency is the currency symbol.  
}  
?>
