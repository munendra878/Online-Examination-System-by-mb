<?php
session_start();
include_once 'dbConnection.php';

// ✅ Admin check
if (!isset($_SESSION['key']) || $_SESSION['key'] !== 'mohitSecureKey2025') {
    header('location:index.php');
    exit();
}

$name = $_SESSION['name'] ?? 'Admin';
$q = $_GET['q'] ?? '0';

// ===== Handle certificate deletion =====
if ($q === '6' && isset($_GET['delete_certificate'])) {
    $delete_id = (int)$_GET['delete_certificate'];
    $stmt = $con->prepare("DELETE FROM certificate_logs WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    echo "<script>alert('Certificate log deleted.'); location.href='dash.php?q=6';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard </title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
body {
    background-color:#f0f2f5;
    font-family:'Segoe UI', sans-serif;
    padding-top:70px;
}

/* Top Navbar */
.navbar {
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.85);
    border-bottom: 1px solid #dce3e8;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.navbar-brand { font-weight:700; color:#0d6efd !important; }

/* Horizontal scroll container */
.dashboard-scroll {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    padding: 20px 0;
    white-space: nowrap;
    scrollbar-width: thin;
}

/* Dashboard card */
.dashboard-card {
    flex: 0 0 auto; /* prevent shrinking */
    width: 200px;
    background: linear-gradient(135deg,#ff5858,#f09819);
    color:white;
    border-radius: 12px;
    padding: 30px 20px;
    text-align:center;
    text-decoration:none;
    transition: transform 0.2s, box-shadow 0.2s;
}
.dashboard-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.dashboard-card i {
    font-size: 2.5rem;
    margin-bottom: 15px;
}
.dashboard-card .title { font-size:1.2rem; font-weight:700; margin-bottom:5px; }
.dashboard-card .subtitle { font-size:0.85rem; color: rgba(255,255,255,0.85); }

/* Hide scrollbars on Webkit */
.dashboard-scroll::-webkit-scrollbar { height: 8px; }
.dashboard-scroll::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius: 4px; }
.dashboard-scroll::-webkit-scrollbar-track { background: transparent; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top shadow-sm" style="background-color: #131212;">
  <div class="container-fluid">
    <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
    <a class="me-3 fw-semibold text-white" href="#" style="color: white; text-decoration: none;">
    <h3>Online Examination System</h3>
</a>

    </a>
    <div class="d-flex align-items-center ms-auto">
        <span class="me-3 fw-semibold text-white">
            Welcome, <span class="text-warning"><?= htmlspecialchars($name) ?></span>
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>



<!-- Horizontal scrollable cards -->
<div class="container mt-4">
    <div class="dashboard-scroll">
        <a href="dash.php?q=0" class="dashboard-card" style="background: linear-gradient(135deg,#ff5858,#f09819);">
            <i class="fas fa-tachometer-alt"></i>
            <div class="title">Dashboard</div>
            <div class="subtitle">Overview</div>
        </a>

        <a href="dash.php?q=1" class="dashboard-card" style="background: linear-gradient(135deg,#1f4037,#99f2c8);">
            <i class="fas fa-users"></i>
            <div class="title">Users</div>
            <div class="subtitle">Registered Users</div>
        </a>

        <a href="dash.php?q=2" class="dashboard-card" style="background: linear-gradient(135deg,#614385,#516395);">
            <i class="fas fa-question-circle"></i>
            <div class="title">Quizzes</div>
            <div class="subtitle">MCQ & Written</div>
        </a>

        <a href="dash.php?q=3" class="dashboard-card" style="background: linear-gradient(135deg,#ff6a00,#ee0979);">
            <i class="fas fa-comments"></i>
            <div class="title">Feedback</div>
            <div class="subtitle">User Reviews</div>
        </a>

        <a href="add_quiz.php" class="dashboard-card" style="background: linear-gradient(135deg,#11998e,#38ef7d);">
            <i class="fas fa-plus-circle"></i>
            <div class="title">Add Quiz</div>
            <div class="subtitle">Create New Quiz</div>
        </a>

        <a href="add_question.php" class="dashboard-card" style="background: linear-gradient(135deg,#fc5c7d,#6a82fb);">
            <i class="fas fa-edit"></i>
            <div class="title">Add Questions</div>
            <div class="subtitle">Add Quiz Questions</div>
        </a>

        <a href="dash.php?q=5" class="dashboard-card" style="background: linear-gradient(135deg,#36d1dc,#5b86e5);">
            <i class="fas fa-file-alt"></i>
            <div class="title">Written Exams</div>
            <div class="subtitle">Attempts History</div>
        </a>

        <a href="dash.php?q=6" class="dashboard-card" style="background: linear-gradient(135deg,#ff512f,#dd2476);">
            <i class="fas fa-check-circle"></i>
            <div class="title">Quiz Attempts</div>
            <div class="subtitle">MCQ Results</div>
        </a>

        <a href="dash.php?q=written_exams" class="dashboard-card" style="background: linear-gradient(135deg,#1e3c72,#2a5298);">
            <i class="fas fa-book"></i>
            <div class="title">Manage Written</div>
            <div class="subtitle">Written Exams</div>
        </a>

        <a href="admin_mark.php" class="dashboard-card" style="background: linear-gradient(135deg,#ff416c,#ff4b2b);">
            <i class="fas fa-clipboard-check"></i>
            <div class="title">Check Answers</div>
            <div class="subtitle">Evaluate Written Exams</div>
        </a>
    </div>
</div>

</body>
</html>



<!-- ========= Main Content Section ========= -->

<div class="main">
<?php
switch($q) {
    // ================= Dashboard =================
    case '0':
        $users = $con->query("SELECT COUNT(*) as c FROM user")->fetch_assoc()['c'];
        $quizzes = $con->query("SELECT COUNT(*) as c FROM quiz")->fetch_assoc()['c'];
        $writtenExams = $con->query("SELECT COUNT(*) as c FROM written_exams")->fetch_assoc()['c'];
        $feedbacks = $con->query("SELECT COUNT(*) as c FROM feedback")->fetch_assoc()['c'];
      

        echo '<h3 class="mb-4">Dashboard Overview</h3>';
        echo '<div class="row g-4">';
        echo card("Users",$users,"bg-primary","fas fa-users");
        echo card("Quizzes",$quizzes,"bg-success","fas fa-question-circle");
        echo card("Written Exams",$writtenExams,"bg-info","fas fa-file-alt");
        echo card("Feedback",$feedbacks,"bg-warning","fas fa-comments");
        echo '</div>';
        break;

    // ================= Users =================
    case '1':
        $stmt = $con->prepare("SELECT name,email,gender,college FROM user");
        $stmt->execute();
        $res = $stmt->get_result();
        echo '<h3 class="mb-4">Registered Users</h3><div class="row">';
        while($row=$res->fetch_assoc()){
            echo '<div class="col-md-4">
                    <div class="card p-3 mb-4">
                      <h5>'.htmlspecialchars($row['name']).'</h5>
                      <p class="mb-1"><strong>Email:</strong> '.htmlspecialchars($row['email']).'</p>
                      <p class="mb-1"><strong>Gender:</strong> '.htmlspecialchars($row['gender'] ?? "N/A").'</p>
                      <p class="mb-1"><strong>College:</strong> '.htmlspecialchars($row['college']).'</p>
                      <a href="update.php?q=deleteuser&email='.urlencode($row['email']).'" class="btn btn-sm btn-danger mt-2" onclick="return confirm(\'Delete user?\')">Delete</a>
                    </div>
                  </div>';
        }
        echo '</div>';
        break;

    // ================= Quizzes =================
   case '2':
    // ✅ Normal Quizzes
    $stmt = $con->prepare("SELECT eid, title FROM quiz ORDER BY date DESC");
    $stmt->execute();
    $res = $stmt->get_result();

    echo '<h3 class="mb-4">Online Quizzes</h3><div class="row">';
    while($row=$res->fetch_assoc()){
        echo '<div class="col-md-4">
                <div class="card p-3 mb-4 shadow-sm">
                  <h5>'.htmlspecialchars($row['title']).'</h5>
                  <a href="update.php?q=rmquiz&eid='.urlencode($row['eid']).'" 
                     class="btn btn-sm btn-danger mt-2"
                     onclick="return confirm(\'Delete this quiz?\')">Delete</a>
                </div>
              </div>';
    }
    echo '</div>';

    // ✅ Written Exams
    $stmt2 = $con->prepare("SELECT id, exam_title, exam_description FROM written_exams ORDER BY status DESC");
    $stmt2->execute();
    $res2 = $stmt2->get_result();

    echo '<h3 class="mb-4 mt-5">Written Exams</h3><div class="row">';
    while($row2=$res2->fetch_assoc()){
        echo '<div class="col-md-4">
                <div class="card p-3 mb-4 shadow-sm">
                  <h5>'.htmlspecialchars($row2['exam_title']).'</h5>
                  <p class="text-muted">'.htmlspecialchars($row2['exam_description']).'</p>
                  <a href="update.php?q=rmwritten&id='.urlencode($row2['id']).'" 
                     class="btn btn-sm btn-danger mt-2"
                     onclick="return confirm(\'Delete this written exam?\')">Delete</a>
                </div>
              </div>';
    }
    echo '</div>';
    break;

// ================= Feedback =================
case '3':
  $stmt = $con->prepare("SELECT id,email,subject,feedback,date,admin_reply FROM feedback ORDER BY date DESC");
  $stmt->execute();
  $res = $stmt->get_result();

  echo '<h3 class="mb-4">User Feedback</h3><div class="row">';

  while($row = $res->fetch_assoc()){

    $fid = $row['id']; // Important – ensure ID is stored

    echo '
      <div class="col-md-6">
        <div class="card p-3 mb-4 shadow-sm">

          <h6 class="fw-bold">'.htmlspecialchars($row['subject']).'</h6>
          <p>'.htmlspecialchars($row['feedback']).'</p>

          <p class="text-muted"><i class="fas fa-user"></i> '
              .htmlspecialchars($row['email']).' | '
              .htmlspecialchars($row['date']).'</p>';

    // Show admin reply
    if (!empty($row['admin_reply'])) {
      echo '<div class="p-2 border mt-2 bg-light rounded">
              <strong>Admin Reply:</strong>
              <p class="mb-0">'.htmlspecialchars($row['admin_reply']).'</p>
            </div>';
    }

    echo '
          <div class="mt-3">
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reply'.$fid.'">
              Reply
            </button>

            <a href="update.php?q=deletefeedback&id='.$fid.'" 
               class="btn btn-sm btn-danger ms-2"
               onclick="return confirm(\'Delete this feedback?\')">
               Delete
            </a>
          </div>

        </div>
      </div>

      <!-- Reply Modal -->
      <div class="modal fade" id="reply'.$fid.'" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">

            <form action="update.php?q=replyfeedback" method="POST">

              <div class="modal-header">
                <h5 class="modal-title">Reply to User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <input type="hidden" name="id" value="'.$fid.'">
                <textarea name="reply" class="form-control" rows="4" required>'.
                  htmlspecialchars($row['admin_reply']).
                '</textarea>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Send Reply</button>
              </div>

            </form>

          </div>
        </div>
      </div>
    ';
  }

  echo '</div>';
break;


    // ================= Certificates =================
   case '5': // Written exam history for all users (Admin view)
    // Fetch all written exam attempts with user info
    $stmt = $con->prepare("
        SELECT wr.id as result_id, wr.email, wr.wid, wr.score, wr.date, u.name, we.exam_title
        FROM written_results wr
        JOIN user u ON wr.email = u.email
        JOIN written_exams we ON wr.wid = we.id
        ORDER BY wr.date DESC
    ");
    $stmt->execute();
    $res = $stmt->get_result();
    ?>
    <div class="card mt-3">
        <div class="card-body">
            <h4 class="mb-3">All Users' Written Exam History</h4>

            <?php if (!$res || $res->num_rows == 0): ?>
                <div class="alert alert-warning">No written exam attempts found.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Exam Title</th>
                                <th>Score</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['exam_title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['score']); ?></td>
                                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                                    <td>
                                        <?php if($row['score'] > 10): ?>
                                            <a href="download_certificate.php?email=<?php echo urlencode($row['email']); ?>&wid=<?php echo $row['wid']; ?>" class="btn btn-success btn-sm">
                                                <i class="fas fa-certificate"></i> Certificate
                                            </a>
                                        <?php endif; ?>
                                        <a href="download_answers.php?wid=<?php echo $row['wid']; ?>" class="btn btn-info btn-sm">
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
break;

// ================= Quiz Logs =================
case '6':
    
// Fetch all quiz attempts with user info
$query = "SELECT h.eid, h.email, h.score, h.date, q.title, u.name
          FROM history h
          JOIN quiz q ON h.eid = q.eid
          JOIN user u ON h.email = u.email
          ORDER BY h.date DESC";

$res = $con->query($query);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">All Users Attempted Quizzes</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Quiz Title</th>
                                    <th>Obtained Marks</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['score']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo date("d M Y", strtotime($row['date'])); ?></td>
                                    <td>
                                        <a href="certificate.php?email=<?php echo urlencode($row['email']); ?>&eid=<?php echo $row['eid']; ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-certificate"></i> Certificate
                                        </a>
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
</div>

    <?php
    break;


// ================= Written Exams =================
case 'add_quiz':
        echo '<iframe src="add_quiz.php" style="border:none;width:100%;height:80vh;"></iframe>';
        break;
    case 'add_question':
        echo '<iframe src="add_question.php" style="border:none;width:100%;height:80vh;"></iframe>';
        break;
    case 'written_exams':
        echo '<iframe src="written_exam_admin.php" style="border:none;width:100%;height:80vh;"></iframe>';
        break;

    default:
        echo '<p>Invalid option.</p>';
}
?>


</div>
</body>
</html>

<?php include 'footer.php'; ?>

<?php
// Helper function to build dashboard cards
function card($title,$count,$bg,$icon){
  return '<div class="col-md-3">
            <div class="card text-white '.$bg.' p-3">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6>'.$title.'</h6>
                  <h3>'.$count.'</h3>
                </div>
                <i class="'.$icon.' fa-2x"></i>
              </div>
            </div>
          </div>';
}
?>

