<?php include('connect.php');

session_start();
unset($_SESSION['cus_id']);

 ?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Register </title>

    <link rel="icon" href="photo/bh.png" type="image" />
    <!--swiper cdn link-->
    
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style/style.css">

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



<br>
<br>



<section class="cregister_form">

<div class="row" style="background:#E1CEB5">

     <?php
                                    if (isset($_POST['save'])) {

                                        $pass_error = '';
                                         $e_username = '';
                                        $e_firstname = '';   
                                        $e_lastname = '';
                                        $e_password = '';
                                        $e_rpassword = '';
                                        $e_address = '';
                                        $e_barangay = '';
                                        $e_municipality = '';
                                        $e_cn = '';
                                        $e = '';



                                        $password = $_POST['password'];
                                        $rpassword = $_POST['rpassword'];
                                        $firstname = $_POST['firstname'];
                                       
                                        $lastname = $_POST['lastname'];
                                        $eaddress = $_POST['eaddress'];
                                        $address = $_POST['address'];
                                        $barangay = $_POST['barangay'];
                                        $municipality = $_POST['municipality'];
                                        $e_cn = $_POST['e_cn'];
                                        $username = $_POST['username'];

                                       
                                        $pattern = "/^([a-z0-9])(([-a-z0-9._])*([a-z0-9]))*\@([a-z0-9])(([a-z0-9-])*([a-z0-9]))+(\.([a-z0-9])([-a-z0-9_-])?([a-z0-9])+)+$/i";
                                        //Input Validations

                                        if (!preg_match($pattern, $eaddress)) {
                                            $e = "Invalid Email Address";
                                        }

                                        if ($firstname == "") {

                                            $e_firstname = 'FirstName is Required';
                                        }
                                        
                                    
                                        if ($lastname == "") {

                                            $e_lastname = 'LastName is Required';
                                        }
                                        if ($address == "") {

                                            $e_address = 'Address is Required';
                                        }

                                        if ($barangay == "") {

                                            $e_barangay = 'Barangay is Required';
                                        }
                                        if ($municipality == "") {

                                            $e_municipality = 'Municipality is Required';
                                        }

                                        if ($e_cn == "") {

                                            $e_cn = 'Contact Number is Required';
                                        }
                                        if ($password != $rpassword) {

                                            $pass_error = 'Password Does Not Match';
                                        } else {
                                            $pass_error = '';
                                        }
                                        if ($password == "") {

                                            $e_password = 'Password is Required';
                                        }
                                        if ($rpassword == "") {

                                            $e_rpassword = 'Re Type Password';
                                        }

                                        if ($username == "") {

                                            $username = 'username is Required';
                                        }

                                     



                                        if ($firstname != ""  && $password == $rpassword && $lastname != "" && $eaddress != "" && $e_cn != "" && $address != "" && $barangay != "" && $municipality != "" && $username != "" && preg_match($pattern,$eaddress) ) {
                                            echo '<script >
                                            swal("You are successfully register!","Please login to your account", "success");
                                            </script>';


                                            mysqli_query($conn, "insert into customer (fname,lname,c_email,c_password,cn,address,barangay,municipality,username) values
                                         ('$firstname','$lastname','$eaddress','$password','$e_cn','$address','$barangay','$municipality','$username')") or die(mysqli_error());


                                            ?>

                                           


                                            <?php
                                        }
                                    }
                                    ?>
            
        <form action="" method="post" enctype="multipart/form-data">
            <br>
            <br>
            <h3> Customer's Registration Form</h3>
            <div class="inputBox">
               
                <input type="text"  placeholder="Enter your username" class="box" name="username" id="inputEmail">

                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
              <input type="email" name="eaddress" id="inputEmail" placeholder=" Enter your Email" class="box">
            
                             
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>
            <div class="inputBox">
               
               <input type="password" name="password" id="inputPassword" placeholder="Enter your password" class="box">
                        
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
            <input type="password" name="rpassword" id="inputPassword" placeholder="Re-type password" class="box">
            
                         
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
              <input type="text" name="firstname" id="inputEmail" placeholder=" Enter your First Name" class="box">
            
                             
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

         

            <div class="inputBox">
              <input type="text" name="lastname" id="inputEmail" placeholder=" Enter your Last Name" class="box">
          
                       
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
               <input type="text" name="address" id="inputEmail" placeholder=" Enter your Purok/Street" class="box">
           
                        
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
               <input type="text" name="barangay" id="inputEmail" placeholder=" Enter your Barangay" class="box">
           
                        
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>
            <div class="inputBox">
               
               <input type="text" name="municipality" id="inputEmail" placeholder=" Enter your Municipality" class="box">
           
                        
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
              <input type="text" name="e_cn" id="inputEmail" placeholder=" Enter your Contact Number" class="box" class="icon-pencil">
          
                       
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

   <button id="btn" type="submit" name="save" class="btn btn-success"><i class="icon-pencil"></i>&nbsp;Sign Up</button>
            

            <br/>
            <br/>
        </form>
      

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