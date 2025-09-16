<?php
@include 'config.php';
if(count($_POST)>0){
  $update = "UPDATE addcar SET carname='$carName',carmodel='$carModel',carprice='$carPrice',carcolor='$carColor' WHERE id='$carId'";
  mysqli_query($conn,$update);
  $message = "<p style='color:green;'>Record Modified Successfully !</p>";
}
$result = mysqli_query($conn, "SELECT * FROM addcar WHERE id='" .$_GET['id'] ."'");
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
    <div class="form-container">

       <form action="" method="post" name="frmUser"enctype="multipart/form-data">
         <?php if(isset($message)) {echo $message;} ?>
          <h3>Update cars</h3>
           <input type="hidden" name="id" required  class="txtfield" value="<?php echo $row['id']; ?>">
           <input type="text" name="name" required  class="txtfield" value="<?php echo $row['carname']; ?>">
           <input type="text" name="model" required  class="txtfield" value="<?php echo $row['carmodel']; ?>">
           <input type="text" name="price" required  class="txtfield" value="<?php echo $row['carprice']; ?>">
           <input type="text" name="color" required  class="txtfield" value="<?php echo $row['carcolor']; ?>">


          <input type="submit" name="submit" value="Add now" class="form-btn">

       </form>



    </div>
    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
