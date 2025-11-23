<?php session_start(); ?>
<?php include('customer_session.php'); ?>
<?php
    include('connect.php');  
?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>orders</title>

    
    <!--swiper cdn link-->
    <link rel="stylesheet" type="text/css" href="des.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style/home.css">

      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

      <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet" href="tab/css/style.css">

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
        
            <div id="search-btn" ></div>
             <div id="cart-btn" ></div>
            <div id="login-btn" ></div>
    </div>


    <form action="" class="search-form">
        <input type="search" placeholder="search here..." id="search-box">
        <label for="search-box" class="fas fa-search"></label>
    </form>



     
                    
  <div class="shopping-cart">
  <?php include('connect.php');
                                    $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and remarks='Processing'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {
                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];
                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);
                                        
     ?> 
        <div class="box"> 
            <i class="fas fa-times"></i>
            <img src="<?php echo $product_row['product_location'] ?>" alt="">
            <div class="content">
                <h3><?php echo $product_row['product_name'] ?></h3>
                <span class="quantity"><?php echo $cart_row['qty'] ?></span>
                <span class="multiply">x</span>
                <span class="price"><?php echo $cart_row['price'] ?></span>
            </div>
        </div>
        <?php } ?>
        <h3 class="total"> total : <span>56.97</span> </h3>
        <a href="#" class="btn">checkout cart</a>
        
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




<br>
<br>



<section class="ftco-section" style="margin-top:-90px">
<div class="container" >
            <div class="row justify-content-center">
                <div class="col-md-6 text-center mb-4">
                    <h2 class="heading-section">Order</h2>
                     <p style="font-size:15px"> <strong style="color:red;font-size:18px;">Reminder: </strong> 

<i>Please print this as a proof of purchased.</i>
           </p>

                </div>

            </div>

            <div class="row">
    <h4 ><a href="print.php" style="color: blue;font-size:20px" class="float-left" > <u>&nbsp;&nbsp;&nbsp;Print Receipt</u> </a></h4>
                <div class="col-md-12">
                   
                    <div class="table-wrap">
                        <table class="table">
                          <thead class="thead-primary">
                            <tr>
                                
                               
                              <th>Name</th>
                              <th>Quantity</th>
                              <th>price</th>
                              <th>Contact Number</th>
                              <th>Mode of Payment</th>
                            </tr>
                          </thead>
                          <tbody>
                        <?php include('connect.php');
                                    $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and remarks='Processing'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {

                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];
                                        $stall_owner_ID = $cart_row['stall_owner_ID'];

                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);
                                        $stall_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$stall_owner_ID'") or die(mysqli_error());
                                        $stall_row = mysqli_fetch_array($stall_query);
     ?> 
   
                            <tr class="alert" role="alert">
                                 
                        <td> <div class="email"><?php echo $product_row['product_name'] ?></div> </td>
                                     <td class="quantity"><?php echo $cart_row['qty'] ?></td>
                          <td>₱&nbsp;<?php echo $cart_row['price'] * $cart_row['qty'] ?></td>
                         
                          <td> <strong><?php echo $stall_row['Contact_Number'] ?></strong> </td>
                          <td ><?php echo $cart_row['modeofpayment'] ?></td>
                            </tr>

                           <?php } ?>
                          </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>













<!-- footer section starts  -->

<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->


	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>
<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=800,height=800');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
 </script>
</body>
</html>