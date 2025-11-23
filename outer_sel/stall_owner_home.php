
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
    <link rel="stylesheet" href="design/style.css">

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
                    <a href="" class="active"><span class="las la-igloo"></span><span>Home</span></a>
                </li>
                <li>
                    <a href="stall_owner_products.php"><span class="las la-users"></span><span>Products</span></a>
                </li>
                <li>
                    <a href="stall_owner_assets.php"><span class="las la-users"></span><span>Assets</span></a>
                </li>
                <li>
                    <a href=""><span class="las la-clipboard-list"></span><span>Orders</span></a>
                </li>
                <li>
                    <a href=""><span class="las la-shopping-bag"></span><span>Account</span></a>
                </li>
                <li>
                    <a href="stall_owner_logout.php"><span class="las la-shopping-bag"></span><span>Logout</span></a>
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

            <main>
                <div class="cards">

                    <div class="card-single">
                        <div>
                            <h1>54</h1>
                            <span>Customers</span>
                        </div>
                        <div>
                            <span class="las la-users"></span>
                        </div>
                    </div>

                    <div class="card-single">
                        <div>
                            <h1>79</h1>
                            <span>Products</span>
                        </div>
                        <div>
                            <span class="las la-clipboard-list"></span>
                        </div>
                    </div>

                    <div class="card-single">
                        <div>
                            <h1>124</h1>
                            <span>Orders</span>
                        </div>
                        <div>
                            <span class="las la-shopping-bag"></span>
                        </div>
                    </div>

                    <div class="card-single">
                        <div>
                            <h1>$6k</h1>
                            <span>Income</span>
                        </div>
                        <div>
                            <span class="lab la-google-wallet"></span>
                        </div>
                    </div>

                </div>

                <div class="recent-grid">
                    <div class="projects">
                        <div class="card">
                             <div class="card-header">
                                <h3>Recent Projects</h3>

                                <button>See all <spna class="las la-arrow-right"></spna></button>
                             </div>

                             <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%">
                                        <thead>
                                            <tr>
                                                <td>Project Title</td>
                                                <td>Category</td>
                                                <td>Status</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status purple"></span>
                                                review
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status pink"></span>
                                                    in progress
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status orange"></span>
                                                    pending
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tbody>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status purple"></span>
                                                review
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status pink"></span>
                                                    in progress
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status orange"></span>
                                                    pending
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tbody>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status purple"></span>
                                                review
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status pink"></span>
                                                    in progress
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Web Development</td>
                                                <td>FrontEnd</td>
                                                <td>
                                                    <span class="status orange"></span>
                                                    pending
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                             </div>
                             
                        </div>
                    </div>

                    

                    <div class="customers">
                        <div class="card">
                            <div class="card-header">
                               <h3>New Customer</h3>

                               <button>See all <spna class="las la-arrow-right"></spna></button>
                            </div>



                            <div class="card-body">
                                <div class="customer">
                                    <div class="info">
                                        <img src="photo/118003630_3642456555786536_600813792002885311_n.jpg" width="40px" height="40px" alt="">
                                        <div>
                                            <h4>Jayson C. Pascual</h4>
                                            <small>System's Owner</small>
                                        </div>
                                    </div>
                                    <div class="contact">
                                        <span class="las la-user-circle"></span>
                                        <span class="las la-comment"></span>
                                        <span class="las la-phone"></span>
                                    </div>
                                </div>

                                <div class="customer">
                                    <div class="info">
                                        <img src="photo/118003630_3642456555786536_600813792002885311_n.jpg" width="40px" height="40px" alt="">
                                        <div>
                                            <h4>Jayson C. Pascual</h4>
                                            <small>System's Owner</small>
                                        </div>
                                    </div>
                                    <div class="contact">
                                        <span class="las la-user-circle"></span>
                                        <span class="las la-comment"></span>
                                        <span class="las la-phone"></span>
                                    </div>
                                </div>
 
                                <div class="customer">
                                    <div class="info">
                                        <img src="photo/118003630_3642456555786536_600813792002885311_n.jpg" width="40px" height="40px" alt="">
                                        <div>
                                            <h4>Jayson C. Pascual</h4>
                                            <small>System's Owner</small>
                                        </div>
                                    </div>
                                    <div class="contact">
                                        <span class="las la-user-circle"></span>
                                        <span class="las la-comment"></span>
                                        <span class="las la-phone"></span>
                                    </div>
                                </div>
 
                                <div class="customer">
                                    <div class="info">
                                        <img src="photo/118003630_3642456555786536_600813792002885311_n.jpg" width="40px" height="40px" alt="">
                                        <div>
                                            <h4>Jayson C. Pascual</h4>
                                            <small>System's Owner</small>
                                        </div>
                                    </div>
                                    <div class="contact">
                                        <span class="las la-user-circle"></span>
                                        <span class="las la-comment"></span>
                                        <span class="las la-phone"></span>
                                    </div>
                                </div>
 
                                <div class="customer">
                                    <div class="info">
                                        <img src="photo/118003630_3642456555786536_600813792002885311_n.jpg" width="40px" height="40px" alt="">
                                        <div>
                                            <h4>Jayson C. Pascual</h4>
                                            <small>System's Owner</small>
                                        </div>
                                    </div>
                                    <div class="contact">
                                        <span class="las la-user-circle"></span>
                                        <span class="las la-comment"></span>
                                        <span class="las la-phone"></span>
                                    </div>
                                </div>
 
 
                            </div>


                        </div>
                    </div>
                </div>
            </main>


    </div>

</body>
</html>