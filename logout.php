<?php
// Session start karna
session_start();
 
// Saare session variables ko clear karna
$_SESSION = array();
 
// Session ko destroy karna
session_destroy();
 
// Wapas login page par redirect karna
header("location: login.php");
exit;
?>
