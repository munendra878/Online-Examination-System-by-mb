<?php
session_start();
include_once 'dbConnection.php';

// ✅ Secure admin check
if (!isset($_SESSION['key']) || $_SESSION['key'] !== 'mohitSecureKey2025') {
    die("Access Denied!");
}

$page = isset($_GET['page']) ? $_GET['page'] : 'list';

// =================== ADD EXAM ===================
if ($page == 'add_exam' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $con->prepare("INSERT INTO written_exams (exam_title, exam_description) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $description);
    $stmt->execute();
    $stmt->close();
    $page = 'list';
}

// =================== ADD QUESTION ===================
if ($page == 'add_question' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = intval($_POST['exam_id']);
    $question = $_POST['question'];
    $marks = intval($_POST['marks']);

    $stmt = $con->prepare("INSERT INTO written_exam_questions (exam_id, question, marks) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $exam_id, $question, $marks);
    $stmt->execute();
    $stmt->close();
    $page = 'list';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Written Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: #f8f9fa;
}
.card-header {
    background-color: #0d6efd;
    color: white;
}
.table td, .table th {
    vertical-align: middle;
}
</style>
</head>
<body class="container my-5">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Written Exam Management</h2>
    <div>
        <a href="?page=list" class="btn btn-primary me-2"><i class="fas fa-list"></i> All Exams</a>
        <a href="?page=new" class="btn btn-success"><i class="fas fa-plus"></i> Add Exam</a>
    </div>
</div>

<?php if ($page == 'list'): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header"><i class="fas fa-list"></i> All Written Exams</div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $res = $con->query("SELECT * FROM written_exams ORDER BY created_at DESC");
                while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['exam_title']) ?></td>
                        <td><?= htmlspecialchars($row['exam_description']) ?></td>
                        <td class="text-center">
                            <a href='?page=add_q&exam_id=<?= $row['id'] ?>' class='btn btn-sm btn-info'><i class="fas fa-plus"></i> Question</a>
                            <a href='?page=view_submissions&exam_id=<?= $row['id'] ?>' class='btn btn-sm btn-warning'><i class="fas fa-eye"></i> Submissions</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($page == 'new'): ?>
    <div class="card shadow-sm">
        <div class="card-header"><i class="fas fa-plus"></i> Add New Written Exam</div>
        <div class="card-body">
            <form method="post" action="?page=add_exam">
                <div class="mb-3">
                    <label>Exam Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter exam title" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Exam description" required></textarea>
                </div>
                <button class="btn btn-success"><i class="fas fa-save"></i> Add Exam</button>
            </form>
        </div>
    </div>

<?php elseif ($page == 'add_q' && isset($_GET['exam_id'])): ?>
    <div class="card shadow-sm">
        <div class="card-header"><i class="fas fa-plus"></i> Add Question to Exam #<?= intval($_GET['exam_id']) ?></div>
        <div class="card-body">
            <form method="post" action="?page=add_question">
                <input type="hidden" name="exam_id" value="<?= intval($_GET['exam_id']) ?>">
                <div class="mb-3">
                    <label>Question</label>
                    <textarea name="question" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Marks</label>
                    <input type="number" name="marks" class="form-control" min="1" required>
                </div>
                <button class="btn btn-info"><i class="fas fa-plus-circle"></i> Add Question</button>
            </form>
        </div>
    </div>

<?php elseif ($page == 'view_submissions' && isset($_GET['exam_id'])): ?>
    <div class="card shadow-sm">
        <div class="card-header"><i class="fas fa-file-alt"></i> Submissions for Exam #<?= intval($_GET['exam_id']) ?></div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Marks</th>
                        <th class="text-center">Award Marks</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $exam_id = intval($_GET['exam_id']);
                $res = $con->query("
                    SELECT wa.id AS ans_id, u.name, wq.question, wa.answer, wa.marks_obtained
                    FROM written_answers wa
                    JOIN user u ON wa.email = u.email
                    JOIN written_exam_questions wq ON wa.qid = wq.id
                    WHERE wa.wid = $exam_id
                ");
                while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['question']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['answer'])) ?></td>
                        <td><?= htmlspecialchars($row['marks_obtained']) ?></td>
                        <td>
                            <form method="post" action="evaluate.php" class="d-flex gap-2">
                                <input type="hidden" name="ans_id" value="<?= $row['ans_id'] ?>">
                                <input type="number" name="marks" class="form-control" style="max-width:80px;" value="<?= $row['marks_obtained'] ?>" required>
                                <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
