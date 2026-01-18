<?php
include 'config.php';
include 'header.php';

if(isset($_POST['submit'])){
    $name  = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $msg   = $_POST['message'];

    $query = mysqli_query($con,
        "INSERT INTO contacts (name, phone, email, message)
         VALUES ('$name', '$phone', '$email', '$msg')"
    );

    if($query){
        echo "<script>alert('Message sent successfully!');</script>";
    }else{
        echo "<script>alert('Something went wrong');</script>";
    }
}
?>

<!-- HERO -->
<section
  style="
    background:
      linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
      url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
    background-size:cover;
    background-position:center;
    min-height:50vh;
    display:flex;
    align-items:center;
  "
>
  <div class="container text-center text-white">
    <h1 style="font-size:2.8rem;font-weight:700;">Contact Us</h1>
    <p style="opacity:.9;">Plan your trip with us</p>
  </div>
</section>

<section class="container my-5">
  <div class="row g-4 justify-content-center">

    <!-- LEFT INFO -->
    <div class="col-md-5">
      <h4 style="font-weight:700;">Get In Touch</h4>
      <p class="text-muted">
        Have questions or want to plan a trip?  
        Fill the form and our team will contact you shortly.
      </p>

      <p class="mb-1"><strong>📍 Location:</strong> Himachal Pradesh, India</p>
      <p class="mb-1"><strong>📞 Phone:</strong> +91 98765 43210</p>
      <p class="mb-3"><strong>✉ Email:</strong> info@adventuretravel.com</p>

      <p class="text-muted">
        Available for customized trips, bike rentals, and adventure activities.
      </p>
    </div>

    <!-- RIGHT FORM -->
    <div class="col-md-6">
      <div
        style="
          background:rgba(255,255,255,.9);
          backdrop-filter:blur(8px);
          border-radius:18px;
          box-shadow:0 10px 30px rgba(0,0,0,.12);
          padding:25px;
        "
      >
        <h5 style="font-weight:600;">Send Us a Message</h5>

        <form method="POST">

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

          <input
            type="email"
            name="email"
            class="form-control mb-3"
            placeholder="Email"
            required
          >

          <textarea
            name="message"
            class="form-control mb-3"
            placeholder="Your Message / Trip Requirements"
            rows="4"
            required
          ></textarea>

          <button
            type="submit"
            name="submit"
            class="btn btn-primary w-100"
            style="border-radius:25px;padding:10px;"
          >
            Submit
          </button>

        </form>
      </div>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>
