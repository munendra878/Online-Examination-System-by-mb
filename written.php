<?php
session_start();
include_once 'dbConnection.php';

if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

function e($str){ return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }

// Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Written Exams</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
     <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
    <a class="navbar-brand" href="#">Online Examination System</a>
    <div class="ms-auto">
        <span class="text-white me-3"><?php echo e($email); ?></span>
        <a href="written.php?logout=1" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container my-4">

<?php
// --- List Exams ---
if(!isset($_GET['action'])){
    $exams = $con->query("SELECT * FROM written_exams WHERE status='active' ORDER BY created_at DESC");
    ?>
    <h3>Available Written Exams</h3>
    <div class="list-group">
    <?php while($exam = $exams->fetch_assoc()):
        $exam_id = $exam['id'];
        $attempted = $con->query("SELECT 1 FROM written_results WHERE wid=$exam_id AND email='$email'")->num_rows > 0;
    ?>
        <a href="written.php?action=<?php echo $attempted?'result':'attempt'; ?>&wid=<?php echo $exam_id; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <h5><?php echo e($exam['exam_title']); ?></h5>
            </div>
            <span class="badge bg-<?php echo $attempted?'success':'primary'; ?>">
                <?php echo $attempted?'View Result':'Attempt'; ?>
            </span>
        </a>
    <?php endwhile; ?>
    </div>
    <?php
}
// --- Attempt Exam ---
elseif($_GET['action']=='attempt'){

    $wid = isset($_GET['wid']) ? (int)$_GET['wid'] : 0;
    $exam = $con->query("SELECT * FROM written_exams WHERE id=$wid")->fetch_assoc();
    if(!$exam){ 
        echo "<div class='alert alert-danger'>Exam not found</div>"; 
        exit; 
    }

    // --- Instructions / Terms & Conditions ---
    $instructions_en = $exam['instructions'] ?? "
1. Please read all questions carefully before answering.
2. Answer in your own words; plagiarism is not allowed.
3. Do not use mobile phones or any unfair means.
4. Time limit is fixed and will be monitored.
5. Once submitted, you cannot change your answers.
6. Follow all exam guidelines strictly.
7. Any attempt to cheat will result in disqualification.
";

    $instructions_hi = $exam['instructions_hi'] ?? "
1. कृपया सभी प्रश्न ध्यानपूर्वक पढ़ें।
2. अपने शब्दों में उत्तर दें; नकल निषिद्ध है।
3. मोबाइल फ़ोन या किसी अन्य अनुचित साधन का उपयोग न करें।
4. समय सीमा निश्चित है और निगरानी की जाएगी।
5. एक बार सबमिट करने के बाद उत्तर बदलना संभव नहीं है।
6. सभी परीक्षा दिशानिर्देशों का पालन करें।
7. किसी भी प्रकार की नकल करने का प्रयास अयोग्यता का कारण बनेगा।
";

    $instructions_gu = $exam['instructions_gu'] ?? "
1. કૃપા કરીને તમામ પ્રશ્નો ધ્યાનપૂર્વક વાંચો.
2. તમારાં પોતાના શબ્દોમાં જવાબ આપો; નકલ કરવી મનાઈ છે.
3. મોબાઇલ ફોન અથવા કોઈ પણ અનિચ્છનીય સાધનો નો ઉપયોગ ન કરો.
4. સમય મર્યાદા નિશ્ચિત છે અને દેખરેખ હેઠળ રહેશે.
5. સબમિટ કર્યા પછી જવાબ બદલી શકાતાં નથી.
6. તમામ પરીક્ષા માર્ગદર્શિકા પાલન કરો.
7. કોઈપણ પ્રકારની નકલ કરવાનો પ્રયાસ અયોગ્યતા લાવે છે.
";

    // Duration
    $exam_duration = $exam['duration'] ?? 10; // minutes
    $end_time = time() + ($exam_duration * 60);

    // Fetch questions
    $questions = $con->query("SELECT * FROM written_exam_questions WHERE exam_id=$wid ORDER BY id ASC");

    // Handle submission
    if($_SERVER['REQUEST_METHOD']=='POST'){
        while($q = $questions->fetch_assoc()){
            $qid = $q['id'];
            $ans = trim($_POST['ans'][$qid] ?? '');
            $stmt = $con->prepare("INSERT INTO written_answers (wid,qid,email,answer) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE answer=?");
            $stmt->bind_param("iisss",$wid,$qid,$email,$ans,$ans);
            $stmt->execute();
        }
        $date = date("Y-m-d H:i:s");
        $stmt = $con->prepare("INSERT INTO written_results (email,wid,score,date) VALUES (?,?,0,?) ON DUPLICATE KEY UPDATE date=?");
        $stmt->bind_param("siss",$email,$wid,$date,$date);
        $stmt->execute();
        header("Location: written.php?action=result&wid=$wid"); 
        exit();
    }
?>
<div class="container mt-4">
    <h3 class="mb-3">Attempt Exam: <?php echo e($exam['exam_title']); ?></h3>

    <!-- Terms & Conditions modal button -->
    <button class="btn btn-warning mb-3" data-bs-toggle="modal" data-bs-target="#tcModal">
        Terms & Conditions
    </button>

    <!-- Language switch -->
    <div class="mb-3">
        <label for="langSelect"><strong>Select Language:</strong></label>
        <select id="langSelect" class="form-select w-auto d-inline-block">
            <option value="en">English</option>
            <option value="hi">Hindi</option>
            <option value="gu">Gujarati</option>
        </select>
    </div>

    <p><strong>Instructions:</strong> 
        <span id="instructions" 
              data-en="<?php echo e($instructions_en); ?>" 
              data-hi="<?php echo e($instructions_hi); ?>" 
              data-gu="<?php echo e($instructions_gu); ?>">
              <?php echo e($instructions_en); ?>
        </span>
    </p>

    <p><strong>Time Remaining: <span id="timer"></span></strong></p>

    <form method="post" id="examForm">
        <?php $questions->data_seek(0); $qno=1; ?>
        <?php while($q = $questions->fetch_assoc()): 
            $question_en = $q['question'] ?? '';
            $question_hi = $q['question_hi'] ?? $question_en;
            $question_gu = $q['question_gu'] ?? $question_en;
        ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5>Q<?php echo $qno; ?> (<?php echo $q['marks']; ?> marks)</h5>
                <p class="question-text" 
                   data-en="<?php echo e($question_en); ?>" 
                   data-hi="<?php echo e($question_hi); ?>" 
                   data-gu="<?php echo e($question_gu); ?>">
                   <?php echo e($question_en); ?>
                </p>
                <textarea name="ans[<?php echo $q['id']; ?>]" class="form-control" rows="3" placeholder="Your answer..." required></textarea>
            </div>
        </div>
        <?php $qno++; endwhile; ?>

        <button type="submit" class="btn btn-success btn-lg">Submit Exam</button>
    </form>
</div>

<!-- Terms & Conditions Modal -->
<div class="modal fade" id="tcModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Terms & Conditions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p id="tcText" 
           data-en="<?php echo e($instructions_en); ?>" 
           data-hi="<?php echo e($instructions_hi); ?>" 
           data-gu="<?php echo e($instructions_gu); ?>">
           <?php echo e($instructions_en); ?>
        </p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Timer countdown
let endTime = <?php echo $end_time; ?>;
function updateTimer() {
    const now = Math.floor(Date.now() / 1000);
    let remaining = endTime - now;
    if(remaining <= 0){
        alert("Time is up! Your exam will be submitted automatically.");
        document.getElementById('examForm').submit();
    }
    let minutes = Math.floor(remaining/60);
    let seconds = remaining%60;
    document.getElementById('timer').innerText = minutes+"m "+seconds+"s";
}
setInterval(updateTimer,1000);

// Language persistence and switching
const langSelect = document.getElementById('langSelect');
const questions = document.querySelectorAll('.question-text');
const instructionsEl = document.getElementById('instructions');
const tcText = document.getElementById('tcText');

document.addEventListener('DOMContentLoaded', ()=>{
    const savedLang = localStorage.getItem('examLang') || 'en';
    langSelect.value = savedLang;
    questions.forEach(q => q.innerText = q.dataset[savedLang]);
    instructionsEl.innerText = instructionsEl.dataset[savedLang];
    tcText.innerText = tcText.dataset[savedLang];
});

langSelect.addEventListener('change', function(){
    const lang = this.value;
    localStorage.setItem('examLang', lang);
    questions.forEach(q => q.innerText = q.dataset[lang]);
    instructionsEl.innerText = instructionsEl.dataset[lang];
    tcText.innerText = tcText.dataset[lang];
});
</script>
<?php
}

