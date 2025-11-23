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
	<title>home</title>

	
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

<!--<a href="customer_logout.php" class="btn">Logout</a>-->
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











<section class="ftco-section" >
<div class="container" style="background:#C8DBBE">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-4">
                <h2 class="heading-section">PARCEL IS ON THE WAY!</h2>
             
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					
					<div class="table-wrap">
						<table class="table">
						  <thead class="thead-primary">
						    <tr>
						    	
						    	<th>Image</th>
						      <th>Name</th>
						      <th>Quantity</th>
						      <th>price</th>
                              <th>Contact Number</th>
                          
						 
						    </tr>
						  </thead>
						  <tbody>
                          <?php include('connect.php');
                                    $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and delivery='Delivering'") or die(mysqli_error());
                                    $cart_count = mysqli_num_rows($cart_table);
                                    while ($cart_row = mysqli_fetch_array($cart_table)) {

                                        $order_id = $cart_row['orderid'];
                                        $product_id = $cart_row['productID'];
                                        $stall_owner_ID = $cart_row['stall_owner_ID'];

                                        $product_query = mysqli_query($conn, "select * from products where productID='$product_id'") or die(mysqli_error());
                                        $product_row = mysqli_fetch_array($product_query);
                                        $id = $product_row['productID'];
                                        $qty = $product_row['product_quantity'];
                                        
                                        $stall_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$stall_owner_ID'") or die(mysqli_error());
                                        $stall_row = mysqli_fetch_array($stall_query);


     ?> 
						    <tr class="alert" role="alert">
						          <td style="height:5rem;width:5rem;padding: 12px 15px;"> <img src="<?php echo $product_row['product_location'] ?>" style="height:5rem;width:5rem;" alt=""></td>
                        <td> <div class="email"><?php echo $product_row['product_name'] ?></div> </td>
						             <td class="quantity" style="text-align:center"> <?php echo $cart_row['qty'] ?> </td>
				                 <td><?php echo $cart_row['price'] * $cart_row['qty'] ?></td>
                          <td><strong><?php echo $stall_row['Contact_Number'] ?></strong></td>

                        
                         
						    </tr>

						   <?php } ?>
						  </tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>






<!--blogs section  starts-->








<!-- footer section starts  -->

<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->


	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/cust.js"></script>


   <script src="jquery-3.6.1.min.js"></script>
         <script src="sweetalert2.all.min.js"></script>

         <script>


            $('.btn-del').on('click', function(e){
                e.preventDefault();
                const href = $(this).attr('href')





                  Swal.fire({
                    // icon: 'success',
                   
                    title: 'Are you sure you want to delete this?',
                    text: 'Record will be deleted',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Delete record',
                }).then((result) => {
                    if (result.value){
                        document.location.href = href;
                    }
                })

            })

 </script>
 	<script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>
  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.js"></script>


</body>
</html>