
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraTour</title>
    <link rel="stylesheet" href="CSS/homestyle.css">
</head>
<body style="background-image: url('images/bg3.png'); background-size: cover; background-position: center; ">
    <div class="navbar"> 
        <div class="logo">Aura <span>Tours</span>
        <h5 style="color:rgb(255, 255, 255);">www.auratour.lk</h5>
        </div>
        <nav>
            <a href="home.php">HOME</a>
            <a href="destination.php">DESTINATIONS</a>
            <a href="tours.php">TOURS</a>
            <a href="events.php">EVENTS</a>
            <a href="register.php">REGISTER</a>
            <a href="about.php">ABOUT US</a>
        </nav>
    </div>    

    <div class="head">
        <h4>DESTINATION</h4>
    </div>


   <section class="map">
    <div class="map-container">
        <img src="images/map1.jpg">
    </div>

    <div>
           
    </div>

</section>

<section class="tours">

    <div class="card">
  <img src="images/sigiriya.jpg" alt="Sigiriya">
  <h3>Sigiriya</h3>

  <!-- Hidden checkbox triggers the modal -->
  <input type="checkbox" id="modal-sigiriya" class="modal-toggle">
  <label for="modal-sigiriya" class="btn">View Details</label>

  <!-- Modal -->
  <div class="modal">
    <label for="modal-sigiriya" class="modal-overlay"></label>
    <div class="modal-content">
      <h2>Sigiriya or Sinhagiri (Lion Rock)</h2>
      <img src="images/sigiriya.jpg" alt="Sigiriya" style="width:100%; height:200px; object-fit:cover;">
      <p>Location: Central Province, Matale District, near Dambulla</p>
      <p>Built for:	King Kashyapa of Sri Lanka</p>
      <p></p>
        <p>Sigiriya is famous for the 5th-century Sigiriya Rock Fortress (Lion Rock), a UNESCO site featuring ancient frescoes, 
          the Mirror Wall, and hydraulic gardens.</p>
      <label for="modal-sigiriya" class="close-btn">Close</label>
    </div>
  </div>
</div>

  <!-- Sigiriya Card -->
  <div class="card">
    <img src="images/WELIGAMA.jpg" alt="Weligama">
    <h3>Weligama</h3>

    <!-- Modal checkbox -->
    <input type="checkbox" id="modal-weligama1" class="modal-toggle">
    <label for="modal-weligama1" class="btn">View Details</label>

    <!-- Modal -->
    <div class="modal">
      <label for="modal-weligama1" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Weligama</h2>
        <img src="images/WELIGAMA.jpg" alt="Weligama" style="width:100%; height:200px; object-fit:cover;">
        <p>Weligama is a beautiful coastal town in southern Sri Lanka, famous for surfing and beaches.</p>
        <label for="modal-weligama1" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <!-- Second Weligama Card -->
  <div class="card">
    <img src="images/srilanka 1.png" alt="Weligama">
    <h3>Weligama</h3>

    <input type="checkbox" id="modal-weligama2" class="modal-toggle">
    <label for="modal-weligama2" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-weligama2" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Weligama</h2>
        <img src="images/srilanka 1.png" alt="Weligama" style="width:100%; height:200px; object-fit:cover;">
        <p>Weligama offers beautiful scenery and traditional fishing villages for a peaceful getaway.</p>
        <label for="modal-weligama2" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <!-- Third Weligama Card -->
  <div class="card">
    <img src="images/WELIGAMA.jpg" alt="Weligama">
    <h3>Weligama</h3>

    <input type="checkbox" id="modal-weligama3" class="modal-toggle">
    <label for="modal-weligama3" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-weligama3" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Weligama</h2>
        <img src="images/WELIGAMA.jpg" alt="Weligama" style="width:100%; height:200px; object-fit:cover;">
        <p>Weligama is perfect for surfing and relaxing along the serene beaches.</p>
        <label for="modal-weligama3" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <!-- Ella Card 1 -->
  <div class="card">
    <img src="images/ella.jpeg" alt="Ella">
    <h3>Ella</h3>

    <input type="checkbox" id="modal-ella1" class="modal-toggle">
    <label for="modal-ella1" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-ella1" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Ella</h2>
        <img src="images/ella.jpeg" alt="Ella" style="width:100%; height:200px; object-fit:cover;">
        <p>Ella is a scenic hill town in Sri Lanka, known for waterfalls, tea plantations, and hiking.</p>
        <label for="modal-ella1" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <!-- Ella Card 2 -->
  <div class="card">
    <img src="images/ella.jpeg" alt="Ella">
    <h3>Ella</h3>

    <input type="checkbox" id="modal-ella2" class="modal-toggle">
    <label for="modal-ella2" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-ella2" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Ella</h2>
        <img src="images/ella.jpeg" alt="Ella" style="width:100%; height:200px; object-fit:cover;">
        <p>Ella offers breathtaking views of mountains and tea gardens, perfect for nature lovers.</p>
        <label for="modal-ella2" class="close-btn">Close</label>
      </div>
    </div>
  </div>

</section>

<div class="footer">
        <div class="disc">
            <div class="disc-left">
                <h1>Aura<span>Tours</span></h1><br>
                <p>Discover the beauty of Sri Lanka<br> with our curated travel experiences.
                <br>We provide unforgettable<br> journeys tailored to your preference.</p>
            </div>

            <div class="disc-middle">
                <h1>Contact Info</h1><br>
                <p>123,Temple Road,Colombo 03,<br>
                Sri Lanka</p><br>
                <p>+94 77 123 4456</p><br>
                <p>auratours33@gmail.com</p>
            </div>

            <div class="disc-right">
                
            </div>

        </div>

    </div>

</body>    