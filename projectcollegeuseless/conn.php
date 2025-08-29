<?php
$servername='localhost';
$username='root';
$password='';
// $database = 'college4';
$con=mysqli_connect($servername,$username,$password);
if($con){
  echo "connected";
}else{
  echo "error".mysqli_connect_error();
  // echo'not';
}

?>