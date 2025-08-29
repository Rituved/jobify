<?php
session_start();
include 'config/db.php';
if (!isset($_SESSION['user'])) header("Location: login.php");

$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
  <title>All Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h2 class="text-center my-4">All Registered Users</h2>
  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="card mb-3">
      <div class="card-body d-flex align-items-center">
        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="profile-img me-3">
        <div>
          <h5><?= htmlspecialchars($row['name']) ?></h5>
          <p>Email: <?= htmlspecialchars($row['email']) ?></p>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
  <a href="dashboard.php" class="btn btn-secondary w-100 mt-3">Back to Dashboard</a>
</div>
</body>
</html>
