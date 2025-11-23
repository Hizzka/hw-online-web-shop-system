<?php include('connect.php');

session_start();
unset($_SESSION['id']);

 ?>




<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stall Owner Login </title>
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
       
        <div id="search-btn" ></div>
        <div id="cart-btn" ></div>
        <div id="login-btn" ></div>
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

    
    <form action="" class="login-form">
        <h3>login form</h3>
        <input type="email" placeholder="enter your email" class="box">
        <input type="password" placeholder="enter your password" class="box">
        <div class="remember">
            <input type="checkbox" name="" id="remember-me">
            <label for="remember-me">remember me</label>
        </div>
        <input type="submit" value="login now" class="btn">
        <p>forget password? <a href="#">click here</a></p>
        <p>don't have an account? <a href="#">create one</a></p>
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
    <p> <a href="home.html">home >></a> stall owner login </p>
</div>





<!--Stock Owner login form section starts here-->

<section class="register_form">


    <div class="row" style="background:#BCE29E">

    <form action="" method="post" ">
            <h3> Stall Owners Login form</h3>
            <div class="inputBox">
                <label for="inputEmail" class="haha">Email:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;
                <input type="text"  placeholder="enter your email" class="box" name="eemail" id="inputEmail">

           
         
            </div>
            <div class="inputBox">
               
                <label for="inputPassword" class="haha" >Password:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="password" name="password" id="inputPassword" placeholder="enter your password" class="box">
                        
            
         
            </div>
          
            <button type="submit" name="login" class="btn btn-success"><i class="icon-pencil"></i>&nbsp;Login</button>
            

            <br/>

            <?php
                                                            if (isset($_POST['login'])) {
										
                                                                $eemail =	$_POST['eemail'];
                                                                $password = $_POST['password'];

                                                                $query = mysqli_query($conn, "select * from stall_owner where Email='$eemail' and Password='$password' ") or die(mysqli_error());
                                                                $count = mysqli_num_rows($query);
                                                                $row = mysqli_fetch_array($query);
                                                                if ($count > 0) {
                                                                   
																	
                                                                    $_SESSION['id'] = $row['stall_owner_ID'];
                                                                    
                                                                     echo '<script>
                                            swal("Login successfully!","", "success").
                                               then(function() {
            window.location.href = "astall_owner/stall_owner_products.php";
        });
                                            </script>';
					
                                        
                                        
                                        ?>
								<!--<script>
									window.location = 'astall_owner/stall_owner_products.php';				
									</script> -->

												  
								<?php
																	session_write_close();
                                                                } else {
																session_write_close();
                                                                    ?>

                                                                    <div class="alert alert-error">Please check your username and password</div>
                                                                <?php }
                                                            }
                                                            ?>


            <br/>
            <p>Doesn't have an account? <a href="stall_owner_register.php">Create here!</a></p>
        </form>

    </div>

</section>

<!--Stock Owner login form section ends here-->




<!-- footer section starts  -->
<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








    

        <!--swiper javascript cnd link-->   
        <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/script.js"></script>
</body>
</html>