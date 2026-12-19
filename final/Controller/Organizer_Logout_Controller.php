
<?php

session_start();

// Clear all session data

$_SESSION = array();

// Destroy the session

session_destroy();

// Redirect to Organizer Login Page

header("Location: ../View/Pages/Organizer_Login.php");

exit();

?>
