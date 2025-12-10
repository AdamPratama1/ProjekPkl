<?php
session_start();
session_destroy();
header("Location:../beranda/login.php");
exit();
?>