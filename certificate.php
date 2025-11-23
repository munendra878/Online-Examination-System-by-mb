<?php
session_start();
include_once 'dbConnection.php';

if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}

// Get exam ID
$eid = $_GET['eid'] ?? '';
if (empty($eid)) {
    die("Invalid request. Exam ID missing.");
}

// Email — Admin can view someone else’s certificate
$email = ($_GET['email'] ?? '') !== '' ? $_GET['email'] : $_SESSION['email'];

// Fetch quiz title, score, date, and user name
$query = "SELECT q.title, h.score, h.date, u.name
          FROM history h
          JOIN quiz q ON h.eid = q.eid
          JOIN user u ON h.email = u.email
          WHERE h.email=? AND h.eid=? LIMIT 1";

$stmt = $con->prepare($query);
$stmt->bind_param("si", $email, $eid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("No certificate found for this user and quiz.");
}

$title = $row['title'];
$score = $row['score'];
$date  = date("d M Y", strtotime($row['date']));
$name  = !empty($row['name']) ? $row['name'] : $email; // fallback to email

// Signature path
$signatureImage = "uploads/signature.jpg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificate - <?php echo htmlspecialchars($title); ?></title>
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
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
     style="background-color: #c8d171ff; padding: 8px 15px;">
      <!-- Title -->
      <a class="white text-white" style="font-size: 28px;">
         <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
          Online Examination System
      </a>

  </div>
</nav>

<!-- Certificate Content -->
<div class="certificate">
    <h1>Certificate of Achievement</h1>
    <p>This certificate is awarded to</p>
    
    <h2><?php echo htmlspecialchars($name); ?></h2>
    
    <p>For successfully completing the quiz</p>
    
    <h2>"<?php echo htmlspecialchars($title); ?>"</h2>

    <p><strong>Score:</strong> <?php echo $score; ?></p>
    <p><strong>Date:</strong> <?php echo $date; ?></p>

    <p style="margin-top:20px; font-size:20px; font-weight:500;">🎉 Congratulations! 🎉</p>

    <div class="signature-section">
        <?php if (file_exists($signatureImage)) { ?>
            <img src="<?php echo $signatureImage; ?>" alt="Signature">
        <?php } ?>
        <p><strong>Administrator</strong></p>
        <p>Online Examination System</p>
    </div>
</div>

<div class="actions">
    <a href="logout.php" class="btn btn-danger me-2"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <button class="btn btn-success me-2" onclick="window.print()"><i class="fas fa-print"></i> Download / Print</button>
    <a href="account.php" class="btn btn-primary">Back to Account</a>
</div>
   
</div>
</body>
</html>
