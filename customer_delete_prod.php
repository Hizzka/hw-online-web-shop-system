<?php
include('connect.php');

$get_id=$_GET['order_id'];

mysqli_query($conn, "delete from order_details where orderid='$get_id'")or die(mysqli_error());
?>
<script>
																		window.location = 'customer_payment.php';				
																</script>
<?php
// header('location:c_payment.php');
?>
 