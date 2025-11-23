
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
        
            <div id="search-btn" ></div>
             <div id="cart-btn" ></div>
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
        <label>Email:</label>
        <br>
        <br>
           <label>Contact Number:</label>
      
       
        <input type="submit" name="login" value="logout" class="btn">

       
    </form>
	
    
</header>

<!-- header section ends -->


	<!--bottom navbar starts-->
	<nav class="bottom-navbar">
		<a href="home.html" class="fas fa-home"></a>
		<a href="shop.html" class="fas fa-shopping-bag"></a>
		<a href="arrivals.html" class="fas fa-info-circle"></a>
		<a href="reviews.html" class="fas fa-comment"></a>
		<a href="blogs.html" class="fas fa-blog"></a>
		<a href="contact.html" class="fas fa-address-book"></a>
	</nav>
<!--bottom navbar ends-->


<br>
<br>
<br>
<br>
<!--category sections starts-->

<section class="contact">

    <div class="row">
            <?php 
                    include('connect.php');

                    $user_query = mysqli_query($conn, "select * from customer where c_id='$cus_id'") or die(mysqli_error());
                    $row = mysqli_fetch_array($user_query);
            ?>

        <form style="  background: rgb(18,111,90);
background: linear-gradient(90deg, rgba(18,111,90,1) 0%, rgba(1,144,78,0.35616244788931195) 37%, rgba(31,138,159,1) 100%); ">
            <h3 style="color:#fff;">Pay Orders</h3>
            <div class="inputBox">
               <h4 style="font-size:15px;color:#fff;">Name: <?php  echo ucwords ($row['fname'] . " " . $row['lname']);  ?></h4>
               <h4 style="font-size:15px;margin-right:30rem;color:#fff; ">Contact Number: <?php  echo  ($row['cn']);  ?></h4>
              
            </div>
            <div class="inputBox">
            <h4 style="font-size:15px;color:#fff;">Address: <?php  echo  ($row['address']);  ?></h4>
            <h4 style="font-size:15px; margin-right:30rem;color:#fff;">Email: <?php  echo  ($row['c_email']);  ?></h4>
                
            </div>
          
           
        </form>
    </div>

</section>

<section class="contact"  style="margin-top:-10rem;">
    <div class="row" >

    <form >
    <h3 style="color:gray;">Carts</h3>




<table style="	
	
	width:500px;
border-spacing: 0;
	background: #fafafa;
	text-align: center;">
		<tr >
			<th style="padding: 12px 15px;background: #00897b;
	color: #fafafa;
	text-transform: uppercase;
	font-family: 'Roboto',sans-serif;font-size:12px;">Image</th>
			<th style="padding: 12px 15px;background: #00897b;
	color: #fafafa;
	text-transform: uppercase;
	font-family: 'Roboto',sans-serif;font-size:12px;">Name </th>
			<th style="padding: 12px 15px;background: #00897b;
	color: #fafafa;
	text-transform: uppercase;
	font-family: 'Roboto',sans-serif;font-size:12px;">Quantity</th>
    <th style="padding: 12px 15px;background: #00897b;
	color: #fafafa;
	text-transform: uppercase;
	font-family: 'Roboto',sans-serif;font-size:12px;">price</th>
			<th style="padding: 12px 15px;background: #00897b;
	color: #fafafa;
	text-transform: uppercase;
	font-family: 'Roboto',sans-serif;font-size:12px;">Contact Number</th>
    <th style="padding: 12px 15px;background: #00897b;
	color: #fafafa;
	text-transform: uppercase;
	font-family: 'Roboto',sans-serif;font-size:12px;"></th>
		</tr>
        <?php include('connect.php');
                                    $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {

                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];
                                        $stall_owner_ID = $cart_row['stall_owner_ID'];

                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);
                                        $stall_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$stall_owner_ID'") or die(mysqli_error());
                                        $stall_row = mysqli_fetch_array($stall_query);
     ?> 
		<tr>
			<td style="height:5rem;width:5rem;padding: 12px 15px;"> <img src="<?php echo $product_row['product_location'] ?>" style="height:5rem;width:5rem;" alt=""></td>
			<td style="font-size:15px;"><?php echo $product_row['product_name'] ?></td>
			<td style="font-size:15px;"><?php echo $cart_row['qty'] ?></td>
			<td style="font-size:15px;">₱&nbsp;<?php echo $cart_row['price'] * $cart_row['qty'] ?></td>
            <td style="font-size:15px;"><strong><?php echo $stall_row['Contact_Number'] ?></strong></td>
            <td> <a href="customer_delete_prod.php<?php echo '?order_id=' . $order_id; ?>"> <i class="fas fa-times"></i></a></td>
		</tr>
        <?php } ?>
	</table>
            

      
          
        </form>

        <form action="" method="POST" style="   background: rgb(75,75,75);
background: linear-gradient(90deg, rgba(75,75,75,1) 0%, rgba(75,75,75,0.8267506831834296) 49%, rgba(78,78,78,0.6138655291218049) 100%);     ">
        
        <?php 
                        $cart_table = mysqli_query($conn, "SELECT SUM(total) AS total FROM `order_details` where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
              while($row = mysqli_fetch_array($cart_table))
              {   
               $zz = $row['total'];
              } 
?>

  
            <input type="hidden" name="cus_id" value="<?php echo $cus_id; ?>">
                <br> 
                <br>
                <br> 
          
         <div>
                  <label for="" style="color:#fff; margin-left:100px;font-size:15px">Mode of payment:&nbsp;&nbsp;</label>
                  <select type="text" name="modeofpayment" class = "form-control" placeholder="modeofpayment" >

                                         
<option>Cash on Delivery</option>
<option>Gcash</option>


</select>
         </div>
               <br>
               <br>
             <h1 style="color:#fff;margin-left:180px;font-size:18px">   Total&nbsp;&nbsp; : 
             &nbsp;&nbsp;&nbsp;&nbsp;₱ &nbsp;<?php echo $zz; ?></h1>
            <input type="submit" value="Proceed" name="update_stat" class="btn btn-success" style="margin-left:180px;">
            
            <?php
            include('connect.php');

       
                                    if (isset($_POST['update_stat'])) {
                                        $modeofpayment=$_POST['modeofpayment'];
                                        mysqli_query($conn, "update order_details set status='Processing', modeofpayment='$modeofpayment'
                                         WHERE memberID='$cus_id' and status='Pending' ") or die(mysqli_query);   
                                   ?>
                                   <script>
                                    	window.location = "customer_home.php";
                                   </script>
                                   <?php
										
                                    }
                                    ?>

            <br>
            <br>
            <br>
            <br>
         
            <img src="image/jm2.gif" alt="" style="width:500px">
        </form>
        

    </div>
</section>














<!-- footer section starts  -->

<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->


	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
</body>
</html>