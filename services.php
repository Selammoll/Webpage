
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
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
        <li ><a href="home.php">Home</a> </li>
        <li class="active"><a href="#">About</a>
          <div class="sub-menu-1">
            <ul>
              <li> <a href="services.php">Services</a> </li>
              <li> <a href="partners.php">Partners</a> </li>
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
        <li><a href="register_form.php">Register</a> </li>

      <li><a href="login.php">Log in</a></li>
    </ul>
    </div>

<div class="service" id="description">

  <h1>OUR SERVICES</h1>
  <p>We at SR car sales, provide our cutomers with wide range of car selections. We have deals with car producers to bring our beloved customers best offers. You can get different kinds of cars with different brand, color, year and model</p>
</div>
<?php
  @include 'footer.php';
 ?>
  </body>
</html>
