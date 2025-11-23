<?php include('connect.php');

session_start();
unset($_SESSION['cus_id']);

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>contact</title>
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
        <!--<a href="review.php">review</a> -->

        <a href="contact.php">contact</a>
        <a href="stall_owner_login.php">Stall Owner</a>
    </nav>


    <div class="icons">
       
        <div id="search-btn" ></div>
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


<div class="heading">
<h1>   Highway 1647</h1>
    <p> <a href="home.html">home >></a> contact </p>
</div>


		<!--icons section  starts-->
		<section class="contact-section">
			<div class="icons">
				<i class="fas fa-phone"></i>
				<div class="content">
					<h3>our number</h3>
					<p>09357677161</p>
                    <p>09458316566</p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-envelope"></i>
				<div class="content">
					<h3>our email</h3>
                    <p>jmdamba@usm.edu.ph</p>
					<p>kgpascual.r2m@gmail.com</p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-map-marker-alt"></i>
				<div class="content">
					<h3>our address</h3>
					<p>kabacan, north cotabato</p>
				</div>
			</div>

			</div>
		</section>
		<!--icons section  ends-->

        <section class="contact" style="background:#BCE29E">

<div class="row">

   

    <iframe class="map" src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=kabacan&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" allowfullscreen="" loading="lazy"></iframe>

</div>

</section>





<!-- footer section starts  -->
<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/script.js"></script>
</body>
</html>