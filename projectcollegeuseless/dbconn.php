<?php
include 'conn.php';
$sql = 'CREATE DATABASE college3';
if(mysqli_query($con,$sql)){
  echo 'working';
}else{
  echo 'not working';
}
?>