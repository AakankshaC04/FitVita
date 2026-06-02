<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: /FitVita/login.php");
exit;
?>