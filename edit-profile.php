<?php
session_start();
include 'config/db.php';
if (!isset($_SESSION['user'])) header("Location: login.php");

$user = $_SESSION['user'];
$id = $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $bio = $_POST['bio'];

  $image = $user['image'];
  if ($_FILES['image']['name']) {
    $image = time() . '_' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
  }

  $stmt = $conn->prepare("UPDATE users SET name=?, bio=?, image=? WHERE id=?");
  $stmt->bind_param("sssi", $name, $bio, $image, $id);
  $stmt->execute();

  $_SESSION['user']['name'] = $name;
  $_SESSION['user']['bio'] = $bio;
  $_SESSION['user']['image'] = $image;

  header("Location: profile.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h2 class="text-center">Edit Profile</h2>
  <form method="POST" enctype="multipart/form-data">
    <input name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
    <textarea name="bio" class="form-control"><?= htmlspecialchars($user['bio']) ?></textarea>
    <input type="file" name="image" class="form-control">
    <button class="btn btn-warning w-100 mt-3" type="submit">Update</button>
    <a href="dashboard.php" class="btn btn-secondary mt-2 w-100">Back to Dashboard</a>
  </form>
</div>
</body>
</html>
