<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Online Examination System</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <!-- Animate.css for animations -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --primary-color: #121212;
      --secondary-color: #ffffff;
      --bg-light: #ffffff;
      --bg-dark: #121212;
      --text-light: #ffffff;
      --text-dark: #212529;
    }

    body {
      font-family: 'Roboto', sans-serif;
       padding-top: 70px; /* Adjust based on your navbar height */
      margin: 0;
      padding: 0;
      transition: background 0.3s, color 0.3s;
    }

    body.dark-mode {
      background: var(--bg-dark);
      color: var(--text-light);
    }

    /* Navbar */
    .navbar {
      transition: all 0.3s ease;
      padding: 0.8rem 1rem;
      background: transparent;
    }
    .navbar.scrolled {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(6px);
      box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
    .dark-mode .navbar.scrolled {
      background: rgba(18, 18, 18, 0.95);
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      color: var(--secondary-color) !important;
    }
    .nav-link {
      color: #f4efefff;
      font-weight: 500;
      transition: all 0.3s;
    }
    .navbar.scrolled .nav-link {
      color: var(--primary-color) !important;
    }
    .nav-link:hover {
      color: var(--secondary-color) !important;
    }

    /* Hero Section */
    .hero-section {
      position: relative;
      min-height: 80vh;
      overflow: hidden;
    }
    .hero-section .carousel-item {
      min-height: 80vh;
      position: relative;
    }
    .hero-section .carousel-item::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.5);
      z-index: 1;
    }
    .hero-section .container {
      position: relative;
      z-index: 2;
    }
    .hero-title {
      font-size: 3.2rem;
    }
    .hero-subtitle {
      font-size: 1.3rem;
    }
    @media (max-width: 992px) {
      .hero-title { font-size: 2.5rem; }
      .hero-subtitle { font-size: 1.1rem; }
    }
    @media (max-width: 576px) {
      .hero-section { min-height: 70vh; padding: 60px 15px; }
      .hero-title { font-size: 1.8rem; }
      .hero-subtitle { font-size: 1rem; }
    }

    /* Dark Mode Toggle */
    .dark-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      transition: all 0.3s;
      z-index: 1000;
    }
    .dark-toggle:hover {
      background: var(--secondary-color);
      color: var(--primary-color);
      transform: scale(1.1);
    }
  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-dark">
  <div class="container">
    <!-- Brand / Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="img/logo1.jpeg" alt="Logo" width="80" height="80" class="me-2">
      <span><h3>Online Examination System</h3></span>
    </a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#register"><i class="fa fa-user-plus me-1"></i>Register</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="modal" data-bs-target="#adminLogin"><i class="fa fa-user-shield me-1"></i>Admin Login</a></li>
        <li class="nav-item"><a class="nav-link" href="feedback.php" target="_blank"><i class="fa fa-comment me-1"></i>Feedback</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="modal" data-bs-target="#developerInfo"><i class="fa fa-code me-1"></i>Developer</a></li>
         <li class="nav-item"><a class="nav-link" href="userlogin.php"><i class="fa fa-user me-1"></i>User Login</a></li>
         <li class="nav-item"><a class="nav-link" href="chatbot.php"><i class="fa fa-robot me-1"></i>AI Chatbot</a></li>
         <li class="nav-item"><a class="nav-link" href="about.php"><i class="fa fa-info-circle me-1"></i>About</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Add body padding to prevent content hiding under navbar -->
<style>
  body {
    padding-top: 70px; /* Adjust if navbar height changes */
  }
</style>


<!-- Hero Section -->
<section class="hero-section text-light">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-inner">
      <!-- Slide 1 -->
      <div class="carousel-item active" style="background: url('img/slide1.jpg') center/cover no-repeat;">
        <div class="d-flex align-items-center justify-content-center text-center" style="min-height: 80vh;">
          <div class="container">
            <h1 class="hero-title fw-bold animate__animated animate__fadeInDown">Welcome to the Online Examination System</h1>
            <p class="hero-subtitle mb-4 animate__animated animate__fadeInUp">Test your knowledge, track progress, and earn certificates — all in one place.</p>
            <a href="#register" class="btn btn-warning btn-lg fw-bold shadow-lg animate__animated animate__zoomIn"><i class="fa fa-user-plus me-2"></i> Get Started</a>
          </div>
        </div>
      </div>
      <!-- Slide 2 -->
      <div class="carousel-item" style="background: url('img/slide2.jpg') center/cover no-repeat;">
        <div class="d-flex align-items-center justify-content-center text-center" style="min-height: 80vh;">
          <div class="container">
            <h1 class="hero-title fw-bold animate__animated animate__fadeInDown">Learn Anytime, Anywhere</h1>
            <p class="hero-subtitle mb-4 animate__animated animate__fadeInUp">Engage with interactive quizzes and improve your skills.</p>
            <a href="#register" class="btn btn-warning btn-lg fw-bold shadow-lg animate__animated animate__zoomIn"><i class="fa fa-user-plus me-2"></i> Get Started</a>
          </div>
        </div>
      </div>
      <!-- Slide 3 -->
      <div class="carousel-item" style="background: url('img/slide3.jpg') center/cover no-repeat;">
        <div class="d-flex align-items-center justify-content-center text-center" style="min-height: 80vh;">
          <div class="container">
            <h1 class="hero-title fw-bold animate__animated animate__fadeInDown">Track Your Progress</h1>
            <p class="hero-subtitle mb-4 animate__animated animate__fadeInUp">Monitor results and earn certificates with ease.</p>
            <a href="#register" class="btn btn-warning btn-lg fw-bold shadow-lg animate__animated animate__zoomIn"><i class="fa fa-user-plus me-2"></i> Get Started</a>
          </div>
        </div>
      </div>
    </div>

     <!-- Slide 4 -->
      <div class="carousel-item" style="background: url('img/slide4.jpg') center/cover no-repeat;">
        <div class="d-flex align-items-center justify-content-center text-center" style="min-height: 80vh;">
      </div>
    </div>

    <!-- Carousel controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>

    <!-- Carousel indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
  </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Registration Section with Background -->
