
<?php include('stall_owner_session.php'); ?>
<?php
    include('connect.php');  
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1,maximum-scale=1  ">
	<title>Index</title>
    <link rel="icon" href="photo/bh.png" type="image" />
    <link rel="stylesheet"  href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="des/dess.css">



    

</head>
<body>


    <input type="checkbox" id="nav-toggle">

    <div class="sidebar">
        <div class="sidebar-brand">
            <h2><span class="lab la-pagelines"></span><span> Stall Owners Panel</span></h2>
        </div>

        <div class="sidebar-menu">
            <ul>
                <li>
                    <a href="stall_owner_home.php" class="active"><span class="las la-igloo"></span><span>Home</span></a>
                </li>
                <li>
                    <a href="stall_owner_products.php" ><span class="las la-users"></span><span>Products</span></a>
                </li>
                <li>
                    <a href="" ><span class="las la-users"></span><span>Assets</span></a>
                </li>
                <li>
                    <a href=""><span class="las la-clipboard-list"></span><span>Orders</span></a>
                </li>
                <li>
                    <a href="" ><span class="las la-shopping-bag"></span><span >Account</span></a>
                </li>
                <li>
                    <a href="logout.php"><span class="las la-shopping-bag"></span><span>Logout</span></a>
                </li>
                
            </ul>
        </div>
        </div>

        <div class="main-content">

            <header>
                   <h2>
                    <label for="nav-toggle">
                        <span class="las la-bars"></span>
                    </label>
                        Dashboard
                   </h2>

                   <div class="search-wrapper">
                         <span class="las la-search"></span>
                        <input type="search" placeholder="Search here...">
                   </div>

                   <div class="user-wrapper">
                        <img src="photo/bh.png" width="40px" height="40px" alt="">
                            <div>
                                <h4>
                                <?php
                $user_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$ses_id'") or die(mysqli_error());
                $row = mysqli_fetch_array($user_query);
                echo ucwords ($row['Firstname'] . " " . $row['Lastname']);
                ?>
                                </h4>
                                <small>Stall Owner</small>
                            </div>
                   </div>
            </header>



<!--add asset starts here-->
            
            <main>

                <div class="recent-grid" >
                    <div class="projects">
                        <div class="card">
                             <div class="card-header">
                                <h3>Products</h3>

                                
             
                             </div>

                            <!--dsdsdsd-->
                        


	<div class="add-stall-asset">
		<div class="form">
			
				
			</div>
			<form method="post" enctype="multipart/form-data">
			<div class="row">
                    <label for="">Name:</label>
					<input type="text" placeholder="Enter product name" name="name">
				</div>
                <div class="row">
                    <label for="">Product code:</label>
					<input type="text" placeholder="Enter product code" name="code">
				</div>
                <div class="row">
                    <label for="">Price:</label>
					<input type="text" placeholder="Enter product price" name="price">
				</div>
                <div class="row">
                    <label for="">Description: </label>
					<input type="text" placeholder="Enter product description" name="description">
				</div>	
            
            
            <div class="row">
                    <label for="">Category</label>
					<select type="text" name="category" class = "form-control" placeholder="Category" >

                                            <option></option>
                                            <option>herbal plants</option>
                                            <option>shrub plants</option>
                                            <option>tree</option>
                                            <option>climbers</option>
                                           
                                        </select>
				</div>
                <div class="row">
                    <label for="">Quantity:</label>
					<input type="text" placeholder="Enter product quantity" name="quantity">
				</div>
                <div class="row">
                        <label for="">Image</label>
                        <input type="file" name="image"> 	
				</div>
				
                <button name="add_product">Add </button>
			</form>


            <?php include ('connect.php');
                            if (isset($_POST['add_product'])) {

                                $name = $_POST['name'];
                                $code = $_POST['code'];
                                $price = $_POST['price'];
                                $description = $_POST['description'];
                                $category = $_POST['category'];
                                $quantity = $_POST['quantity'];

                                //image
                                $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
                                $image_name = addslashes($_FILES['image']['name']);
                                $image_size = getimagesize($_FILES['image']['tmp_name']);
//
                                move_uploaded_file($_FILES["image"]["tmp_name"], "image/" . $_FILES["image"]["name"]);
                                $location = "image/" . $_FILES["image"]["name"];


                                mysqli_query($conn, "insert into products (product_name,product_code,product_price,product_description,product_category,product_quantity,product_location)
                            	values ('$name','$code','$price','$description','$category','$quantity','$location')
                                ") or die(mysqli_error());
?>

                                    <script type="text/javascript">
                                                alert("Product Successfully Added");
                                                window.location= "stall_owner_home.php";
                                            </script>
                                <?php
                            }
                                
                        ?>
									  
									  
		</div>
	</div>
<!--SASASASA-->





                             
                        </div>
                    </div>
                   

                    </div>
                </div>
            </main>

            
<!--add asset ends here-->

          


    </div>


  





    <script type="text/javascript">
	
	function signupToggle(){
		var container = document.querySelector('.container');
		container.classList.toggle('active');
		var popup = document.querySelector('.signup-form');
		popup.classList.toggle('active');

	}
</script>

</body>
</html>