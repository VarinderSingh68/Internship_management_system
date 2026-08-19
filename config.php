<?php
// database connection settings
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "internship database";   // change this to whatever you named your database in phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
