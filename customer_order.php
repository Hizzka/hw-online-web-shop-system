<?php
session_start();
?>
<?php include('customer_session.php'); ?>
<?php
    include('connect.php');  
?>

<?php 
ob_start();
$get_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>order</title>

	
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
    <p> <a href="#">home >></a> shop </p>
</div>

<!--category sections starts-->


<!--category section ends-->

<!--product section starts-->

<section class="order" >

    <h1 class="title fas fa-cart-arrow-down">  <span>order product</span>  </h1>

    <div class="box-container" >

    <?php include ('connect.php');
                                    $query = mysqli_query($conn, "select * from products where productID='$get_id'") or die(mysqli_error());
                            $row = mysqli_fetch_array($query);
                            $id = $row['productID'];
                            $stall_owner_ID = $row['stall_owner_ID'];
                            $qty = $row['product_quantity'];
                            
                                $query1 = mysqli_query($conn, "SELECT *,SUM(qty) as qty FROM order_details WHERE productID = '$id' AND status = 'Processing'");
                                $row1 = mysqli_fetch_array($query1);
                                $total_qty = $qty - $row1['qty'];
                                
                                $query2 = mysqli_query($conn, "SELECT *,stall_owner_ID as stall_owner_ID  FROM order_details WHERE productID = '$id'") or die(mysqli_error());
                                $row2 = mysqli_fetch_array($query2);


                                $stall_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$stall_owner_ID'") or die(mysqli_error());
                                $stall_row = mysqli_fetch_array($stall_query);
                                   ?>

      

     <form action="" method = "POST">
     <div class="box" >
       

 
            <div class="image">
            <img src="<?php echo $row['product_location'] ?>" alt="">
            </div>
            <div class="content" style="background:#D9F8C4">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            <input type="hidden" name="cus_id" value="<?php echo $cus_id; ?>">
            <input type="hidden" name="stall_owner_ID" value="<?php echo $stall_owner_ID; ?>">
            <input type="hidden" name="price" value="<?php echo $row['product_price']; ?>">

           
            <h3  style="font-size:30px"><?php echo ucwords ($row['product_name']) ?></h3>
              
              <div class="price" style="font-size:15px">Price: <b><?php echo $row['product_price'] ?></b></div>
<br> 
<div  class="inputBox"> 
<input min="1" max="<?php echo $total_qty; ?>" type="number" name="quantity" value="1" required  style="text-align: center;height:30px">
             <br>
            <br></div>
           
              <p style="font-size:15px">In stock Item: <span class="badge badge-warning"><?php echo $total_qty; ?></span></p>

              <div style="font-size:15px" class="price">Description: <?php echo $row['product_description'] ?></div>
              <div style="font-size:15px" class="price">Category: <?php echo $row['product_category'] ?></div>
              <div style="font-size:15px" class="price">Stall: <?php echo ucwords ($stall_row['stall_name']) ?></div>
              <div style="font-size:15px" class="price">Contact Number: <?php echo $stall_row['Contact_Number'] ?></div>
    
              <?php if($total_qty > 0){ ?>
                    <button  name="add_cart" class="btn">add to cart</button>
                    <!-- <a href="customer_order.php" name="add_cart" class="btn fas fa-shopping-cart">add to cart</a> -->
										<?php }else{ ?>
                                            <br>
										<span style="font-size:20px;color:red" class="label label-important">Out of Stock</span>
										<?php } ?>

                                           <?php
                                    if (isset($_POST['add_cart'])) {
                                        $cus_id = $_POST['cus_id'];
                                        $stall_owner_ID = $_POST['stall_owner_ID'];
                                        $quantity = $_POST['quantity'];
                                        $price = $_POST['price'];
                                        $product_id = $_POST['product_id'];
                                        $total = $quantity * $price;
                                        mysqli_query($conn, "insert into order_details (memberID,stall_owner_ID,qty,productID,price,total,status) values('$cus_id','$stall_owner_ID','$quantity','$product_id','$price','$total','Pending')") or die(mysqli_query);
                                     /*    header('location:user_wines.php'); */
										?>
												<script>
																window.location = 'customer_payment.php';				
																</script>
										<?php
                                    }
                                    ?>



           
            </div>
        </div>
     </form>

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