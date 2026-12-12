<?php
// Connect to the Sakani database (procedural MySQLi, as in the Week 11 slides)
$servername = "sql306.infinityfree.com";
$username = "if0_43321082";
$password = "PUT_YOUR_PASSWORD_HERE";
$dbname = "if0_43321082_sakani";

// 1- Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// 2- Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
