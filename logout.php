<?php
session_start(); // session start করতে হবে

// সব session data remove করা
session_unset();
session_destroy();

// login page এ redirect করা
header("Location: login.php");
exit();
?>