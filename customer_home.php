<?php session_start();
?>
<?php


include('customer_session.php'); ?>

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
    <link rel="stylesheet" href="style/home.css">

</head>
<body>
	   
<!-- header section starts  -->

<header class="header">
	
    <a href="customer_home.php" class="logo"><img src="image/pp6.jpg" alt="">  HW-1647 </a>

    <nav class="navbar">
        <a href="customer_home.php">home</a>
        <a href="customer_shop.php">shop</a>
        <a href="customer_blog.php">blog</a>
        <a href="customer_evaluate2.php">review</a>
        <a href="customer_contact.php">contact</a>
    </nav>


    <div class="icons">
               <div id="search-btn"  class=""></div>
               <?php
                    $count_query = mysqli_query($conn, "select * from order_details where memberID='$cus_id' and delivery='Delivering'") or die(mysqli_error());
                    $count = mysqli_num_rows($count_query);
                    ?>
                     <?php if($count <= 0){ ?>
                        <a href="#">   <div id="cart-btn" class="fas fa-truck"> 
                   <?php }else{ ?>
                    <a href="customer_deliveries.php">   <div id="" class="fas fa-truck"> 
            (<?php echo $count; ?>)
         
                   <?php } ?>
                   </div></a>

            
               <a href="customer_payment.php">   <div id="cart-btn" class="fas fa-shopping-cart"><?php
                    $count_query = mysqli_query($conn, "select * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
                    $count = mysqli_num_rows($count_query);
                    ?>
                     <?php if($count <= 0){ ?>
                   
                   <?php }else{ ?>
            (<?php echo $count; ?>)

                   <?php } ?>
         
                
                </div></a>
          
            <div id="login-btn" class="fas fa-sign-out-alt"></div>
    </div>


    <form action="" method="post" class="login-form">
        <br>
        <h3>
        <?php
                $user_query = mysqli_query($conn, "select * from customer where c_id='$cus_id'") or die(mysqli_error());
                $row = mysqli_fetch_array($user_query);
                echo ucwords ($row['fname'] . " " . $row['lname']);
           ?>
           </h3>

<a href="customer_logout.php" class="btn">Logout</a>
    </form>

</header>

<!-- header section ends -->


	<!--bottom navbar starts-->
	<nav class="bottom-navbar">
		<a href="customer_home.php" class="fas fa-home"></a>
		<a href="customer_shop.php" class="fas fa-shopping-bag"></a>
		<a href="customer_blog.php" class="fas fa-blog"></a>
		<a href="customer_evaluate2.php" class="fas fa-star"></a>
		
		<a href="customer_contact.php" class="fas fa-address-book"></a>

	</nav>
<!--bottom navbar ends-->



		<!--home section  starts-->
		<section class="home" id="home">

			<div class="row">
				<div class="content">
					<h3 style="color:#3C4048">Welcome everyone!</h3>
					<p>Highway 1647 is one of the gardener’s associations in the municipality 
of Kabacan where their stalls are located in Barangay Osias, Kabacan,
Cotabato. </p>
					
                    <a href="customer_shop.php" class="btn">shop now</a>
				</div>

				<div class="swiper plants-slider">
					<div class="swiper-wrapper">
						<a href="#" class="swiper-slide"><img src="image/21.png" alt=""></a>
						<a href="#" class="swiper-slide"><img src="image/2.png" alt=""></a>
						<a href="#" class="swiper-slide"><img src="image/3.png" alt=""></a>
						<a href="#" class="swiper-slide"><img src="image/4.png" alt=""></a>
						<a href="#" class="swiper-slide"><img src="image/5.png" alt=""></a>
						<a href="#" class="swiper-slide"><img src="image/8.png" alt=""></a>
			</div>
			<img src="image/stand3.png" class="stand" alt="">
				</div>
			</div>
		</section>
		<!--home section  ends-->

	
		<!--blogs section  starts-->
        <section class="blogs" id="blogs">

            <h1 class="title-heading">  <span> Stall </span>  </h1>

            <div class=" blogs-slider">

            <?php include('connect.php');
$query = mysqli_query($conn, "SELECT * FROM stall_owner " )or die(mysqli_error());
    while ($row = mysqli_fetch_array($query)){
        $stall_owner_ID = $row['stall_owner_ID'];

        $stall_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID = '$stall_owner_ID'")or die(mysqli_error());
        $stall_row=mysqli_fetch_array($stall_query);
    ?>
                 <div class="box">
                        <div class="image">
                
                            <img src="<?php echo $stall_row['stall_image'] ?>" alt="">
                        </div>
                        <div class="content">
                            <h3 ><?php echo $stall_row['stall_name'] ?></h3>
                           
                            <?php 
                             $result = mysqli_query($conn, "SELECT * FROM products WHERE stall_owner_ID = '$stall_owner_ID' LIMIT 2")or die(mysqli_error());                     
                            while($row2 = mysqli_fetch_array($result)):;
                            $productID = $row2['productID']; ?>
                            
                            <img src= "<?php  echo $row2['product_location'] ?>" alt="">
                            <?php endwhile; ?>
                            
                            <a href="customer_stall_shop.php<?php echo '?stall_owner_ID=' . $stall_owner_ID; ?>" class="btn">browse more</a>
                        </div>  
                    </div>

                   <?php
                  } ?>
    
            </div>
        </section>
    <!--blogs section  ends-->





<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
</body>
</html>