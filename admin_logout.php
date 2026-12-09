<?php
session_start();
session_destroy();
header('Location: admin_logout.php');
exit;
?>