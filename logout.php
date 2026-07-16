<?php
session_start();
session_destroy();
header("Location: searching.php");
exit;
?>
