<?php 
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>School Portal</title>
        <meta charset="utf-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    </head>
   
    <body>
        <?php $current_table = $_GET['table']; ?>

    <nav style="height: 100px" class="navbar navbar-expand-sm navbar-light bg-light sticky-top">
  <div class="container-fluid bg-light">
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <a class="navbar-brand" href="index.php">School Portal</a>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link <?= ($current_table == 'teachers') ? 'active' : '' ?>" href="index.php?table=teachers">Teachers</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current_table == 'student') ? 'active' : '' ?>" href="index.php?table=student">Students</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current_table == 'course') ? 'active' : '' ?>" href="index.php?table=course">Courses</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current_table == 'mark') ? 'active' : '' ?>" href="index.php?table=mark">Marks</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<style>
  #offcanvasNavbar {
    width: 200px; 
  }
</style>
    </body>
</html>
