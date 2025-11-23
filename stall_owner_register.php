<?php include('connect.php') ?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stall Owner Register </title>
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
   <!--     <a href="review.php">review</a> -->

        <a href="contact.php">contact</a>
        <a href="stall_owner_login.php">Stall Owner</a>
    </nav>

    <div class="icons">
       
      
    </div>

   
  

    
  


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
    <h1>Highway 1647</h1>
    <p> <a href="home.html">home >></a> stall owner register </p>
</div>




<section class="register_form">

    <div class="row" style="background:#BCE29E">

    <?php
                                    if (isset($_POST['save'])) {

                                        $pass_error = '';
                                        $e_firstname = '';
                                        $e_middlename = '';
                                        $e_lastname = '';
                                        $e_password = '';
                                        $e_rpassword = '';
                                        $e_address = '';
                
                                        $e_cn = '';
                                        $stall_name = '';
                                        $image = '';

                                        $e = '';



                                        $password = $_POST['password'];
                                        $rpassword = $_POST['rpassword'];
                                        $firstname = $_POST['firstname'];
                                        $middlename = $_POST['middlename'];
                                        $lastname = $_POST['lastname'];
                                        $eaddress = $_POST['eaddress'];
                                        $address = $_POST['address'];
                                        $cn = $_POST['cn'];
                                        $stall_name = $_POST['stall_name'];

                                        $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
                                        $image_name = addslashes($_FILES['image']['name']);
                                        $image_size = getimagesize($_FILES['image']['tmp_name']);
//
                                         move_uploaded_file($_FILES["image"]["tmp_name"], "image/" . $_FILES["image"]["name"]);
                                        $location = "image/" . $_FILES["image"]["name"];

                                        $pattern = "/^([a-z0-9])(([-a-z0-9._])*([a-z0-9]))*\@([a-z0-9])(([a-z0-9-])*([a-z0-9]))+(\.([a-z0-9])([-a-z0-9_-])?([a-z0-9])+)+$/i";
                                        //Input Validations

                                        if (!preg_match($pattern, $eaddress)) {
                                            $e = "Invalid Email Address";
                                        }


                                        if ($firstname == "") {

                                            $e_firstname = 'FirstName is Required';
                                        }
                                        
                                        if ($middlename == "") {

                                            $e_middlename = 'MiddleName is Required';
                                        }
                                        if ($lastname == "") {

                                            $e_lastname = 'LastName is Required';
                                        }
                                        if ($address == "") {

                                            $e_address = 'Address is Required';
                                        }

                                           if ($cn == "") {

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

                                        if ($stall_name == "") {

                                            $stall_name = 'Stall name is Required';
                                        }

                                        if ($location == "") {

                                            $location = 'Stall name is Required';
                                        }



                                        if ($firstname != "" && $middlename != "" && $password == $rpassword && $lastname != "" && $eaddress != "" && $cn != "" && $address != "" && $stall_name != "" && preg_match($pattern,$eaddress) ) {
                                            mysqli_query($conn, "insert into stall_owner (Firstname,Middlename,Lastname,Email,Password,Contact_Number,address,stall_name,stall_image) values
                                         ('$firstname','$middlename','$lastname','$eaddress','$password','$cn','$address','$stall_name','$location')") or die(mysqli_error());
                                            
                                              echo '<script>
                                            swal("Successfully Register!","", "success").
                                               then(function() {
            window.location.href = "stall_owner_login.php";
        });
                                            </script>';
                                            
                                            
                                            ?>

                                 <!--           <script type="text/javascript">
                                                alert("You are Succesfully Register Please Login Your Account");
                                                window.location= "stall_owner_login.php";
                                            </script> -->

                                            <?php
                                        }
                                    }
                                    ?>
            
        <form action="" method="post" enctype="multipart/form-data">
            <h3> Stall Owners Registration Form</h3>
            <div class="inputBox">
                <label for="inputEmail" class="haha">Email:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="email"  placeholder="enter your email" class="box" name="eaddress" id="inputEmail">

                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>
            <div class="inputBox">
               
                <label for="inputPassword" class="haha" >Password:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="password" name="password" id="inputPassword" placeholder="enter your password" class="box">
                        
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
                <label for="inputPassword" class="haha" >Re-Type Password:&nbsp;</label>
                <input type="password" name="rpassword" id="inputPassword" placeholder="re-type password" class="box">
            
                         
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
                <label for="inputEmail" class="haha" >First Name:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;
                <input type="text" name="firstname" id="inputEmail" placeholder=" Enter your first name" class="box">
            
                             
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
               <label for="inputEmail" class="haha" >Middle Name:&nbsp;&nbsp;</label>
               &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
               <input type="text" name="middlename" id="inputEmail" placeholder=" Enter your middle name" class="box">
           
                            
               <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
        
           </div>

            <div class="inputBox">
               
                <label for="inputEmail" class="haha" >Last Name:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
                <input type="text" name="lastname" id="inputEmail" placeholder=" Enter your last name" class="box">
          
                       
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
                <label for="inputEmail" class="haha" >Address:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
                <input type="text" name="address" id="inputEmail" placeholder=" Enter your address" class="box">
           
                        
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>

            <div class="inputBox">
               
                <label for="inputEmail" class="haha" >Contact Number:&nbsp;&nbsp;</label>
                &nbsp;&nbsp;&nbsp; 
                <input type="text" name="cn" id="inputEmail" placeholder=" Enter your contact" class="box" class="icon-pencil">
          
                       
                <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
         
            </div>
        

            <div class="inputBox">
               
               <label for="inputEmail" class="haha" >Stall Name:</label>
               &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
               <input type="text" name="stall_name" id="inputEmail" placeholder=" Enter your stall name" class="box" class="icon-pencil">
         
                      
               <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
        
           </div>

 
           
           <div class="inputBox">
               
               <label for="inputEmail" class="haha" >
                   Stall image:&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                 </label>
               
                
               <input type="file" name="image" class="box"> 	
         
                      
               <?php if (isset($_POST['save'])) { ?>

<div class="wrongs"> <?php echo $e; ?></div>

<?php } ?>
        
           </div>
           
           <br>
           
            <button type="submit" name="save" class="btn btn-success"><i class="icon-pencil"></i>&nbsp;Sign Up</button>
            

            <br/>
            <br/>
            <p>Already have an account? <a href="stall_owner_login.php">Login here!</a></p>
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