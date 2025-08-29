<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container text-center">
  <h2>Welcome, <?= htmlspecialchars($user['name']) ?> 🎉</h2>
  <img src="uploads/<?= htmlspecialchars($user['image']) ?>" class="profile-img">
  <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  <a href="profile.php" class="btn btn-outline-primary w-100 mt-2">View Profile</a>
  <a href="edit-profile.php" class="btn btn-outline-warning w-100 mt-2">Edit Profile</a>
  <!-- <a href="users.php" class="btn btn-outline-info w-100 mt-2">View All Users</a> -->
   <a href="all-users.php" class="btn btn-outline-info w-100 mt-2">View All Users</a>

  <a href="logout.php" class="btn btn-danger w-100 mt-3">Logout</a>
</div>
</body>
</html>
