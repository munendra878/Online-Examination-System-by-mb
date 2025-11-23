<?php
include_once 'dbConnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ref = $_GET['q'] ?? 'feedback.php';

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $feedback = trim($_POST['feedback']);

    if (empty($name) || empty($email) || empty($feedback)) {
        header("Location: $ref?w=Please fill all required fields");
        exit();
    }

    $datetime = date("Y-m-d H:i:s");

    // Let MySQL handle the auto-increment ID
    $stmt = $con->prepare("INSERT INTO feedback (name, email, subject, feedback, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $subject, $feedback, $datetime);

    if ($stmt->execute()) {
        header("Location: $ref?q=Thank you for your valuable feedback");
        exit();
    } else {
        die("Error: " . $stmt->error);
    }
} else {
    header("Location: feedback.php");
    exit();
}
?>
