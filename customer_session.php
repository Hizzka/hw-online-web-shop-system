<?php
session_start();

if (!isset($_SESSION['cus_id'])){
header('location:home.php');
header('location:shop.php');
header('location:blog.php');
header('location:review.php');
header('location:contact.php');
header('location:customer_register.php');

}

$cus_id = $_SESSION['cus_id'];

?>