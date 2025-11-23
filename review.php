<?php include('connect.php');

session_start();
unset($_SESSION['cus_id']);

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>review</title>
	<link rel="icon" href="photo/bh.png" type="image" />
	
	<!--swiper cdn link-->
	
	<link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style/home.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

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
        <a href="review.php">review</a>

        <a href="contact.php">contact</a>
        <a href="stall_owner_login.php">Stall Owner</a>
    </nav>

    <div class="icons">
       
        <div id="search-btn" ></div>
        <div id="cart-btn" ></div>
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
        
        <input style="font-size: 20px;" type="submit" name="login" value="login now" class="btn">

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
		<a href="blog.php" class="fas fa-info-circle"></a>
		<a href="review.php" class="fas fa-comment"></a>
		<a href="contact.php" class="fas fa-blog"></a>
		<a href="stall_owner_login.php" class="fas fa-address-book"></a>
	</nav>
<!--bottom navbar ends-->


<div class="heading">
<h1>   Highway 1647</h1>
    <p> <a href="home.html">home >></a> review </p>
</div>





		<!--icons section  starts-->
		<section class="icons-container">
			<div class="icons">
				<i class="fas fa-plane"></i>
				<div class="content">
					<h3>free shipping</h3>
					<p>order over $100</p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-lock"></i>
				<div class="content">
					<h3>secure payment</h3>
					<p>100 <span>secure payment</span></p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-redo-alt"></i>
				<div class="content">
					<h3>easy returns</h3>
					<p>10 days returns</p>
				</div>
			</div>

			<div class="icons">
				<i class="fas fa-headset"></i>
				<div class="content">
					<h3>24/7 support</h3>
					<p>call us anytime</p>
				</div>
			</div>
		</section>
		<!--icons section  ends-->

        			<!--review section  starts-->
		<section style="background:#BCE29E">
        <div class="container">
    	<h1 class="mt-5 mb-5">Rating</h1>
    	<div class="card">
    	
    		<div class="card-body">
    			<div class="row">
    				<div class="col-sm-4 text-center">
    					<h1 class="text-warning mt-4 mb-4">
    						<b style="font-size:40px;"><span id="average_rating" >0.0</span> / 5</b>
    					</h1>
    			
    					<h3><span id="total_review">0</span> Review</h3>
    				</div>



            <!-- dummy php code for evaluate starts here -->
  
