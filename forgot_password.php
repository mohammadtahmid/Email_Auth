<?php

include "db.php";
include "send_mail.php";

if(isset($_POST['send'])){

$email=$_POST['email'];

$otp=rand(100000,999999);

mysqli_query($conn,"UPDATE users SET otp='$otp' WHERE email='$email'");

sendMail($email,"Password Reset OTP","Your OTP: $otp");

header("Location: reset_password.php?email=$email");

}

?>

<form method="POST">

<h3>Forgot Password</h3>

<input type="email" name="email">

<button name="send">Send OTP</button>

</form>