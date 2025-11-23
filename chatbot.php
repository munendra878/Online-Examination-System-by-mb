<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:userlogin.php");
    exit();
}

// Fetch user details
$name = '';
if (isset($_SESSION['name']) && !empty($_SESSION['name'])) {
    $name = $_SESSION['name'];
} elseif (isset($_SESSION['email']) && !empty($_SESSION['email'])) {
    $name = $_SESSION['email'];
} else {
    $name = 'Guest';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AI Chatbot | Online Examination System</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        background: #f7f8fc;
    }
    .chat-container {
        max-width: 700px;
        margin: auto;
        margin-top: 100px;
        background: #fff;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .chat-box {
        height: 610px;
        overflow-y: auto;
        padding-right: 10px;
    }
    .message {
        padding: 10px 15px;
        border-radius: 20px;
        max-width: 75%;
        margin-bottom: 12px;
    }
    .user-message {
        background: #5fb0e6ff;
        color: white;
        margin-left: auto;
        border-bottom-right-radius: 0;
    }
    .bot-message {
        background: #e9ecef;
        color: black;
        border-bottom-left-radius: 0;
    }
    .typing {
        font-style: italic;
        opacity: 0.7;
    }
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top shadow-sm" style="background-color: #1b1e1eff;">
  <div class="container-fluid">
    <img src="img/logo1.jpeg" alt="Logo" width="90" height="80" class="me-2">
    <a class="navbar-brand fw-semibold text-white" href="#">
      <h3 class="m-0">Online Examination System</h3>
    </a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <span class="navbar-text fw-semibold text-white me-3">
        Welcome, <span class="text-warning"><?= htmlspecialchars($name) ?></span>
      </span>
      <a href="logout.php" class="btn btn-danger btn-sm px-3">Logout</a>
    </div>
  </div>
</nav>

<div style="height: 80px;"></div>

<div class="chat-container mt-4">
    <h4 class="text-center mb-3"><i class="fas fa-robot text-primary me-2"></i>AI Chatbot</h4>

    <div class="chat-box" id="chatBox">
        <div class="message bot-message">
            Hello! 👋 I'm your exam helper chatbot. Ask anything about quizzes, exams, certificates, or your account!
        </div>
    </div>

    <div class="input-group mt-3">
        <input type="text" id="userInput" class="form-control" placeholder="Type your message...">
        <button class="btn btn-primary" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>


<script>
// -------- SCROLL TO BOTTOM --------
function scrollBottom() {
    let chatBox = document.getElementById("chatBox");
    chatBox.scrollTop = chatBox.scrollHeight;
}


// -------- AI BOT REPLY SYSTEM --------
function botReply(userMsg) {
    userMsg = userMsg.toLowerCase();

    // Greetings
    if (userMsg.includes("hello") || userMsg.includes("hi") || userMsg.includes("hey"))
        return "Hello! 👋 How can I assist you today?";

    // Quiz
    if (userMsg.includes("quiz") || userMsg.includes("exam"))
        return "To attempt a quiz, go to Dashboard → Select Quiz → Start.";

     // written exam
    if (userMsg.includes("written") || userMsg.includes("writtten exam"))
        return "To attempt a Written Exam:<a href='written.php' class='text-primary'>Click here to view Written Exams</a>";

    // Score
    if (userMsg.includes("written history") || userMsg.includes("written history"))
        return "Your can view your written exam history here: <a href='account.php?q=writtenhistory' class='text-primary'>Written Exam History</a>";

    // History
    if (userMsg.includes(" quiz history"))
        return "Your quiz history is available in the: <a href='account.php?q=history' class='text-primary'>Quiz History</a> section.";

    // Certificate
    if (userMsg.includes("certificate") || userMsg.includes("written certificate"))
        return "To download your certificate:<a href='written.php' class='text-primary'>Click to download</a>";

    // Feedback
    if (userMsg.includes("feedback") || userMsg.includes("written certificate"))
        return "To write your feedback:<a href='feedback.php' class='text-primary'>Click to Feedback</a>";
    // Password
    if (userMsg.includes("password") || userMsg.includes("change password"))
        return "You can change your password from Profile section:<a href='account.php?q=changepassword' class='text-primary'>Click to change password</a>";

    // Profile
    if (userMsg.includes("profile"))
        return "You can update your personal details in the Profile section:<a href='account.php?q=editprofile' class='text-primary'>Click to edit profile</a>";
    // Logout
    if (userMsg.includes("logout"))
        return "You can logout anytime here: <a href='logout.php' class='text-primary'>Click to logout</a>";

    // developer
    if (userMsg.includes("devloper") || userMsg.includes("creator") || userMsg.includes("about you"))
        return "You can devloper information anytime here: <a href='about.php' class='text-primary'>Click to Devloper detail</a>";

    // Unknown
    return "I'm not sure about that yet 😊<br>Try asking about:<br>• written<br>• feedback<br>• Certificate<br>• written history<br>• Developer<br>• Answer Sheet<br>• Quiz<br>• Quiz histroy<br>• Results<br>• Profile<br>• Password";
}


// -------- SEND MESSAGE FUNCTION --------
function sendMessage() {
    let input = document.getElementById("userInput");
    let msg = input.value.trim();
    if (msg === "") return;

    // Add user message
    let userHTML = `<div class='message user-message'>${msg}</div>`;
    document.getElementById("chatBox").innerHTML += userHTML;
    input.value = "";
    scrollBottom();

    // Typing animation
    let typingHTML = `<div class='message bot-message typing' id='typing'>Typing...</div>`;
    document.getElementById("chatBox").innerHTML += typingHTML;
    scrollBottom();

    setTimeout(() => {
        document.getElementById("typing").remove();
        let reply = botReply(msg);

        let botHTML = `<div class='message bot-message'>${reply}</div>`;
        document.getElementById("chatBox").innerHTML += botHTML;
        scrollBottom();

    }, 900);
}
</script>

</body>
</html>

<?php include 'footer.php'; ?>
