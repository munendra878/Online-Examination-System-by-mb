<?php
session_start();
include_once 'dbConnection.php';

// Admin access check
if(!isset($_SESSION['key']) || $_SESSION['key'] != 'mohitSecureKey2025'){
    die("Access denied");
}

// Get exam ID
$wid = isset($_GET['wid']) ? (int)$_GET['wid'] : 0;

// Handle marks submission
if(isset($_POST['save_marks']) && $wid){
    foreach($_POST['marks'] as $answer_id => $mark){
        $stmt = $con->prepare("UPDATE written_answers SET marks_obtained=?, is_checked=1 WHERE id=?");
        $stmt->bind_param("ii", $mark, $answer_id);
        $stmt->execute();
    }

    // Update total score for each user
    foreach(array_unique($_POST['emails']) as $email){
        $stmt = $con->prepare("
            UPDATE written_results r
            SET r.score = (
                SELECT SUM(marks_obtained) FROM written_answers WHERE wid=r.wid AND email=r.email
            )
            WHERE r.wid=? AND r.email=?
        ");
        $stmt->bind_param("is", $wid, $email);
        $stmt->execute();
    }
    echo "<div class='alert alert-success text-center my-3'>Marks updated successfully!</div>";
}

// Fetch exam info
if($wid){
    $exam = $con->query("SELECT * FROM written_exams WHERE id=$wid")->fetch_assoc();
    if(!$exam) die("Exam not found");

    // Fetch all users who attempted this exam
    $usersRes = $con->query("
        SELECT r.email, r.score, r.date,
        (SELECT COUNT(*) FROM written_answers a WHERE a.wid=$wid AND a.email=r.email AND a.is_checked=0) AS pending
        FROM written_results r
        WHERE r.wid=$wid
        ORDER BY r.date DESC
    ");
} else {
    // List exams
    $exams = $con->query("SELECT * FROM written_exams ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Written Exams</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {
        background-color: #f8f9fa;
    }
    .list-group-item:hover {
        background-color: #e9ecef;
        transition: 0.3s;
    }
    .card-header {
        background-color: #343a40;
        color: #fff;
    }
    .card-body table td, .card-body table th {
        vertical-align: middle;
    }
    .btn-sm {
        min-width: 100px;
    }
</style>
</head>
<body>
<div class="container my-5">

<?php if(!$wid): ?>
    <h2 class="mb-4 text-primary"><i class="fas fa-file-alt me-2"></i>Written Exams</h2>
    <div class="list-group shadow-sm">
        <?php while($exam = $exams->fetch_assoc()):
            $exam_id = $exam['id'];
            $totalQ = $con->query("SELECT COUNT(*) AS total FROM written_exam_questions WHERE exam_id=$exam_id")->fetch_assoc()['total'];
        ?>
        <a href="?wid=<?php echo $exam_id; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1"><?php echo htmlspecialchars($exam['exam_title']); ?></h5>
                <small class="text-muted">Total Questions: <?php echo $totalQ; ?></small>
            </div>
            <span class="btn btn-sm btn-warning"><i class="fas fa-marker"></i> Mark Exam</span>
        </a>
        <?php endwhile; ?>
    </div>

<?php else: ?>
    <h2 class="mb-4 text-success"><i class="fas fa-users me-2"></i><?php echo htmlspecialchars($exam['exam_title']); ?> - User Results</h2>
    <form method="post">
        <input type="hidden" name="wid" value="<?php echo $wid; ?>">
        <?php 
        $emails = [];
        while($user = $usersRes->fetch_assoc()): 
            $emails[] = $user['email'];
            $answers = $con->query("
                SELECT a.id, a.answer, a.marks_obtained, a.is_checked, q.question, q.marks
                FROM written_answers a
                JOIN written_exam_questions q ON q.id=a.qid
                WHERE a.wid=$wid AND a.email='".$user['email']."'
                ORDER BY q.id ASC
            ");
        ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($user['email']); ?> |
                    <strong>Score: <?php echo $user['score']; ?></strong> |
                    <small><?php echo date("d M Y H:i", strtotime($user['date'])); ?></small>
                </span>
                <?php if($user['pending']==0): ?>
                    <a href="download_certificate.php?wid=<?php echo $wid; ?>&email=<?php echo urlencode($user['email']); ?>" target="_blank" class="btn btn-sm btn-success">
                        <i class="fas fa-certificate me-1"></i> Certificate
                    </a>
                <?php else: ?>
                    <span class="badge bg-warning">Pending Review</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover m-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Question</th>
                            <th>Answer</th>
                            <th>Marks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($a = $answers->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['question']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($a['answer'])); ?></td>
                            <td>
                                <input type="number" name="marks[<?php echo $a['id']; ?>]" value="<?php echo $a['marks_obtained'] ?? 0; ?>" min="0" max="<?php echo $a['marks']; ?>" class="form-control form-control-sm" required>
                                <?php if($a['is_checked']): ?>
                                    <span class="badge bg-success mt-1 d-block">Checked</span>
                                <?php else: ?>
                                    <span class="badge bg-warning mt-1 d-block">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endwhile; ?>
        <?php foreach($emails as $em): ?>
            <input type="hidden" name="emails[]" value="<?php echo htmlspecialchars($em); ?>">
        <?php endforeach; ?>
        <button type="submit" name="save_marks" class="btn btn-lg btn-primary mt-3">
            <i class="fas fa-save me-1"></i> Save All Marks
        </button>
    </form>
<?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