<!-- dummy php code for evaluate ends here -->



    				<div class="col-sm-4" style="font-size:15px;">
    					<p>
                            <div class="progress-label-left"><b>5</b> <i class="fas fa-star text-warning"></i></div>

                            <div class="progress-label-right">(<span id="total_five_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="five_star_progress"></div>
                            </div>
                        </p>
    					<p>
                            <div class="progress-label-left"><b>4</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_four_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="four_star_progress"></div>
                            </div>               
                        </p>
    					<p>
                            <div class="progress-label-left"><b>3</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_three_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="three_star_progress"></div>
                            </div>               
                        </p>
    					<p>
                            <div class="progress-label-left"><b>2</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_two_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="two_star_progress"></div>
                            </div>               
                        </p>
    					<p>
                            <div class="progress-label-left"><b>1</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_one_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="one_star_progress"></div>
                            </div>               
                        </p>
    				</div>
    				
    			</div>
    		</div>
    	</div>
    	<div class="mt-5" id="review_content" style="font-size:17px;"></div>
    </div>
		</section>
		<!--review section  ends-->



<!-- footer section starts  -->
<section class="credit">Created by Jobai Damba & Karl Gilbert Pascual | All rights reserved!</section>

<!-- footer section ends -->








	

		<!--swiper javascript cnd link-->	
		<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<!-- custom css file link  -->
<script src="script/script.js"></script>
</body>
</html>



<div id="review_modal" class="modal" tabindex="-1" role="dialog" >
  	<div class="modal-dialog" role="document" >
    	<div class="modal-content">
	      	<div class="modal-header">
	        	<h5 class="modal-title" style="font-size:20px;">Submit Review</h5>
	        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          		<span aria-hidden="true">&times;</span>
	        	</button>
	      	</div>
	      	<div class="modal-body">
	      		<h4 class="text-center mt-2 mb-4" style="font-size:30px;">
	        		<i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
	        	</h4>
	        	<div class="form-group">
	        		<input style="font-size:20px;" type="text" name="user_name" id="user_name" class="form-control" placeholder="Enter Your Name" />
	        	</div>
	        	<div class="form-group">
	        		<textarea style="font-size:20px;" name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
	        	<div class="form-group text-center mt-4">
	        		<button style="font-size:20px;" type="button" class="btn btn-primary" id="save_review">Submit</button>
	        	</div>
	      	</div>
    	</div>
  	</div>
</div>

<style>
.progress-label-left
{
    float: left;
    margin-right: 0.5em;
    line-height: 1em;
}
.progress-label-right
{
    float: right;
    margin-left: 0.3em;
    line-height: 1em;
}
.star-light
{
	color:#e9ecef;
}
</style>

<script>

$(document).ready(function(){

	var rating_data = 0;

    $('#add_review').click(function(){

        $('#review_modal').modal('show');

    });

    $(document).on('mouseenter', '.submit_star', function(){

        var rating = $(this).data('rating');

        reset_background();

        for(var count = 1; count <= rating; count++)
        {

            $('#submit_star_'+count).addClass('text-warning');

        }

    });

    function reset_background()
    {
        for(var count = 1; count <= 5; count++)
        {

            $('#submit_star_'+count).addClass('star-light');

            $('#submit_star_'+count).removeClass('text-warning');

        }
    }

    $(document).on('mouseleave', '.submit_star', function(){

        reset_background();

        for(var count = 1; count <= rating_data; count++)
        {

            $('#submit_star_'+count).removeClass('star-light');

            $('#submit_star_'+count).addClass('text-warning');
        }

    });

    $(document).on('click', '.submit_star', function(){

        rating_data = $(this).data('rating');

    });

    $('#save_review').click(function(){

        var user_name = $('#user_name').val();

        var user_review = $('#user_review').val();

        if(user_name == '' || user_review == '')
        {
            alert("Please Fill Both Field");
            return false;
        }
        else
        {
            $.ajax({
                url:"submit_rating2.php",
                method:"POST",
                data:{rating_data:rating_data, user_name:user_name, user_review:user_review},
                success:function(data)
                {
                    $('#review_modal').modal('hide');

                    load_rating_data();

                    alert(data);
                    window.location = "customer_evaluate2.php";
                }
            })
        }

    });

    load_rating_data();

    function load_rating_data()
    {
        $.ajax({
            url:"submit_rating.php",
            method:"POST",
            data:{action:'load_data'},
            dataType:"JSON",
            success:function(data)
            {
                $('#average_rating').text(data.average_rating);
                $('#total_review').text(data.total_review);

                var count_star = 0;

                $('.main_star').each(function(){
                    count_star++;
                    if(Math.ceil(data.average_rating) >= count_star)
                    {
                        $(this).addClass('text-warning');
                        $(this).addClass('star-light');
                    }
                });

                $('#total_five_star_review').text(data.five_star_review);

                $('#total_four_star_review').text(data.four_star_review);

                $('#total_three_star_review').text(data.three_star_review);

                $('#total_two_star_review').text(data.two_star_review);

                $('#total_one_star_review').text(data.one_star_review);

                $('#five_star_progress').css('width', (data.five_star_review/data.total_review) * 100 + '%');

                $('#four_star_progress').css('width', (data.four_star_review/data.total_review) * 100 + '%');

                $('#three_star_progress').css('width', (data.three_star_review/data.total_review) * 100 + '%');

                $('#two_star_progress').css('width', (data.two_star_review/data.total_review) * 100 + '%');

                $('#one_star_progress').css('width', (data.one_star_review/data.total_review) * 100 + '%');

                if(data.review_data.length > 0)
                {
                    var html = '';

                    for(var count = 0; count < data.review_data.length; count++)
                    {
                        html += '<div class="row mb-3">';

                        // html += '<div class="col-sm-1"><div class="rounded-circle bg-danger text-white pt-2 pb-2"><h3 class="text-center">'+data.review_data[count].user_name.charAt(0)+'</h3></div></div>';

                        html += '<div class="col-sm-12">';

                        html += '<div class="card">';

                        html += '<div class="card-header"><b>'+data.review_data[count].user_name+'</b></div>';

                        html += '<div class="card-body">';

                        for(var star = 1; star <= 5; star++)
                        {
                            var class_name = '';

                            if(data.review_data[count].rating >= star)
                            {
                                class_name = 'text-warning';
                            }
                            else
                            {
                                class_name = 'star-light';
                            }

                            html += '<i class="fas fa-star '+class_name+' mr-1"></i>';
                        }

                        html += '<br />';

                        html += data.review_data[count].user_review;

                        html += '</div>';

                        // html += '<div class="card-footer text-right">On '+data.review_data[count].datetime+'</div>';

                        html += '</div>';

                        html += '</div>';

                        html += '</div>';
                    }

                    $('#review_content').html(html);
                    // window.location = "customer_evaluate2.php";
                }
            }
        })
    }

});

</script>