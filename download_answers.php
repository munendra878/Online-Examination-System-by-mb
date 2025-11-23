<?php
session_start();
include_once 'dbConnection.php';

// Check if user is logged in or admin
if (!isset($_SESSION['email']) && (!isset($_SESSION['key']) || $_SESSION['key'] != 'mohitSecureKey2025')) {
    die("Access Denied!");
}

$email = $_SESSION['email'] ?? '';
$wid = isset($_GET['wid']) ? (int)$_GET['wid'] : 0;

// If admin downloading for a user
if (isset($_GET['user_email']) && isset($_SESSION['key']) && $_SESSION['key'] == 'mohitSecureKey2025') {
    $email = $_GET['user_email'];
}

// Fetch exam
$exam = $con->query("SELECT * FROM written_exams WHERE id=$wid")->fetch_assoc();
if (!$exam) die("Exam not found!");

// Fetch user answers
$answers = $con->query("
    SELECT q.question, a.answer
    FROM written_exam_questions q
    LEFT JOIN written_answers a 
        ON q.id = a.qid AND a.email='$email' AND a.wid = $wid
    WHERE q.exam_id = $wid
    ORDER BY q.id ASC
");




// Generate plain text content
$content = "Answer Sheet for Exam: " . $exam['exam_title'] . "\n";
$content .= "User: $email\n";
$content .= "Date: " . date("Y-m-d H:i:s") . "\n\n";

$qno = 1;
while ($row = $answers->fetch_assoc()) {
    $content .= "Q$qno: " . $row['question'] . "\n";
    $content .= "Answer: " . ($row['answer'] ?? "Not Answered") . "\n\n";
    $qno++;
}

// Force download as text file
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="answersheet_'.$exam['exam_title'].'_'.$email.'.txt"');
echo $content;
exit;
?>
