<?php
// logout.php - destroys the session and returns to the login page
session_start();
session_unset();
session_destroy();
header("Location: login.html?success=" . urlencode("You have been logged out."));
exit;
?>
