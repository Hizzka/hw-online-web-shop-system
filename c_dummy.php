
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
    <link rel="stylesheet" href="style/cust.css">

      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

      <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet" href="tab/css/style.css">

</head>
<body>
	   
<!-- header section starts  -->
<header class="header">
	
    <a href="customer_home.php" class="logo"><img src="image/pp6.jpg" alt="">  Highway 1647 </a>

    <nav class="navbar">
        <a href="customer_home.php">home</a>
        <a href="customer_shop.php">shop</a>
        <a href="customer_blog.php">blog</a>
        <a href="customer_evaluate2.php">review</a>
        <a href="customer_contact.php">contact</a>
    </nav>

    <div class="icons">
               <div id="search-btn"  class=""></div>
               <a href="customer_payment.php">   <div id="cart-btn" class="fas fa-shopping-cart"><?php
                    $count_query = mysqli_query($conn, "select * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
                    $count = mysqli_num_rows($count_query);
                    ?>
                    (<?php echo $count; ?>)      </div></a>
          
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
		<a href="home.html" class="fas fa-home"></a>
		<a href="shop.html" class="fas fa-shopping-bag"></a>
		<a href="arrivals.html" class="fas fa-info-circle"></a>
		<a href="reviews.html" class="fas fa-comment"></a>
		<a href="blogs.html" class="fas fa-blog"></a>
		<a href="contact.html" class="fas fa-address-book"></a>
	</nav>
<!--bottom navbar ends-->





<section class="ftco-section">
		<div class="container">
		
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
						      <th>&nbsp;</th>
						    </tr>
						  </thead>
						  <tbody>
                          <?php include('connect.php');
                                    $cart_table = mysqli_query($conn, "select  * from order_details where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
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
						    
                            <td style="height:5rem;width:5rem;padding: 12px 15px;"> <img src="<?php echo $product_row['product_location'] ?>" style="height:5rem;width:5rem;" alt=""></td>
						      <td>
						      	<div class="email">
                                  <?php echo $product_row['product_name'] ?>
						      	</div>
						      </td>
						     
						      <td class="quantity">
					        	
                                <?php echo $cart_row['qty'] ?>
				         
				          </td>
				          <td><?php echo $cart_row['price'] * $cart_row['qty'] ?></td>
                          <td><strong><?php echo $stall_row['Contact_Number'] ?></strong></td>
                          <td> <a href="customer_delete_prod.php<?php echo '?order_id=' . $order_id;?>" > <i class="fas fa-times"></i></a></td>
						    </tr>

						   <?php } ?>
						  </tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>




<section class="contact" >
    <div class="row" style="width:400px; background:#BCEAD5">



        <form action="" method="POST" >
        <?php 

$query = mysqli_query($conn, "SELECT * from `order_details` where memberID='$cus_id' and status='Pending'") or die(mysqli_error());
$row1 = mysqli_fetch_array($query);




$cart_table = mysqli_query($conn, "SELECT SUM(total) AS total FROM `order_details` where memberID='$cus_id' and status='Pending'");
                                $row = mysqli_fetch_array($cart_table);
                                $zz = $row['total'];
?>

  
            <input type="hidden" name="cus_id" value="<?php echo $cus_id; ?>">
             
             <div >
                  <label style="font-size:20px" for="">Mode of payment:&nbsp;&nbsp;</label>
                  <br>
                  <select style="width:250px;font-size:15px" type="text" name="modeofpayment" class = "form-control" placeholder="modeofpayment" >

                                         
<option>Cash on Delivery</option>
<option>Gcash</option>


</select>
         </div>
               <br>
               
             <h1 >   Total&nbsp;&nbsp; : 
             &nbsp;&nbsp;&nbsp;&nbsp;₱ &nbsp;<?php echo $zz; ?></h1>

             
             <?php if (isset($row1['status'] ) == 'Pending'){ ?>
                <input style="font-size:20px" type="submit" value="Proceed" name="update_stat" class="btn btn-success" >
                 <?php }else{ ?>
                    <br>
                  
										<span >No order transactions</span>
										<?php } ?>


            <!-- <input type="submit" value="Proceed" name="update_stat" class="btn btn-success" style="margin-left:180px;"> -->
            
            <?php
            include('connect.php');

       
                                    if (isset($_POST['update_stat'])) {
                                        $modeofpayment=$_POST['modeofpayment'];
                                        mysqli_query($conn, "update order_details set status='Processing', remarks='Processing', modeofpayment='$modeofpayment'
                                         WHERE memberID='$cus_id' and status='Pending' ") or die(mysqli_query);  

                                          echo '<script>
                                            swal("Place order Successfully!","", "success").
                                               then(function() {
            window.location.href = "customer_orders.php";
        });
                                            </script>'; 
                                   ?>
                                   <!-- <script>
                                    	window.location = "customer_orders.php";
                                   </script> -->
                                   <?php
										
                                    }
                                    ?>

        </form>
        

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

</body>
</html>