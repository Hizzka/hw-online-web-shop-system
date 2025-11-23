<?php
session_start();

if (!isset($_SESSION['id'])){
header('location:../stall_owner_login.php');
}

$ses_id = $_SESSION['id'];

?>