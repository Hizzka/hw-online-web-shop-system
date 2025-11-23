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



<div class="heading">
    <h1>Highway 1647</h1>
    <p> <a href="home.html">home >></a> blog </p>
</div>

<!--category sections starts-->

<!--about section starts-->
<section class="about">

    <div class="image">
        <img src="image/w5.jpg" alt="">
    </div>

    <div class="content">
        <span>welcome to our shop</span>
        <h3>fresh and organic plants</h3>
        <p> Highway 1647 is one of the gardener’s associations in the municipality 
of Kabacan where their stalls are located in Barangay Osias, Kabacan,
Cotabato. The stalls were established on January 19, 2021 and owned by 
Board Member Jonathan Tabara. It is a place where gardeners rent a stall and 
sell different kinds of plants</p>
      <a href="#" class="btn">read more</a>
    </div>

</section>
<!--about section ends-->


		







<!-- footer section starts  -->
<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
</body>
</html>