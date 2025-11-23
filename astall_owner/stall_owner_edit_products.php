<?php
session_start();
?>
<?php include('stall_owner_session.php'); ?>
<?php
    include('connect.php');   
?>

<?php
ob_start();

$get_id = $_GET['id'];
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
  
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $location='';
    if(!empty($_FILES['image']['tmp_name'])){
        $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
        $image_name = addslashes($_FILES['image']['name']);
        $image_size = getimagesize($_FILES['image']['tmp_name']);
    //
        move_uploaded_file($_FILES["image"]["tmp_name"], "../image/" . $_FILES["image"]["name"]);
        $location = "../image/" . $_FILES["image"]["name"];
    }
    $loc = !empty($location) ? ", product_location = '$location' ": '';
    mysqli_query($conn, "update products set product_name='$name',product_description='$description',product_category='$category',product_price='$price',product_quantity='$quantity' $loc where productID='$get_id'") or die(mysqli_query());
  ?>
  <script>
  window.location = 'stall_owner_products.php';
  </script>
  
  <?php
  

}
?>

 



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jayson_System</title>

  <link rel="icon" href="../photo/bh.png" type="image" />

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Bootstrap4 Duallistbox -->
  <link rel="stylesheet" href="plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
  <!-- BS Stepper -->
  <link rel="stylesheet" href="plugins/bs-stepper/css/bs-stepper.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="plugins/dropzone/min/dropzone.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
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

    <!-- Right navbar links -->
   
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
                    Dashboard
                  
                  </p>
                </a>  
              </li>
       
                   <li class="nav-item">
                <a href="stall_owner_rental.php" class="nav-link">
                  <i class="nav-icon fas fa-info"></i>
                  <p>
                    Rental Info
                  
                  </p>
                </a>
                
              </li>

              <li class="nav-item">
                <a href="stall_owner_products.php" class="nav-link active">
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
           
         <!--      <li class="nav-item">
                <a href="#" class="nav-link ">
                  <i class="nav-icon fas fas fa-cog"></i>
                  <p>
                    Account Settings
                  
                  </p>
                </a>
                
              </li> -->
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
 
    <!-- Main content -->
    <div class="container">
      <div class="card card-register mx-auto mt-2">
        <div class="card-header">Update Product</div>
        <div class="card-body">
        <?php include ('connect.php');



                         

                            $query = mysqli_query($conn, "select * from products where productID='$get_id'") or die(mysqli_error());
                            $row = mysqli_fetch_array($query);
                                $id = $row['productID'];
            
                              $query1 = mysqli_query($conn, "SELECT *,SUM(qty) as qty FROM order_details WHERE productID = '$id' AND status = 'Processing' OR status = 'Confirmed'");
                              
            $row1 = mysqli_fetch_array($query1);
            $total=$row['product_quantity'] - $row1['qty'];

            $query2 = mysqli_query ($conn, "UPDATE product set quantity = '$total' where productID = '$id'");
        



                            ?>
<form class="form-horizontal" method="post" enctype="multipart/form-data">
    <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                   
                            <div class="form-group">
                              <span>Product Name</span>
                              <input class="form-control"  name="name" value="<?php echo $row['product_name']; ?>">
                            </div>
                            <!-- <div class="form-group">
                              <span>Add Quantity</span>
                              <input class="form-control" type="number" placeholder="Quantity" name="quantity" value="0">
                            </div> --> 
                            <div class="form-group">
                              <span>Price</span>
                              <input class="form-control" type="number"   name="price" value="<?php echo $row['product_price']; ?>">
                            </div>

                            <div class="form-group">
                              <span>Description</span>
                              <input class="form-control" type="text"  name="description" value="<?php echo $row['product_description']; ?>">
                            </div>
                            <div class="form-group" >
                              <span>Quantity</span>
                              <input class="form-control" type="number"  name="quantity" value="<?php echo $total; ?>">
                            </div>
                            <div class="form-group">
                            <span>Category</span>
                            <select class="form-control" name="category">
                            <option><?php echo $row['product_category'];  ?></option>
											
                                            <option>Herbal Plant</option>
                                            <option>Shrubs</option>
                                            <option>Climbers</option>
                                            <option>Tree</option>
                                          
                            </select>
                            </div>

                            <div class="form-group" >
                              <span>Image</span>
                              <div class="controls">
                                        <input type="file" name="image"> 
                                    </div>
                            </div>
                           
                            <button type="submit" name="update" class="btn btn-info">Update</button>
                      
              </div>
              
              <!-- /.col -->
       
                <!-- /.form-group -->
         
            

                 
 
            </div>
            <!-- /.row -->

                     

          </div>
                      </form>  
                    </div>
                </div>
                </div>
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
<!-- Select2 -->
<script src="plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/inputmask/jquery.inputmask.min.js"></script>
<!-- date-range-picker -->
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<!-- BS-Stepper -->
<script src="plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- dropzonejs -->
<script src="plugins/dropzone/min/dropzone.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock' } });

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    })

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

  })
  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })

  // DropzoneJS Demo Code Start
  Dropzone.autoDiscover = false

  // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
  var previewNode = document.querySelector("#template")
  previewNode.id = ""
  var previewTemplate = previewNode.parentNode.innerHTML
  previewNode.parentNode.removeChild(previewNode)

  var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
    url: "/target-url", // Set the url
    thumbnailWidth: 80,
    thumbnailHeight: 80,
    parallelUploads: 20,
    previewTemplate: previewTemplate,
    autoQueue: false, // Make sure the files aren't queued until manually added
    previewsContainer: "#previews", // Define the container to display the previews
    clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
  })

  myDropzone.on("addedfile", function(file) {
    // Hookup the start button
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
  })

  // Update the total progress bar
  myDropzone.on("totaluploadprogress", function(progress) {
    document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
  })

  myDropzone.on("sending", function(file) {
    // Show the total progress bar when upload starts
    document.querySelector("#total-progress").style.opacity = "1"
    // And disable the start button
    file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
  })

  // Hide the total progress bar when nothing's uploading anymore
  myDropzone.on("queuecomplete", function(progress) {
    document.querySelector("#total-progress").style.opacity = "0"
  })

  // Setup the buttons for all transfers
  // The "add files" button doesn't need to be setup because the config
  // `clickable` has already been specified.
  document.querySelector("#actions .start").onclick = function() {
    myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
  }
  document.querySelector("#actions .cancel").onclick = function() {
    myDropzone.removeAllFiles(true)
  }
  // DropzoneJS Demo Code End
</script>
</body>
</html>
