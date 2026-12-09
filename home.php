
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
            <a href="https://wa.me/94778796479?text=Hello%20Aura%20Tours!%20I%20would%20like%20to%20book%20a%20tour."
   class="whatsapp-btn"
   target="_blank">

    <img src="images/whatsapp.png" alt="WhatsApp">
</a>
        </nav>
    </div>

    <div class="container2"> 
        <img src="images/train.jpg" alt="Train on the Nine Arch Bridge, Ella" style="display:block;width:100%;height:600px;object-fit:cover;">
        <div class="text">
            <h1>Travel <br>With Us</h1>
            <p>Aura Tours</p>
        
        </div>
    </div>


    <div class="destination">
        <h1 class="bg-text-des">POPULAR DESTINATIONS</h1>

        <h2>Popular Destinations</h2>
        <p>Explore the most loved locations across the island, carefully selected<br>
            for an unforgettable experience.</p>
    </div>


     <div class="slider">
    <div class="slide-track">
        <div class="slide"><img src="images/ella.jpeg" alt="Ella"></div>
        <div class="slide"><img src="images/WELIGAMA.jpg" alt="Weligama"></div>
        <div class="slide"><img src="images/sigiriya.jpg" alt="Sigiriya"></div>
        <div class="slide"><img src="images/kandy.jpeg" alt="Kandy"></div>

        <!-- duplicate for smooth loop -->
        <div class="slide"><img src="images/ella.jpeg" alt="Ella"></div>
        <div class="slide"><img src="images/WELIGAMA.jpg" alt="Weligama"></div>
        <div class="slide"><img src="images/sigiriya.jpg" alt="Sigiriya"></div>
        <div class="slide"><img src="images/kandy.jpeg" alt="Kandy"></div>
    </div>
</div>

<div class="gridjoin">
    <div class="join"> 
        <h2>Join Us</h2>
        <p>Discover the beauty of Sri Lanka with our curated travel experiences.<br>
            We provide unforgettable journeys tailored to your preference.</p>
        <a href="register.php">
            <button type="submit" class="btn-reg">Register Now</button></a>
    </div>
</div>

    <div class="counter"> 
        <h2>Why Choose Us</h2>
    </div>

    <div class="cbar">
        <div class="bar">
            <img src="images/des.png" style="width:70px;height:70px;">
            <h1>55+</h1>
            <p>Best Destination</p>
        </div>

        <div class="bar">
            <img src="images/guide.png" style="width:70px;height:70px;" >
            <h1>25+</h1>
            <p>Professional Guides</p>
        </div>

        <div class="bar">
            <img src="images/pack.png" style="width:70px;height:70px;">
            <h1>75+</h1>
            <p>Affordable Packages</p>
        </div>

        <div class="bar">
            <img src="images/vehicle1.png" style="width:70px;height:70px;">
            <h1>15+</h1>
            <p>Vehicles</p>
        </div>
    </div>

 <section class="reviews">
    <div class="review-content">
        <h1 class="bg-text">Reviews</h1>
        <h2>Real Experiences</h2>

        <?php
        if (isset($_GET['status']) && $_GET['status'] == "success") {
            echo "<p>Thank you! Your review will appear here once it has been approved.</p>";
        }

        // Only show reviews an admin has approved
        $conn = new mysqli("localhost", "root", "", "aura_tours");
        $result = $conn->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY id DESC LIMIT 5");

        if ($result->num_rows > 0) {
            $reviews = [];
            while($row = $result->fetch_assoc()) {
                $reviews[] = $row;
            }

            // 1. Generate Radio Buttons for CSS Logic
            foreach ($reviews as $index => $row) {
                $checked = ($index === 0) ? "checked" : "";
                echo "<input type='radio' name='review-slide' id='slide-$index' class='slider-input' $checked>";
            }

            // 2. Review Items Container
            echo "<div class='slider-items'>";
            foreach ($reviews as $index => $row) {
                echo "<div class='user-review item-$index'>";
                echo "<h4>\"" . htmlspecialchars($row['title']) . "\"</h4>";
                
                if (!empty($row['image_path'])) {
                    echo "<img src='" . htmlspecialchars($row['image_path']) . "' class='review-img' style='width:150px; border-radius:10px;'>";
                }
                
                echo "<p>" . htmlspecialchars($row['review']) . "</p>";
                echo "<p class='author'>– " . htmlspecialchars($row['name']) . " –</p>";
                echo "</div>";
            }
            echo "</div>";

            // 3. Navigation Arrows
            echo "<div class='arrows-container'>";
            foreach ($reviews as $index => $row) {
                $prev = ($index == 0) ? count($reviews) - 1 : $index - 1;
                $next = ($index == count($reviews) - 1) ? 0 : $index + 1;
                
                echo "<div class='nav-arrows controls-$index'>";
                echo "<label for='slide-$prev' class='arrow'>&#10094;</label>";
                echo "<label for='slide-$next' class='arrow'>&#10095;</label>";
                echo "</div>";
            }
            echo "</div>";

        } else {
            echo "<p>No reviews yet.</p>";
        }
        $conn->close();
        ?>
    </div>
</section>

    <div class="footer">
    <div class="disc">

        <div class="disc-left">
            <h1>Aura<span style="color: #1945c9">Tours</span></h1><br>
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

        <!-- ADD FORM HERE -->
        <div class="disc-right">
            <form class="footer-review-form" method="POST" action="review.php" enctype="multipart/form-data">

                <h2>Leave a Review</h2>

                <input type="text" name="name" placeholder="Your Name" required>

                <input type="text" name="title" placeholder="Title" required>

                <textarea name="review" placeholder="Your review" required></textarea>

                <input type="file" name="image" accept="image/*">

                <button type="submit">Submit</button>

            </form>
        </div>

    </div>
</div>

    
</body>
</html>