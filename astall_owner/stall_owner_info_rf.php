<?php include('stall_owner_session.php'); ?>
<?php
    include('connect.php');  
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>rental info</title>

  <!-- Google Font: Source Sans Pro -->
 
<link rel="icon" href="../photo/bh.png" type="image" />

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Home</a>
      </li>
     
    </ul>
  </nav>
  <!-- /.navbar -->
 <!-- Main Sidebar Container -->
 <aside class="main-sidebar sidebar-light-olive elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="image/pp6.jpg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Stall Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
         
        </div>
        <div class="info">
          <a href="#" class="d-block">
         <b>
         <?php
                $user_query = mysqli_query($conn, "select * from stall_owner where stall_owner_ID='$ses_id'") or die(mysqli_error());
                $row = mysqli_fetch_array($user_query);
                echo ucwords ($row['Firstname'] . " " . $row['Lastname']);
           ?>
         </b>
          </a>
        </div>
      </div>

 

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
               <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>
                    Menu
                  
                  </p>
                </a>  
              </li>

         
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon fas fa-search-dollar"></i>
                  <p>
                    Manage Bills
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item ">
                      <a href="stall_owner_pay_rf.php" class="nav-link " >
                        <i class="far fa-circle nav-icon"></i>
                        <p>Pay Rental Fee</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="#" class="nav-link active">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Rental Fee info</p>
                      </a>
                    </li>
                  </ul>
              </li>

              <li class="nav-item">
                <a href="stall_owner_products.php" class="nav-link ">
                  <i class="nav-icon fas fas fa-shopping-bag"></i>
                  <p>
                    Products
                  
                  </p>
                </a>
                
              </li>
              <li class="nav-item">
                <a href="stall_owner_order.php" class="nav-link ">
                  <i class="nav-icon fas fas fa-shopping-basket"></i>
                  <p>
                    Orders
                  
                  </p>
                  <?php
                    $count_query = mysqli_query($conn, "select * from order_details where stall_owner_ID='$ses_id' and remarks='Processing'") or die(mysqli_error());
                    $count = mysqli_num_rows($count_query);
                    ?>
  <?php if($count <= 0){ ?>
                   
										<?php }else{ ?>
                      <span class="badge badge-danger navbar-badge">    <?php echo $count; ?> </span>

										<?php } ?>

                </a>
                
              </li>
           <li class="nav-item">
                <a href="stall_owner_deliveries.php" class="nav-link ">
                  <i class="nav-icon fas fas fa-cog"></i>
                  <p>
                    Delivery
                  
                  </p>
                </a>
                
              </li> 
              <li class="nav-item">
                <a href="stall_owner_logout.php" class="nav-link ">
                  <i class="nav-icon fas fa-sign-out-alt"></i>
                  <p>
                    Logout
                  
                  </p>
                </a>
                
              </li>
       
         
         
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Rental Info</h1>
          </div>
      
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
             
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                  <th>Transaction Code</th>
                      <th>Amount</th>
                      <th>Mode of Payment</th>
                      <th>Date</th>
                      <th>Status</th>
                       <th></th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php include('connect.php');
                                    $rental_table = mysqli_query($conn, "select  * from rental_details where stall_owner_ID='$ses_id'") or die(mysqli_error());
                                    $rental_count = mysqli_num_rows($rental_table);
                                    while ($row = mysqli_fetch_array($rental_table)) {

                                        $rental_id = $row['rental_id'];
                                        ?>
                                       
		<tr>
			<td > <?php echo $row['transactioncode'] ?></td>
			<td ><?php echo $row['amount'] ?></td>
			<td ><?php echo $row['modeofpayment'] ?></td>
			<td ><?php echo $row['date']  ?></td>
      <td ><?php echo $row['status'] ?></td>
      <?php if ($row['status']  == "Confirmed"){ ?>
                            <td ></td>

                          
                           
                 <?php }else{ ?>
                  
                  <td ><a href="print.php<?php echo '?id=' . $ses_id; ?>" type="btn" class="btn btn-outline-secondary">Print receipt</a></td>
                       
                    <?php } ?>  
      
		</tr>
        <?php } ?>
                  </tbody>
                  <!-- <tfoot>
                  <tr>
                    <th>Rendering engine</th>
                    <th>Browser</th>
                    <th>Platform(s)</th>
                    <th>Engine version</th>
                    <th>CSS grade</th>
                  </tr>
                  </tfoot> -->
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

        
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <strong><a href="#">Jayson_System</a></strong>
    </div>
    <strong>Copyright &copy; 2022-2023.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
