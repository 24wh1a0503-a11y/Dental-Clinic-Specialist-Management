<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "danta";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Connection successful
// Do NOT echo anything here

?>