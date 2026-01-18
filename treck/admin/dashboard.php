<?php
include 'header.php';
include '../config.php';

/* TOTAL COUNTS */
$totalVisitors = mysqli_fetch_assoc(
  mysqli_query($con,"SELECT COUNT(*) total FROM visitors")
)['total'];

$todayVisitors = mysqli_fetch_assoc(
  mysqli_query($con,
    "SELECT COUNT(*) total FROM visitors WHERE visit_date = CURDATE()")
)['total'];

$totalContacts = mysqli_fetch_assoc(
  mysqli_query($con,"SELECT COUNT(*) total FROM contacts")
)['total'];

$totalTrips = mysqli_fetch_assoc(
  mysqli_query($con,"SELECT COUNT(*) total FROM trip_requests")
)['total'];

$totalAdventures = mysqli_fetch_assoc(
  mysqli_query($con,"SELECT COUNT(*) total FROM adventure_bookings")
)['total'];
?>

<h3 class="mb-4 fw-bold">📊 Admin Dashboard</h3>

<div class="row g-4">

  <!-- VISITORS -->
  <div class="col-md-3">
  <a href="visitors.php" class="text-decoration-none text-dark">
    <div class="card shadow border-0 text-center p-3 h-100"
         style="cursor:pointer;">
      <h6 class="text-muted">Total Visitors</h6>
      <h2 class="fw-bold text-primary"><?= $totalVisitors ?></h2>
      <small class="text-success">Today: <?= $todayVisitors ?></small>
    </div>
  </a>
</div>


  <!-- CONTACTS -->
  <div class="col-md-3">
    <div class="card shadow border-0 text-center p-3">
      <h6 class="text-muted">Contact Forms</h6>
      <h2 class="fw-bold text-success"><?= $totalContacts ?></h2>
      <small class="text-muted">All time</small>
    </div>
  </div>

  <!-- TRIPS -->
  <div class="col-md-3">
    <div class="card shadow border-0 text-center p-3">
      <h6 class="text-muted">Trip Requests</h6>
      <h2 class="fw-bold text-warning"><?= $totalTrips ?></h2>
      <small class="text-muted">Custom trips</small>
    </div>
  </div>

  <!-- ADVENTURE -->
  <div class="col-md-3">
    <div class="card shadow border-0 text-center p-3">
      <h6 class="text-muted">Adventure Bookings</h6>
      <h2 class="fw-bold text-danger"><?= $totalAdventures ?></h2>
      <small class="text-muted">Activities</small>
    </div>
  </div>

</div>

<hr class="my-4">

<!-- QUICK SUMMARY -->
<div class="row g-4">

  <div class="col-md-6">
    <div class="card shadow-sm border-0 p-4">
      <h5 class="fw-bold mb-3">📈 Site Performance</h5>
      <p class="mb-1">👥 Total Visitors: <strong><?= $totalVisitors ?></strong></p>
      <p class="mb-1">📩 Total Enquiries: <strong><?= $totalContacts ?></strong></p>
      <p class="mb-1">🧳 Trip Requests: <strong><?= $totalTrips ?></strong></p>
      <p class="mb-1">🪂 Adventure Bookings: <strong><?= $totalAdventures ?></strong></p>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow-sm border-0 p-4">
      <h5 class="fw-bold mb-3">📅 Today Summary</h5>

      <?php
      $todayContacts = mysqli_fetch_assoc(
        mysqli_query($con,
          "SELECT COUNT(*) total FROM contacts WHERE DATE(created_at)=CURDATE()")
      )['total'];

      $todayTrips = mysqli_fetch_assoc(
        mysqli_query($con,
          "SELECT COUNT(*) total FROM trip_requests WHERE DATE(created_at)=CURDATE()")
      )['total'];
      ?>

      <p class="mb-1">👥 Visitors Today: <strong><?= $todayVisitors ?></strong></p>
      <p class="mb-1">📩 Contacts Today: <strong><?= $todayContacts ?></strong></p>
      <p class="mb-1">🧳 Trips Today: <strong><?= $todayTrips ?></strong></p>
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>
