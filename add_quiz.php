<?php
session_start();
include_once 'dbConnection.php';

// Admin check
if(!isset($_SESSION['key']) || $_SESSION['key'] != 'mohitSecureKey2025'){
    die("Access Denied!");
}

if(isset($_POST['submit'])){
    $eid   = uniqid('q');  // Unique Quiz ID
    $title = $_POST['title'];
    $total = (int)$_POST['total'];
    $tag   = $_POST['tag'];
    $sahi  = (int)$_POST['sahi'];
    $wrong = (int)$_POST['wrong'];
    $time  = (int)$_POST['time'];
    $date  = date("Y-m-d H:i:s");

    $stmt = $con->prepare("INSERT INTO quiz (eid, title, total, tag, sahi, wrong, time, date) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssiiiiis", $eid, $title, $total, $tag, $sahi, $wrong, $time, $date);

    if($stmt->execute()){
        echo "<div class='alert alert-success'>Quiz added successfully! Quiz ID: $eid</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: ".$con->error."</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Quiz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f8f9fa;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 5px rgba(13,110,253,.5);
    }
    label {
        font-weight: 600;
    }
    .btn-primary {
        transition: 0.3s;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
    }
</style>
</head>
<body>
<div class="container my-5">
    <div class="card p-4 mx-auto" style="max-width: 600px;">
        <h2 class="mb-4 text-center">Add New Quiz</h2>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Quiz Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter quiz title" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Questions</label>
                <input type="number" name="total" class="form-control" placeholder="e.g., 10" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tag</label>
                <input type="text" name="tag" class="form-control" placeholder="e.g., Science, Math" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Marks for Correct Answer</label>
                    <input type="number" name="sahi" class="form-control" placeholder="e.g., 5" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Marks for Wrong Answer</label>
                    <input type="number" name="wrong" class="form-control" placeholder="e.g., -2" required>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label class="form-label">Time (in minutes)</label>
                <input type="number" name="time" class="form-control" placeholder="e.g., 30" required>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" name="submit" class="btn btn-primary btn-lg">Add Quiz</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
