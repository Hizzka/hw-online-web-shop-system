<?php include('customer_session.php'); ?>
<?php
    include('connect.php');  
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>home</title>

	
	<!--swiper cdn link-->
	
	<link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style/cust.css">

</head>
<body>
	   
<!-- header section starts  -->

<header class="header">
	
    <a href="customer_home.php" class="logo"><img src="image/pp6.jpg" alt="">  Highway 1647 </a>

    <nav class="navbar">
        <a href="customer_home.php">home</a>
        <a href="customer_shop.php">shop</a>
        <a href="customer_blog.php">blog</a>
        <a href="customer_review.php">review</a>

        <a href="customer_contact.php">contact</a>
    </nav>

    <div class="icons">
       
        <div id="search-btn"  class=""></div>
             <div id="cart-btn" class="fas fa-shopping-cart"></div>
            <div id="login-btn" class="fas fa-sign-out-alt"></div>
    </div>

	
    <form action="" class="search-form">
        <input type="search" placeholder="search here..." id="search-box">
        <label for="search-box" class="fas fa-search"></label>
    </form>
	
                    
  <div class="shopping-cart">
  <?php include('connect.php');
                                    $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {
                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];
                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);
     ?> 
        <div class="box"> 
            <i class="fas fa-times"></i>
            <img src="<?php echo $product_row['product_location'] ?>" alt="">
            <div class="content">
                <h3><?php echo $product_row['product_name'] ?></h3>
                <span class="quantity"><?php echo $cart_row['qty'] ?></span>
                <span class="multiply">x</span>
                <span class="price"><?php echo $cart_row['price'] ?></span>
            </div>
        </div>
        <?php } ?>
        <h3 class="total"> total : <span>56.97</span> </h3>
        <a href="#" class="btn">checkout cart</a>
        
    </div>
 

	
  
    <form action="" method="post" class="login-form">
        <h3>
        <?php
                $user_query = mysqli_query($conn, "select * from customer where c_id='$cus_id'") or die(mysqli_error());
                $row = mysqli_fetch_array($user_query);
                echo ucwords ($row['fname'] . " " . $row['lname']);
           ?>
        </h3>
        <input type="email" name="eemail" placeholder="enter your email" class="box">
        <input type="password" name="password" placeholder="enter your password" class="box">
        <div class="remember">
            <input type="checkbox" name="" id="remember-me">
            <label for="remember-me">remember me</label>
        </div>
        <input type="submit" name="login" value="login now" class="btn">

            <?php
                                                            if (isset($_POST['login'])) {
                                        
                                                                $eemail =   $_POST['eemail'];
                                                                $password = $_POST['password'];

                                                                $query = mysqli_query($conn, "select * from customer where c_email='$eemail' and c_password='$password' ") or die(mysqli_error());
                                                                $count = mysqli_num_rows($query);
                                                                $row = mysqli_fetch_array($query);
                                                                if ($count > 0) {
                                                                   
                                                                    
                                                                    $_SESSION['cus_id'] = $row['c_id'];
                                                                    ?>
                                                                    <script>
                                                                        window.location = 'shop.php';             
                                                                </script>

                                                  
                                                  <?php
                                                                    session_write_close();
                                                                } else {
                                                                session_write_close();
                                                                    ?>

                                                                    <div class="alert alert-error">Please check your username and password</div>
                                                                <?php }
                                                            }
                                                            ?>

        <p>forget password? <a href="#">click here</a></p>
        <p>don't have an account? <a href="customer_register.php">create one</a></p>

    </form>
</header>

<!-- header section ends -->


	<!--bottom navbar starts-->
	<nav class="bottom-navbar">
		<a href="customer_home.php" class="fas fa-home"></a>
		<a href="customer_shop.php" class="fas fa-shopping-bag"></a>
		<a href="customer_blog.php" class="fas fa-info-circle"></a>
		<a href="customer_evaluate2.php" class="fas fa-comment"></a>
		
		<a href="customer_contact.php" class="fas fa-address-book"></a>

	</nav>
<!--bottom navbar ends-->





<div class="heading">
    <h1>Highway 1647</h1>
    <p> <a href="home.html">home >></a> pay </p>
</div>



<section>

<div class="row">
    <div class="col-lg-8">
 <div class="card mb-3">
            <div class="card-header" style="background-color: white">
              <h2>Order Detail</h2>
            <div class="card-body" style="text-align: center;">
              <div class="table-responsive" >

             
                         <form action="">
                         <table class="table " id="dataTable" width="100%" cellspacing="0" >
                          
                          <thead>
                              <tr>
                                  <th>Product</th>
                                  <!-- <th>Order Date</th> -->
                                  <th >Quantity</th>
                                  <th >Price</th>
                                  <!-- <th>Total</th>  -->
                              </tr>
                          </thead>


                          <tbody style="font-size: 20px">
                       
                          <?php include ('connect.php');

$cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
$cart_count = mysqli_num_rows($cart_table);
while ($cart_row = mysqli_fetch_array($cart_table)) {
$order_id = $cart_row['orderid'];
$product_id = $cart_row['productID'];

$product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
$product_row = mysqli_fetch_array($product_query);


                                  ?>
                                  <tr>
                                     
                                      <td><?php echo $product_row['product_name']; ?></td>
                                      <td><?php echo $cart_row['qty']; ?></td>
                                      <td><?php echo $cart_row['total']; ?></td>
                                     
                                      <!-- <td><?php echo $cart_row['total']; ?></td> -->
                                      
                                      <!-- <td><?php echo $cart_row['status']; ?></td> -->
                                      <!-- <td><?php echo $cart_row['modeofpayment']; ?></td> -->
                                      <!-- <td width="140"><a href="update_status.php<?php echo '?id='.$order_id; ?>" class="btn btn-success"><i class="fa fa-check"></i>&nbsp;Confirm Order</a></td>
                                       -->
                                  </tr>
                                      
                                      
                                      
                          

                              </tr>
                          <?php } ?>
                         
                       </tbody>
            
                        </table>
                        <br>
                        <br>
                        <br>
                        <?php 
                        $cart_table = mysqli_query($conn, "SELECT SUM(total) AS total FROM `order_details` where memberID='$cus_id' and status='Pending'") or die(mysqli_error());

              while($row = mysqli_fetch_array($cart_table))
              {   
               $zz = $row['total'];
              }
         
?>
                      <h1>   Subtotal : <?php echo $zz; ?></h1>

                      
                                  

                         </form>
                        </div>
            </div>
           
          </div>

          
        </div>
    </div>
    
    </div>
</section>

	






<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
</body>
</html>