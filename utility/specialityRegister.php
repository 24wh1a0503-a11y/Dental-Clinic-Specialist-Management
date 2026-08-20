<?php
session_start();

if (!isset($_SESSION["uname"]) || $_SESSION["uname"] == "")
{
    header("Location: ../index");
    exit();
}

include("../dbcon.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$editData = [];
$endoData = [];
$prosData = [];
$oralData = [];
$pedoData = [];
$perioData = [];
$orthoData = [];
$implantData = [];

if(isset($_POST['id']) && isset($_POST['speciality']))
{
    $id = $_POST['id'];
$speciality = trim($_POST['speciality']);

    $tableMap = [
        "Endodontics"   => "endodontics",
        "Implant"       => "implant",
        "Orthodontics"  => "orthodontics",
        "Pedodontics"   => "pedodontics",
        "Periodontics"  => "periodontics",
        "Prosthodontics"=> "prosthodontics",
        "Oral_Surgery"  => "oral_surgery"
    ];

    if(isset($tableMap[$speciality]))
    {
        $table = $tableMap[$speciality];

        $qry = mysqli_query(
            $conn,
            "SELECT * FROM $table WHERE id='$id'"
        );

        if(!$qry)
        {
            die(mysqli_error($conn));
        }

        $editData = mysqli_fetch_assoc($qry);
        switch($speciality)
{
    case "Endodontics":
        $endoData = $editData;
        break;

    case "Prosthodontics":
        $prosData = $editData;
        break;

    case "Oral_Surgery":
        $oralData = $editData;
        break;

    case "Pedodontics":
        $pedoData = $editData;
        break;

    case "Periodontics":
        $perioData = $editData;
        break;

    case "Orthodontics":
        $orthoData = $editData;
        break;

    case "Implant":
        $implantData = $editData;
        break;
}
    }
}

require '../sidebar.php';
?>

<link rel="stylesheet"
href="https://www.w3schools.com/w3css/4/w3.css">

<div class="w3-main w3-container" style="margin-left:200px;">

<style>

body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.main-box{
    width:100%;
    margin:auto;
    margin-top:20px;
    margin-bottom:40px;
}

.header-box{
    background:#4CAF50;
    color:white;
    text-align:center;
    padding:22px;
    font-size:36px;
    border-radius:14px;
    margin-bottom:22px;
    font-weight:600;
}

.accordion{
    width:100%;
    border:none;
    outline:none;
    text-align:left;
    padding:18px 22px;
    font-size:22px;
    cursor:pointer;
    margin-top:14px;
    font-weight:600;
    border-radius:12px;
}

.content{
    display:none;
    background:white;
    padding:24px;
    border-radius:0 0 12px 12px;
    margin-bottom:14px;
    border:1px solid #e5e5e5;
}

label{
    font-weight:600;
    margin-bottom:6px;
    display:block;
    font-size:15px;
}

.w3-row-padding{
    margin-bottom:10px;
}

.w3-input,
.w3-select,
textarea{
    border-radius:10px;
    border:1px solid #d9d9d9;
    padding:11px 14px;
    background:#fafafa;
    font-size:14px;
    width:100%;
}

.w3-input:focus,
.w3-select:focus,
textarea:focus{
    outline:none;
    border:1px solid #4CAF50;
    background:white;
}

textarea{
    min-height:90px;
    resize:vertical;
}

input[type="file"]{
    padding:8px;
    background:#fafafa;
}

.submit-container{
    display:flex;
    justify-content:flex-end;
    margin-top:20px;
}

.submit-btn{
    background:#bdbdbd;
    color:black;
    border:none;
    padding:10px 24px;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
    font-size:15px;
    font-weight:600;
}

.submit-btn:hover{
    background:#4CAF50;
    color:white;
}

.endo{background:#f7f3c6;}
.pros{background:#f8d9df;}
.oral{background:#d9f1f3;}
.pedo{background:#d8f0d2;}
.perio{background:#f8ecc2;}
.ortho{background:#ead9f8;}
.implant{background:#d7e7ff;}

</style>

<div class="main-box">
<div class="header-box">
Dental Specialities
</div>


<!-- ================= ENDODONTICS ================= -->

<button type="button" class="accordion endo">
Endodontics
</button>
<div class="content">
<form action="saveEndodontics.php"
      method="POST"
      enctype="multipart/form-data">
<input type="hidden"
       name="id"
       value="<?php echo $endoData['id'] ?? ''; ?>">
<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="endo_date"
       class="w3-input"
       max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $endoData['date'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Category</label>
<select name="endo_category" class="w3-select">

<option value="">Select Category</option>

<option value="Staff"
<?php if(($endoData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($endoData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($endoData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>

</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="endo_doctor"
       class="w3-input"
       value="<?php echo $endoData['doctor_name'] ?? ''; ?>"></div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="endo_op"
       class="w3-input"
       value="<?php echo $endoData['op_number'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="endo_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $endoData['treatment_done'] ?? ''; ?></textarea></div>

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="endo_income"
       class="w3-input"
       value="<?php echo $endoData['income'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-third">
<label>Obtns</label>
<input type="number"
       name="endo_obtns"
       class="w3-input"
       value="<?php echo $endoData['obtns'] ?? ''; ?>"></div>

<div class="w3-third">
<label>Posts</label>
<input type="number"
       name="endo_posts"
       class="w3-input"
       value="<?php echo $endoData['posts'] ?? ''; ?>"></div>

<div class="w3-third">
<label>Re-RCT</label>
<input type="number"
       name="endo_rerct"
       class="w3-input"
       value="<?php echo $endoData['re_rct'] ?? ''; ?>"></div>

</div>
<div class="w3-row-padding">

<div class="w3-quarter">
<label>Tooth Preparation</label>
<input type="number"
       name="endo_toothprep"
       class="w3-input"
       value="<?php echo $endoData['tooth_preparation'] ?? ''; ?>">
</div>

<div class="w3-quarter">
<label>Crown Cementation</label>
<input type="number"
       name="endo_crowncement"
       class="w3-input"
       value="<?php echo $endoData['crown_cementation'] ?? ''; ?>">
</div>

<div class="w3-quarter">
<label>Apexification</label>
<input type="number"
       name="endo_apexification"
       class="w3-input"
       value="<?php echo $endoData['apexification'] ?? ''; ?>">
</div>

<div class="w3-quarter">
<label>Periapical Surgery</label>
<input type="number"
       name="endo_periapical"
       class="w3-input"
       value="<?php echo $endoData['periapical_surgery'] ?? ''; ?>">
</div>

</div>

<div class="w3-row-padding">
<!--
<div class="w3-half">
<label>Pre & Post Op Images</label>
<input type="file" name="endo_images" class="w3-input">
</div>
-->
<div class="w3-half">
<label>Pre & Post OP Images</label>

<select name="endo_images_status" class="w3-select">

<option value="Pending"
<?php if(($endoData['pre_post_op_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($endoData['pre_post_op_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>

</div>

<div class="w3-half">
<label>HQ Quality Check</label>

<select name="endo_admin" class="w3-select">

<option value="Pending"
<?php if(($endoData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Approved"
<?php if(($endoData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>
Approved
</option>

<option value="Query"
<?php if(($endoData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>
Query
</option>

<option value="Need Follow Up"
<?php if(($endoData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>
Need Follow Up
</option>

</select>
</div>
</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_endo">
    Save Endodontics
</button>
</div>

</form>

</div>
<!-- ================= PROSTHODONTICS ================= -->

<button type="button" class="accordion pros">
Prosthodontics
</button>

<div class="content">
<form action="saveProsthodontics.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $prosData['id'] ?? ''; ?>">
<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="pros_date"
       class="w3-input"
        max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $prosData['date'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Category</label>
<select name="pros_category" class="w3-select">
<option value="">Select Category</option>

<option value="Staff"
<?php if(($prosData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($prosData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($prosData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>
</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="pros_doctor"
       class="w3-input"
       value="<?php echo $prosData['doctor_name'] ?? ''; ?>"></div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="pros_op"
       class="w3-input"
       value="<?php echo $prosData['op_number'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="pros_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $prosData['treatment_done'] ?? ''; ?></textarea></div>
</div>

<div class="w3-row-padding">

<div class="w3-quarter">
<label>No of Tooth Preparations</label>
<input type="number"
       name="pros_toothprep"
       class="w3-input"
       value="<?php echo $prosData['tooth_preparations'] ?? ''; ?>">
</div>

<div class="w3-quarter">
<label>No of Crown Cementations</label>
<input type="number"
       name="pros_crowncement"
       class="w3-input"
       value="<?php echo $prosData['crown_cementations'] ?? ''; ?>">
</div>

<div class="w3-quarter">
<label>No of FPD Preparations</label>
<input type="number"
       name="pros_fpdprep"
       class="w3-input"
       value="<?php echo $prosData['fpd_preparations'] ?? ''; ?>">
</div>

<div class="w3-quarter">
<label>No of FPD Cementations</label>
<input type="number"
       name="pros_fpdcement"
       class="w3-input"
       value="<?php echo $prosData['fpd_cementations'] ?? ''; ?>">
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="pros_income"
       class="w3-input"
       value="<?php echo $prosData['income'] ?? ''; ?>"></div>

<!--
<div class="w3-half">
<label>Clinical Images</label>
<input type="file" name="pros_images" class="w3-input">
</div>
    -->
<div class="w3-half">
<label>Pre & Post OP Images</label>

<select name="pros_images_status" class="w3-select">

<option value="Pending"
<?php if(($prosData['pre_post_op_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($prosData['pre_post_op_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>

</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>HQ Quality Check</label>

<select name="pros_admin" class="w3-select">

<option value="Pending" <?php if(($prosData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>Pending</option>

<option value="Approved" <?php if(($prosData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>Approved</option>

<option value="Query" <?php if(($prosData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>Query</option>

<option value="Need Follow Up" <?php if(($prosData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>Need Follow Up</option>

</select>
</div>

</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_pros">
    Save Prosthodontics
</button>
</div>

</form>

</div>

<!-- ================= ORAL SURGERY ================= -->

<button type="button" class="accordion oral">
Oral Surgery
</button>

<div class="content">

<form action="saveOralSurgery.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $oralData['id'] ?? ''; ?>">

<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="oral_date"
       class="w3-input"
       max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $oralData['date'] ?? ''; ?>">
</div>

<div class="w3-half">
<label>Category</label>
<select name="oral_category" class="w3-select">

<option value="">Select Category</option>

<option value="Staff"
<?php if(($oralData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($oralData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($oralData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>

</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="oral_doctor"
       class="w3-input"
       value="<?php echo $oralData['doctor_name'] ?? ''; ?>">
</div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="oral_op"
       class="w3-input"
       value="<?php echo $oralData['op_number'] ?? ''; ?>">
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="oral_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $oralData['treatment_done'] ?? ''; ?></textarea>
</div>

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="oral_income"
       class="w3-input"
       value="<?php echo $oralData['income'] ?? ''; ?>">
</div>

</div>

<div class="w3-row-padding">

<div class="w3-third">
<label>Extraction</label>
<input type="number"
       name="oral_extraction"
       class="w3-input"
       value="<?php echo $oralData['extraction'] ?? ''; ?>">
</div>

<div class="w3-third">
<label>Impaction</label>
<input type="number"
       name="oral_impaction"
       class="w3-input"
       value="<?php echo $oralData['impaction'] ?? ''; ?>">
</div>

<div class="w3-third">
<label>Alveoplasty</label>
<input type="number"
       name="oral_alveoplasty"
       class="w3-input"
       value="<?php echo $oralData['alveoplasty'] ?? ''; ?>">
</div>

</div>
<div class="w3-row-padding">

<div class="w3-third">
<label>Transelveolar Extraction</label>
<input type="number"
       name="oral_transelveolar_extraction"
       class="w3-input"
       value="<?php echo $oralData['transelveolar_extraction'] ?? ''; ?>">
</div>

<!--

<div class="w3-third">

<label>Clinical Images</label>

<input type="file"

       name="oral_images"

       class="w3-input">

</div>

-->

<div class="w3-third">
<label>Pre & Post OP Images</label>

<select name="oral_images_status" class="w3-select">

<option value="Pending"
<?php if(($oralData['clinical_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($oralData['clinical_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>
</div>

<div class="w3-third">
<label>HQ Quality Check</label>

<select name="oral_admin" class="w3-select">

<option value="Pending" <?php if(($oralData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>Pending</option>

<option value="Approved" <?php if(($oralData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>Approved</option>

<option value="Query" <?php if(($oralData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>Query</option>

<option value="Need Follow Up" <?php if(($oralData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>Need Follow Up</option>

</select>
</div>

</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_oral">
    Save Oral Surgery
</button>
</div>

</form>

</div>


<!-- ================= PEDODONTICS ================= -->

<button type="button" class="accordion pedo">
Pedodontics
</button>

<div class="content">
<form action="savePedodontics.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $pedoData['id'] ?? ''; ?>">
<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="pedo_date"
       class="w3-input"
       max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $pedoData['date'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Category</label>
<select name="pedo_category" class="w3-select">

<option value="">Select Category</option>

<option value="Staff"
<?php if(($pedoData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($pedoData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($pedoData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>

</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="pedo_doctor"
       class="w3-input"
       value="<?php echo $pedoData['doctor_name'] ?? ''; ?>"></div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="pedo_op"
       class="w3-input"
       value="<?php echo $pedoData['op_number'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="pedo_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $pedoData['treatment_done'] ?? ''; ?></textarea></div>

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="pedo_income"
       class="w3-input"
       value="<?php echo $pedoData['income'] ?? ''; ?>">
</div>
</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Obturations</label>
<input type="number"
       name="pedo_obturations"
       class="w3-input"
       value="<?php echo $pedoData['obturations'] ?? ''; ?>"></div>
<!--
<div class="w3-half">
<label>Clinical Images</label>
<input type="file" name="pedo_images" class="w3-input">
</div>
    -->
<div class="w3-half">
<label>Pre & Post OP Images</label>

<select name="pedo_images_status" class="w3-select">

<option value="Pending"
<?php if(($pedoData['pre_post_op_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($pedoData['pre_post_op_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>

</div>
</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>HQ Quality Check</label>

<select name="pedo_admin" class="w3-select">

<option value="Pending" <?php if(($pedoData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>Pending</option>

<option value="Approved" <?php if(($pedoData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>Approved</option>

<option value="Query" <?php if(($pedoData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>Query</option>

<option value="Need Follow Up" <?php if(($pedoData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>Need Follow Up</option>

</select>
</div>

</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_pedo">
    Save Pedodontics
</button>
</div>

</form>

</div>

<!-- ================= PERIODONTICS ================= -->

<button type="button" class="accordion perio">
Periodontics
</button>

<div class="content">
<form action="savePeriodontics.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $perioData['id'] ?? ''; ?>">
<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="perio_date"
       class="w3-input"
       max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $perioData['date'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Category</label>
<select name="perio_category" class="w3-select">

<option value="">Select Category</option>

<option value="Staff"
<?php if(($perioData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($perioData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($perioData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>

</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="perio_doctor"
       class="w3-input"
       value="<?php echo $perioData['doctor_name'] ?? ''; ?>"></div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="perio_op"
       class="w3-input"
       value="<?php echo $perioData['op_number'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="perio_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $perioData['treatment_done'] ?? ''; ?></textarea></div>

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="perio_income"
       class="w3-input"
       value="<?php echo $perioData['income'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">
<!--
<div class="w3-half">
<label>Clinical Images</label>
<input type="file" name="perio_images" class="w3-input">
</div>
-->
<div class="w3-half">
<label>Pre & Post OP Images</label>

<select name="perio_images_status" class="w3-select">

<option value="Pending"
<?php if(($perioData['pre_post_op_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($perioData['pre_post_op_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>

</div>
<div class="w3-half">
<label>HQ Quality Check</label>

<select name="perio_admin" class="w3-select">

<option value="Pending" <?php if(($perioData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>Pending</option>

<option value="Approved" <?php if(($perioData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>Approved</option>

<option value="Query" <?php if(($perioData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>Query</option>

<option value="Need Follow Up" <?php if(($perioData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>Need Follow Up</option>

</select>
</div>

</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_perio">
    Save Periodontics
</button>
</div>

</form>

</div>

<!-- ================= ORTHODONTICS ================= -->

<button type="button" class="accordion ortho">
Orthodontics
</button>

<div class="content">
<form action="saveOrthodontics.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $orthoData['id'] ?? ''; ?>">
<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="ortho_date"
       class="w3-input"
       max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $orthoData['date'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Category</label>
<select name="ortho_category" class="w3-select">

<option value="">Select Category</option>

<option value="Staff"
<?php if(($orthoData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($orthoData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($orthoData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>

</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="ortho_doctor"
       class="w3-input"
       value="<?php echo $orthoData['doctor_name'] ?? ''; ?>"></div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="ortho_op"
       class="w3-input"
       value="<?php echo $orthoData['op_number'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="ortho_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $orthoData['treatment_done'] ?? ''; ?></textarea></div>

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="ortho_income"
       class="w3-input"
       value="<?php echo $orthoData['income'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">
<!--
<div class="w3-half">
<label>Clinical Images</label>
<input type="file" name="ortho_images" class="w3-input">
</div>
-->
<div class="w3-half">
<label>Pre & Post OP Images</label>

<select name="ortho_images_status" class="w3-select">

<option value="Pending"
<?php if(($orthoData['pre_post_op_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($orthoData['pre_post_op_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>

</div>

<div class="w3-half">
<label>HQ Quality Check</label>

<select name="ortho_admin" class="w3-select">

<option value="Pending" <?php if(($orthoData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>Pending</option>

<option value="Approved" <?php if(($orthoData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>Approved</option>

<option value="Query" <?php if(($orthoData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>Query</option>

<option value="Need Follow Up" <?php if(($orthoData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>Need Follow Up</option>

</select>
</div>

</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_ortho">
    Save Orthodontics
</button>
</div>

</form>

</div>

<!-- ================= IMPLANT ================= -->

<button type="button" class="accordion implant">
Implant
</button>

<div class="content">
<form action="saveImplant.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $implantData['id'] ?? ''; ?>">
<div class="w3-row-padding">

<div class="w3-half">
<label>Date of Consultant Visit</label>
<input type="date"
       name="implant_date"
       class="w3-input"
       max="<?php echo date('Y-m-d'); ?>"
       value="<?php echo $implantData['date'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Category</label>
<select name="implant_category" class="w3-select">

<option value="">Select Category</option>

<option value="Staff"
<?php if(($implantData['category'] ?? '')=='Staff') echo 'selected'; ?>>
Staff
</option>

<option value="PG"
<?php if(($implantData['category'] ?? '')=='PG') echo 'selected'; ?>>
PG
</option>

<option value="Incharge"
<?php if(($implantData['category'] ?? '')=='Incharge') echo 'selected'; ?>>
Incharge
</option>

</select>
</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Doctor Name</label>
<input type="text"
       name="implant_doctor"
       class="w3-input"
       value="<?php echo $implantData['doctor_name'] ?? ''; ?>"></div>

<div class="w3-half">
<label>OP Number</label>
<input type="text"
       name="implant_op"
       class="w3-input"
       value="<?php echo $implantData['op_number'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Implants Placed</label>
<input type="number"
       name="implant_implants_placed"
       class="w3-input"
       value="<?php echo $implantData['implants_placed'] ?? ''; ?>"></div>

<div class="w3-half">
<label>Income</label>
<input type="number"
       name="implant_income"
       class="w3-input"
       value="<?php echo $implantData['income'] ?? ''; ?>"></div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>Treatments Done (Mention Tooth Number)</label>
<textarea name="implant_treatment_done" class="w3-input" style="height:60px; resize:none;"><?php echo $implantData['treatment_done'] ?? ''; ?></textarea>
</div>
<!--
<div class="w3-half">
<label>Clinical Images</label>
<input type="file"
       name="implant_images"
       class="w3-input">
</div>
-->
<div class="w3-half">
<label>Pre & Post OP Images</label>

<select name="implant_images_status" class="w3-select">

<option value="Pending"
<?php if(($implantData['pre_post_op_images'] ?? '')=='Pending') echo 'selected'; ?>>
Pending
</option>

<option value="Submitted"
<?php if(($implantData['pre_post_op_images'] ?? '')=='Submitted') echo 'selected'; ?>>
Submitted
</option>

</select>

</div>

</div>

<div class="w3-row-padding">

<div class="w3-half">
<label>HQ Quality Check</label>

<select name="implant_admin" class="w3-select">

<option value="Pending" <?php if(($implantData['hq_quality_check'] ?? '')=='Pending') echo 'selected'; ?>>Pending</option>

<option value="Approved" <?php if(($implantData['hq_quality_check'] ?? '')=='Approved') echo 'selected'; ?>>Approved</option>

<option value="Query" <?php if(($implantData['hq_quality_check'] ?? '')=='Query') echo 'selected'; ?>>Query</option>

<option value="Need Follow Up" <?php if(($implantData['hq_quality_check'] ?? '')=='Need Follow Up') echo 'selected'; ?>>Need Follow Up</option>

</select>
</div>

</div>

<div class="submit-container">
<button type="submit"
        class="submit-btn"
        name="save_implant">
    Save Implant
</button>
</div>

</form>

</div>

<!-- SUBMIT -->


<script>

var acc = document.getElementsByClassName("accordion");

for (let i = 0; i < acc.length; i++) {

    acc[i].addEventListener("click", function () {

        this.classList.toggle("active");

        var content = this.nextElementSibling;

        if (content.style.display === "block") {
            content.style.display = "none";
        }
        else {
            content.style.display = "block";
        }

    });

}

</script>
<?php if(isset($speciality)) { ?>

<script>

window.onload = function(){

let speciality =
"<?php echo str_replace('_',' ',$speciality); ?>";

let accs = document.getElementsByClassName("accordion");

for(let i=0;i<accs.length;i++)
{
    if(accs[i].innerText.trim() === speciality)
    {
        accs[i].click();
        break;
    }
}

}

</script>

<?php } ?>
</body>
</html>