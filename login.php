<?php
ob_start();
session_start();
include 'config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    .conn {
      height: 90vh;
      background: var(--main-gradient);
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-box {
      max-width: 400px;
      width: 100%;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      position: relative;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--main-color);
      animation: float 2s infinite ease-in-out;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-5px); }
    }

    .input-group-text {
      background-color: #edeaff;
      border-right: 0;
      color: var(--main-color);
    }

    .form-control {
      border-left: 0;
    }

    button {
      background: var(--main-gradient);
      border: none;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    button:hover {
      transform: scale(1.03);
      box-shadow: 0 5px 15px rgba(79, 71, 230, 0.3);
    }

    a {
      color: var(--main-color);
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body> 

<?php include 'nav.php'; ?>

<div class="conn">
  <div class="login-box">
    <h2>🔐 Login to Jobify</h2>

    <form method="POST" autocomplete="off">
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
        <input name="email" type="email" class="form-control" placeholder="📧 Email" required autocomplete="off">
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fas fa-lock"></i></span>
        <input name="password" type="password" class="form-control" placeholder="🔒 Password" required autocomplete="new-password">
      </div>

      <button class="btn btn-primary w-100" type="submit">🚀 Login</button>

      <p class="text-center mt-3">👋 <a href="register.php">Don't have an account? Register</a></p>
    </form>
  </div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Security: Prepared statement
  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user;
    header("Location: dashboard.php");
    exit(); // ✅ very important to stop execution
  } else {
    echo "<script>alert('❌ Invalid email or password');</script>";
  }
}
?>
</div>

</body>
</html>
