<?php
include 'config/db.php';
include 'nav.php';

// Search values
$title = $_GET['title'] ?? '';
$location = $_GET['location'] ?? '';

// Pagination setup
$limit = 6; // jobs per page
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;

// Where conditions
$where = "WHERE 1";
if (!empty($title)) {
  $title = $conn->real_escape_string($title);
  $where .= " AND title LIKE '%$title%'";
}
if (!empty($location)) {
  $location = $conn->real_escape_string($location);
  $where .= " AND location LIKE '%$location%'";
}

// Total count for pagination
$totalResult = $conn->query("SELECT COUNT(*) as total FROM jobs $where");
$totalJobs = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalJobs / $limit);

// Fetch jobs
$jobs = $conn->query("SELECT * FROM jobs $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Jobify | Home</title>
<link href="" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
  .company-slider {
    overflow: hidden;
   }

  .slider-track {
    display: flex;
    width: max-content;
    gap: 60px;
    animation: scroll-left 25s linear infinite;
    padding: 20px 0;
  }

  .slider-track img {
    height: 25px;
    object-fit: contain;
    transition: transform 0.3s ease;
  }

  .slider-track img:hover {
    transform: scale(1.1);
  }

  @keyframes scroll-left {
    0% {
      transform: translateX(0%);
    }
    100% {
      transform: translateX(-50%);
    }
  }
  .hero-section{
    margin-top: 12%;
    margin-bottom: 8%;
  }
  
</style>
</head>
<body>

<section class="hero-section ">
  <div class="container text-center">
    <h1 class="fw-bold  mb-3 hero-title" style="font-size: 3.2rem;">
      💼 <span class="text-primary">Jobify</span><br />
      Connecting Talent with Top Companies
    </h1>
    <p class="text-muted fs-5 mb-4"style="color: red;">
      Explore 10,000+ curated jobs for developers, designers, marketers, and remote explorers. ✨
    </p>

    <!-- Search Form -->
    <form method="GET" class="row g-2 border justify-content-center align-items-center bg-light rounded-4 shadow p-3 mx-auto" style="max-width: 900px;">
      <div class="col-md-4">
        <input
          name="title"
          type="text"
          class="form-control form-control-lg rounded-3"
          placeholder="🔍 e.g. Frontend Developer"
          value="<?= htmlspecialchars($title) ?>"
        />
      </div>
      <div class="col-md-4">
        <input
          name="location"
          type="text"
          class="form-control form-control-lg rounded-3"
          placeholder="📍 Location / Remote"
          value="<?= htmlspecialchars($location) ?>"
        />
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn btn-primary btn-lg rounded-3" type="submit">Search</button>
      </div>
    </form>

    <!-- Categories -->
    <div class="mt-4 d-flex flex-wrap justify-content-center gap-2">
      <span class="badge bg-primary p-2 px-3">🎨 UI/UX</span>
      <span class="badge bg-secondary p-2 px-3">💻 Frontend</span>
      <span class="badge bg-success p-2 px-3">🌍 Remote</span>
      <span class="badge bg-warning p-2 px-3">🧑‍🎓 Internships</span>
    </div>
  </div>
</section>

<!-- Show Jobs -->
<section id="job" class="py-5">
  <div class="container">
    <h3 class="mb-4 text-center fw-bold">🔥 Latest Jobs</h3>

    <div class="row">
      <?php if ($jobs && $jobs->num_rows > 0): ?>
        <?php while($job = $jobs->fetch_assoc()): ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($job['title']) ?></h5>
                <p class="card-text">
                  <strong>Company:</strong> <?= htmlspecialchars($job['company']) ?><br>
                  <strong>Location:</strong> <?= htmlspecialchars($job['location']) ?><br>
                  <strong>Type:</strong> <?= htmlspecialchars($job['type']) ?><br>
                </p>
                <a href="job-details.php?id=<?= $job['id'] ?>" class="btn btn-outline-primary w-100">View Job</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-muted">No jobs found matching your criteria 😕</p>
      <?php endif; ?>
    </div>

    <!-- 🔢 Pagination UI -->
    <?php if ($totalPages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
              <a class="page-link"
                 href="?title=<?= urlencode($title) ?>&location=<?= urlencode($location) ?>&page=<?= $i ?>">
                <?= $i ?>
              </a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
    <!-- 🔢 Pagination End -->

  </div>
</section>
<section class="company-slider py-5">
  <div class="container">
   
    <div class="slider-track">
      <!-- Original Logos -->
      <img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google" title="Google" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon" title="Amazon" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Microsoft" title="Microsoft" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg" alt="Netflix" title="Netflix" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png" alt="Meta" title="Meta" />
    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Microsoft" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Microsoft" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg" alt="Netflix" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png" alt="Meta" /><img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg" alt="Netflix" />
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png" alt="Meta" />

    </div>
  </div>
</section>
<section class="py-5">
  <div class="container">
    <h3 class="text-center fw-bold mb-4">🚀 Why Choose Jobify?</h3>
    <div class="row text-center">
      <div class="col-md-4">
        <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
        <h5>Verified Employers</h5>
        <p>We verify every company to ensure you don’t waste time.</p>
      </div>
      <div class="col-md-4">
        <i class="fas fa-cloud-upload-alt fa-2x text-success mb-2"></i>
        <h5>Upload Resume</h5>
        <p>One-click apply to jobs using your uploaded resume.</p>
      </div>
      <div class="col-md-4">
        <i class="fas fa-rocket fa-2x text-warning mb-2"></i>
        <h5>Fast Application</h5>
        <p>Apply in just a few seconds – no lengthy forms.</p>
      </div>
    </div>
  </div>
</section>
<section class="py-5 bg-light">
  <div class="container text-center">
    <h3 class="fw-bold mb-5">💬 What Users Say</h3>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div class="row g-4 justify-content-center">

            <div class="col-md-4">
              <div class="card shadow border-start border-5 border-primary h-100">
                <div class="card-body">
                  <img src="p.jpg" alt="Anjali" class="rounded-circle mb-3" width="100" height="100">
                  <p class="card-text">“I got hired in 3 days thanks to Jobify!”</p>
                  <footer class="blockquote-footer mt-2">Anjali, <cite>UI/UX Designer</cite></footer>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card shadow border-start border-5 border-success h-100">
                <div class="card-body">
                  <img src="pp.jpg" alt="Rohan" class="rounded-circle mb-3" width="100" height="100">
                  <p class="card-text">“Clean interface and amazing jobs.”</p>
                  <footer class="blockquote-footer mt-2">Rohan, <cite>Frontend Developer</cite></footer>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card shadow border-start border-5 border-danger h-100">
                <div class="card-body">
                  <img src="ppp.jpg" alt="Priya" class="rounded-circle mb-3" width="100" height="100">
                  <p class="card-text">“Best platform for freshers and professionals!”</p>
                  <footer class="blockquote-footer mt-2">Priya, <cite>Full Stack Developer</cite></footer>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
           <div class="row g-4 justify-content-center">

            <div class="col-md-4">
              <div class="card shadow border-start border-5 border-primary h-100">
                <div class="card-body">
                  <img src="p.jpg" alt="Anjali" class="rounded-circle mb-3" width="100" height="100">
                  <p class="card-text">“I got hired in 3 days thanks to Jobify!”</p>
                  <footer class="blockquote-footer mt-2">Anjali, <cite>UI/UX Designer</cite></footer>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card shadow border-start border-5 border-success h-100">
                <div class="card-body">
                  <img src="pp.jpg" alt="Rohan" class="rounded-circle mb-3" width="100" height="100">
                  <p class="card-text">“Clean interface and amazing jobs.”</p>
                  <footer class="blockquote-footer mt-2">Rohan, <cite>Frontend Developer</cite></footer>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card shadow border-start border-5 border-danger h-100">
                <div class="card-body">
                  <img src="ppp.jpg" alt="Priya" class="rounded-circle mb-3" width="100" height="100">
                  <p class="card-text">“Best platform for freshers and professionals!”</p>
                  <footer class="blockquote-footer mt-2">Priya, <cite>Full Stack Developer</cite></footer>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

      <!-- Carousel controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
      </button>
    </div>
  </div>
</section>
<?php require 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
