<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
      <link rel="stylesheet" href="styleslider.css">
    <title></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>

    .mySlides {display: none;}
    img {vertical-align: middle;}

    /* Slideshow container */
    .slideshow-container {
      max-width: 1000px;
      position: relative;
      margin: auto;
    }

    /* Caption text */
    .text {
      font-family: 'Poppins', sans-serif; ;
      color: #f2f2f2;
      font-size: 50px;
      padding: 8px 12px;
      position: absolute;
      bottom: 50%;
      left: 50%;
      transform: translate(-50%,50%);
      width: 100%;
      text-align: center;
      background-color: rgba(95, 158, 160 ,0.5);
    }



    /* The dots/bullets/indicators */
    .dot {
      height: 15px;
      width: 15px;
      margin: 0 2px;
      background-color: #bbb;
      border-radius: 50%;
      display: inline-block;
      transition: background-color 0.6s ease;
    }


    /* Fading animation */
    .fade {
      -webkit-animation-name: fade;
      -webkit-animation-duration: 1.5s;
      animation-name: fade;
      animation-duration: 1.5s;
    }

  </style>
  </head>
  <body>

    <?php
    @include 'logo.php';
    $page = 'home';
    @include 'menu.php';


    ?>



    <div class="slideshow-container">

    <div class="mySlides fade">

      <img src="images/bg1.jpg" style="width:100%">
      <div class="text">Modern selection of cars</div>
    </div>

    <div class="mySlides fade">

      <img src="images/home.jpg" style="width:100%">
      <div class="text">Cars Of Your Choice</div>
    </div>

    <div class="mySlides fade">

      <img src="images/bg2.jpg" style="width:100%">
      <div class="text">Fair Price</div>
    </div>

    </div>
    <br>

    <div style="text-align:center">
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>

    <script>
    var slideIndex = 0;
    showSlides();

    function showSlides() {
      var i;
      var slides = document.getElementsByClassName("mySlides");
      var dots = document.getElementsByClassName("dot");
      for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
      }
      slideIndex++;
      if (slideIndex > slides.length) {slideIndex = 1}
      for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
      }
      slides[slideIndex-1].style.display = "block";
      dots[slideIndex-1].className += " active";
      setTimeout(showSlides, 3000); // Change image every 2 seconds
    }
    </script>


    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
