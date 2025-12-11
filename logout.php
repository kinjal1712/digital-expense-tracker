<?php
session_start();
session_unset();     // remove all session variables
session_destroy();   // destroy session

header("Location: login1.php"); // redirect to login page
exit();
?>
