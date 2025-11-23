<?php include ('connect.php');
 session_start(); 
//Check whether the session variable SESS_MEMBER_ID is present or not
if (!isset($_SESSION['user_id']) || (trim($_SESSION['user_id']) == '')) { 
header("location: login.php");
exit();
}
$session_id=$_SESSION['user_id'];

$user_query = mysqli_query($conn, "select * from tb_user where user_id = '$session_id'")or die(mysqli_error());
$user_row = mysqli_fetch_array($user_query);
$user_username = $user_row['firstname']." ".$user_row['lastname'];

?>