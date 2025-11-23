
<?php
include('connect.php');

$get_id=$_GET['id'];

mysqli_query($conn, "delete from dumm where id='$get_id'")or die(mysqli_error());
?>
<script>
																		window.location = 'index.php';				
																</script>
<?php
// header('location:c_payment.php');
?>
