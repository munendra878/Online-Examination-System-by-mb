<?php
session_start();
include_once 'dbConnection.php';

// ✅ Admin security check
if (!isset($_SESSION['key']) || $_SESSION['key'] !== 'mohitSecureKey2025') {
    die("Access Denied!");
}

// ✅ Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $ans_id = intval($_POST['ans_id']);
    $marks = intval($_POST['marks']);

    // ✅ Update marks for the written answer (correct table name)
    $stmt = $con->prepare("UPDATE written_answers SET marks_obtained = ?, is_checked = 1 WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $marks, $ans_id);
        $stmt->execute();
        $stmt->close();
    } else {
        die("Database error: " . $con->error);
    }

    // ✅ Redirect back to admin written exam list
    header("Location: written_exam_admin.php?page=view_submissions&exam_id=" . intval($_POST['exam_id']) . "&status=updated");
    exit();
} else {
    die("Invalid request!");
}
?>
