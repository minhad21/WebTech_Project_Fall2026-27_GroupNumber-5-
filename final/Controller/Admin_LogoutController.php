<?php
session_start();

$_SESSION = array();
session_destroy();

// Back to Home page
header("Location: ../View/Pages/index.php");
exit();
?>
