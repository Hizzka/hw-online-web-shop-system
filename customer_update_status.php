<?php include('customer_session.php'); ?>
<?php
include('connect.php');


$get_id=$_GET['id'];


mysqli_query($conn, "update order_details set status='Processing',modeofpayment='$mod' where  memberID='$cus_id' and status='Pending'") or die(mysqli_query());
header('location:orders.php');

?> 