<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to shared login page
header("Location: ../login.php"); // go one folder up to root
exit();
?>
