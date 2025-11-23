<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Online Examination System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f5eeeeff;
        }
        .hero-section {
            background: linear-gradient(135deg, #e08686ff, #1877ddff);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand" style="background-color: #f5eeeeff;">
  <div class="container-fluid">
        <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <span class="fw-bold text-dark black">
        <h1>Online Examination System</h1></span>
    </a>

    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
        <ul class="navbar-nav">
            <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="feedback.php" class="nav-link">Feedback</a></li>
             

            <?php if(isset($_SESSION['email'])) { ?>
                <li class="nav-item"><a href="account.php" class="nav-link">Dashboard</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link text-danger fw-bold">Logout</a></li>
            <?php } else { ?>
                <li class="nav-item"><a href="userlogin.php" class="nav-link">Login</a></li>
            <?php } ?>
        </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <h1 class="display-5 fw-bold">About Our Online Examination System</h1>
    <p class="mt-3">A Secure, Efficient and User-Friendly Platform for Quizzes & Written Exams</p>
</section>

<div class="container my-5">

    <!-- Project Introduction -->
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="fw-bold">📘 Project Overview</h3>
        <p>
            This Online Examination System has been developed as part of the academic requirements of 
            <b>M.C.A. Semester–III (P13A6SDP1 – System Development Project–I)</b>.
            It aims to digitalize and simplify the traditional examination process by providing both
            objective quizzes and descriptive written exams.
        </p>
    </div>

    <!-- Features Section -->
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="fw-bold">✨ Key Features</h3>
        <ul>
            <li>Secure User Registration & Login (Password Hashing)</li>
            <li>Objective Quiz with Automatic Result Evaluation</li>
            <li>Written Exam Module where students type answers online</li>
            <li>Admin Evaluation for Written Exams</li>
            <li>Certificate Generation for Passed Students</li>
            <li>Admin Dashboard for Quiz, Users & Feedback Management</li>
            <li>User Dashboard with Quiz Attempts & Scores</li>
            <li>AI Chatbot for User Assistance</li>
            <li>Responsive Design using Bootstrap 5</li>
        </ul>
    </div>

    <!-- Purpose Section -->
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="fw-bold">🎯 Purpose of the System</h3>
        <p>
            The system is designed to automate the examination workflow—from creating quizzes to evaluating 
            results and awarding certificates. It reduces manual effort, increases accuracy, and ensures quicker 
            examination cycles.
        </p>
    </div>

    <!-- Mission Section -->
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="fw-bold">🚀 Mission</h3>
        <p>
            Our mission is to provide a seamless and efficient examination platform that ensures academic integrity 
            and enhances the learning experience for students and educators.
        </p>
    </div>
    <!-- Developer Section -->
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="fw-bold">👨‍💻 Developer</h3>
        <p>
            <li>This system was developed by Baghel Munendrasinh R </li>
            <li>I was  Studying M.C.A. at Ganpat University, Gujarat, India.</li>
            <li>My passion lies in web development and creating efficient software solutions.</li>
           <li>  For any queries or feedback, feel free to reach out via email:</li> <a href="mailto:mohitbaghel086@gmail.com">mohitbaghel086@gmail.com</a>
        </p>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>