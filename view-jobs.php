<?php
session_start();
include 'config/db.php';
include 'nav.php';

// Redirect if not logged in or not a jobseeker
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'jobseeker') {
  header("Location: login.php");
  exit();
}

// Pagination setup
$limit = 6; // Jobs per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filters
$title = $_GET['title'] ?? '';
$location = $_GET['location'] ?? '';

$where = "WHERE 1";
if (!empty($title)) {
  $title = $conn->real_escape_string($title);
  $where .= " AND title LIKE '%$title%'";
}
if (!empty($location)) {
  $location = $conn->real_escape_string($location);
  $where .= " AND location LIKE '%$location%'";
}

// Count total jobs for pagination
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM jobs $where");
$totalJobs = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalJobs / $limit);

// Get paginated jobs
$jobs = $conn->query("SELECT * FROM jobs $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Jobs - Jobify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .job-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .job-title {
      color: #4f47e6;
      font-size: 1.4rem;
      font-weight: bold;
    }
    .btn-apply {
      background-color: #4f47e6;
      color: #fff;
    }
    .btn-apply:hover {
      background-color: #3930c6;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center mb-4">📋 All Available Jobs</h2>

  <!-- Search bar -->
  <form method="GET" class="row mb-4">
    <div class="col-md-4">
      <input type="text" name="title" class="form-control" placeholder="Search by Job Title" value="<?= htmlspecialchars($title) ?>" />
    </div>
    <div class="col-md-4">
      <input type="text" name="location" class="form-control" placeholder="Location or Remote" value="<?= htmlspecialchars($location) ?>" />
    </div>
    <div class="col-md-4">
      <button type="submit" class="btn btn-primary w-100">🔍 Search</button>
    </div>
  </form>

  <!-- Jobs -->
  <?php if ($jobs->num_rows > 0): ?>
    <?php while ($row = $jobs->fetch_assoc()): ?>
      <div class="job-card">
        <div class="job-title"><?= htmlspecialchars($row['title']) ?></div>
        <p><strong>Company:</strong> <?= htmlspecialchars($row['company']) ?></p>
        <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
        <p><strong>Salary:</strong> ₹<?= htmlspecialchars($row['salary']) ?></p>
        <p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>
       <a href="apply-job.php?job_id=<?= $row['id'] ?>" class="btn btn-apply">Apply Now</a>

      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-danger">😞 No jobs found</p>
  <?php endif; ?>

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav class="mt-4">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&title=<?= urlencode($title) ?>&location=<?= urlencode($location) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>

</body>
</html>
