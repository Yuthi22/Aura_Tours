<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['form_type'] ?? 'guide';

    try {
        if ($type == 'guide') {
            $name = $_POST['title'] . " " . $_POST['fullname'];
            $langs = isset($_POST['language']) ? implode(", ", $_POST['language']) : "";

            $stmt = $pdo->prepare("INSERT INTO guide (name, email, nic, address, guide_id, gender, yoe, languages) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$name, $_POST['email'], $_POST['nic'], $_POST['address'], $_POST['lic'], $_POST['gender'], $_POST['yoe'], $langs]);
        } 

        elseif ($type == 'tourist') {
            $name = $_POST['title'] . " " . $_POST['fullname'];

            $stmt = $pdo->prepare("INSERT INTO tourist (name, email, passport, nationality, gender, language, address, message) VALUES (?,?,?,?,?,?,?,?)");

            $stmt->execute([
                $name,
                $_POST['email'],
                $_POST['passport'],
                $_POST['nationality'],
                $_POST['gender'],
                $_POST['language'],
                $_POST['address'],
                $_POST['message']
            ]);
        }

        elseif ($type == 'vehicle') {
            $name = $_POST['title'] . " " . $_POST['fullname'];

            $stmt = $pdo->prepare("INSERT INTO vehicle (name, email, nic, license, vehicleType, regNo, yoe, address) VALUES (?,?,?,?,?,?,?,?)");

            $stmt->execute([
                $name,
                $_POST['email'],
                $_POST['nic'],
                $_POST['license'],
                $_POST['vehicleType'],
                $_POST['regNo'],
                $_POST['yoe'],
                $_POST['address']
            ]);
        }

        header("Location: register.php?status=success");
        exit();

    } catch (PDOException $e) {
        header("Location: register.php?status=error");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraTour - Partner</title>
    <link rel="stylesheet" href="CSS/homestyle.css">
</head>

<script>
setTimeout(() => {
    const msg = document.querySelector('.msg');
    if (msg) msg.style.display = 'none';
}, 3000);
</script>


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
        <h4>REGISTER NOW</h4>
    </div>

    <div class="tab-bar">
        <button class="tab-btn active" id="btn-guide" onclick="switchTab('guide')">Guide</button>
        <button class="tab-btn" id="btn-tourist" onclick="switchTab('tourist')">Tourist</button>
        <button class="tab-btn" id="btn-vehicle" onclick="switchTab('vehicle')">Vehicle</button>
    </div>

    <!-- Guide Form -->
    <div class="form-section active" id="guide-form">
        <div class="card1">
            <form action="register.php" method="POST">
                <input type="hidden" name="form_type" value="guide">
                <div class="form-grid">
                    <div class="row-title">
                        <div class="field">
                            <label for="guide-title">Title <span class="req">*</span></label>
                            <select id="guide-title" name="title" required>
                                <option value="Mr.">Mr.</option>
                                <option value="Mrs.">Mrs.</option>
                                <option value="Ms.">Ms.</option>
                                <option value="Dr.">Dr.</option>
                                <option value="Prof.">Prof.</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="guide-fullname">Full Name <span class="req">*</span></label>
                            <input type="text" id="guide-fullname" name="fullname" placeholder="John Perera" required />
                        </div>
                    </div>

                    <div class="field" style="grid-column: 1/-1;">
                        <label for="guide-email">Email <span class="req">*</span></label>
                        <input type="email" id="guide-email" name="email" placeholder="you@example.com" required />
                    </div>

                    <div class="field" style="grid-column: 1/-1;">
                        <label for="guide-nic">Your NIC Number <span class="req">*</span></label>
                        <input type="text" id="guide-nic" name="nic" placeholder="8888888888" required />
                    </div>

                    <div class="field full">
                        <label for="guide-address">Address <span class="req">*</span></label>
                        <input type="text" id="guide-address" name="address" placeholder="No:02, Street Name, City" required />
                    </div>

                    <div class="field" style="grid-column: 1/-1;">
                        <label for="guide-lic">Guide Licence No <span class="req">*</span></label>
                        <input type="text" id="guide-lic" name="lic" placeholder="8888888888" required />
                    </div>

                    <div class="field col-narrow">
                        <label for="guide-gender">Gender <span class="req">*</span></label>
                        <select id="guide-gender" name="gender" required>
                            <option value="" disabled selected>Please select</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="field col-narrow">
                        <label for="guide-yoe">Year of Experience <span class="req">*</span></label>
                        <input type="text" id="guide-yoe" name="yoe" placeholder="10 years" required />
                    </div>

                    <div class="field col-narrow">
                        <label>Languages <span class="req">*</span></label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="language[]" value="English"> English</label>
                            <label><input type="checkbox" name="language[]" value="French"> French</label>
                            <label><input type="checkbox" name="language[]" value="Korean"> Korean</label>
                            <label><input type="checkbox" name="language[]" value="Spanish"> Spanish</label>
                        </div>
                    </div>

                    <div class="field full">
                        <label for="guide-message">Your Message <span class="req">*</span></label>
                        <textarea id="guide-message" name="message" placeholder="Tell us about yourself..." required></textarea>
                    </div>
                </div>
                <button type="submit" class="btn-submit">
                    <span>Register</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Tourist Form -->
    <div class="form-section" id="tourist-form">
<div class="card1">
<form action="register.php" method="POST">
    <input type="hidden" name="form_type" value="tourist">

<div class="form-grid">
<div class="row-title">
<div class="field">
<label for="tourist-title">Title <span class="req">*</span></label>
<select id="tourist-title" name="title" required>
<option value="Mr.">Mr.</option>
<option value="Mrs.">Mrs.</option>
<option value="Ms.">Ms.</option>
<option value="Dr.">Dr.</option>
<option value="Prof.">Prof.</option>
</select>
</div>
<div class="field">
<label for="tourist-fullname">Full Name <span class="req">*</span></label>
<input type="text" id="tourist-fullname" name="fullname" placeholder="John Perera" required />
</div>
</div>

<div class="field" style="grid-column: 1/-1;">
<label for="tourist-email">Email <span class="req">*</span></label>
<input type="email" id="tourist-email" name="email" placeholder="you@example.com" required />
</div>

<div class="field" style="grid-column: 1/-1;">
<label for="tourist-passport">Passport Number <span class="req">*</span></label>
<input type="text" id="tourist-passport" name="passport" placeholder="N1234567" required />
</div>

<div class="field" style="grid-column: 1/-1;">
<label for="tourist-nationality">Nationality <span class="req">*</span></label>
<input type="text" id="tourist-nationality" name="nationality" placeholder="e.g. British" required />
</div>

<div class="field col-narrow">
<label for="tourist-gender">Gender <span class="req">*</span></label>
<select id="tourist-gender" name="gender" required>
<option value="" disabled selected>Please select</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="field col-narrow">
<label for="tourist-language">Preferred Language <span class="req">*</span></label>
<select id="tourist-language" name="language" required>
<option value="" disabled selected>Please select</option>
<option>English</option>
<option>French</option>
<option>Korean</option>
<option>Spanish</option>
<option>Chinese</option>
<option>Tamil</option>
<option>Japanese</option>
<option>Other</option>
</select>
</div>

<div class="field full">
<label for="tourist-address">Home Address <span class="req">*</span></label>
<input type="text" id="tourist-address" name="address" placeholder="No:02, Street Name, City, Country" required />
</div>

<div class="field full">
<label for="tourist-message">Your Message <span class="req">*</span></label>
<textarea id="tourist-message" name="message" placeholder="Tell us about your travel interests and preferences…" required></textarea>
</div>
</div>

<button type="submit" class="btn-submit">
<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></svg>
<span>Register</span>
</button>
</form>
</div>
</div>

    <!-- Vehicle Form --> 
     <div class="form-section" id="vehicle-form"> 
      <div class="card1"> 
        <form action="register.php" method="POST">
         <input type="hidden" name="form_type" value="vehicle">
         <div class="form-grid"> 
          <div class="row-title"> <div class="field"> 
            <label for="vehicle-title">Title <span class="req">*</span></label> 
            <select id="vehicle-title" name="title" required> 
              <option value="Mr.">Mr.</option> 
              <option value="Mrs.">Mrs.</option> 
              <option value="Ms.">Ms.</option> 
              <option value="Dr.">Dr.</option>
               <option value="Prof.">Prof.</option> 
          </select> 
        </div> 
        <div class="field"> 
          <label for="vehicle-fullname">Full Name <span class="req">*</span></label> 
          <input type="text" id="vehicle-fullname" name="fullname" placeholder="John Perera" required /> 
        </div> 
      </div> 
      <div class="field" style="grid-column: 1/-1;">
         <label for="vehicle-email">Email <span class="req">*</span></label>
          <input type="email" id="vehicle-email" name="email" placeholder="you@example.com" required /> 
        </div>
           <div class="field" style="grid-column: 1/-1;"> 
            <label for="vehicle-nic">Your NIC Number <span class="req">*</span></label>
             <input type="text" id="vehicle-nic" name="nic" placeholder="8888888888" required /> 
            </div> 
            <div class="field" style="grid-column: 1/-1;"> 
              <label for="vehicle-license">Driving Licence No <span class="req">*</span></label> 
              <input type="text" id="vehicle-license" name="license" placeholder="B1234567" required /> 
            </div> 
            <div class="field col-narrow"> 
              <label for="vehicle-type">Vehicle Type <span class="req">*</span></label> 
              <select id="vehicle-type" name="vehicleType" required> 
                <option value="" disabled selected>Please select</option> 
                <option>Car</option> <option>Van</option> <option>Bus</option> 
                <option>Tuk Tuk</option> <option>Motorbike</option> 
              </select> 
            </div> 
            <div class="field col-narrow"> 
              <label for="vehicle-reg">Vehicle Registration No <span class="req">*</span></label> 
              <input type="text" id="vehicle-reg" name="regNo" placeholder="WP ABC-1234" required />
             </div>
              <div class="field col-narrow"> 
                <label for="vehicle-yoe">Years of Experience <span class="req">*</span></label> 
                <input type="text" id="vehicle-yoe" name="yoe" placeholder="5 years" required /> 
              </div> 
              <div class="field full"> 
                <label for="vehicle-address">Address <span class="req">*</span></label> 
                <input type="text" id="vehicle-address" name="address" placeholder="No:02, Street Name, City" required /> 
              </div> <div class="field full"> <label for="vehicle-message">Your Message <span class="req">*</span></label> 
              <textarea id="vehicle-message" name="message" placeholder="Tell us about your vehicle and services you offer…" required></textarea> 
            </div> 
          </div>
           <button type="submit" class="btn-submit"> 
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></svg> 
            <span>Register</span> </button> 
          </form> 
        </div> 
      </div>
      
    <?php
      if (isset($_GET['status'])) {
      if ($_GET['status'] == "success") {
        echo "<div class='msg success'>Form submitted successfully!</div>";
      } else if ($_GET['status'] == "error") {
        echo "<div class='msg error'>Something went wrong. Try again!</div>";
      }
    }
  ?>

      <!-- Footer -->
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

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tab + '-form').classList.add('active');
            document.getElementById('btn-' + tab).classList.add('active');
        }
    </script>
</body>
</html>