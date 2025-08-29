<?php
include 'conn.php';

$sql1="CREATE TABLE redister(
reg_no int(5),
First_name varchar(15) NOT NULL,
address varchar(30) NOt NULL,
birthdate data NOT NULL,
password varchar(15) NOT NULL,
confirm_password varchar(15) NOT NULL,
PRIMARY KEY(reg_no)
)";
if(mysqli_query($con,$sql1)){
  echo"table created";
}else{
  echo"not wroking";
  // echo"not working".mysqli_error($con);
}
?>