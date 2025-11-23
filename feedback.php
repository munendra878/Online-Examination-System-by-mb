<?php
session_start();
include_once 'dbConnection.php';

// Show alert message if redirected
if (isset($_GET['w'])) {
    echo '<script>alert("' . htmlspecialchars($_GET['w']) . '");</script>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Examination App - Feedback</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:400,700,300" rel="stylesheet">

<style>
    body {
        font-family: 'Roboto', sans-serif;
        background: url('img/bg.jpg') no-repeat center center fixed;
        background-size: cover;
        color: #333;
    }
    .overlay {
        background: rgba(255, 255, 255, 0.85);
        min-height: 100vh;
        padding-bottom: 50px;
    }
    .navbar {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .navbar-brand img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 10px;
    }
    .feedback-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        padding: 2rem;
    }
    footer {
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 15px 0;
        text-align: center;
        margin-top: 30px;
    }
</style>
</head>
<body>

<div class="overlay">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg px-3" style="background: #0f1010;">
        
        <!-- Logo & Brand -->
        <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-3">
        <a class="fw-semibold text-white text-decoration-none" href="#">
            <h3 class="m-0">Online Examination System</h3>
        </a>

        <!-- Right Side -->
        <div class="ms-auto">
            <?php if (!isset($_SESSION['email'])): ?>
                <!-- Show Sign In when user is NOT logged in -->
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Sign In</a>
            <?php else: ?>
                <!-- Show Logout when user IS logged in -->
                <a href="logout.php?q=index.php" class="btn btn-danger">Logout</a>
            <?php endif; ?>
        </div>

    </nav>

    <!-- Feedback Section -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="feedback-card">
                    <h2 class="text-center mb-4">Feedback / Report a Problem</h2>

                    <?php if (isset($_GET['q'])): ?>
                        <div class="alert alert-success text-center">
                            <?php echo htmlspecialchars($_GET['q']); ?>
                        </div>
                    <?php else: ?>
                        <p>You can send us your feedback directly via email:</p>
                        <p><a href="mailto:mohithel086@gmail.com">mohithel086@gmail.com</a></p>
                        <p>Or fill in the form below:</p>
                        <form method="post" action="feed.php?q=feedback.php">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="Enter subject">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">E-Mail Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Feedback</label>
                                <textarea name="feedback" rows="5" class="form-control" placeholder="Write feedback here..." required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" name="submit" class="btn btn-primary px-4">Submit</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<!-- Sign In Modal -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log In</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="login.php?q=index.php" method="POST">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Enter your email-id">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Enter your password">
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Log in</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>