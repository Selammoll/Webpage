<div class="menu">
  <ul>
    <li class="<?php if($page=='home'){echo 'active';} ?>"><a href="home.php">Home</a> </li>
    <li class=""><a href="#">About</a>
      <div class="sub-menu-1">
        <ul>
          <li class="<?php if($page=='services'){echo 'active';} ?>"> <a href="services.php">services</a> </li>
          <li class="<?php if($page=='partners'){echo 'active';} ?>"> <a href="partners.php">partners</a> </li>
        </ul>
      </div>
    </li>
    <li  class="<?php if($page=='contact'){echo 'active';} ?>"><a href="#">Contact</a>
      <div class="sub-menu-1">
        <ul>
          <li> <a href="www.facebook.com">Facebook</a> </li>
          <li> <a href="www.facebook.com">Instagram</a> </li>
          <li> <a href="#">Email</a> </li>
        </ul>
      </div>
    </li>
    <li  class="<?php if($page=='register_form'){echo 'active';} ?>"><a href="register_form.php">Register</a></li>

  <li class="<?php if($page=='login_form'){echo 'active';} ?>"><a href="login_form.php">Log in</a></li>
</ul>
</div>
