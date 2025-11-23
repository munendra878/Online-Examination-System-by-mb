<?php
session_start();
include_once 'dbConnection.php';

// ✅ Determine email
if (isset($_GET['email']) && isset($_SESSION['key']) && $_SESSION['key'] == 'mohitSecureKey2025') {
    $email = $_GET['email']; // Admin view
} elseif (isset($_SESSION['email'])) {
    $email = $_SESSION['email']; // User view
} else {
    header("Location: index.php");
    exit();
}

// ✅ Get Exam ID
$wid = isset($_GET['wid']) ? (int)$_GET['wid'] : 0;
if (!$wid) die("Invalid request.");

// ✅ Fetch exam + result
$exam   = $con->query("SELECT * FROM written_exams WHERE id=$wid")->fetch_assoc();
$result = $con->query("SELECT * FROM written_results WHERE email='$email' AND wid=$wid LIMIT 1")->fetch_assoc();
if (!$exam || !$result) die("Certificate not available.");

// ✅ Ensure all answers are marked
$unmarked = $con->query("SELECT 1 FROM written_answers WHERE wid=$wid AND email='$email' AND is_checked=0")->num_rows;
if ($unmarked > 0) die("Certificate not available until exam is fully marked.");

// ✅ Fetch user name
$user = $con->query("SELECT name FROM user WHERE email='$email'")->fetch_assoc();
$name = $user['name'] ?? 'User';

// ✅ Variables
$date       = date("d M Y", strtotime($result['date']));
$score      = $result['score'];
$exam_title = $exam['exam_title'];

// ✅ User Image
$profileImage = "uploads/" . $email . ".jpg";
if (!file_exists($profileImage)) {
    $profileImage = "uploads/default.png";
}

// ✅ Signature
$signatureImage = "uploads/signature.jpg";

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificate - <?php echo htmlspecialchars($exam_title); ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
.certificate {
    background: #fff;
    border: 10px solid #fd990dff;
    padding: 50px;
    max-width: 950px;
    margin: 50px auto 20px auto;
    text-align: center;
    box-shadow: 0 0 25px rgba(0,0,0,0.2);
    border-radius: 12px;
    position: relative;
}
.certificate h1 { font-size: 38px; font-weight: bold; color: #0d6efd; margin-bottom: 20px; }
.certificate h2 { font-size: 28px; margin: 15px 0; font-weight: 600; }
.certificate p { font-size: 18px; margin: 8px 0; }
.signature-section { margin-top: 60px; text-align: right; padding-right: 50px; }
.signature-section img { width: 100px; height: auto; }
.signature-section p { margin-top: 5px; font-weight: bold; }
.qr-code { position: absolute; bottom: 20px; right: 20px; width: 150px; height: 150px; }
.actions { text-align: center; margin-top: 20px; }
</style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm" 
     style="background-color: #292727ff; padding: 8px 15px;">
  <div class="container-fluid d-flex align-items-center">
      <!-- Title -->
      <span class="navbar-brand h3 text-white fw-semibold m-0">
         <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
       <a> Online Examination System</a>
      </span>

  </div>
</nav>

<br><br><br>
<!-- Certificate Content -->
<div class="certificate">
    <h1>Certificate of Achievement</h1>
    <p>The certificate is awarded to</p>
    <h2><?php echo htmlspecialchars($name); ?></h2>
    <p>for successfully completing the written exam:</p>
    <h2>"<?php echo htmlspecialchars($exam_title); ?>"</h2>
    <p><strong>Score:</strong> <?php echo $score; ?></p>
    <p><strong>Date:</strong> <?php echo $date; ?></p>
    <p style="margin-top:20px; font-size:20px; font-weight:500;">🎉 CONGRATULATIONS! 🎉</p>

    <!-- Signature -->
    <div class="signature-section">
        <?php if (file_exists($signatureImage)) { ?>
            <img src="<?php echo $signatureImage; ?>" alt="Signature">
        <?php } ?>
        <p>Administrator</p>
        <p>Online Examination System</p>
    </div>

</div>

<!-- Buttons -->
<div class="actions">
    <a href="logout.php" class="btn btn-danger me-2"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <button class="btn btn-success me-2" onclick="window.print()"><i class="fas fa-print"></i> Download / Print</button>
    <a href="download_answers.php?wid=<?php echo $wid; ?>" class="btn btn-info me-2"><i class="fas fa-file-alt"></i> Download Answer Sheet</a>
    <a href="<?php echo (isset($_SESSION['key']) && $_SESSION['key']=='mohisecurekey2025') ? 'update.php?q=admin_written' : 'account.php?q=history'; ?>" 
       class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
<?php include 'footer.php'; ?>