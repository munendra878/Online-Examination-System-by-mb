<?php
session_start();
include_once 'dbConnection.php';

// ✅ Admin check
if(!isset($_SESSION['key']) || $_SESSION['key'] != 'mohitSecureKey2025'){
    die("Access Denied!");
}

// Fetch all quizzes
$quizRes = $con->query("SELECT eid, title FROM quiz ORDER BY date DESC");

// Handle form submission
if(isset($_POST['submit'])){
    $eid = $_POST['eid'];
    $qns = trim($_POST['qns']);
    $sn  = (int)$_POST['sn'];
    $options = $_POST['options'];            // array of 4 options
    $correctIndex = (int)$_POST['correct']; // 0-3

    // Validation
    if(empty($eid) || empty($qns) || count($options) != 4 || $correctIndex < 0 || $correctIndex > 3){
        echo "<div class='alert alert-danger'>Invalid input! Make sure all fields are filled correctly.</div>";
    } else {
        // Insert question
        $stmtQ = $con->prepare("INSERT INTO questions (eid, qns, sn) VALUES (?, ?, ?)");
        $stmtQ->bind_param("ssi", $eid, $qns, $sn);

        if($stmtQ->execute()){
            $qid = $con->insert_id; // inserted question ID
            $ansid = 0;

            // Insert options
            foreach($options as $i => $opt){
                $isCorrect = ($i === $correctIndex) ? 1 : 0;
                $stmtO = $con->prepare("INSERT INTO options (qid, `option`, answer) VALUES (?, ?, ?)");
                $stmtO->bind_param("isi", $qid, $opt, $isCorrect);
                $stmtO->execute();

                if($isCorrect){
                    $ansid = $con->insert_id; // correct option ID
                }
            }

            // Insert correct answer
            $stmtA = $con->prepare("INSERT INTO answer (qid, ansid) VALUES (?, ?)");
            $stmtA->bind_param("ii", $qid, $ansid);
            $stmtA->execute();

            echo "<div class='alert alert-success'>Question added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: ".$con->error."</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Question</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: #f8f9fa;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 5px rgba(13,110,253,.5);
    }
    .option-input {
        transition: 0.3s;
    }
    .option-input:focus {
        background-color: #e7f1ff;
    }
</style>
</head>
<body>
<div class="container my-5">
    <div class="card p-4">
        <h2 class="mb-4 text-center">Add Question to Quiz</h2>

        <form method="post">
            <!-- Quiz Selector -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Quiz</label>
                <select name="eid" class="form-select" required>
                    <option value="">-- Select Quiz --</option>
                    <?php while($quiz = $quizRes->fetch_assoc()): ?>
                        <option value="<?php echo $quiz['eid']; ?>">
                            <?php echo htmlspecialchars($quiz['title']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Question Text -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Question Text</label>
                <textarea name="qns" class="form-control" rows="3" placeholder="Enter the question here..." required></textarea>
            </div>

            <!-- Serial Number -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Serial Number</label>
                <input type="number" name="sn" class="form-control" placeholder="1, 2, 3..." required>
            </div>

            <!-- Options -->
            <h5 class="mt-4 mb-3">Options (4)</h5>
            <div class="row g-2">
                <?php for($i=0; $i<4; $i++): ?>
                <div class="col-md-6">
                    <input type="text" name="options[]" class="form-control option-input" placeholder="Option <?php echo $i+1; ?>" required>
                </div>
                <?php endfor; ?>
            </div>

            <!-- Correct Option -->
            <div class="mb-4 mt-3">
                <label class="form-label fw-semibold">Correct Option (0-3)</label>
                <input type="number" name="correct" class="form-control" min="0" max="3" placeholder="Enter correct option index" required>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" name="submit" class="btn btn-primary btn-lg">Add Question</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>