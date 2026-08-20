<?php
if ((!isset($_SESSION))) { // if the session is no  set then start to new session
    session_start();
}
if (($_SESSION["uname"] != "")) {
    ?>
    
    <script type="text/javascript">

        function yourFunction(lid, mid, pass, role, status) {
            document.getElementById('login_mail_id').value = mid;
            document.getElementById('password').value = pass;
            document.getElementById('login_id').value = lid;


            document.getElementById('role_id').value =role;

            document.getElementById('status').value=status;
        }
    </script>
    <?php require './sidebar.php'; ?>
    <br>
    <div class="w3-mobile w3-main w3-container" style="margin-left:200px;">
        <button onclick="document.getElementById('id01').style.display = 'block'" class="w3-btn w3-green w3-round-xxlarge">New User?</button>
        <a class="w3-button w3-green w3-round-xxlarge" href="roles">Roles </a>

    </div>
    <br>

    <div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
        <div class="w3-container w3-center w3-green"> <h4>Users</h4></div>

        <table id="userTable" class="w3-table-all w3-hoverable w3-card">
            <thead>
                <tr class="w3-mobile w3-orange">
                    <th>S.No</th>
                    <th>Login Mail Id</th>
                    <th>Role</th>
                    <th>Active Status</th>
                    <th>Password</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <tr class="w3-mobile">
                    <th></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(1, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(2, this.value)" placeholder="Filter"></th>
                    <th><input class="w3-input w3-border  w3-round-xxlarge" type="text" onkeyup="filterTable(3, this.value)" placeholder="Filter"></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>

            </thead>

    <?php include 'dbcon.php'; ?>		

            <?php
            error_reporting(0);
            $sql = "SELECT u.login_id, u.login_mail_id, u.password, u.active_status, r.role_name, r.role_id 
        FROM user u
        JOIN role r ON u.role_id = r.role_id
        ORDER BY 
            CASE 
                WHEN u.active_status = 'Active' THEN 1 
                ELSE 2 
            END, 
            u.login_id";

            //$sql = "SELECT u.login_id,u.login_mail_id,u.password,u.active_status,r.role_name from user u, role r where u.role_id=r.role_id order by u.login_id";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                ?>        
                <tr class="w3-mobile">
                    <td><?php echo $lid = $row["login_id"]; ?></td>
                    <td><?php echo $mid = $row["login_mail_id"]; ?></td>
                    <td><?php $role = $row["role_id"];
        echo $row["role_name"]; ?></td>
                    <td><?php $active_status = $row["active_status"];
        echo $active_status; ?></td>
                    <td><?php $pass = $row["password"];
        echo "*******"; ?></td>

                    <td><button id="btnid" value="<?php echo $lid; ?>" onclick="yourFunction('<?php echo $lid; ?>', '<?php echo $mid; ?>', '<?php echo $pass; ?>', '<?php echo $role; ?>','<?php echo $active_status; ?>');
                            document.getElementById('id02').style.display = 'block'" class="w3-button w3-text-green"><i class='fa fa-edit'></i></button></td> 
                    <td><a class="w3-button w3-text-red" href="deleteUser.php?mid=<?php echo $row["login_id"] * 185675434789345433; ?>" onclick="return confirm('Are you sure you want to delete this data?');"><i class='fa fa-trash'></i></a></td> 

                </tr>
                <?php
            }
            mysqli_close($conn);
            ?>


        </table>
    </div>

    <div id="id01" class="w3-modal">
        <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:450px">

            <div class="w3-center"><br>
                <span onclick="document.getElementById('id01').style.display = 'none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
                <img src="images/logo.jpg" alt="Avatar" style="width:30%" class="w3-circle w3-margin-top">
            </div>

            <form class="w3-container" action="addUserProcess.php" method="post" onsubmit="addButton.disabled = true; return true;">
                <div class="w3-section">
                    <label><b>Login Mail Id</b></label>
                    <input class="w3-input w3-border w3-margin-bottom" type="email" placeholder="Enter Login Mail Id" name="login_mail_id" required>
                    <label><b>Password</b></label>
                    <input class="w3-input w3-border w3-margin-bottom" type="text" placeholder="Enter Password" name="password" required>
                    <label><b>Select Role</b></label>
                    <select class="w3-select w3-border" name="role_id" required="">
                        <option value="" disabled selected>Choose role</option>
                        <?php include 'dbcon.php'; ?>		
                        <?php
                        error_reporting(0);
                        $sql = "SELECT role_id,role_name from role";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>        
                            <option value='<?php echo $row["role_id"]; ?>'><?php echo $row["role_name"]; ?></option>  						
                            <?php
                        }
                        mysqli_close($conn);
                        ?>
                    </select>
                    <label><b>Active Status</b></label>
                    <select class="w3-select" name="active_status">
                        <option value="" disabled selected>--Select Type--</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select> 
                    <button class="w3-button w3-block w3-green w3-section w3-padding" id="addButton" type="submit">Add</button>
                </div>
                <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
                    <button onclick="document.getElementById('id01').style.display = 'none'" type="button" class="w3-button w3-red">Cancel</button>
                </div>
            </form>      
        </div>
    </div>
    <div id="id02" class="w3-modal">
        <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:450px">
            <div class="w3-center"><br>
                <span onclick="document.getElementById('id02').style.display = 'none'" class="w3-button w3-xlarge w3-transparent w3-display-topright" title="Close Modal">×</span>
                <img src="images/logo.jpg" alt="Avatar" style="width:30%" class="w3-circle w3-margin-top">
            </div>
            <form class="w3-container" action="updateUser.php" onsubmit="editButton.disabled = true; return true;" method="post">

                <div class="w3-section">
                    <label><b>Login Mail Id</b> </label> 
                    <input class="w3-input w3-border w3-margin-bottom"  type="email" placeholder="Enter Login Mail Id"  id="login_mail_id" name="login_mail_id" required>
                    <input class="w3-input w3-border w3-margin-bottom"  type="hidden"  id="login_id" name="login_id" required>
                    <label><b>Password</b></label>
                    <input class="w3-input w3-border w3-margin-bottom"  type="text" placeholder="Enter Password" name="password" id="password" required>
                    <label><b>Select Role</b></label>
                    <select class="w3-select w3-border" name="role" id="role_id" required="">
                        <option  value='<?php echo $row3["role_id"]; ?>' selected><?php echo $row3["role_name"]; ?></option> 
    <?php include 'dbcon.php'; ?>		
                        <?php
                        error_reporting(0);
                        $sql3 = "SELECT role_id,role_name from role";
                        $result3 = mysqli_query($conn, $sql3);
                        while ($row3 = mysqli_fetch_assoc($result3)) {
                            ?>     
                            <option  value='<?php echo $row3["role_id"]; ?>'><?php echo $row3["role_name"]; ?></option>  						
                            <?php
                        }
                        mysqli_close($conn);
                        ?>
                    </select>
                    <label><b>Active Status</b></label>
                    <select class="w3-select" name="active_status" id="status">
                        <option value="<?php echo $row3["active_status"]; ?>"  selected><?php echo $row3["active_status"]; ?></option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select> 
                    <button class="w3-button w3-block w3-green w3-section w3-padding" id="editButton" type="submit">Update</button>
                </div>
                <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
                    <button onclick="document.getElementById('id02').style.display = 'none'" type="button" class="w3-button w3-red">Cancel</button>
                </div>
            </form>      
        </div>
    </div>

    <script>
    // JS function to filter by column index and value
        function filterTable(col, val) {
            var table = document.getElementById("userTable");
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
} else {
    echo header("Location:index");
}
?>