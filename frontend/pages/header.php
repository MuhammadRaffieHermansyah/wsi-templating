<header id="header" class="header d-flex align-items-center sticky-top">
  <div class="container position-relative d-flex align-items-center justify-content-between">

    <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="assets/img/logo.webp" alt=""> -->
      <h1 class="sitename">Karbit</h1><span>.</span>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="?page=home" class="<?= $_GET['page'] == 'home' ? 'active' : '' ?>">Home</a></li>
        <li><a href="?page=about" class="<?= $_GET['page'] == 'about' ? 'active' : '' ?>">About</a></li>
        <li><a href="?page=services" class="<?= $_GET['page'] == 'services' ? 'active' : '' ?>">Services</a></li>
        <li><a href="?page=portfolio" class="<?= $_GET['page'] == 'portfolio' ? 'active' : '' ?>">Portfolio</a></li>
        <li><a href="?page=team" class="<?= $_GET['page'] == 'team' ? 'active' : '' ?>">Team</a></li>
        <li><a href="?page=contact" class="<?= $_GET['page'] == 'contact' ? 'active' : '' ?>">Contact</a></li>
        <li><a href="?page=testimonial" class="<?= $_GET['page'] == 'testimonial' ? 'active' : '' ?>">Testimonial</a>
        </li>
        <li><a href="?page=why-us" class="<?= $_GET['page'] == 'why-us' ? 'active' : '' ?>">Why Us</a></li>
        <!-- <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#team">Team</a></li>
          <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li> -->
        <!-- <li><a href="#contact">Login</a></li>  -->
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    <?php if (!$auth->isLoggedIn()) { ?>
      <div class="">
        <a class="btn-getstarted" href="auth/login.php">Login</a>
        <a class="btn-getstarted" href="auth/register.php">Register</a>
      </div>
    <?php } else { ?>
      <!-- <a class="btn-getstarted" href="#" data-toggle="modal" data-target="#logoutModal">Logout</a> -->
      <a class="btn-getstarted" href="#" data-toggle="modal" data-target="#logoutModal">
        Logout
      </a>
    <?php } ?>

  </div>
</header>