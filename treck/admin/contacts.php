<?php
include 'header.php';
include '../config.php';
?>

<h4 class="mb-3">📩 Contact Enquiries</h4>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Message</th>
      <th>Date</th>
    </tr>
  </thead>

  <tbody>
<?php
$i=1;
$q = mysqli_query($con,"SELECT * FROM contacts ORDER BY id DESC");
while($row=mysqli_fetch_assoc($q)){
?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['message'] ?></td>
  <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>
  </tbody>
</table>

<?php include 'footer.php'; ?>
