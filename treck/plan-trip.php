<?php
include 'config.php';

if (isset($_POST['submit'])) {

  $name  = $_POST['name'];
  $phone = $_POST['phone'];
  $from  = $_POST['from_location'];
  $to    = $_POST['to_location'];
  $days  = $_POST['trip_days'];
  $bike  = $_POST['bike_required'];
  $msg   = $_POST['message'];
  $ip    = $_SERVER['REMOTE_ADDR'];

  $sql = "INSERT INTO trip_requests
          (name, phone, from_location, to_location, days, bike_required, requirements, ip_address)
          VALUES
          ('$name','$phone','$from','$to','$days','$bike','$msg','$ip')";

  if (mysqli_query($con, $sql)) {
    echo "<script>alert('Trip request submitted successfully');</script>";
  } else {
    echo "<script>alert('Error: ".mysqli_error($con)."');</script>";
  }
}
?>



<!-- HERO -->
<section style="
  background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
  url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee');
  background-size:cover;
  background-position:center;
  min-height:55vh;
  display:flex;
  text -center;
  align-items:center;">
  
  <div class="container text-center" style="color:#fff;">
  <h1 style="font-size:2.8rem;font-weight:700; color:#fff;">
    Plan Your Himachal Trip
  </h1>
  <p style="opacity:.9; color:#fff;">
    Tell us your route & requirements — we’ll handle the rest
  </p>
</div>

</section>

<section class="container my-5">
  <div class="row g-4 justify-content-center">

    <!-- LEFT INFO -->
    <div class="col-lg-6">
      <h3 style="font-weight:700;">Travel With Local Experts</h3>
      <p class="text-muted">
        Customized travel plans, bike rentals & stays across Himachal Pradesh.
      </p>

      <ul>
        <li>✔ Shimla, Manali, Kasol, Spiti & more</li>
        <li>✔ Bike & cab options</li>
        <li>✔ Budget-friendly trips</li>
        <li>✔ Verified & safe routes</li>
      </ul>
    </div>

    <!-- RIGHT FORM -->
    <div class="col-lg-5">
      <div style="
        background:rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        border-radius:20px;
        box-shadow:0 15px 40px rgba(0,0,0,.15);
        padding:25px;">

        <h5 class="fw-semibold">Trip Requirements</h5>
        <p class="text-muted small">Fill details & we’ll contact you</p>

        <form method="POST">

          <input type="text" name="name" class="form-control mb-3"
            placeholder="Your Name" required>

          <input type="text" name="phone" class="form-control mb-3"
            placeholder="Phone Number" required>

          <!-- FROM / TO -->
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="fw-semibold text-dark mb-1">From</label>
              <select name="from_location" class="form-select" required>
                <option disabled selected>Select</option>
                <option>Shimla</option>
                <option>Manali</option>
                <option>Kasol</option>
                <option>Dharamshala</option>
              </select>
            </div>

            <div class="col-6">
              <label class="fw-semibold text-dark mb-1">To</label>
              <select name="to_location" class="form-select" required>
                <option disabled selected>Select</option>
                <option>Manali</option>
                <option>Kasol</option>
                <option>Spiti Valley</option>
                <option>Dalhousie</option>
              </select>
            </div>
          </div>

          <!-- DAYS / BIKE -->
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="fw-semibold text-dark mb-1">Trip Days</label>
              <select name="trip_days" class="form-select" required>
                <option disabled selected>Select Days</option>
                <option>1–2 Days</option>
                <option>3–5 Days</option>
                <option>6–7 Days</option>
                <option>8+ Days</option>
              </select>
            </div>

            <div class="col-6">
              <label class="fw-semibold text-dark mb-1">Bike Required?</label>
              <select name="bike_required" class="form-select" required>
                <option disabled selected>Select</option>
                <option>Yes</option>
                <option>No</option>
              </select>
            </div>
          </div>

          <textarea name="message" class="form-control mb-3"
            placeholder="Any special requirement (stay, bike, budget, etc.)"
            rows="3"></textarea>

          <button type="submit" name="submit"
            class="btn btn-primary w-100"
            style="border-radius:25px;padding:10px;">
            Submit Trip Request
          </button>

        </form>
      </div>
    </div>

  </div>
</section>


<?php include 'footer.php'; ?>
