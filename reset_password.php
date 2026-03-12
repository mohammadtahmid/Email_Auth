<?php

include "db.php";

$email=$_GET['email'];

if(isset($_POST['reset'])){

$otp=$_POST['otp'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="SELECT * FROM users WHERE email='$email' AND otp='$otp'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

mysqli_query($conn,"UPDATE users SET password='$password' WHERE email='$email'");

header("Location: login.php");

}else{

echo "Invalid OTP";

}

}

?>

<form method="POST">

<input type="text" name="otp" placeholder="OTP">

<input type="password" name="password" placeholder="New Password">

<button name="reset">Reset Password</button>

</form>