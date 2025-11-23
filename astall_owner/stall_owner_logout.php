<?php
session_start();
session_destroy();
header('location:../stall_owner_login.php');
?>
