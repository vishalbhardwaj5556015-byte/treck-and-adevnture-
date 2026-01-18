<?php include 'header.php'; ?>

<!-- HERO -->
<section
  style="
    background:
      linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
      url('https://images.unsplash.com/photo-1501785888041-af3ef285b470');
    background-size:cover;
    background-position:center;
    min-height:55vh;
    display:flex;
    align-items:center;
  "
>
  <div class="container text-white text-center">
    <h1 style="font-size:2.8rem;font-weight:700;">
      Plan Your Himachal Trip
    </h1>
    <p style="opacity:.9;">
      Customize your route • activities • duration
    </p>
  </div>
</section>

<section class="container my-5">
  <div class="row g-4 justify-content-center">

    <!-- LEFT INFO -->
    <div class="col-lg-6">
      <h3 style="font-weight:700;">Explore Himachal Your Way</h3>
      <p class="text-muted">
        Choose destinations, activities, and trip duration.  
        Our local experts will design the perfect itinerary for you.
      </p>

      <ul style="padding-left:18px;">
        <li>✔ Shimla, Manali, Kasol, Spiti & more</li>
        <li>✔ Sightseeing, adventure & leisure trips</li>
        <li>✔ Bike, cab & stay arrangements</li>
        <li>✔ Budget-friendly planning</li>
      </ul>

      <p class="mt-3 text-muted">
        Popular routes: <br>
        Shimla → Manali • Manali → Kasol • Shimla → Spiti Valley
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
        <h5 style="font-weight:600;">Trip Requirements</h5>
        <p class="text-muted small">Tell us your plan</p>

        <form>

          <input class="form-control mb-3" placeholder="Your Name" required>
          <input class="form-control mb-3" placeholder="Phone Number" required>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="small">From</label>
              <select class="form-select">
                <option>Shimla</option>
                <option>Manali</option>
                <option>Chandigarh</option>
                <option>Delhi</option>
              </select>
            </div>

            <div class="col-6">
              <label class="small">To</label>
              <select class="form-select">
                <option>Manali</option>
                <option>Kasol</option>
                <option>Dharamshala</option>
                <option>Spiti Valley</option>
                <option>Dalhousie</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="small">Activities Interested In</label>
            <select class="form-select" multiple>
              <option>Sightseeing</option>
              <option>Trekking</option>
              <option>Camping</option>
              <option>Paragliding</option>
              <option>Snow Activities</option>
            </select>
            <small class="text-muted">Hold Ctrl to select multiple</small>
          </div>

          <div class="mb-3">
            <label class="small">Trip Duration</label>
            <select class="form-select">
              <option>2–3 Days</option>
              <option>4–5 Days</option>
              <option>6–7 Days</option>
              <option>8+ Days</option>
            </select>
          </div>

          <textarea
            class="form-control mb-3"
            placeholder="Any special requirement (hotel, bike, budget, etc.)"
            rows="3"
          ></textarea>

          <button
            class="btn btn-primary w-100"
            style="border-radius:25px;padding:10px;"
          >
            Submit Himachal Plan
          </button>

        </form>
      </div>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>
