<?php
include 'header.php';
include '../config.php';

$q = mysqli_query($con,"SELECT * FROM trip_requests ORDER BY id DESC");
?>


<h4>Trip Requests</h4>

<table class="table table-bordered">
<tr>
<th>Name</th><th>Phone</th><th>From</th><th>To</th><th>Days</th><th>Message</th>
</tr>

<?php
$q = mysqli_query($con,"SELECT * FROM trip_requests ORDER BY id DESC");
while($r=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['phone'] ?></td>
<td><?= $r['from_location'] ?></td>
<td><?= $r['to_location'] ?></td>
<td><?= $r['days'] ?></td>
<td><?= $r['requirements'] ?></td>
</tr>
<?php } ?>
</table>

<?php include 'footer.php'; ?>
