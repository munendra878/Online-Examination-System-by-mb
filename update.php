<?php
session_start();
include_once 'dbConnection.php';

/* =========================
   ADMIN REPLIES TO FEEDBACK
========================= */
if (isset($_GET['q']) && $_GET['q'] === 'replyfeedback') {
    echo "<pre>";
    print_r($_POST);
    exit();
}

/* =========================
   COMMON
========================= */
$email = $_SESSION['email'] ?? null;
$key   = $_SESSION['key'] ?? null;

/* =========================
   USER ACTIONS
========================= */
if ($email) {

  /* ---- MCQ QUIZ ANSWER SUBMIT ---- */
  if (isset($_GET['q'], $_GET['step'], $_GET['eid'], $_GET['n'], $_GET['t'], $_GET['qid'])
      && $_GET['q']==='quiz' && (int)$_GET['step']===2) {

      $eid   = $_GET['eid'];
      $sn    = (int)$_GET['n'];
      $total = (int)$_GET['t'];
      $qid   = $_GET['qid'];
      $ansid = $_POST['ans'] ?? '';

      if ($ansid==='') { header("Location: account.php?q=quiz&eid=$eid&n=$sn&t=$total&err=select"); exit; }

      // correct ans
      $stmt=$con->prepare("SELECT ansid FROM answer WHERE qid=?");
      $stmt->bind_param("s",$qid); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
      $correct = ($row && $row['ansid']===$ansid) ? 1 : 0;

      // quiz scoring
      $stmt=$con->prepare("SELECT sahi,wrong FROM quiz WHERE eid=?");
      $stmt->bind_param("s",$eid); $stmt->execute(); $qz=$stmt->get_result()->fetch_assoc();
      $score_add = $correct ? (int)$qz['sahi'] : -(int)$qz['wrong'];
      $wrong_add = $correct ? 0 : 1;

      // history upsert
      $stmt=$con->prepare("SELECT 1 FROM history WHERE email=? AND eid=?");
      $stmt->bind_param("ss",$email,$eid); $stmt->execute(); $exists=$stmt->get_result()->num_rows>0;

      if(!$exists){
        $stmt=$con->prepare("INSERT INTO history(email,eid,score,level,correct,wrong,date) VALUES(?,?,?,?,?,?,NOW())");
        $lvl=$sn; $c=$correct; $w=$wrong_add;
        $stmt->bind_param("ssiiii",$email,$eid,$score_add,$lvl,$c,$w);
        $stmt->execute();
      }else{
        $stmt=$con->prepare("UPDATE history SET score=score+?, level=?, correct=correct+?, wrong=wrong+?, date=NOW() WHERE email=? AND eid=?");
        $lvl=$sn; $c=$correct; $w=$wrong_add;
        $stmt->bind_param("iiissi",$score_add,$lvl,$c,$w,$email,$eid);
        $stmt->execute();
      }

      // ranking upsert
      $stmt=$con->prepare("SELECT 1 FROM ranking WHERE email=?");
      $stmt->bind_param("s",$email); $stmt->execute(); $rexists=$stmt->get_result()->num_rows>0;
      if(!$rexists){
        $stmt=$con->prepare("INSERT INTO ranking(email,score,time) VALUES(?,?,NOW())");
        $stmt->bind_param("si",$email,$score_add); $stmt->execute();
      } else {
        $stmt=$con->prepare("UPDATE ranking SET score=score+?, time=NOW() WHERE email=?");
        $stmt->bind_param("is",$score_add,$email); $stmt->execute();
      }

      // redirect next/finish
      if ($sn<$total) {
        $next=$sn+1;
        header("Location: account.php?q=quiz&eid=$eid&n=$next&t=$total");
      } else {
        header("Location: account.php?q=result&eid=$eid");
      }
      exit;
  }

  /* ---- USER: SUBMIT WRITTEN EXAM ---- */
  if (isset($_GET['q']) && $_GET['q']==='written_submit') {
      // fetch user id
      $stmt=$con->prepare("SELECT id FROM user WHERE email=?");
      $stmt->bind_param("s",$email); $stmt->execute(); $u=$stmt->get_result()->fetch_assoc();
      if(!$u){ die("User not found."); }
      $user_id = (int)$u['id'];

      $exam_id = (int)($_POST['exam_id'] ?? 0);
      $answers = $_POST['answers'] ?? [];
      if(!is_array($answers)){ die("Invalid submission."); }

      foreach($answers as $qid => $ans){
        $qid=(int)$qid; $ans=trim($ans);
        if($ans==='') continue;

        // prevent duplicates
        $stmt=$con->prepare("SELECT id FROM written_exam_answers WHERE qid=? AND user_id=?");
        $stmt->bind_param("ii",$qid,$user_id); $stmt->execute();
        if($stmt->get_result()->num_rows===0){
          $stmt=$con->prepare("INSERT INTO written_exam_answers(exam_id,qid,user_id,answer,submitted_at) VALUES(?,?,?,?,NOW())");
          $stmt->bind_param("iiis",$exam_id,$qid,$user_id,$ans); $stmt->execute();
        }
      }
      header("Location: account.php?q=written_results&msg=submitted");
      exit;
  }

  /* ---- USER: LOGOUT ---- */
  if (isset($_GET['q']) && $_GET['q']==='logout'){
      session_destroy(); header("Location: index.php"); exit;
  }
}

