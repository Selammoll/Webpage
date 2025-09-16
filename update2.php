<?php

@include 'config.php';
if(isset($_POST['submit'])){
   $carname = mysqli_real_escape_string($conn, $_POST['name']);
   $carmodel = mysqli_real_escape_string($conn, $_POST['model']);
   $carprice =  mysqli_real_escape_string($conn, $_POST['price']);
   $carcolor =  mysqli_real_escape_string($conn, $_POST['color']);
   $carId = $_POST['id'];

   $select = " SELECT * FROM addcar WHERE carname = '$carname' && carmodel = '$carmodel'&& carprice='$carprice' && carcolor='$carcolor'";

   $result = mysqli_query($conn, $select);


     $update = "UPDATE addcar SET carname='$carname',carmodel='$carmodel',carprice='$carprice',carcolor='$carcolor' WHERE id='$carId'";
     mysqli_query($conn, $update);

     echo "<script> alert('Car info updated'); </script>";
      header('location:view.php');

};

  $select = "SELECT * FROM addcar WHERE id='" .$_GET['id'] ."'";
//kkk

//kkk
  $result = mysqli_query($conn, $select);
  $row = mysqli_fetch_array($result);

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
  <?php
    @include 'logo.php';
   ?>
    <div class="menu">
      <ul>
        <li class="active"><a href="admin_page.php">Home</a> </li>
        <li><a href="#">About</a>
          <div class="sub-menu-1">
            <ul>
              <li> <a href="services.php">services</a> </li>
              <li> <a href="partners.php">partners</a> </li>
            </ul>
          </div>
        </li>
        <li><a href="#">Contact</a>
          <div class="sub-menu-1">
            <ul>
              <li> <a href="www.facebook.com">Facebook</a> </li>
              <li> <a href="www.facebook.com">Instagram</a> </li>
              <li> <a href="#">Email</a> </li>
            </ul>
          </div>
        </li>


      <li><a href="add_cars.php">Add</a></li>
      <li><a href="#">View</a>
      <div class="sub-menu-1">
            <ul>
              <li> <a href="view.php">Cars</a> </li>
              <li> <a href="www.facebook.com">Users</a> </li>

            </ul>
          </div>
       </li>
          <li><a href="logout.php">Log Out</a></li>
        </ul>
    </div>

    <div class="form-container">
       <form action="" method="post" >
          <h3>Update cars</h3>
          <input type="hidden" name="id" required  class="txtfield" value="<?php echo $row['id']; ?>">
          <input type="text" name="name" required value="<?php echo $row['carname']; ?>">
          <input type="text" name="model" required value="<?php echo $row['carmodel']; ?>">
          <input type="text" name="price" required value="<?php echo $row['carprice']; ?>">
          <input type="text" name="color" required value="<?php echo $row['carcolor']; ?>">
          <input type="submit" name="submit" value="Update now" class="form-btn">
       </form>

    </div>
    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
