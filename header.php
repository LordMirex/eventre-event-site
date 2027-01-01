<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from themewagon.github.io/eventre/homepage-two.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Jul 2025 18:10:37 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>

  <!-- SITE TITTLE -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Eventre</title>
  
  <!-- PLUGINS CSS STYLE -->
  <!-- Bootstrap -->
  <link href="plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Themefisher Font -->  
  <link href="plugins/themefisher-font/style.html" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="plugins/font-awsome/css/font-awesome.min.css" rel="stylesheet">
  <!-- Magnific Popup -->
  <link href="plugins/magnific-popup/magnific-popup.css" rel="stylesheet">
  <!-- Slick Carousel -->
  <link href="plugins/slick/slick.css" rel="stylesheet">
  <link href="plugins/slick/slick-theme.css" rel="stylesheet">
  <!-- CUSTOM CSS -->
  <link href="css/style.css" rel="stylesheet">

  <!-- FAVICON -->
  <link href="images/favicon.png" rel="shortcut icon">

</head>

<body class="body-wrapper">


<!--========================================
=            Navigation Section            =
=========================================-->

<nav class="navbar main-nav border-less fixed-top navbar-expand-lg p-0">
  <div class="container-fluid p-0">
      <!-- logo -->
      <a class="navbar-brand" href="index-2.html">
        <img src="images/logo.png" alt="logo">
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="fa fa-bars"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
       <li class="nav-item">
          <a class="nav-link" href="index.php">Home<span>/</span></a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="speakers.php">Speakers
            <span>/</span>
          </a>
        </li>
       
       
       <li class="nav-item">
          <a class="nav-link" href="news.php">News
            <span>/</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
      </ul>

 <?php   $filePath = basename($_SERVER['PHP_SELF']);

 if ($filePath == "event.php") {  ?> 
    <a href="ticket.php" class="ticket">
      <img src="images/icon/ticket.png" alt="ticket">
      <span>Buy Ticket</span>
    </a>
    <?php  } else { ?>

    <a href="event.php" class="ticket">
              <h4><i style="color: #fff;" class="fa fa-calendar"></i>        <span>EVENTS</span></h4>
      <!-- <img src="images/icon/ticket.png" alt="ticket"> -->
    </a>

  <?php  }  ?>
  </div>
</div>
</nav>

<!--====  End of Navigation Section  ====-->
