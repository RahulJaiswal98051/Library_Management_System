<?php
include('includes/header.php');
?>
<style>
.blur-navbar {
        backdrop-filter: blur(10px); /* Adjust the blur intensity as needed */
        background-color: rgba(255, 255, 255, 0.3); /* Semi-transparent red background */
    }
</style>

<nav class="navbar navbar-expand-lg blur-navbar">
<div class="container-fluid">
    <a class="navbar-brand" href="#">Library Management System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
              </a>
              <?php if(isset($_SESSION["auth_user"])):?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <?=$_SESSION["auth_user"]["user_name"];?>
        </a>
              <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item" href="#">
                  <i class="mdi mdi-cached me-2 text-success"></i> Activity Log </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>  Signout </a>
              </div>
            </li>
        <?php else:?>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
          <?php endif; ?>
      </ul>
      <!-- <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form> -->
    </div>
  </div>
</nav>
