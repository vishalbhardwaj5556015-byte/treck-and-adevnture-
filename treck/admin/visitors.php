<?php
include 'header.php';
include '../config.php';
?>

<h4 class="mb-3">👥 Visitors & Filled Forms</h4>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Form Type</th>
      <th>Name</th>
      <th>Phone</th>
      <th>IP Address</th>
      <th>Date</th>
    </tr>
  </thead>

<tbody>
<?php
$i = 1;

$sql = "
  SELECT 'Contact' AS form_type, name, phone, ip_address, created_at
  FROM contacts

  UNION ALL

  SELECT 'Trip Request' AS form_type, name, phone, ip_address, created_at
  FROM trip_requests

  UNION ALL

  SELECT 'Adventure Booking' AS form_type, name, phone, ip_address, created_at
  FROM adventure_bookings

  ORDER BY created_at DESC
";

$q = mysqli_query($con, $sql);

while($row = mysqli_fetch_assoc($q)){
?>
<tr>
  <td><?= $i++ ?></td>
  <td>
    <span class="badge bg-primary"><?= $row['form_type'] ?></span>
  </td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= htmlspecialchars($row['phone']) ?></td>
  <td><?= $row['ip_address'] ?></td>
  <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>

</tbody>
</table>

<?php include 'footer.php'; ?>
