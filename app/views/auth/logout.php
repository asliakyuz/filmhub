<?php
session_start();
session_unset();
session_destroy();

// Login ekranına yönlendir
header("Location: login.php");
exit();
?>
