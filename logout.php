<?php
session_start();
include("db.php"); 

if(isset($_SESSION['user_id'])){
    $id = $_SESSION['user_id'];
    $sql = "DELETE FROM users WHERE id = '$id'";
    mysqli_query($conn, $sql);
}

session_destroy();
header("Location: login.php");
exit();