/* =========================
   ADMIN ACTIONS
========================= */
if ($key==='mohitSecureKey2025') {

/* Delete Quiz (and children) */
if (isset($_GET['q']) && $_GET['q'] === 'rmquiz') {

    if (!isset($_GET['eid'])) {
        header("Location: dash.php?q=2");
        exit;
    }

    $eid = $_GET['eid'];

    // STEP 1: Collect all qids that belong to the quiz
    $stmt = $con->prepare("SELECT qid FROM questions WHERE eid=?");
    $stmt->bind_param("s", $eid);
    $stmt->execute();
    $rs = $stmt->get_result();

    $qids = [];
    while ($r = $rs->fetch_assoc()) {
        $qids[] = $r['qid'];
    }

    // STEP 2: Delete options & answers linked to those qids
    if (!empty($qids)) {

        // Create placeholders dynamically (?, ?, ?, ...)
        $placeholders = implode(",", array_fill(0, count($qids), "?"));
        $types = str_repeat('s', count($qids));

        // Delete options
        $stmt = $con->prepare("DELETE FROM options WHERE qid IN ($placeholders)");
        $stmt->bind_param($types, ...$qids);
        $stmt->execute();

        // Delete answers
        $stmt = $con->prepare("DELETE FROM answer WHERE qid IN ($placeholders)");
        $stmt->bind_param($types, ...$qids);
        $stmt->execute();
    }

    // STEP 3: Delete all questions belonging to the quiz
    $stmt = $con->prepare("DELETE FROM questions WHERE eid=?");
    $stmt->bind_param("s", $eid);
    $stmt->execute();

    // STEP 4: Delete the quiz itself
    $stmt = $con->prepare("DELETE FROM quiz WHERE eid=?");
    $stmt->bind_param("s", $eid);
    $stmt->execute();

    // STEP 5: Delete from history table
    $stmt = $con->prepare("DELETE FROM history WHERE eid=?");
    $stmt->bind_param("s", $eid);
    $stmt->execute();

    // ❌ Removed the extra $stmt->execute(); (BUG)

    header("Location: dash.php?q=2");
    exit;
}
// ======================= ADMIN REPLY TO FEEDBACK =======================
if (isset($_GET['q']) && $_GET['q'] === 'replyfeedback') {

    // DO NOT start session again (already at top)
    
    if (!isset($_SESSION['key']) || $_SESSION['key'] !== 'mohitSecureKey2025') {
        die("Unauthorized Admin Access");
    }

    // If no POST data came, then someone opened URL directly
    if (empty($_POST)) {
        die("This URL cannot be accessed directly.");
    }

    $id = intval($_POST['id'] ?? 0);
    $reply = trim($_POST['reply'] ?? '');

    if ($id <= 0) {
        die("Invalid Feedback ID.");
    }

    if ($reply === '') {
        die("Reply cannot be empty.");
    }

    $stmt = $con->prepare("UPDATE feedback SET admin_reply=? WHERE id=?");
    if (!$stmt) {
        die("SQL ERROR: " . $con->error);
    }

    $stmt->bind_param("si", $reply, $id);

    if ($stmt->execute()) {
        header("Location: dash.php?q=3&reply=success");
        exit();
    } else {
        die("FAILED: " . $stmt->error);
    }
}



// Add Quiz (MCQ)
if(isset($_POST['title']) && isset($_POST['tag']) && isset($_POST['total']) && isset($_POST['right']) && isset($_POST['wrong']) && isset($_POST['time'])) {
    $title = trim($_POST['title']);
    $tag   = trim($_POST['tag']);
    $total = (int)$_POST['total'];
    $sahi  = (int)$_POST['right']; // marks per correct answer
    $wrong = (int)$_POST['wrong']; // negative marks
    $time  = (int)$_POST['time'];

    // Prepare insert query
    $stmt = $con->prepare("INSERT INTO quiz(title, tag, total, sahi, wrong, time, date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    if(!$stmt){
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("ssiiii", $title, $tag, $total, $sahi, $wrong, $time);
    if($stmt->execute()){
        echo "<script>alert('Quiz Added Successfully'); window.location='dash.php?q=2';</script>";
    } else {
        echo "<script>alert('Error adding quiz: ".$stmt->error."'); window.location='dash.php?q=2';</script>";
    }

    $stmt->close();
}



  /* Delete user / feedback / ranking (existing) */
  if (isset($_GET['q']) && $_GET['q']==='deleteuser'){
      $em=$_GET['email']??''; $stmt=$con->prepare("DELETE FROM user WHERE email=?");
      $stmt->bind_param("s",$em); $stmt->execute(); header("Location: dash.php?q=1"); exit;
  }
  if (isset($_GET['q']) && $_GET['q']==='deletefeedback'){
      $id=(int)($_GET['id']??0); $stmt=$con->prepare("DELETE FROM feedback WHERE id=?");
      $stmt->bind_param("i",$id); $stmt->execute(); header("Location: dash.php?q=3"); exit;
  }
  if (isset($_GET['q']) && $_GET['q']==='deleteranking'){
      $em=$_GET['email']??''; $stmt=$con->prepare("DELETE FROM ranking WHERE email=?");
      $stmt->bind_param("s",$em); $stmt->execute(); header("Location: dash.php?q=5"); exit;
  }
  
/* Delete Written History */
if (isset($_GET['q']) && $_GET['q'] === 'rmwritten') {

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0) {
        $stmt = $con->prepare("DELETE FROM written_exams WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: dash.php?q=Written_History");
    exit();
}

  /* ===== Written Exam Management ===== */

  // Create entire Written Exam with multiple questions
  if (isset($_POST['action']) && $_POST['action']==='create_written_exam') {
      $title = trim($_POST['exam_title'] ?? '');
      $desc  = trim($_POST['exam_description'] ?? '');
      $stmt=$con->prepare("INSERT INTO written_exam(exam_title,exam_description) VALUES(?,?)");
      $stmt->bind_param("ss",$title,$desc); $stmt->execute();
      $exam_id = $stmt->insert_id;

      $qs = $_POST['questions'] ?? [];
      foreach($qs as $q){
        $txt = trim($q['text'] ?? ''); if($txt==='') continue;
        $mk  = (int)($q['marks'] ?? 5);
        $stmt=$con->prepare("INSERT INTO written_exam_questions(exam_id,question,marks) VALUES(?,?,?)");
        $stmt->bind_param("isi",$exam_id,$txt,$mk); $stmt->execute();
      }
      header("Location: dash.php?q=written_exam"); exit;
  }
// Delete entire written exam (cascade removes questions/answers)
if (isset($_GET['action']) && $_GET['action'] === 'delete_written_exam') {

    // Secure integer exam id
    $exam_id = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;

    if ($exam_id > 0) {

        // Delete exam
        $stmt = $con->prepare("DELETE FROM written_exam WHERE id = ?");
        $stmt->bind_param("i", $exam_id);
        $stmt->execute();
    }

    // Redirect back to written exam page
    header("Location: dash.php?q=written_exam");
    exit();
}


  // Delete single question
  if (isset($_GET['action']) && $_GET['action']==='delete_written_question') {
      $id=(int)($_GET['id'] ?? 0);
      $stmt=$con->prepare("DELETE FROM written_exam_questions WHERE id=?");
      $stmt->bind_param("i",$id); $stmt->execute();
      // also remove answers for that qid
      $stmt=$con->prepare("DELETE FROM written_exam_answers WHERE qid=?");
      $stmt->bind_param("i",$id); $stmt->execute();
      header("Location: dash.php?q=written_exam"); exit;
  }

  // Grade a single written answer
  if (isset($_POST['action']) && $_POST['action']==='grade_written_answer') {
      $id    = (int)($_POST['id'] ?? 0);
      $marks = (int)($_POST['marks_obtained'] ?? 0);
      $admin = $_SESSION['email'];
      $stmt=$con->prepare("UPDATE written_exam_answers SET marks_obtained=?, checked_by=? WHERE id=?");
      $stmt->bind_param("isi",$marks,$admin,$id); $stmt->execute();
      header("Location: dash.php?q=check_written"); exit;
  }
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once 'dbConnection.php';

// Redirect if user is not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

// --- WRITTEN EXAM SUBMISSION ---
if (isset($_GET['q']) && $_GET['q'] === 'written_submit' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $exam_id = (int)($_POST['exam_id'] ?? 0);
    $answers = $_POST['answers'] ?? [];

    if (!$exam_id || empty($answers)) {
        $_SESSION['msg'] = "Invalid submission.";
        header("Location: account.php?q=written");
        exit();
    }

    // Fetch user ID
    $stmt = $con->prepare("SELECT id, name FROM user WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        $_SESSION['msg'] = "User not found.";
        header("Location: account.php?q=written");
        exit();
    }

    $user_id = (int)$user['id'];

    // Check if user already submitted
    $stmtChk = $con->prepare("SELECT 1 FROM written_exam_answers WHERE exam_id=? AND user_id=? LIMIT 1");
    $stmtChk->bind_param("ii", $exam_id, $user_id);
    $stmtChk->execute();
    $alreadySubmitted = $stmtChk->get_result()->num_rows > 0;

    if ($alreadySubmitted) {
        $_SESSION['msg'] = "You have already submitted this exam.";
        header("Location: account.php?q=written");
        exit();
    }

    // Begin transaction to ensure all inserts succeed together
    $con->begin_transaction();

    try {
        $stmtIns = $con->prepare("INSERT INTO written_exam_answers (exam_id, question_id, user_id, answer, marks_obtained) VALUES (?, ?, ?, ?, NULL)");

        foreach ($answers as $qid => $ans) {
            $qid = (int)$qid;
            $answerText = htmlspecialchars(trim($ans), ENT_QUOTES);
            $stmtIns->bind_param("iiis", $exam_id, $qid, $user_id, $answerText);
            $stmtIns->execute();
        }

        $con->commit();
        $_SESSION['msg'] = "Written exam submitted successfully. Wait for grading.";
    } catch (Exception $e) {
        $con->rollback();
        $_SESSION['msg'] = "Failed to submit exam. Please try again.";
    }

    header("Location: account.php?q=written");
    exit();

    
}
?>
