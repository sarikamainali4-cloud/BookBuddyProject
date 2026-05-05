<?php
session_start();
session_unset();
session_destroy();

// Redirect to root login.php
header("Location: ../login.php"); // go one folder up
exit();
?>
