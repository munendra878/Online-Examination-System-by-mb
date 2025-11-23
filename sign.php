<?php
session_start();
include_once 'dbConnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $gender   = $_POST['gender'];
    $password = $_POST['password'];
    $contact  = trim($_POST['mob']);
    $college  = trim($_POST['college']);

    // Format name
    $name = ucwords(strtolower($name));

    // ✅ Validate input
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("location:index.php?q7=Invalid email format!");
        exit();
    }
    if (strlen($password) < 6) {
        header("location:index.php?q7=Password must be at least 6 characters!");
        exit();
    }

    // ✅ Check if email already exists
    $stmt = $con->prepare("SELECT email FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("location:index.php?q7=Email already registered!");
        exit();
    }

    // ✅ Hash password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert new user
    $stmt = $con->prepare("INSERT INTO user (name, email, password, mob, gender, college) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $hashedPassword, $contact, $gender, $college);

    if ($stmt->execute()) {
        // Auto login after registration
        $_SESSION['email'] = $email;
        $_SESSION['name']  = $name;

        header("location:account.php?q=1");
        exit();
    } else {
        header("location:index.php?q7=Registration failed. Try again.");
        exit();
    }
}
?>
