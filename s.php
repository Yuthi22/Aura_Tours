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

            $stmt = $pdo->prepare("
            INSERT INTO tourist 
          (name, email, passport, nationality, gender, language, address, message) 
          VALUES (?,?,?,?,?,?,?,?)
     ");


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

        // ===== VEHICLE =====
        elseif ($type == 'vehicle') {
            $name = $_POST['title'] . " " . $_POST['fullname'];

            $stmt = $pdo->prepare("
                INSERT INTO vehicle 
                (name, email, nic, license, vehicleType, regNo, yoe, address) 
                VALUES (?,?,?,?,?,?,?,?)
            ");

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
        exit();;

    } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}

}

$conn = new mysqli("localhost", "root", "", "your_database");

$name = $_POST['name'];
$title = $_POST['title'];
$review = $_POST['review'];

// image upload
$imageName = $_FILES['image']['name'];
$tempName = $_FILES['image']['tmp_name'];

$folder = "uploads/" . $imageName;

// move image to uploads folder
move_uploaded_file($tempName, $folder);

// insert into database
$stmt = $conn->prepare("INSERT INTO reviews (name, title, review, image) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $title, $review, $folder);
$stmt->execute();

header("Location: index.php");
exit();
?>

?>