<?php
session_start();
include_once 'dbConnection.php';

$ref = $_GET['q'] ?? 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepare secure query
    $stmt = $con->prepare("SELECT name, password FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // ✅ Verify password (assuming you stored with password_hash)
        if (password_verify($password, $row['password'])) {
            $_SESSION["name"] = $row['name'];
            $_SESSION["email"] = $email;

            header("Location: account.php?q=1");
            exit();
        }
    }

    // If login fails
    header("Location: $ref?w=Wrong Username or Password");
    exit();
}
?>