// --- View Result ---
if (isset($_GET['action']) && $_GET['action'] == 'result') {
    $wid = isset($_GET['wid']) ? (int)$_GET['wid'] : 0;

    // 1️⃣ Fetch the user's result for this exam
    $stmt = $con->prepare("SELECT * FROM written_results WHERE email=? AND wid=? LIMIT 1");
    $stmt->bind_param("si", $email, $wid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$result) {
        echo "<div class='alert alert-warning'>You haven't attempted this exam yet.</div>";
        exit();
    }

    // 2️⃣ Fetch exam info
    $stmt = $con->prepare("SELECT * FROM written_exams WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $wid);
    $stmt->execute();
    $exam = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // 3️⃣ Fetch questions for this exam only
    $stmt = $con->prepare("
        SELECT q.id, q.question, q.marks, a.answer AS user_answer, a.marks_obtained, a.is_checked
        FROM written_exam_questions q
        LEFT JOIN written_answers a 
            ON q.id = a.qid AND a.email = ? AND a.wid = ?
        WHERE q.exam_id = ?
        ORDER BY q.id ASC
    ");
    $stmt->bind_param("sii", $email, $wid, $wid);
    $stmt->execute();
    $answers = $stmt->get_result();
    $stmt->close();

    ?>
    <h3>Exam Result: <?php echo htmlspecialchars($exam['exam_title']); ?> - Score: <?php echo $result['score']; ?></h3>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($result['date']); ?></p>
    <hr>
    <?php
    $qno = 1;
    $allChecked = true;

    while ($q = $answers->fetch_assoc()):
        if (!$q['is_checked']) $allChecked = false;
        ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5>Q<?php echo $qno; ?> (<?php echo $q['marks']; ?> marks)</h5>
                <p><?php echo htmlspecialchars($q['question']); ?></p>
                <p><strong>Your Answer:</strong> <?php echo htmlspecialchars($q['user_answer'] ?? 'Not Answered'); ?></p>
                <?php if ($q['is_checked']): ?>
                    <span class="badge bg-success"><?php echo $q['marks_obtained']; ?> / <?php echo $q['marks']; ?></span>
                <?php else: ?>
                    <span class="badge bg-warning">Pending Review</span>
                <?php endif; ?>
            </div>
        </div>
        <?php
        $qno++;
    endwhile;
    ?>

    <?php if ($allChecked && $result['score'] > 0): ?>
        <a href="download_certificate.php?wid=<?php echo $wid; ?>" class="btn btn-primary btn-lg mt-3">
            <i class="fas fa-certificate"></i> Download Certificate
        </a>
        <a href="download_answers.php?wid=<?php echo $wid; ?>" class="btn btn-success mt-3">
            <i class="fas fa-download"></i> Download Answer Sheet
        </a>
    <?php else: ?>
        <div class="alert alert-info mt-3">Certificate will be available after admin marks your exam.</div>
    <?php endif; 
}
?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>