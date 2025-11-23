<?php include('connect.php');

session_start();
unset($_SESSION['cus_id']);

 ?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>shop</title>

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
      <!--  <a href="review.php">review</a> -->

        <a href="contact.php">contact</a>
        <a href="stall_owner_login.php">Stall Owner</a>
    </nav>

    <div class="icons">
       
        <div id="search-btn"></div>
        <div id="cart-btn"></div>
        <div id="login-btn" class="fas fa-user"></div>
    </div>

	
    <form action="" class="search-form">
        <input type="search" placeholder="search here..." id="search-box">
        <label for="search-box" class="fas fa-search"></label>
    </form>
	
    <div class="shopping-cart">
        <div class="box">
            <i class="fas fa-times"></i>
            <img src="image/2.png" alt="">
            <div class="content">
                <h3>organic plants</h3>
                <span class="quantity">1</span>
                <span class="multiply">x</span>
                <span class="price">$18.99</span>
            </div>
        </div>
        <div class="box">
            <i class="fas fa-times"></i>
            <img src="image/3.png" alt="">
            <div class="content">
                <h3>organic plants</h3>
                <span class="quantity">1</span>
                <span class="multiply">x</span>
                <span class="price">$18.99</span>
            </div>
        </div>
        <div class="box">
            <i class="fas fa-times"></i>
            <img src="image/4.png" alt="">
            <div class="content">
                <h3>organic plants</h3>
                <span class="quantity">1</span>
                <span class="multiply">x</span>
                <span class="price">$18.99</span>
            </div>
        </div>
        <h3 class="total"> total : <span>56.97</span> </h3>
        <a href="#" class="btn">checkout cart</a>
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
    <p> <a href="#">home >></a> shop </p>
</div>


<!--category sections starts-->
<section class="category">

    <h1 class="title fas fa-arrow-circle-down">  <span>categories</span> </h1>

    <div class="box-container">

        <a href="#" class="box">
            <img src="image/herbal2.png" alt="">
            <h3>herbal plants</h3>
        </a>

        <a href="#" class="box">
            <img src="image/shrubs2.png" alt="">
            <h3>shrub plants</h3>
        </a>

        <a href="#" class="box">
            <img src="image/SeekPng.com_tree-logo-png_1426352.png" alt="">
            <h3>tree</h3>
        </a>

        <a href="#" class="box">
            <img src="image/clipart58158.png" alt="">
            <h3>climbers</h3>
        </a>

    </div>

</section>
<!--category section ends-->


<!--product section starts-->
<section class="products">

    <h1 class="title fas fa-cart-arrow-down">  <span>products</span>
     <!-- <a href="#">view all >></a>  -->
    </h1>



    <div class="box-container">

    <?php include('connect.php');
    $query = mysqli_query($conn, "select * from products") or die(mysqli_error());
    while ($row = mysqli_fetch_array($query)){
        $id = $row['productID'];

    
    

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
                <h3>    <?php echo $row['product_name'] ?>   </h3>
                <div class="price">  <?php echo $row['product_price'] ?>   </div>
               
               
            </div>
        </div>
<?php } ?>


      

    </div>

</section>



<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->




		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/script.js"></script>

</body>
</html>