<section id="register" class="py-5" 
         style="background: linear-gradient(135deg, #e5e9d1ff, z#fc9b25ff); min-height: 100vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card shadow-lg border-0 rounded-4 p-4" data-aos="fade-up" 
             style="background-color: rgba(255, 255, 255, 0.95);">
          <h3 class="text-center mb-4 fw-bold text-dark">Create Your Account</h3>
          <form name="form" action="sign.php?q=account.php" onsubmit="return validateForm()" method="POST" novalidate>
            <div class="form-floating mb-3">
              <input name="name" type="text" class="form-control" id="floatingName" placeholder="Full Name" required>
              <label for="floatingName">Full Name</label>
            </div>

            <div class="form-floating mb-3">
              <select name="gender" class="form-select" id="floatingGender" required>
                <option value="">Select Gender</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
              </select>
              <label for="floatingGender">Gender</label>
            </div>

            <div class="form-floating mb-3">
              <input name="college" type="text" class="form-control" id="floatingCollege" placeholder="College Name" required>
              <label for="floatingCollege">College Name</label>
            </div>

            <div class="form-floating mb-3">
              <input name="email" type="email" class="form-control" id="floatingEmail" placeholder="Email ID" required>
              <label for="floatingEmail">Email ID</label>
            </div>

            <div class="form-floating mb-3">
              <input name="mob" type="text" class="form-control" id="floatingMobile" placeholder="Mobile Number" required pattern="\d{10}">
              <label for="floatingMobile">Mobile Number</label>
              <div class="form-text">Enter 10-digit mobile number</div>
            </div>

            <div class="form-floating mb-3">
              <input name="password" type="password" class="form-control" id="floatingPassword" placeholder="Password" required>
              <label for="floatingPassword">Password</label>
            </div>

            <div class="form-floating mb-3">
              <input name="cpassword" type="password" class="form-control" id="floatingCPassword" placeholder="Confirm Password" required>
              <label for="floatingCPassword">Confirm Password</label>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="terms" id="termsCheck" required>
              <label class="form-check-label" for="termsCheck">
                I agree to the <a href="#">Terms & Conditions</a>
              </label>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold shadow-sm">Sign Up</button>
          </form>

          <div class="text-center mt-3 text-dark">
            Already have an account? <a href="userlogin.php" class="text-primary fw-bold">User Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Optional JS for AOS Animations -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, once: true });

  function validateForm() {
    const form = document.forms["form"];
    if(form.password.value !== form.cpassword.value) {
      alert("Passwords do not match!");
      return false;
    }
    return true;
  }
</script>


<!-- Developer Modal -->
<div class="modal fade" id="developerInfo" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded shadow-lg">
      
      <!-- Modal Header -->
      <div class="modal-header bg-light">
        <h5 class="modal-title text-warning">
          <i class="fa fa-code me-1"></i> Developer Info
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body text-center">
        <!-- Profile Image with hover effect -->
        <div class="position-relative mb-3">
          <img src="img/munendra.jpg" class="rounded-circle border border-3 border-warning profile-hover" width="120" height="120" alt="Developer">
        </div>

        <!-- Name & Basic Info -->
        <h5 class="fw-bold">Baghel Munendra</h5>
        <p class="mb-1">🎓 MCA</p>
        <p class="mb-2">📞 +91 8000819488</p>

        <!-- Copy Email Button -->
        <div class="d-flex justify-content-center mb-3">
          <input type="text" id="devEmail" value="munendrabaghel086@gmail.com" class="form-control form-control-sm me-2" readonly style="max-width: 200px;">
          <button class="btn btn-warning btn-sm" onclick="copyEmail()">
            <i class="fa fa-copy"></i> Copy
          </button>
        </div>

        <!-- Social Media Buttons -->
        <div class="mb-3">
          <a href="https://github.com/munendra878" target="_blank" class="btn btn-outline-dark btn-sm me-1">
            <i class="fab fa-github"></i> GitHub
          </a>
          <a href="https://www.linkedin.com/in/baghel-munendrasinh-radheshyam-707946361/" target="_blank" class="btn btn-outline-primary btn-sm me-1">
            <i class="fab fa-linkedin"></i> LinkedIn
          </a>
         
        </div>

        <!-- Accordion for Skills / About -->
        <div class="accordion" id="devAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                About Me
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#devAccordion">
              <div class="accordion-body text-start">
                Passionate web developer with experience in PHP, JavaScript, MySQL, and Bootstrap. Loves building interactive user interfaces and solving complex problems.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                Skills
              </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#devAccordion">
              <div class="accordion-body text-start">
                <ul class="mb-0">
                  <li>PHP, MySQL, JavaScript</li>
                  <li>Bootstrap, HTML5, CSS3</li>
                  <li>Java, Python</li>
                  <li>Version Control: Git & GitHub</li>
                  <li>Problem Solving & Debugging</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

      </div>
      
    </div>
  </div>
