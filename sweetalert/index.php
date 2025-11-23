<?php
    $conn = mysqli_connect("localhost", "root", "", "dummy");
    
    if(!$conn){
        die("Error: Failed to connect to database!");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Document</title>
</head>
<body>
        <button id="btn">click me </button>

        <table width="50%">
            <tr>
                <th>name</th>
                <th>address</th>
                 <th>Action</th>
            </tr>
            <?php 
                  $bb = mysqli_query($conn, "select  * from dumm") or die(mysqli_error());
                                    $aa = mysqli_num_rows($bb);
                                    while ($row = mysqli_fetch_array($bb)) {
                                         $id = $row['id'];
            ?>

            <tr>
                <td align="center"><?= $row['name']; ?></td>
                <td align="center"><?= $row['address']; ?></td>
                     <td align="center"> <a href="delete.php<?php echo '?id=' . $id;?> " class="btn-del"> <i class="fas fa-times"></i></a></td>
            </tr>

        <?php } ?>
            

        </table>




         <script src="jquery-3.6.1.min.js"></script>
         <script src="sweetalert2.all.min.js"></script>

         <script>
            $('.btn-del').on('click', function(e){
                e.preventDefault();
                const href = $(this).attr('href')

                  Swal.fire({
                    // icon: 'success',
                   
                    title: 'Successfully Registered!',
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
            $('#btn').on('click', function(){
                
                Swal.fire({
                    icon: 'success',
                   
                    title: 'Successfully Registered!'
                  
                })
            })
         </script>
</body>
</html>