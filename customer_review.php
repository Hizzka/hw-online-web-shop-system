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
    <link rel="stylesheet" href="style/home.css">

</head>
<body>
<!-- header section starts  -->
<header class="header">
	
    <a href="customer_home.php" class="logo"><img src="image/pp6.jpg" alt="">  Highway 1647 </a>

    <nav class="navbar">
        <a href="customer_home.php">home</a>
        <a href="customer_shop.php">shop</a>
        <a href="customer_blog.php">blog</a>
        <a href="customer_evaluate2.php">review</a>
        <a href="customer_contact.php">contact</a>
    </nav>

    <div class="icons">
               <div id="search-btn"  class=""></div>
               <a href="customer_payment.php">   <div id="cart-btn" class="fas fa-shopping-cart"><?php
                    $count_query = mysqli_query($conn, "select * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
                    $count = mysqli_num_rows($count_query);
                    ?>
                    (<?php echo $count; ?>)      </div></a>
          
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
		<a href="customer_blog.php" class="fas fa-info-circle"></a>
		<a href="customer_evaluate2.php" class="fas fa-comment"></a>
		
		<a href="customer_contact.php" class="fas fa-address-book"></a>

	</nav>
<!--bottom navbar ends-->



<div class="heading">
    <h1>Highway 1647</h1>
    <p> <a href="home.html">home >></a> review </p>
</div>





		<!--icons section  starts-->
		<section class="icons-container">
			<div class="icons">
				<i class="fas fa-plane"></i>
				<div class="content">
					<h3>free shipping</h3>
					<p>order over $100</p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-lock"></i>
				<div class="content">
					<h3>secure payment</h3>
					<p>100 <span>secure payment</span></p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-redo-alt"></i>
				<div class="content">
					<h3>easy returns</h3>
					<p>10 days returns</p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-headset"></i>
				<div class="content">
					<h3>24/7 support</h3>
					<p>call us anytime</p>
				</div>
			</div>
		</section>
		<!--icons section  ends-->

        		<!--review section  starts-->
		<section class="reviews" id="reviews">
			<h1 class="title-heading"><span>client's reviews</span></h1>

			<div class=" reviews-slider">
				

					<div class="box">
						<img src="image/ca10.jpg" alt="">
						<h3>harazumi</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>

					<div class="box">
						<img src="image/cat11.jpg" alt="">
						<h3>harazumi</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>

					<div class="box">
						<img src="image/ca15.jpg" alt="">
						<h3>harazumi</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>

					<div class="box">
						<img src="image/cat19.jpg" alt="">
						<h3>harazumi</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>

					<div class="box">
						<img src="image/cat20.jpg" alt="">
						<h3>harazumi</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>

					<div class="box">
						<img src="image/cat3.jpg" alt="">
						<h3>harazumi</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>


				</div>
			</div>
		</section>
		<!--review section  ends-->



<!-- footer section starts  -->
<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
</body>
</html>