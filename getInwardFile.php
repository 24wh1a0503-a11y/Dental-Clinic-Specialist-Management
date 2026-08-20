<?php
session_start();
include 'dbcon.php';

$key = $_GET["key"] ?? "";

/* ===== ROLE BASED FILTER ===== */

$clinic_name = explode('@', $_SESSION['uname'])[0];
$role_id = $_SESSION['role_id'];

$whereClinic = "";
if(!($role_id == 6 || $role_id == 7)){
    $whereClinic = " AND clinic_name='$clinic_name' ";
}

/* ===== BUILD QUERY ===== */

if($key == "opSearch"){

    $q = $_GET['total_op'];

    $sql = "
        SELECT sno, clinic_name, inward_date, total_op, new_op, treated, procedures_total, procedures_total_amount, consultant_visit_day
        FROM procedures_summary
        WHERE total_op LIKE '%$q%' $whereClinic
        ORDER BY STR_TO_DATE(inward_date,'%d/%m/%Y') DESC
    ";

}
else if($key == "clinicSearch"){

    $q = $_GET["clinic_name"];

    $sql = "
        SELECT sno, clinic_name, inward_date, total_op, new_op, treated, procedures_total, procedures_total_amount,consultant_visit_day
        FROM procedures_summary
        WHERE clinic_name LIKE '%$q%' $whereClinic
        ORDER BY STR_TO_DATE(inward_date,'%d/%m/%Y') DESC
    ";

}
else if($key == "dateRange"){

    $from = date('d/m/Y', strtotime($_GET["fromDate"]));
    $to   = date('d/m/Y', strtotime($_GET["toDate"]));

    $sql = "
        SELECT sno, clinic_name, inward_date, total_op, new_op, treated, procedures_total, procedures_total_amount,consultant_visit_day
        FROM procedures_summary
        WHERE STR_TO_DATE(inward_date,'%d/%m/%Y')
              BETWEEN STR_TO_DATE('$from','%d/%m/%Y')
              AND STR_TO_DATE('$to','%d/%m/%Y')
              $whereClinic
        ORDER BY STR_TO_DATE(inward_date,'%d/%m/%Y') DESC
    ";

}
else if($key == "monthRange"){

    list($year,$month) = explode('-', $_GET['month']);

    $sql = "
        SELECT sno, clinic_name, inward_date, total_op, new_op, treated, procedures_total, procedures_total_amount, consultant_visit_day
        FROM procedures_summary
        WHERE MONTH(STR_TO_DATE(inward_date,'%d/%m/%Y'))='$month'
          AND YEAR(STR_TO_DATE(inward_date,'%d/%m/%Y'))='$year'
          $whereClinic
        ORDER BY STR_TO_DATE(inward_date,'%d/%m/%Y') DESC
    ";

}
else{

    $sql = "
        SELECT sno, clinic_name, inward_date, total_op, new_op, treated, procedures_total, procedures_total_amount, consultant_visit_day
        FROM procedures_summary
        WHERE 1=1 $whereClinic
        ORDER BY STR_TO_DATE(inward_date,'%d/%m/%Y') DESC
    ";
}

/* ===== EXECUTE ===== */

$result = mysqli_query($conn,$sql);

//$count = 0;

while($row = mysqli_fetch_assoc($result)){
  //  $count++;

    echo "<tr class='w3-mobile'>
        <td></td>

        <td>
            <form action='viewPatientTrends.php' method='post'>
              <button class='w3-text-blue w3-button'
                style='border:none;background:none;padding:0'
                name='sno' value='{$row['sno']}'>
                {$row['clinic_name']}
              </button>
            </form>
        </td>

        <!-- ✅ no strtotime here -->
        <td>{$row['inward_date']}</td>
        <td>{$row['total_op']}</td>
        <td>{$row['new_op']}</td>
        <td>{$row['treated']}</td>
        <td class='procedureCount'>{$row['procedures_total']}</td>
        <td class='amount'>{$row['procedures_total_amount']}</td>
        <td >{$row['consultant_visit_day']}</td>
            
    </tr>";
}

//if($count == 0){
//    echo "<tr><td colspan='6' class='w3-center'>Details are not yet Registered</td></tr>";
//}

echo "</table>";

mysqli_close($conn);
?>