</div>

<!-- Copy Email Script -->
<script>
  function copyEmail() {
    const emailField = document.getElementById("devEmail");
    emailField.select();
    emailField.setSelectionRange(0, 99999); // For mobile
    navigator.clipboard.writeText(emailField.value);
    alert("Email copied to clipboard: " + emailField.value);
  }
</script>

<!-- Profile Hover Animation -->
<style>
  .profile-hover {
    transition: transform 0.3s, box-shadow 0.3s;
  }
  .profile-hover:hover {
    transform: scale(1.1);
    box-shadow: 0 0 15px rgba(255, 193, 7, 0.7);
  }
</style>

<!-- Admin Login Modal -->
<div class="modal fade" id="adminLogin" tabindex="-1" aria-labelledby="adminLoginLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content shadow-lg rounded-4 border-0">

      <!-- Modal Header -->
      <div class="modal-header text-white rounded-top-4" 
           style="background: linear-gradient(45deg, #e51d1d, #ff6b6b);">
        <h5 class="modal-title d-flex align-items-center" id="adminLoginLabel">
          <i class="fa fa-shield-alt me-2"></i> Admin Login
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body p-4">
        <form method="post" action="admin.php?q=index.php" class="needs-validation" novalidate>

          <!-- Username -->
          <div class="mb-3">
            <label for="adminUsername" class="form-label fw-semibold">Username</label>
            <div class="input-group">
              <span class="input-group-text bg-warning text-white">
                <i class="fa fa-user"></i>
              </span>
              <input type="text" name="uname" id="adminUsername" 
                     class="form-control border-warning" 
                     placeholder="Enter admin username" required>
              <div class="invalid-feedback">Please enter your username.</div>
            </div>
          </div>

          <!-- Password -->
          <div class="mb-4">
            <label for="adminPassword" class="form-label fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-warning text-white">
                <i class="fa fa-lock"></i>
              </span>
              <input type="password" name="password" id="adminPassword" 
                     class="form-control border-warning" 
                     placeholder="Enter password" required>
              <div class="invalid-feedback">Please enter your password.</div>
            </div>
          </div>

          <!-- Login Button -->
          <button type="submit" name="login" 
                  class="btn w-100 fw-bold py-2 text-white"
                  style="background: linear-gradient(90deg, #e51d1d, #ff6b6b);">
            <i class="fa fa-sign-in-alt me-2"></i> Login
          </button>

        </form>
      </div>

    </div>
  </div>
</div>

<!-- Optional: Form Validation Script -->
<script>
  (function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();
</script>




<!-- Dark Mode Toggle -->
<button class="dark-toggle" id="darkToggle"><i class="fa fa-moon"></i></button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Navbar scroll effect
  window.addEventListener("scroll", function () {
    document.querySelector("nav.navbar").classList.toggle("scrolled", window.scrollY > 50);
  });

  // Form validation
  function validateForm() {
    var p1 = document.form.password.value;
    var p2 = document.form.cpassword.value;
    if (p1 !== p2) {
      alert("Passwords do not match.");
      return false;
    }
    return true;
  }

  // Dark mode toggle
  const darkToggle = document.getElementById("darkToggle");
  const body = document.body;

  // Load saved mode
  if (localStorage.getItem("dark-mode") === "enabled") {
    body.classList.add("dark-mode");
    darkToggle.innerHTML = '<i class="fa fa-sun"></i>';
  }

  darkToggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");
    if (body.classList.contains("dark-mode")) {
      localStorage.setItem("dark-mode", "enabled");
      darkToggle.innerHTML = '<i class="fa fa-sun"></i>';
    } else {
      localStorage.setItem("dark-mode", "disabled");
      darkToggle.innerHTML = '<i class="fa fa-moon"></i>';
    }
  });
</script>
</body>
</html>
<?php include 'footer.php'; ?>