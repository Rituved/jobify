<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
.navc{
  display: flex;
  justify-content: center;
  gap: 5px;
margin-top: 20px;
}
a {
  padding-left: 20px;
  text-decoration: none;
  font-size: 20px;
  color: black;
}
  </style>
</head>
<body>
<div class="navc">
  <?php
echo '<a href=".php">HOME</a>
<a href="Registration.php">Registration</a>
<a href="Login.php">Login</a>
<a href="Faculty.php">Faculty </a>
<a href="User_Reviews.php">User Reviews</a>';
  ?>
</div>
</body>
</html>