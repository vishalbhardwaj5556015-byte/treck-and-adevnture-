<?php include 'header.php'; ?>

<!-- HERO SECTION -->
<!-- HERO SLIDER SECTION -->
<section
  id="hero"
  style="
    position:relative;
    min-height:75vh;
    display:flex;
    align-items:center;
    background-size:cover;
    background-position:center;
    transition:background-image 1s ease-in-out;
  "
>
  <!-- Overlay -->
  <div
    style="
      position:absolute;
      inset:0;
      background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6));
    "
  ></div>

  <!-- CONTENT -->
  <div class="container text-center text-white" style="position:relative; z-index:2;">
    <h1 style="font-size:3.2rem; font-weight:700;">
      Your Adventure Awaits
    </h1>
    <p style="font-size:1.15rem; opacity:.9;">
      Explore Himachal Pradesh – mountains, snow & adventure
    </p>
    <a
      href="destinations.php"
      class="btn btn-warning btn-lg mt-3"
      style="border-radius:30px; padding:12px 34px;"
    >
      Explore Destinations
    </a>
  </div>
</section>

<!-- HERO SLIDER SCRIPT -->
<script>
const heroImages = [
  "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee", // Shimla
  "https://images.unsplash.com/photo-1501785888041-af3ef285b470", // Manali
  "https://images.unsplash.com/photo-1507525428034-b723cf961d3e", // Adventure
  "https://images.unsplash.com/photo-1469474968028-56623f02e42e"  // Mountains
];

let currentIndex = 0;
const hero = document.getElementById("hero");

// initial image
hero.style.backgroundImage = `url('${heroImages[0]}')`;

setInterval(() => {
  currentIndex = (currentIndex + 1) % heroImages.length;
  hero.style.backgroundImage = `url('${heroImages[currentIndex]}')`;
}, 4000); // image change every 4 seconds
</script>


<!-- WHY CHOOSE US -->
<section class="container my-5 text-center">
  <h2 style="font-weight:700;">Why Choose Us?</h2>
  <p class="text-muted">
    Trusted local experts • Affordable packages • Safe & memorable journeys
  </p>
</section>

<!-- FEATURED SECTION -->
<section class="container my-5">
  <div class="text-center mb-5">
    <h2 style="font-weight:700;">Featured Experiences</h2>
    <p class="text-muted">Everything you need for a perfect Himachal trip</p>
  </div>

  <div class="row g-4">

    <!-- HIMACHAL DESTINATIONS CARD  one -->
    <div class="col-md-4">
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
          src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
          style="height:220px; width:100%; object-fit:cover;"
        >

        <div class="card-body d-flex flex-column">
          <h5 style="font-weight:600;">Himachal Destinations</h5>
          <p class="text-muted">
            Explore the most beautiful hill stations & valleys.
          </p>

          <ul style="font-size:14px; padding-left:18px;">
            <li>Shimla</li>
            <li>Manali</li>
            <li>Dharamshala</li>
            <li>Kasol</li>
            <li>Dalhousie</li>
            <li>Kullu</li>
            <li>Spiti Valley</li>
            <li>Khajjiar</li>
          </ul>

          <a
            href="himachal_plan.php"
            class="btn btn-primary btn-sm mt-auto"
            style="border-radius:20px;"
          >
            View All Destinations
          </a>
        </div>
      </div>
    </div>

    <!-- ADVENTURE ACTIVITIES CARD -->
    <div class="col-md-4">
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
          src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
          style="height:220px; width:100%; object-fit:cover;"
        >

        <div class="card-body d-flex flex-column">
          <h5 style="font-weight:600;">Adventure Activities</h5>
          <p class="text-muted">
            Thrilling experiences for adventure lovers.
          </p>

          <ul style="font-size:14px; padding-left:18px;">
            <li>Trekking</li>
            <li>River Rafting</li>
            <li>Camping</li>
            <li>Paragliding</li>
            <li>Snow Activities</li>
          </ul>

          <a
            href="bikecar_rent.php"
            class="btn btn-warning btn-sm mt-auto"
            style="border-radius:20px;"
          >
            Book Adventure
          </a>
        </div>
      </div>
    </div>

    <!-- BIKE RENTAL CARD -->
    <div class="col-md-4">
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
          src="https://images.unsplash.com/photo-1617531653520-4893e3a1e39d"
          style="height:220px; width:100%; object-fit:cover;"
        >

        <div class="card-body d-flex flex-column">
          <h5 style="font-weight:600;">Bike Rentals</h5>
          <p class="text-muted">
            Ride through mountains with comfort & safety.
          </p>

          <ul style="font-size:14px; padding-left:18px;">
            <li>Royal Enfield Classic 350</li>
            <li>Royal Enfield Himalayan</li>
            <li>Helmet & Safety Gear</li>
          </ul>

          <a
            href="plan-trip.php"
            class="btn btn-success btn-sm mt-auto"
            style="border-radius:20px;"
          >
            Rent a Bike
          </a>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>
