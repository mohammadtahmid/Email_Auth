<?php
include "db.php";

$email = $_GET['email'];

if (isset($_POST['verify'])) {

    $otp = $_POST['otp'];

    $sql = "SELECT * FROM users WHERE email='$email' AND otp='$otp'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        mysqli_query($conn, "UPDATE users SET is_verified=1 WHERE email='$email'");

        header("Location: login.php");

    } else {

        echo "Invalid OTP";

    }

}

?>

<form method="POST">

    <h3>Enter OTP</h3>

    <input type="text" name="otp">

    <button name="verify">Verify</button>

</form>