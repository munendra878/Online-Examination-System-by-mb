<?php
session_start();
include_once 'dbConnection.php';

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: userlogin.php");
    exit();
}

// Handle login submission
$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $con->prepare("SELECT name, password FROM user WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $row['name'];
            header("Location: account.php?q=1");
            exit();
        } else {
            $errorMsg = "Wrong Email or Password!";
        }
    } else {
        $errorMsg = "Wrong Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Online Examination</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-size: cover;
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 60px);
        }
        .login-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <h3 class="text-center login-title mb-4">User Login</h3>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['email'])): ?>
            <!-- Show Login Form -->
            <form action="" method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        <?php else: ?>
            <!-- Show Logout Button if logged in -->
            <div class="text-center">
                <p class="mb-3">Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></p>
                <a href="userlogin.php?logout=1" class="btn btn-danger w-100">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>