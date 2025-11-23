<?php
session_start();
?>
<?php include('customer_session.php'); ?>
<?php
    include('connect.php');  
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>herbal</title>

	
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
    <p> <a href="home.html">home >></a> herbal plants </p>
</div>

<!--category sections starts-->

<section class="category">

    <h1 class="title fas fa-arrow-circle-down">  <span>categories</span> </h1>

    <div class="box-container">

 
    <a href="customer_herbal_plants.php" class="box">
            <img src="image/herbal2.png" alt="">
            <h3>herbal plants</h3>
        </a>

        <a href="customer_shrubs.php" class="box">
            <img src="image/shrubs2.png" alt="">
            <h3>shrub plants</h3>
        </a>

        <a href="customer_tree.php" class="box">
            <img src="image/SeekPng.com_tree-logo-png_1426352.png" alt="">
            <h3>tree</h3>
        </a>

        <a href="customer_climber.php" class="box">
            <img src="image/clipart58158.png" alt="">
            <h3>climbers</h3>
        </a>

    </div>

</section>
<!--category section ends-->

<!--product section starts-->

<section class="products">

    <h1 class="title fas fa-cart-arrow-down">  <span>products</span>  </h1>

    <div class="box-container">

  
<?php
                            $query = mysqli_query($conn, "SELECT * FROM products where product_category = 'Herbal'") or die(mysqli_error());
                            while ($row = mysqli_fetch_array($query)) {
                                $id = $row['productID'];
								$qty = $row['product_quantity'];
								
									$query1 = mysqli_query($conn, "SELECT *,SUM(qty) as qty FROM order_details WHERE productID = '$id' AND status = 'Delivered'");
									$row1 = mysqli_fetch_array($query1);
									$total_qty = $qty - $row1['qty'];									
                                ?>

        <div class="box">
            <!-- <div class="icons">
                <a href="#" class="fas fa-search"></a>
                <a href="#" class="fas fa-shopping-cart"></a>
                <a href="#" class="fas fa-heart"></a>
   
            </div> -->
            <div class="image">
                <img src="<?php echo $row['product_location'] ?>" alt="">
            </div>
            <div class="content">
                <h3><?php echo $row['product_name'] ?></h3>
                <div class="price"><?php echo $row['product_price'] ?></div>

                <?php if($total_qty > 0){ ?>
                    <a href="customer_order.php<?php echo '?id=' . $id; ?>" name="add_cart" class="btn">View Product</a>
										<?php }else{ ?>
										<span class="label label-important">Out of Stock</span>
										<?php } ?>

               

                
               

            </div>
        </div>

       
        <?php } ?>
      

    </div>

</section>
<!--product section ends-->


  


<!-- footer section starts  -->

<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
</body>
</html>