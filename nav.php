<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jobify</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 15px 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      margin-left: 50px;
      color: #0d6efd;
      padding: 10px;
    }

    /* Center Menu */
    .nav-center {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .nav-menu {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    .nav-menu a {
      text-decoration: none;
      color: black;
      font-weight: bold;
      transition: 0.3s;
      padding:30px 10px;
    }

    .nav-menu a:hover { color: #4f47e6; }

    /* Right Section */
    .nav-right {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    /* Profile */
    .profile img {
      border: 2px solid #0d6efd;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      object-fit: cover;
      margin-right: 50px;
    }

    /* Buttons */
    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 500;
      
    }
    .btn-login { border: 1px solid #0d6efd; background: white; color: #0d6efd; }
    .btn-signup { background: #0d6efd; color: white; }

    /* Toggler */
    .menu-toggle {
      display: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* Responsive */
    @media(max-width: 768px) {
      .nav-center {
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background: #fff;
        flex-direction: column;
        align-items: center;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-in-out;
      }

      .nav-center.active {
        max-height: 300px;
        padding: 15px 0;
      }

      .nav-menu {git remote -v

        flex-direction: column;

        gap: 15px;
      }

      .menu-toggle { display: block; }
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <!-- Left Logo -->
    <a href="#" class="logo">Jobify 🚀</a>

    <!-- Center Menu -->
    <div class="nav-center" id="navMenu">
      <ul class="nav-menu">
        <li><a href="index.php">🏠 Home</a></li>
        <li><a href="#job">💼 Jobs</a></li>
        <li><a href="all-users.php">👨‍✈️ Users</a></li>
        <li><a href="contact.php">📧 Contact</a></li>
      </ul>
    </div>

    <!-- Right Section -->
    <div class="nav-right">
      <a href="login.php"><button class="btn btn-login">Login</button></a>
      <a href="register.php"><button class="btn btn-signup">Sign Up</button></a>
      <a class="profile" href="profile.php"><img src="p.jpg" alt="profile"></a>
    </div>

    <!-- Toggler -->
    <div class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </div>
  </nav>

  <script>
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");

    menuToggle.addEventListener("click", () => {
      navMenu.classList.toggle("active");
      menuToggle.innerHTML = navMenu.classList.contains("active") 
        ? '<i class="fas fa-times"></i>' 
        : '<i class="fas fa-bars"></i>';
    });
  </script>

</body>
</html>
