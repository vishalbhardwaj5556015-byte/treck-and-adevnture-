<?php
include 'config.php';

$ip = $_SERVER['REMOTE_ADDR'];
$today = date('Y-m-d');

$check = mysqli_query($con,
  "SELECT id FROM visitors WHERE ip_address='$ip' AND visit_date='$today'"
);

if(mysqli_num_rows($check) == 0){
  mysqli_query($con,
    "INSERT INTO visitors (ip_address, visit_date)
     VALUES ('$ip','$today')"
  );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Global Adventure Travel</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8fafc;">

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top"
     style="
        margin:12px auto;
        max-width:95%;
        border-radius:50px;
        padding:6px 18px;
        box-shadow:0 6px 20px rgba(0,0,0,.08);
     ">
  <div class="container-fluid">

    <!-- LOGO -->
    <a class="navbar-brand fw-bold"
       href="index.php"
       style="font-size:1.1rem;">
       AdventureTravel
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#nav"
            style="border:none;">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item">
          <a class="nav-link"
             href="index.php"
             style="padding:6px 14px; border-radius:20px; font-weight:500;">
             Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="about.php"
             style="padding:6px 14px; border-radius:20px; font-weight:500;">
             About
          </a>
        </li>

        <li class="nav-item ms-lg-2">
          <a href="contact.php"
             class="btn btn-primary btn-sm"
             style="border-radius:20px; padding:6px 16px;">
             Contact
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
