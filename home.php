<?php include('connect.php');

session_start();
unset($_SESSION['cus_id']);
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>home</title>

	<link rel="icon" href="photo/bh.png" type="image" />
	<!--swiper cdn link-->
	
	<link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style/home.css">
      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

</head>
<body>
	   
<!-- header section starts  -->

<header class="header">
	
    <a href="#" class="logo"><img src="image/pp6.jpg" alt="">  HW-1647 </a>

    <nav class="navbar">
       <a href="home.php">home</a>
        <a href="shop.php">shop</a>
        <a href="blog.php">blog</a>
    <!--    <a href="review.php">review</a> -->

        <a href="contact.php">contact</a>
        <a href="stall_owner_login.php">Stall Owner</a>
    </nav>

    <div class="icons">
       
        <div id="search-btn"  ></div>
        <div id="cart-btn" ></div>
        <div id="login-btn" class="fas fa-user"></div>
    </div>

	
   


    
    <form action="" method="post" class="login-form">
        <h3>login form</h3>
        <input type="email" name="eemail" placeholder="enter your email" class="box">
        <input type="password" name="password" placeholder="enter your password" class="box">
        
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

                                                                      echo '<script>
                                            swal("Login successfully!!","", "success").
                                               then(function() {
            window.location.href = "customer_home.php";
        });
                                            </script>';
                                                                    ?>
                                                                 

                                                  
                                                  <?php
                                                                    session_write_close();
                                                                } else {
                                                                session_write_close();
                                                                    ?>

                                                                    <div class="alert alert-error">Please check your username and password</div>
                                                                <?php }
                                                            }
                                                            ?>

    
        <p>don't have an account? <a href="customer_register.php">create one</a></p>

    </form>

</header>

<!-- header section ends -->

	<!--bottom navbar starts-->
	<nav class="bottom-navbar">
		<a href="home.php" class="fas fa-home"></a>
		<a href="shop.php" class="fas fa-shopping-bag"></a>
		<a href="blog.php" class="fas fa-blog"></a>
		<!--<a href="review.php" class="fas fa-comment"></a>-->
		<a href="contact.php" class="fas fa-address-book" ></a>
		<a href="stall_owner_login.php"  class="fas fa-user-tie"></a>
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

            <h1 class="title-heading">  <span> Stalls </span>  </h1>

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
                            <h3><?php echo $stall_row['stall_name'] ?></h3>
                            <!-- <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."</p>
 -->


                            <?php 
                             $result = mysqli_query($conn, "SELECT * FROM products WHERE stall_owner_ID = '$stall_owner_ID' LIMIT 2")or die(mysqli_error());                     
                            while($row2 = mysqli_fetch_array($result)):;
                            $productID = $row2['productID']; ?>
                            
                            <img src= "<?php  echo $row2['product_location'] ?>" alt="">
                            <?php endwhile; ?>
                            
                           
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