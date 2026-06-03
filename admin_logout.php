<?php
session_start();

// alisin lahat ng session
$_SESSION = [];

// destroy session
session_destroy();

// redirect sa login page
header("Location: admin_login.php");
exit;
?>