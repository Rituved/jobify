<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container text-center">
  <h2>Your Profile</h2>
  <img src="uploads/<?= htmlspecialchars($user['image']) ?>" class="profile-img">
  <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
  <p><strong>Bio:</strong> <?= htmlspecialchars($user['bio']) ?></p>
  <a href="dashboard.php" class="btn btn-secondary mt-2 w-100">Back to Dashboard</a>
</div>
</body>
</html>
