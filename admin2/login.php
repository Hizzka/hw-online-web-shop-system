<?php session_start();
unset($_SESSION['user_id']); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body class="hold-transition login-page">
<div class="login-box" style="background:#BAD1C2">
  <div class="login-logo">

    <a href="index2.html">  <b>Admin</b> Login Form</a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>

      <form  method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
       
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" name="login" class="btn btn-primary btn-block">Sign In</button>


      <?php
              include('connect.php');
              
              if(isset($_POST['login']))
              {
              
              $username=$_POST['username'];
              $password=$_POST['password'];
              
                
                $result = mysqli_query($conn, "SELECT * FROM tb_user WHERE username =   '$username' AND password = '$password'") or die(mysqli_error());
              
                $row = mysqli_fetch_array($result);
                $numberOfRows = mysqli_num_rows($result);       
                                  
                                
                                if ($numberOfRows == 0) 
                                  {
                                    echo " <br><center><font color= 'red' size='3'>Please fill up the fields correctly</center></font>";
                                  } 
                                else if ($numberOfRows > 0)
                                  {
                                  //session_start();
                                  $_SESSION['user_id'] = $row['user_id'];
                                   echo '<script>
                                            swal("Login successfully!!","", "success").
                                               then(function() {
            window.location.href = "stall.php";
        });
                                            </script>';
                                //header("location:stall.php");
                                ?>
                               <!-- <script>
                                window.location = "stall.php";
                                </script> -->
                                
                                <?php
                                
                              } 
              
              }
              ?>

          </div>

          <!-- /.col -->
        </div>
      </form>

     
      <!-- /.social-auth-links -->

     
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
