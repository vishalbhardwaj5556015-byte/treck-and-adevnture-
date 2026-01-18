<?php 

$ip = $_SERVER['REMOTE_ADDR'];

mysqli_query($con,
  "INSERT INTO contacts (name,phone,email,message,ip_address)
   VALUES ('$name','$phone','$email','$msg','$ip')"
);
 ?>

<h4>Adventure Bookings</h4>

<table class="table table-bordered">
<tr>
<th>Name</th><th>Phone</th><th>Activity</th><th>From</th><th>To</th><th>Days</th>
</tr>

<?php
$q = mysqli_query($con,"SELECT * FROM adventure_bookings ORDER BY id DESC");
while($r=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['phone'] ?></td>
<td><?= $r['activity'] ?></td>
<td><?= $r['from_location'] ?></td>
<td><?= $r['to_location'] ?></td>
<td><?= $r['days'] ?></td>
</tr>
<?php } ?>
</table>

<?php include 'footer.php'; ?>
