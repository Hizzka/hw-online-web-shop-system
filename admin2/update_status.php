<?php
include('connect.php');


$get_id=$_GET['id'];

mysqli_query($conn,"update rental_details set status='Confirmed' where rental_id='$get_id'")or die(mysql_error());

header('location:payment.php');

?> 