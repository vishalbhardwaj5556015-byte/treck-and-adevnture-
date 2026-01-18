<?php
include 'header.php';
include 'config.php';

$data = mysqli_query($con,"SELECT * FROM packages");
$packages = [
    ["name"=>"Himalayan Trek","price"=>12000,"days"=>"5 Days"],
    ["name"=>"Camping","price"=>3500,"days"=>"2 Days"],
    ["name"=>"River Rafting","price"=>2000,"days"=>"1 Day"]
];
?>

<div class="row">
<?php while($p=mysqli_fetch_assoc($data)){ ?>
  <div class="col-md-4">
    <div class="card text-center shadow">
      <div class="card-body">
        <h5><?= $p['name'] ?></h5>
        <p><?= $p['days'] ?></p>
        <h4 class="text-success">₹<?= $p['price'] ?></h4>
      </div>
    </div>
  </div>
<?php } ?>
</div>





<div class="container my-5">
    <h2 class="text-center mb-4">Adventure Packages</h2>
    <div class="row">
        <?php foreach($packages as $p){ ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5><?= $p['name'] ?></h5>
                    <p><?= $p['days'] ?></p>
                    <h4 class="text-success">₹<?= $p['price'] ?></h4>
                    <a href="contact.php" class="btn btn-primary mt-2">Book Now</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>
