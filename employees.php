<?php
session_start();
if (!isset($_SESSION["uname"]) || $_SESSION["uname"] == "") {
    header("Location:index.php");
    exit;
}
include 'dbcon.php';
?>
<?php require './sidebar.php'; ?>

<div class="w3-main w3-mobile w3-container w3-mobile" style="margin-left:200px;">
    <button onclick="openAddEmployee()" class="w3-button w3-green w3-round-xlarge">
        New Employee
    </button>
</div>

<br>
<div class="w3-mobile w3-main w3-container w3-responsive" style="margin-left:200px;">
  <div class="w3-container w3-center w3-green">
    <h4>Employees</h4>
  </div>

  <table id="clinicTable" class="w3-table-all w3-hoverable w3-card w3-round-xlarge">
    <thead>
      <tr class="w3-orange">
        <th>#</th>
        <th>Name</th>
        <th>Qualification</th>
        <th>Type</th>
        <th>Contact</th>
        <th>Clinic</th>
        <th>Salary</th>
        <th>Last Inc</th>
        <th>Joining</th>
        <th>Inc Date</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>
      <tr class="w3-light-grey">
        <th></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(1,this.value)" placeholder="Name"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(2,this.value)" placeholder="Qualification"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(3,this.value)" placeholder="Type"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(4,this.value)" placeholder="Contact"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(5,this.value)" placeholder="Clinic"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(6,this.value)" placeholder="Salary"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(7,this.value)" placeholder="Last Inc"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(8,this.value)" placeholder="Joining"></th>
        <th><input class="w3-input w3-border w3-round-xxlarge" onkeyup="filterTable(9,this.value)" placeholder="Inc Date"></th>
        <th></th>
        <th></th>
      </tr>
    </thead>

    <tbody>
<?php
$sql = "SELECT * FROM employee ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$count = 0;

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
  <td><?= ++$count ?></td>
  <td><?= htmlspecialchars($row['full_name']) ?></td>
  <td><?= htmlspecialchars($row['qualification']) ?></td>
  <td><?= htmlspecialchars($row['incharge']) ?></td>
  <td><?= htmlspecialchars($row['contact_number']) ?></td>
  <td><?= htmlspecialchars($row['clinic_name']) ?></td>
  <td><?= htmlspecialchars($row['salary']) ?></td>
  <td><?= htmlspecialchars($row['last_increment']) ?></td>
  <td><?= htmlspecialchars($row['joining_date']) ?></td>
  <td><?= htmlspecialchars($row['last_increment_date']) ?></td>

  <td>
    <button class="w3-button w3-text-green"
      onclick='openEditEmployee(<?= json_encode($row) ?>)'>
      <i class="fa fa-edit"></i>
    </button>
  </td>

  <td>
    <a class="w3-button w3-text-red"
       href="deleteEmployee.php?id=<?= $row['id'] * 28 ?>"
       onclick="return confirm('Delete this employee?')">
      <i class="fa fa-trash"></i>
    </a>
  </td>
</tr>
<?php } mysqli_close($conn); ?>
    </tbody>
  </table>
</div>
<div id="employeeModal" class="w3-modal">
  <div class="w3-modal-content w3-card-4 w3-round-xlarge" style="max-width:750px">

    <span onclick="closeModal()"
          class="w3-button w3-xlarge w3-transparent w3-display-topright">×</span>

    <form id="employeeForm" class="w3-container w3-padding-24"
          action="addEmployeeProcess.php" method="post">

      <input type="hidden" name="mode" id="mode" value="add">
      <input type="hidden" name="id" id="id">

      <div class="w3-row-padding">
        <div class="w3-half">
          <input class="w3-input w3-border w3-round-xlarge"
                 name="full_name" id="full_name" placeholder="Full Name" required>
        </div>
        <div class="w3-half">
          <input class="w3-input w3-border w3-round-xlarge"
                 name="qualification" id="qualification" placeholder="Qualification">
        </div>
      </div>

      <div class="w3-row-padding w3-margin-top">
        <div class="w3-half">
          <select class="w3-select w3-border w3-round-xlarge"
                  name="incharge" id="incharge" required>
            <option value="">Select Type</option>
            <option>Incharge</option>
            <option>House Surgeon</option>
            <option>Nurse</option>
            <option>Attender</option>
          </select>
        </div>
        <div class="w3-half">
          <input class="w3-input w3-border w3-round-xlarge"
                 name="contact_number" id="contact_number"
                 placeholder="Contact Number" required>
        </div>
      </div>

      <div class="w3-row-padding w3-margin-top">
        <div class="w3-half">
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
        </div>
        <div class="w3-half">
          <input class="w3-input w3-border w3-round-xlarge"
                 type="number" name="salary" id="salary" placeholder="Salary">
        </div>
      </div>

      <div class="w3-row-padding w3-margin-top">
        <div class="w3-half">
          <input class="w3-input w3-border w3-round-xlarge"
                 type="number" name="last_increment" id="last_increment"
                 placeholder="Last Increment">
        </div>
        <div class="w3-half">
          <label class="w3-small w3-text-grey">Joining Date</label>
          <input class="w3-input w3-border w3-round-xlarge"
                 type="date" name="joining_date" id="joining_date">
        </div>
      </div>

      <div class="w3-row-padding w3-margin-top">
        <div class="w3-half">
          <label class="w3-small w3-text-grey">Increment Date</label>
          <input class="w3-input w3-border w3-round-xlarge"
                 type="date" name="last_increment_date" id="last_increment_date">
        </div>
        <div class="w3-half w3-padding-top-24">
          <button class="w3-button w3-green w3-block w3-round-xlarge">
            Save
          </button>
        </div>
      </div>

    </form>
  </div>
</div>
<script>
function openAddEmployee() {
  document.getElementById('employeeForm').reset();
  document.getElementById('mode').value = 'add';
  document.getElementById('id').value = '';
  document.getElementById('employeeModal').style.display = 'block';
}

function openEditEmployee(data) {
  const form = document.getElementById('employeeForm');
  form.reset();
  document.getElementById('mode').value = 'edit';
  document.getElementById('id').value = data.id;

  for (const key in data) {
    if (form.elements.namedItem(key)) {
      form.elements.namedItem(key).value = data[key];
    }
  }
  document.getElementById('employeeModal').style.display = 'block';
}

function closeModal() {
  document.getElementById('employeeModal').style.display = 'none';
}
</script>

<script>
function filterTable(colIndex, value) {
  let table = document.getElementById("clinicTable");
  let rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");
  value = value.toUpperCase();

  for (let i = 0; i < rows.length; i++) {
    let cell = rows[i].getElementsByTagName("td")[colIndex];
    if (!cell) continue;

    let text = cell.textContent || cell.innerText;
    rows[i].style.display =
      text.toUpperCase().indexOf(value) > -1 ? "" : "none";
  }
}
</script>
<br><br>
<?php require 'footer.php'; ?>