<?php
include('connect.php');


$get_id=$_GET['id'];

mysqli_query($conn,"update order_details set delivery='Delivering' where orderid='$get_id'")or die(mysql_error());

header('location:stall_owner_deliveries.php');

?> 