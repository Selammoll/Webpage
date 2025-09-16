<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <?php
        @include 'logo.php';
        $page = 'about';
        @include 'adminMenu.php';
     ?>
    <div class="partners" id="description">
      <h1>OUR PARTNERS</h1>
      <p>we provide cars from</p>
      <ul>
        <li>BMW</li>
        <li>Volkswagen</li>
        <li>Ford</li>
        <li>Chevrolet</li>
        <li>Hyundai</li>
        <li>Nissan</li>
      </ul>
    </div>
    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
