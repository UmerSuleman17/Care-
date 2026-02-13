<?php
session_start();
if(!isset($_SESSION['userId'])){
  header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Admin Dashboard</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <!-- <link href="assets/img/favicon.png" rel="icon"> -->
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Mar 17 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <span class="d-none d-lg-block">Admin Dashboard</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

  

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        

       

       

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="<?php if(isset($_SESSION['userPic'])){echo $_SESSION['userPic'];}?>" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php if(isset($_SESSION['userName'])){echo $_SESSION['userName'];}?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
         

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            
           

            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="index.html">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#doctor-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Doctor</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="doctor-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="add_doctor.php">
              <i class="bi bi-circle"></i><span>Add Doctor</span>
            </a>
          </li>
          <li>
            <a href="view_doctor.php">
              <i class="bi bi-circle"></i><span>View Doctor</span>
            </a>
          </li>
         
        </ul>
      </li><!-- End Doctor Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#dept-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Department</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="dept-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="add_dept.php">
              <i class="bi bi-circle"></i><span>Add Department</span>
            </a>
          </li>
          <li>
            <a href="view_dept.php">
              <i class="bi bi-circle"></i><span>View Department</span>
            </a>
          </li>
         
        </ul>
      </li><!-- End Department Nav -->

      

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#city-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Citites</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="city-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="add_city.php">
              <i class="bi bi-circle"></i><span>Add City</span>
            </a>
          </li>
          <li>
            <a href="forms-layouts.html">
              <i class="bi bi-circle"></i><span>View City</span>
            </a>
          </li>
         
        </ul>
      </li><!-- End city Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#pateint-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Pateint</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="pateint-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="add_pateint.php">
              <i class="bi bi-circle"></i><span>Add Pateint</span>
            </a>
          </li>
          <li>
            <a href="view_pateint.php">
              <i class="bi bi-circle"></i><span>View Pateint</span>
            </a>
          </li>
         
        </ul>
      </li><!-- End Pateint Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#disease-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Disease</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="disease-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="add_disease.php">
              <i class="bi bi-circle"></i><span>Add Disease</span>
            </a>
          </li>
          <li>
            <a href="view_disease.php">
              <i class="bi bi-circle"></i><span>View Disease</span>
            </a>
          </li>
         
        </ul>
      </li><!-- End Disease Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#appointment-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Appointment</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="appointment-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <!-- <li>
            <a href="add_appoint.php">
              <i class="bi bi-circle"></i><span>Add Appointment</span>
            </a>
          </li> -->
          <li>
            <a href="view_appoint.php">
              <i class="bi bi-circle"></i><span>View Appointment</span>
            </a>
          </li>
         
        </ul>
      </li><!-- End Appointment Nav -->


  
    </ul>

  </aside><!-- End Sidebar-->
  <main id="main" class="main">

<!-- </div> -->
<!-- End Page Title -->