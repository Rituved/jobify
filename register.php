<?php
ob_start(); // Prevents headers already sent errors
session_start();
include 'config/db.php';
// include 'nav.php'; // Make sure this file doesn't output anything before <html>
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['user_email'];
  $phone = $_POST['phone'];
  $bio = $_POST['bio'];
  $role = $_POST['role'];
  $password = password_hash($_POST['user_password'], PASSWORD_DEFAULT);

  $image = '';
  if ($_FILES['image']['name']) {
    $image = time() . '_' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
  }

  $stmt = $conn->prepare("INSERT INTO users (name, email, phone, bio, password, image, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssss", $name, $email, $phone, $bio, $password, $image, $role);
  $stmt->execute();
  
  header("Location: login.php");
  exit(); // important to stop execution
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
      padding: 20px;
    }

    .register-box {
      width: 100%;
      max-width: 500px;
      background: #fff;
      padding: 5px 30px;
      border-radius: 25px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      position: relative;
    }

    .register-box h2 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
      animation: float 2s infinite ease-in-out;
      color: rgb(79, 71, 230);
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }

    .input-group-text {
      background-color: rgba(79, 71, 230, 0.2);
      border-right: 0;
      color: rgb(79, 71, 230);
      font-weight: bold;
    }

    .form-control {
      border-left: 0;
    }

    button {
      background: linear-gradient(to right, rgb(79, 71, 230), rgba(79, 71, 230, 0.49));
      border: none;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    button:hover {
      background: rgb(79, 71, 230);
      transform: scale(1.03);
    }

    .floating-emoji {
      position: absolute;
      font-size: 30px;
      animation: float 3s infinite;
    }

    .emoji1 { top: -20px; left: -20px; }
    .emoji2 { bottom: -20px; right: -20px; animation-delay: 1s; }
    .emoji3 { top: -20px; right: -20px; animation-delay: 2s; }
  </style>
</head>
<body>

<div class="register-box">

  <!-- Floating Emojis -->
  <div class="floating-emoji emoji1">🎉</div>
  <div class="floating-emoji emoji2">💼</div>
  <div class="floating-emoji emoji3">🚀</div>

  <h2>📝 Join Jobify</h2>

  <form method="POST" enctype="multipart/form-data" autocomplete="off">
    
    <div class="input-group mb-3">
      <span class="input-group-text"><i class="fas fa-user"></i></span>
      <input name="name" class="form-control" placeholder="🧍 Name" required>
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="fas fa-envelope"></i></span>
      <input name="user_email" type="email" class="form-control" placeholder="📧 Email" autocomplete="off" required>
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="fas fa-phone"></i></span>
      <input name="phone" class="form-control" placeholder="📱 Phone" required>
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
      <textarea name="bio" class="form-control" placeholder="🧾 Bio" rows="2"></textarea>
    </div>

    <!-- Role Dropdown -->
    <div class="mb-3">
      <label for="role" class="form-label text-dark fw-semibold">🧑‍💼 Register As:</label>
      <select name="role" id="role" class="form-select" required>
        <option value="">-- Select Role --</option>
        <option value="jobseeker">Job Seeker</option>
        <option value="employer">Employer</option>
      </select>
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="fas fa-lock"></i></span>
      <input name="user_password" type="password" class="form-control" placeholder="🔒 Password" autocomplete="new-password" required>
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="fas fa-image"></i></span>
      <input name="image" type="file" class="form-control">
    </div>

    <button class="btn btn-primary w-100 mb-2" type="submit">🎯 Create Account</button>
    <p class="text-center mt-3">👋 <a href="login.php">Already registered? Login here</a></p>
  </form>
</div>

</body>
</html>
