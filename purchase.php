<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
     <link rel="stylesheet" href="css/style.css">
     <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <div class="logodiv">
        <div class="logo">
          <img src="Images/logo2.jpg" alt="" width="150px">
        </div>
        <div class="logo">
          <h1 class="title2">SR CAR SALES</h1>
        </div>
    </div>
    <div class="menu">
      <ul>
        <li class="active"><a href="memberpage.php">Home</a> </li>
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
              <li> <a href="#">Facebook</a> </li>
              <li> <a href="#">Instagram</a> </li>
              <li> <a href="#">Email</a> </li>
            </ul>
          </div>
        </li>


      <li ><a href="cart.php">cart</a> </li>
      <li><a href="logout.php">Log Out</a></li>
    </ul>
    </div>


    <div class="form-container">
  <form action="" method="post">
         <h2>choose payment method</h2>
          <input type="text" name="name" required placeholder="enter your credit number">
          <input type="submit" name="submit" value="Done" class="form-btn">
   </form>

    </div>
    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
<?php
  if (isset($_POST["name"])) {
    // code...
      echo '<script>alert("You have purchased the car")</script>';
      echo $name;

  }
 ?>
