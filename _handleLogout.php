<?php

session_start();
session_unset();
session_destroy();

// Re-start session to use session again
session_start();
$_SESSION['login_alert'] = "logout";
$showAlert =  " You have been logged out successfully.";

// Redirect to homepage or login page
header("Location: index.php?alert=$showAlert");
exit();


?>