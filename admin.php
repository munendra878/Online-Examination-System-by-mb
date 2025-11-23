<?php
include_once 'dbConnection.php';
$ref=@$_GET['q'];
$email = $_POST['uname'];
$password = $_POST['password'];

$email = stripslashes($email);
$email = addslashes($email);
$password = stripslashes($password); 
$password = addslashes($password);

$result = mysqli_query($con,"SELECT email FROM admin WHERE email = '$email' AND password = '$password'") or die('Error');
$count = mysqli_num_rows($result);

if ($count == 1) {
    session_start();
    $_SESSION["name"] = 'Admin';
    $_SESSION["key"] = 'mohitSecureKey2025';
    $_SESSION["email"] = $email;
    header("location:dash.php?q=0");
} else {
    header("location:$ref?w=Warning : Access denied");
}
?>
