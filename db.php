<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "jobify"; // or any DB you're using

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
