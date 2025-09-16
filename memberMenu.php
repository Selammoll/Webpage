<div class="menu">
  <ul>
    <li class="<?php if($page=='memberpage'){echo 'active';} ?>"><a href="memberpage.php">Home</a> </li>
    <li><a href="#">About</a>
      <div class="sub-menu-1">
        <ul>
          <li> <a href="services2.php">Services</a> </li>
          <li> <a href="partners2.php">Partners</a> </li>
        </ul>
      </div>
    </li>
    <li><a href="#">Contact</a>
      <div class="sub-menu-1">
        <ul>
          <li> <a href="https://www.facebook.com">Facebook</a> </li>
          <li> <a href="https://www.instagram.com">Instagram</a> </li>
          <li> <a href="">Email</a> </li>
        </ul>
      </div>
    </li>


  <li class="<?php if($page=='cartdet'){echo 'active';} ?>"><a href="shoppingCartDetail.php">See cart</a> </li>
  <li class="<?php if($page=='logout'){echo 'active';} ?>"><a href="logout.php">Log Out</a></li>
</ul>
</div>
