<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
<style>
  .social-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background-color: #fff;
  color: #000;
  font-size: 18px;
  transition: all 0.3s ease;
  text-decoration: none;
}

.social-icon:hover {
  transform: scale(1.2);
  color: #fff;
}

.social-icon.facebook:hover {
  background-color: #3b5998;
  box-shadow: 0 0 10px #3b5998;
}

.social-icon.twitter:hover {
  background-color: #1da1f2;
  box-shadow: 0 0 10px #1da1f2;
}

.social-icon.instagram:hover {
  background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fd5949 45%, #d6249f 60%, #285aeb 90%);
  box-shadow: 0 0 10px #fd5949;
}

.social-icon.linkedin:hover {
  background-color: #0077b5;
  box-shadow: 0 0 10px #0077b5;
}

</style>
</head>
<body>
 <footer class="bg-dark text-light pt-5 pb-4">
  <div class="container text-md-start text-center">
    <div class="row">

      <!-- Logo & About -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase fw-bold mb-3">Jobify 🚀</h5>
        <p>India’s trusted job portal connecting talent with top companies. Build your career with Jobify today.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-2 mb-4">
        <h6 class="text-uppercase fw-bold mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-light text-decoration-none">Home</a></li>
          <li><a href="#" class="text-light text-decoration-none">Jobs</a></li>
          <li><a href="#" class="text-light text-decoration-none">Companies</a></li>
          <li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-3 mb-4">
        <h6 class="text-uppercase fw-bold mb-3">Contact Us</h6>
        <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>New Delhi, India</p>
        <p class="mb-1"><i class="fas fa-phone me-2"></i>+91 9876543210</p>
        <p class="mb-1"><i class="fas fa-envelope me-2"></i>support@jobify.in</p>
      </div>

      <!-- Social Icons -->
      <div class="col-md-3 mb-4">
        <h6 class="text-uppercase fw-bold mb-3">Follow Us</h6>
        <div class="d-flex justify-content-md-start justify-content-center gap-3">
          <a href="#" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-icon twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-icon linkedin"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>

    <div class="text-center pt-3 border-top border-secondary mt-4">
      <p class="mb-0">&copy; 2025 Jobify. All rights reserved.</p>
    </div>
  </div>
</footer>


</body>
</html>