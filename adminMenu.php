<div class="menu">
  <ul>
    <li class="<?php if($page=='admin_page'){echo 'active';} ?>"><a href="admin_page.php">Home</a> </li>
    <li><a href="#" class="<?php if($page=='about'){echo 'active';} ?>">About</a>
      <div class="sub-menu-1">
        <ul>
          <li> <a href="services3.php">services</a> </li>
          <li> <a href="partners3.php">partners</a> </li>
        </ul>
      </div>
    </li>
    <li><a href="#" class="<?php if($page=='contact'){echo 'active';} ?>">Contact</a>
      <div class="sub-menu-1">
        <ul>
          <li> <a href="www.facebook.com">Facebook</a> </li>
          <li> <a href="www.facebook.com">Instagram</a> </li>
          <li> <a href="#">Email</a> </li>
        </ul>
      </div>
    </li>


  <li class="<?php if($page=='add_cars'){echo 'active';} ?>"><a href="add_cars.php">Add</a></li>
  <li class="<?php if($page=='view'){echo 'active';} ?>"><a href="#">View</a>
  <div class="sub-menu-1 ">
        <ul>
          <li> <a href="view.php">Car</a> </li>
          <li> <a href="viewu.php">User</a> </li>

        </ul>
      </div>
</li>
  <li class="<?php if($page=='logout'){echo 'active';} ?>"><a href="logout.php">Log Out</a></li>
</ul>
</div>
