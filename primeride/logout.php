<?php
session_start();

/* Clear all session data */
$_SESSION = array();

/* Destroy session */
session_destroy();

/* Redirect to home page */
header("Location: index.php");
exit();
?>