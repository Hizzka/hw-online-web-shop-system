  <?php include ('connect.php');
   session_start();
                            if (isset($_POST['go'])) {

                                $name = $_POST['name'];
                                $description = $_POST['description'];
                                $category = $_POST['category'];
                                $code = $_POST['code'];
                                $price = $_POST['price'];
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

                                header('location:stall_owner_products.php');
                            }
                            ?>
									  
									  