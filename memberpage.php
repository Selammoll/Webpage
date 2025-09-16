<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
      <link rel="stylesheet" href="style.css">
    <title></title>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Shopping Cart</title>

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="cartstyle.css">


  </head>
  <body>
    <?php
    @include 'logo.php';
    $page = 'memberpage';
    @include 'memberMenu.php';
    ?>

<br>
<br>
<?php
    session_start();
    $database_name = "car";
    $con = mysqli_connect("localhost","root","",$database_name);
?>
<h3 style = "color:#e60000;"><b>All Prices Are in Dollar Curruncy</b></h3>
    <div class="container" style="width: 75%">

<?php
  $query = "SELECT * FROM addcar ORDER BY id DESC ";
  $result = mysqli_query($con,$query);
  if(mysqli_num_rows($result) > 0) {

      while ($row = mysqli_fetch_array($result)) {

          ?>
          <div class="col-md-3">

              <form method="post" action="shoppingCartDetail.php?action=add&id=<?php echo $row["id"]; ?>">

                  <div class="product">

                      <a href="cardetail1.php"> <img src="img/<?php echo $row["image"]; ?>" class="img-responsive"></a>
                      <h4 class="text-info"><?php echo $row["carname"]; ?></h4>
                      <h5 class="text-info"><?php echo $row["carmodel"]; ?></h5>
                      <h5 class="text-danger"><?php echo $row["carprice"]; ?></h5>
                      <input type="text" name="quantity" class="form-control" value="1">
                      <input type="hidden" name="hidden_name" value="<?php echo $row["carname"]; ?>">
                      <input type="hidden" name="hidden_price" value="<?php echo $row["carprice"]; ?>">
                      <input type="submit" name="add" style="margin-top: 5px;" class="btn btn-success"
                             value="Add to Cart">
                  </div>
              </form>
          </div>
          <?php
      }
  }
  ?>

        <div style="clear: both"></div>


    </div>
    <?php
      @include 'footer.php';
     ?>
  </body>
</html>
