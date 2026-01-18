<?php
include 'header.php';
include 'config.php';

if(isset($_POST['submit'])){

    $name     = $_POST['name'];
    $phone    = $_POST['phone'];
    $activity = $_POST['activity'];
    $from     = $_POST['from_location'];
    $to       = $_POST['to_location'];
    $days     = $_POST['days'];
    $persons  = $_POST['persons'];
    $message  = $_POST['message'];

    $sql = "INSERT INTO adventure_bookings
            (name, phone, activity, from_location, to_location, days, persons, message)
            VALUES
            ('$name','$phone','$activity','$from','$to','$days','$persons','$message')";


    if(mysqli_query($con,$sql)){
                 echo "<script>alert('Adventure booking submitted successfully');</script>";
                }else{
                  echo "<script>alert('Error: ".mysqli_error($con)."');</script>";
                }
              }
              
?>

<!-- HERO -->
<section
  style="
    background:
      linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
      url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
    background-size:cover;
    background-position:center;
    min-height:55vh;
    display:flex;
    align-items:center;
  "
>
  <div class="container text-white text-center">
    <h1 style="font-size:2.8rem;font-weight:700;">
      Adventure Activities Booking
    </h1>
    <p style="opacity:.9;">
      Choose your adventure • Choose your destination • We arrange everything
    </p>
  </div>
</section>

<section class="container my-5">
  <div class="row g-4 justify-content-center">

    <!-- LEFT INFO -->
    <div class="col-lg-6">
      <h3 style="font-weight:700;">Available Adventure Activities</h3>
      <p class="text-muted">
        Experience thrill & nature with our curated adventure activities across
        Himachal Pradesh.
      </p>

      <ul style="padding-left:18px; font-size:15px;">
        <li>🏔 Trekking (Beginner to Advanced)</li>
        <li>🌊 River Rafting</li>
        <li>🏕 Camping & Bonfire</li>
        <li>🪂 Paragliding</li>
        <li>❄ Snow Activities</li>
      </ul>

      <h5 class="mt-4">Popular Adventure Locations</h5>
      <p class="text-muted">
        Manali • Solang Valley • Kasol • Shimla • Bir Billing • Spiti Valley
      </p>
    </div>

    <!-- RIGHT TRANSPARENT FORM -->
    <div class="col-lg-5">
      <div
        style="
          background:rgba(255,255,255,0.88);
          backdrop-filter: blur(10px);
          border-radius:20px;
          box-shadow:0 15px 40px rgba(0,0,0,.18);
          padding:25px;
        "
      >
        <h5 style="font-weight:600;">Adventure Booking Details</h5>
        <p class="text-muted small">Fill details & we’ll contact you shortly</p>

        <form action="" method="POST">

          <input
          type="text"
          name="name"
          class="form-control mb-3"
          placeholder="Your Name"
          required
          >
          
          <input
          type="text"
          name="phone"
          class="form-control mb-3"
          placeholder="Phone Number"
          required
          >
          
          <div class="mb-3">
            <label style="color:#000;font-weight:600;">Select Activity</label>
            <select name="activity" class="form-select">
              <option>Trekking</option>
              <option>River Rafting</option>
              <option>Camping</option>
              <option>Paragliding</option>
              <option>Snow Activities</option>
            </select>
          </div>
          
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label style="color:#000;font-weight:600;">From</label>
              <select name="from_location" class="form-select">
                <option>Shimla</option>
                <option>Manali</option>
                <option>Kasol</option>
                <option>Dharamshala</option>
              </select>
            </div>

            <div class="col-6">
              <label style="color:#000;font-weight:600;">To</label>
              
              <select name="to_location" class="form-select">
                <option>Manali</option>
                <option>Solang Valley</option>
                <option>Bir Billing</option>               
                <option>Spiti Valley</option>
              </select>
            </div>
          </div>
          
          
  <!-- 🔥 DAYS & PERSONS (FIXED) -->
  <div class="row g-2 mb-3">
    <div class="col-6">
      <label style="color:#000;font-weight:600;">Days Required</label>
      <select name="days" class="form-select">
        <option value="1">1 Day</option>
        <option value="2">2 Days</option>
        <option value="3">3 Days</option>
        <option value="4">4 Days</option>
        <option value="5">5 Days</option>
      </select>
    </div>

    <div class="col-6">
      <label style="color:#000;font-weight:600;">Persons</label>
      <select name="persons" class="form-select">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
        <option value="6">6</option>
      </select>
    </div>
  </div>

  <textarea
    name="message"
    class="form-control mb-3"
    placeholder="Any special requirement (gear, stay, budget, etc.)"
    rows="3"
  ></textarea>

  <button
    type="submit"
    name="submit"
    class="btn btn-warning w-100"
    style="border-radius:25px;padding:10px;"
  >
    Submit Adventure Request
  </button>

</form>

      </div>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>
