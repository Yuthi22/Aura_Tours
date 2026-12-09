<?php 
$extra_css = "homestyle.css";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraTour</title>
    <link rel="stylesheet" href="CSS/homestyle.css">
</head>
<body>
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
        <h4>TOURS</h4>
    </div>

    <section class="tours">

  <!-- Sigiriya Card -->
  <div class="card">
    <img src="images/Kandyp.webp" alt="Sigiriya">
    <h3>Cultural Tour & Heritage Tours</h3>

    <!-- Hidden checkbox triggers the modal -->
    <input type="checkbox" id="modal-sigiriya" class="modal-toggle">
    <label for="modal-sigiriya" class="btn">View Details</label>

    <!-- Modal -->
    <div class="modal">
      <label for="modal-sigiriya" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Cultural Tour & Heritage Tours</h2>
        <img src="images/Kandyp.webp" alt="Sigiriya" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka’s cultural events are vibrant, reflecting its deep Buddhist, Hindu, Muslim, and Christian heritage. Key events include 
          the magnificent Kandy Esala Perahera (July/Aug), the light-filled Vesak Poya (May), the Tamil/Sinhalese New Year (April), and the 
          devout Kataragama Festival. These festivals often feature, fire-dancers, decorated elephants, and traditional Kandyan dances. </p>
        <label for="modal-sigiriya" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <!-- wildlife Card -->
  <div class="card">
    <img src="images/elephant.jpg" alt="Weligama">
    <h3>Wildlife & NatureTours</h3>

    <input type="checkbox" id="modal-wildlife" class="modal-toggle">
    <label for="modal-wildlife" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-wildlife" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Wildlife & Nature Tours</h2>
        <img src="images/elephant.jpg" alt="Weligama" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka is a premier global wildlife destination, often called "Asia's Africa" for its high density of biodiversity, including the "Big 4" 
          (leopards, elephants, sloth bears, and blue whales).</p>
        <label for="modal-wildlife" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <!-- Sri Lanka Card -->
  <div class="card">
    <img src="images/beach.jpg" alt="Sri Lanka Tour">
    <h3>Beach & Leisure Tours</h3>

    <input type="checkbox" id="modal-srilanka" class="modal-toggle">
    <label for="modal-srilanka" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-srilanka" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Beach & Leisure Tours</h2>
        <img src="images/beach.jpg" alt="Sri Lanka Tour" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka offers exceptional beach and leisure activities year-round, featuring world-class surfing in Arugam Bay and Weligama, a
          nd diving/snorkeling in Hikkaduwa and Pigeon Island.</p>
        <label for="modal-srilanka" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <div class="card">
    <img src="images/adven.jpg" alt="Adventurer">
    <h3>Adventure Tours</h3>

    <input type="checkbox" id="modal-Adventure" class="modal-toggle">
    <label for="modal-Adventure" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-Adventure" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Adventure Tours</h2>
        <img src="images/adven.jpg" alt="Adventurer" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka offers exceptional beach and leisure activities year-round, featuring world-class surfing in Arugam Bay and Weligama, a
          nd diving/snorkeling in Hikkaduwa and Pigeon Island.</p>
        <label for="modal-Adventure" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <div class="card">
    <img src="images/trailor.jpg" alt="Trailor">
    <h3>Trailor-made & Private Tours</h3>

    <input type="checkbox" id="modal-Trailor" class="modal-toggle">
    <label for="modal-Trailor" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-Trailor" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Trailor-made & Private Tours</h2>
        <img src="images/trailor.jpg" alt="Trailor" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka offers exceptional beach and leisure activities year-round, featuring world-class surfing in Arugam Bay and Weligama, a
          nd diving/snorkeling in Hikkaduwa and Pigeon Island.</p>
        <label for="modal-Trailor" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <div class="card">
    <img src="images/ayur.jpg" alt="ayur">
    <h3>Wellness & Ayurveda Tours</h3>

    <input type="checkbox" id="modal-ayur" class="modal-toggle">
    <label for="modal-ayur" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-ayur" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Wellness & Ayurveda Tours</h2>
        <img src="images/ayur.jpg" alt="ayur" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka offers exceptional beach and leisure activities year-round, featuring world-class surfing in Arugam Bay and Weligama, a
          nd diving/snorkeling in Hikkaduwa and Pigeon Island.</p>
        <label for="modal-ayur" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <div class="card">
    <img src="images/tea.webp" alt="Food">
    <h3>Food & Tea</h3>

    <input type="checkbox" id="modal-Food" class="modal-toggle">
    <label for="modal-Food" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-Food" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Food & Tea</h2>
        <img src="images/tea.webp" alt="Food" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lankan cuisine is a vibrant, spice-rich culinary journey featuring coconut-based curries, rice, and fresh sambols,
           famously paired with world-renowned Ceylon tea.</p>
        <label for="modal-Food" class="close-btn">Close</label>
      </div>
    </div>
  </div>

  <div class="card">
    <img src="images/family.jpg" alt="Family">
    <h3>Family Tours</h3>

    <input type="checkbox" id="modal-Family" class="modal-toggle">
    <label for="modal-Family" class="btn">View Details</label>

    <div class="modal">
      <label for="modal-Family" class="modal-overlay"></label>
      <div class="modal-content">
        <h2>Family Tours</h2>
        <img src="images/family.jpg" alt="Family" style="width:100%; height:200px; object-fit:cover;">
        <p>Sri Lanka offers exceptional beach and leisure activities year-round, featuring world-class surfing in Arugam Bay and Weligama, a
          nd diving/snorkeling in Hikkaduwa and Pigeon Island.</p>
        <label for="modal-Family" class="close-btn">Close</label>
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
</body> 