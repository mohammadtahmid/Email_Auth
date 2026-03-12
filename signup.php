<?php
include "db.php";
include "send_mail.php";

if (isset($_POST['signup'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $otp = rand(100000, 999999);

    $sql = "INSERT INTO users(name,email,password,otp)
VALUES('$name','$email','$password','$otp')";

    if (mysqli_query($conn, $sql)) {

        sendMail($email, "OTP Verification", "Your OTP is: $otp");

        header("Location: verify_otp.php?email=$email");

    }

}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

    <h3>Sign Up</h3>

    <form method="POST">

        <input class="form-control mb-3" type="text" name="name" placeholder="Name">

        <input class="form-control mb-3" type="email" name="email" placeholder="Email">

        <input class="form-control mb-3" type="password" name="password" placeholder="Password">

        <button class="btn btn-primary" name="signup">Sign Up</button>

    </form>

</div>