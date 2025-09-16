<?php
@include 'config.php';
if(isset($_POST['submit'])){
   $carname = mysqli_real_escape_string($conn, $_POST['name']);
   $carmodel = mysqli_real_escape_string($conn, $_POST['model']);
   $carprice =  mysqli_real_escape_string($conn, $_POST['price']);
   $carcolor =  mysqli_real_escape_string($conn, $_POST['color']);
//for inserting image
   if($_FILES["image"]["error"] === 4){
     echo "<script> alert('Image Does Not Exist'); </script>";
   }
   else{
     $fileName = $_FILES["image"]["name"];
     $fileSize = $_FILES["image"]["size"];
     $tmpName = $_FILES["image"]["tmp_name"];

     $validImageExtension = ['jpg' , 'jpeg', 'png'];
     $imageExtension = explode('.' , $fileName);
     $imageExtension = strtolower(end($imageExtension));
       if(!in_array($imageExtension, $validImageExtension)){
       echo "<script> alert('Invalid Image Extension'); </script>";
       }
       else if($fileSize > 1000000000){
       echo "<script> alert('Image size too large'); </script>";
       }
       else{
         $newImageName = uniqid();
         $newImageName .= '.' . $imageExtension;

         move_uploaded_file($tmpName, 'img/' . $newImageName);


   $select = " SELECT * FROM addcar WHERE carname = '$carname' && carmodel = '$carmodel'&& carprice='$carprice' && carcolor='$carcolor' && image='$newImageName'";

   $result = mysqli_query($conn, $select);


         $insert = "INSERT INTO addcar(carname, carmodel, carprice, carcolor, image) VALUES('$carname','$carmodel','$carprice','$carcolor','$newImageName')";
         mysqli_query($conn, $insert);
         header('location:add_cars.php');
          echo "<script> alert('Car added to database'); </script>";

       }
   }

  };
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
        $page = 'add_cars';
        @include 'adminMenu.php';
     ?>


    <div class="form-container">

       <form action="" method="post" enctype="multipart/form-data">
          <h3>Add cars</h3>

          <input type="text" name="name" required placeholder="enter car name">
          <input type="text" name="model" required placeholder="enter car model">
          <input type="text" name="price" required placeholder="enter car price">
          <input type="text" name="color" required placeholder="enter car color">

    <input type="file" name="image" id="image" accept=".jpg .jpeg .png"value="">
          <input type="submit" name="submit" value="Add now" class="form-btn">

       </form>

    </div>
    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
