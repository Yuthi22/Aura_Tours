<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "aura_tours";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name   = $_POST['name'] ?? '';
    $title  = $_POST['title'] ?? '';
    $review = $_POST['review'] ?? '';
    $folder = ""; // Default to empty string if no image is uploaded

    // 1. Process Image ONLY if one was actually uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $target    = "uploads/" . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $folder = $target; // Update path if file move is successful
        }
    }

    // 2. Database Insert happens OUTSIDE the file-check block
    // This ensures the review is saved whether or not $folder has a path
    $status = "pending";
$status = "pending";

$stmt = $conn->prepare("
INSERT INTO reviews
(name, title, review, image_path, status)
VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("sssss",
$name,
$title,
$review,
$folder,
$status
);
    
    if ($stmt->execute()) {
        header("Location: home.php?status=success");
        exit();
    } else {
        echo "Database Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>