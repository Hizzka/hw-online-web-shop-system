<?php
include('connect.php');

$get_id=$_GET['id'];

mysqli_query($conn, "delete from products where productID='$get_id'")or die(mysqli_error());
header('location:stall_owner_products.php');
?>
