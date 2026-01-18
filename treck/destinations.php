<?php include 'header.php'; ?>

<section class="container my-5">

  <div class="text-center mb-5">
    <h2 style="font-weight:700;">All Destinations</h2>
    <p class="text-muted">Explore adventure destinations across Himachal</p>
  </div>

  <div class="row g-4">

  <?php
  // slug => display name
  $places = [
    "shimla" => "Shimla",
    "manali" => "Manali",
    "dharamshala" => "Dharamshala",
    "dalhousie" => "Dalhousie",
    "kasol" => "Kasol",
    "kullu" => "Kullu",
    "spiti-valley" => "Spiti Valley",
    "khajjiar" => "Khajjiar"
  ];

  foreach($places as $slug => $name){
  ?>

    <div class="col-lg-4 col-md-6">
      <div
        class="card h-100"
        style="
          border:none;
          border-radius:18px;
          overflow:hidden;
          box-shadow:0 10px 30px rgba(0,0,0,.12);
        "
      >

        <img
          src="https://source.unsplash.com/600x400/?<?= urlencode($name) ?>,himachal"
          alt="<?= $name ?>"
          style="height:220px;width:100%;object-fit:cover;"
        >

        <div class="card-body d-flex flex-column">
          <h5 style="font-weight:600;"><?= $name ?></h5>
          <p class="text-muted">
            Discover beauty, adventure & culture of <?= $name ?>.
          </p>

          <!-- BUTTON -->
          <a
            href="destination.php?place=<?= $slug ?>"
            class="btn btn-primary btn-sm mt-auto"
            style="border-radius:20px;"
          >
            View Details
          </a>
        </div>

      </div>
    </div>

  <?php } ?>

  </div>
</section>

<?php include 'footer.php'; ?>
