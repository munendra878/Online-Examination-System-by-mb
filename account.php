<?php
session_start();
include_once 'dbConnection.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$name = $_SESSION['name'] ?? 'User';

// Fetch user data
$stmt = $con->prepare("SELECT * FROM user WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$profileImage = !empty($userData['profile_pic']) ? $userData['profile_pic'] : 'uploads/default.png';

// HTML escape helper
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Error message for quiz answer
$errorMsg = '';

// --- QUIZ ANSWER SUBMISSION ---
if (isset($_GET['q'], $_GET['step']) && $_GET['q'] === 'quiz' && $_GET['step'] == 2) {
    $eid = $_GET['eid'];
    $n = intval($_GET['n']);
    $totalQ = intval($_GET['t']);
    $qid = $_GET['qid'];

    if (!isset($_POST['ans'])) {
        $errorMsg = "Please select an answer before submitting.";
    } else {
        $ans = intval($_POST['ans']);
        if (!isset($_SESSION['answers'])) $_SESSION['answers'] = [];
        $_SESSION['answers'][$qid] = $ans;

        if ($n < $totalQ) {
            header("Location: account.php?q=quiz&eid=$eid&n=" . ($n + 1) . "&t=$totalQ");
            exit();
        } else {
            // Calculate score
            $stmt = $con->prepare("SELECT * FROM quiz WHERE eid=?");
            $stmt->bind_param("s", $eid);
            $stmt->execute();
            $quiz = $stmt->get_result()->fetch_assoc();
            $sahi = $quiz['sahi'];
            $wrong = $quiz['wrong'];

            $stmt = $con->prepare("SELECT qid FROM questions WHERE eid=? ORDER BY sn ASC");
            $stmt->bind_param("s", $eid);
            $stmt->execute();
            $questions = $stmt->get_result();

            $correctCount = 0;
            $wrongCount = 0;

            while ($question = $questions->fetch_assoc()) {
                $qid2 = $question['qid'];
                $stmtOpt = $con->prepare("SELECT optionid FROM options WHERE qid=? AND answer=1 LIMIT 1");
                $stmtOpt->bind_param("s", $qid2);
                $stmtOpt->execute();
                $optRes = $stmtOpt->get_result()->fetch_assoc();
                $correctOption = $optRes['optionid'] ?? 0;

                if (isset($_SESSION['answers'][$qid2])) {
                    if ($_SESSION['answers'][$qid2] == $correctOption) $correctCount++;
                    else $wrongCount++;
                } else {
                    $wrongCount++;
                }
            }

            $score = max(0, ($correctCount * $sahi) - ($wrongCount * $wrong));

            // Insert history if not exists
            $stmt = $con->prepare("SELECT * FROM history WHERE email=? AND eid=?");
            $stmt->bind_param("ss", $email, $eid);
            $stmt->execute();
            if ($stmt->get_result()->num_rows == 0) {
                $date = date("Y-m-d H:i:s");
                $stmtIns = $con->prepare("INSERT INTO history(email, eid, score, correct, wrong, date) VALUES(?,?,?,?,?,?)");
                $stmtIns->bind_param("ssiiis", $email, $eid, $score, $correctCount, $wrongCount, $date);
                $stmtIns->execute();
            }

            unset($_SESSION['answers']);
            header("Location: account.php?q=result&eid=$eid");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
<style>
body { background: #f8f9fa; font-family: Arial, sans-serif; }
.navbar { background-color: #0f0d0dff !important; }
.navbar-brand { font-weight: bold; color: #000000ff !important; } /* Hide old sidebar */
.main-content { padding: 50px 20px; }
.dashboard-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
.card { cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; border-radius: 12px; }
.card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
.card i { font-size: 2.5rem; }
.card-title { font-size: 1.2rem; font-weight: 600; margin-top: 10px; }
.profile-section { text-align: center; margin-bottom: 40px; }
.profile-pic { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #0d6efd; }
.chatbot-card {
    transition: 0.3s;
    border-radius: 15px;
    cursor: pointer;
}

.chatbot-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
}

.chatbot-card i {
    animation: pulse 1.6s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 0.9; }
    50% { transform: scale(1.12); opacity: 1; }
    100% { transform: scale(1); opacity: 0.9; }
}

</style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top shadow-sm" style="background-color: #eb1f1fff;">
  <div class="container-fluid">
    <!-- Brand -->
     <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
    <a class="me-3 fw-semibold text-white" href="#" style="color: white; text-decoration: none;">
      <h3>Online Examination System</h3>
    </a>

    <!-- Right side: Welcome + Logout -->
    <div class="d-flex align-items-center ms-auto">
      <span class="navbar-text fw-semibold text-white me-3">
        Welcome, <span class="text-warning"><?= htmlspecialchars($name) ?></span>
      </span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      <div>&nbsp;</div>
       <a href="feedback.php" class="btn btn-danger btn-sm">Feedback</a>
    </div>
  </div>
</nav>
<!-- Add spacing to prevent content hiding under fixed navbar -->
<div style="height: 70px;"></div>



<!--- MAIN CONTENT AREA --->
<div class="main-content">
<div class="profile-section">
    <img src="<?php echo e($profileImage); ?>" class="profile-pic mb-2" />
    <p class="text-muted">Welcome to your dashboard</p>
</div>

<div class="dashboard-cards">
    <a href="account.php" class="text-decoration-none text-dark">
        <div class="card p-4 text-center bg-white">
            <i class="fas fa-home text-primary"></i>
            <div class="card-title">Dashboard</div>
            <div class="text-muted">Overview of your activity</div>
        </div>
    </a>

    <a href="account.php?q=history" class="text-decoration-none text-dark">
        <div class="card p-4 text-center bg-white">
            <i class="fas fa-history text-warning"></i>
            <div class="card-title">Quiz History</div>
            <div class="text-muted">Check past quizzes</div>
        </div>
    </a>

    <a href="account.php?q=editprofile" class="text-decoration-none text-dark">
        <div class="card p-4 text-center bg-white">
            <i class="fas fa-user-edit text-success"></i>
            <div class="card-title">Edit Profile</div>
            <div class="text-muted">Update your information</div>
        </div>
    </a>

    <a href="account.php?q=changepassword" class="text-decoration-none text-dark">
        <div class="card p-4 text-center bg-white">
            <i class="fas fa-key text-danger"></i>
            <div class="card-title">Change Password</div>
            <div class="text-muted">Secure your account</div>
        </div>
    </a>

    <a href="written.php" class="text-decoration-none text-dark">
        <div class="card p-4 text-center bg-white">
            <i class="fas fa-pen text-info"></i>
            <div class="card-title">Written Exams</div>
            <div class="text-muted">Attempt new exams</div>
        </div>
    </a>

    <a href="account.php?q=Written_History" class="text-decoration-none text-dark">
        <div class="card p-4 text-center bg-white">
            <i class="fas fa-award text-warning"></i>
            <div class="card-title">Written History</div>
            <div class="text-muted">Check your scores</div>
        </div>
    </a>

<!-- Chatbot -->
<a href="chatbot.php" class="text-decoration-none text-dark">
    <div class="card p-4 text-center bg-white chatbot-card">
        <i class="fas fa-robot text-primary mb-2" style="font-size: 36px;"></i>
        <div class="card-title fw-bold">AI Chatbot</div>
        <div class="text-muted">Ask questions & get instant help</div>
    </div>
</a>

</div>
</div>


<div class="main-content">
<h3>Welcome, <?php echo e($name); ?></h3>

<?php
// ---------------------- QUIZ DISPLAY ----------------------
if (isset($_GET['q']) && $_GET['q']=='quiz') {
    $step = $_GET['step'] ?? 1;
    $eid = $_GET['eid'];
    $n = isset($_GET['n']) ? intval($_GET['n']) : 1;

    $stmt = $con->prepare("SELECT * FROM quiz WHERE eid=?");
    $stmt->bind_param("s", $eid);
    $stmt->execute();
    $quiz = $stmt->get_result()->fetch_assoc();
    $totalQ = intval($quiz['total']);

    $stmt = $con->prepare("SELECT * FROM questions WHERE eid=? AND sn=?");
    $stmt->bind_param("si", $eid, $n);
    $stmt->execute();
    $question = $stmt->get_result()->fetch_assoc();
    if (!$question) { echo "<div class='alert alert-danger'>Question not found.</div>"; exit; }

    $qid = $question['qid'];
    $stmtOpt = $con->prepare("SELECT * FROM options WHERE qid=?");
    $stmtOpt->bind_param("s", $qid);
    $stmtOpt->execute();
    $optionsRes = $stmtOpt->get_result();

    $selectedAns = $_SESSION['answers'][$qid] ?? ($_POST['ans'] ?? 0);
    ?>
    <div class="card p-4">
      <h4>Question <?php echo $n; ?> of <?php echo $totalQ; ?></h4>
      <p><?php echo e($question['qns']); ?></p>
      <?php if($errorMsg): ?><div class="alert alert-danger"><?php echo e($errorMsg); ?></div><?php endif; ?>
      <form method="POST" action="account.php?q=quiz&step=2&eid=<?php echo e($eid); ?>&n=<?php echo $n; ?>&t=<?php echo $totalQ; ?>&qid=<?php echo e($qid); ?>">
        <?php while($opt = $optionsRes->fetch_assoc()): 
            $checked = ($opt['optionid']==$selectedAns) ? 'checked' : '';
        ?>
          <div class="form-check">
            <input type="radio" class="form-check-input" name="ans" value="<?php echo e($opt['optionid']); ?>" <?php echo $checked; ?> required>
            <label class="form-check-label"><?php echo e($opt['option']); ?></label>
          </div>
        <?php endwhile; ?>
        <button class="btn btn-primary mt-3">Submit Answer</button>
      </form>
      <div class="mt-3 d-flex justify-content-between">
        <a href="account.php?q=quiz&eid=<?php echo e($eid); ?>&n=<?php echo max(1,$n-1); ?>" class="btn btn-secondary <?php echo ($n<=1)?'disabled':'';?>">Previous</a>
        <a href="account.php?q=quiz&eid=<?php echo e($eid); ?>&n=<?php echo min($totalQ,$n+1); ?>" class="btn btn-secondary <?php echo ($n>=$totalQ)?'disabled':'';?>">Next</a>
      </div>
    </div>
    <?php
}

// --- RESULT DISPLAY ---
elseif (isset($_GET['q']) && $_GET['q']=='result') {
    $eid = $_GET['eid'];
    $stmt = $con->prepare("SELECT * FROM history WHERE email=? AND eid=? ORDER BY date DESC LIMIT 1");
    $stmt->bind_param("ss", $email, $eid);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) {
        echo "<div class='alert alert-warning'>You have not attempted this quiz.</div>";
    } else {
        $row = $res->fetch_assoc();
        ?>
        <div class="card p-4">
          <h4>Result for Quiz: <?php echo e($eid); ?></h4>
          <p><strong>Score:</strong> <?php echo e($row['score']); ?></p>
          <p><strong>Correct:</strong> <?php echo e($row['correct']); ?></p>
          <p><strong>Wrong:</strong> <?php echo e($row['wrong']); ?></p>
          <p><strong>Date:</strong> <?php echo e($row['date']); ?></p>
          <a href="certificate.php?email=<?php echo urlencode($email); ?>&eid=<?php echo urlencode($eid); ?>" class="btn btn-success">Download Certificate</a>
        </div>
        <?php
    }
}
// --- DASHBOARD / QUIZ LIST ---
elseif (!isset($_GET['q']) || $_GET['q']=='') {
?>
<div class="row">

    <!-- QUIZZES -->
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Available Quizzes</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr><th>Title</th><th>Marks</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        $res = $con->query("SELECT * FROM quiz ORDER BY date DESC");
                        while($quiz = $res->fetch_assoc()):
                            $eid = (int)$quiz['eid'];
                            $marks = $quiz['total'] * $quiz['sahi'];
                            $stmtChk = $con->prepare("SELECT 1 FROM history WHERE eid=? AND email=?");
                            $stmtChk->bind_param("is",$eid,$email); $stmtChk->execute();
                            $attempted = $stmtChk->get_result()->num_rows>0;
                        ?>
                            <tr>
                                <td><?php echo e($quiz['title']); ?></td>
                                <td><?php echo e($marks); ?></td>
                                <td>
                                    <?php if($attempted): ?>
                                        <a href="account.php?q=result&eid=<?php echo $eid; ?>" class="btn btn-success btn-sm">View Result</a>
                                    <?php else: ?>
                                        <a href="account.php?q=quiz&eid=<?php echo $eid; ?>" class="btn btn-primary btn-sm">Start Quiz</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- WRITTEN EXAMS -->
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Available Written Exams</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr><th>Exam Title</th><th>Time (min)</th><th>Action</th>
                        </thead>
                        <tbody>
                        <?php
                        $res2 = $con->query("SELECT * FROM written_exams WHERE status='active' ORDER BY created_at DESC");
                        while($exam = $res2->fetch_assoc()):
                            $wid = (int)$exam['id'];
                            $attempted = $con->query("SELECT 1 FROM written_results WHERE wid=$wid AND email='$email'")->num_rows > 0;
                        ?>
                            <tr>
                                <td><?php echo e($exam['exam_title']); ?></td>
                                <td><?php echo $attempted ? '<span class="badge bg-success">Attempted</span>' : '<span class="badge bg-primary">Not Attempted</span>'; ?></td>
                                <td>
                                    <?php if($attempted): ?>
                                        <a href="written.php?action=result&wid=<?php echo $wid; ?>" class="btn btn-success btn-sm">View Result</a>
                                    <?php else: ?>
                                        <a href="written.php?action=attempt&wid=<?php echo $wid; ?>" class="btn btn-primary btn-sm">Start Exam</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
<?php
}


// --- QUIZ HISTORY ---
elseif (isset($_GET['q']) && $_GET['q']=='history'){
    $stmt = $con->prepare("SELECT * FROM history WHERE email=? ORDER BY date DESC");
    $stmt->bind_param("s",$email); $stmt->execute(); $res=$stmt->get_result();
    ?>
    <div class="card">
      <div class="card-body">
        <h4>Your Quiz History</h4>
         <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
        <tr><th>Quiz ID</th><th>Quiz Name</th><th>Correct</th><th>Wrong</th><th>Date</th><th>Action</th></tr></thead>
         
          <tbody>
            <?php while($row=$res->fetch_assoc()): ?>
            <tr>
              <td><?php echo e($row['eid']); ?></td>
                <td><?php 
                    $quizTitle = $con->query("SELECT title FROM quiz WHERE eid=" . (int)$row['eid'])->fetch_assoc()['title'] ?? 'N/A';
                    echo e($quizTitle);
                ?></td>
              <td><?php echo e($row['correct']); ?></td>
              <td><?php echo e($row['wrong']); ?></td>
              <td><?php echo e($row['date']); ?></td>
              <td>
                <a href="account.php?q=result&eid=<?php echo e($row['eid']); ?>" class="btn btn-success btn-sm">View Result</a>
                <a href="certificate.php?email=<?php echo urlencode($email); ?>&eid=<?php echo urlencode($row['eid']); ?>" class="btn btn-primary btn-sm">Download Certificate</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php
}

// --- EDIT PROFILE ---
elseif (isset($_GET['q']) && $_GET['q'] === 'editprofile') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
        $newName = trim(mysqli_real_escape_string($con, $_POST['name']));
        $college = trim(mysqli_real_escape_string($con, $_POST['college']));
        $profilePicPath = '';

        if (!empty($_FILES['profile_pic']['name'])) {
            $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];
            if (in_array($ext,$allowed) && $_FILES['profile_pic']['size'] <= 2*1024*1024) {
                $profilePicPath = "uploads/profile_" . time() . "." . $ext;
                if (move_uploaded_file($_FILES['profile_pic']['tmp_name'],$profilePicPath)) {
                    mysqli_query($con,"UPDATE user SET name='$newName', college='$college', profile_pic='$profilePicPath' WHERE email='$email'");
                    $_SESSION['name'] = $newName;
                    $profileImage = $profilePicPath;
                    echo "<div class='alert alert-success'>Profile updated successfully.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Failed to upload profile picture.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Invalid file type or file too large (max 2MB).</div>";
            }
        } else {
            mysqli_query($con,"UPDATE user SET name='$newName', college='$college' WHERE email='$email'");
            $_SESSION['name'] = $newName;
            echo "<div class='alert alert-success'>Profile updated successfully.</div>";
        }
    }

    $user = mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM user WHERE email='$email'"));
    ?>
    <div class="card p-4">
      <h4>Edit Profile</h4>
      <form method="POST" enctype="multipart/form-data" novalidate>
        <div class="mb-3">
          <label class="form-label">Name:</label>
          <input type="text" name="name" value="<?php echo e($user['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">College:</label>
          <input type="text" name="college" value="<?php echo e($user['college']); ?>" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Profile Picture:</label>
          <input type="file" name="profile_pic" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        </div>
        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
      </form>
    </div>
    <?php
}

// --- CHANGE PASSWORD ---
elseif (isset($_GET['q']) && $_GET['q'] === 'changepassword') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $con->prepare("SELECT password FROM user WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();

        if (!password_verify($current,$row['password'])) {
            echo "<div class='alert alert-danger'>Current password is incorrect.</div>";
        } elseif ($new !== $confirm) {
            echo "<div class='alert alert-danger'>New passwords do not match.</div>";
        } elseif (strlen($new)<6) {
            echo "<div class='alert alert-danger'>New password must be at least 6 characters long.</div>";
        } else {
            $hashed = password_hash($new,PASSWORD_DEFAULT);
            $stmt = $con->prepare("UPDATE user SET password=? WHERE email=?");
            $stmt->bind_param("ss",$hashed,$email);
            $stmt->execute();
            echo "<div class='alert alert-success'>Password changed successfully.</div>";
        }
    }
    ?>
    <div class="card p-4">
      <h4>Change Password</h4>
      <form method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label">Current Password:</label>
          <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">New Password:</label>
          <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm New Password:</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" name="change_password" class="btn btn-warning">Change Password</button>
      </form>
    </div>
    <?php
}
// --- Written Exam History ---
elseif (isset($_GET['q']) && $_GET['q'] === 'Written_History') {

    // Fetch all written exams attempted by the user
    $stmt = $con->prepare("SELECT * FROM written_results WHERE email=? ORDER BY date DESC");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    ?>

    <div class="card mt-3">
        <div class="card-body">
            <h4 class="mb-3">Your Written Exam History</h4>

            <?php if($res->num_rows == 0): ?>
                <div class="alert alert-warning">You haven't attempted any written exams yet.</div>
            <?php else: ?>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Exam Title</th>
                            <th>Score</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $res->fetch_assoc()): 
                            $wid = (int)$row['wid'];

                            // Fetch exam details securely
                            $stmt_exam = $con->prepare("SELECT exam_title FROM written_exams WHERE id=?");
                            $stmt_exam->bind_param("i", $wid);
                            $stmt_exam->execute();
                            $exam_res = $stmt_exam->get_result();
                            $exam = $exam_res->fetch_assoc();
                            if(!$exam) continue; // skip if exam not found
                        ?>
                        <tr>
                            <td><?php echo e($exam['exam_title']); ?></td>
                            <td><?php echo e($row['score']); ?></td>
                            <td><?php echo e($row['date']); ?></td>
                            <td>
                                <?php if($row['score'] > 4): ?>
                                    <a href="download_certificate.php?email=<?php echo urlencode($email); ?>&wid=<?php echo $wid; ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-certificate"></i> Certificate
                                    </a>
                                <?php endif; ?>
                                <a href="download_answers.php?wid=<?php echo $wid; ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-file-alt"></i> Answers
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php
}


// --- WRITTEN EXAMS & RESULTS handled below ---
// To keep the answer concise, I can add the full written exams & submission handling as next step.
?>
<?php include 'footer.php'; ?>