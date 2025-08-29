<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'jobseeker') {
  header("Location: login.php");
  exit();
}

if (isset($_GET['job_id'])) {
  $jobId = (int)$_GET['job_id'];

  // Check if already applied
  $userId = $_SESSION['user']['id'];
  $check = $conn->query("SELECT * FROM applications WHERE user_id=$userId AND job_id=$jobId");
  
  if ($check->num_rows > 0) {
    echo "<script>alert('⚠️ You have already applied for this job!'); window.location='view-jobs.php';</script>";
  } else {
    // Apply now
    $conn->query("INSERT INTO applications (user_id, job_id) VALUES ($userId, $jobId)");
    echo "<script>alert('✅ Applied successfully!'); window.location='view-jobs.php';</script>";
  }
} else {
  echo "<script>alert('❌ Invalid job request!'); window.location='view-jobs.php';</script>";
}
?>
