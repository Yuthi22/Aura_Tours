<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

$conn = new mysqli("localhost", "root", "", "aura_tours");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$type = $_GET['type'] ?? '';
$id   = (int)($_GET['id'] ?? 0);
$ref  = $_GET['ref'] ?? 'dashboard';

if ($id > 0) {
    switch ($type) {
        case 'tourist':
            $stmt = $conn->prepare("DELETE FROM tourist WHERE g_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            break;

        case 'guide':
            $stmt = $conn->prepare("DELETE FROM guide WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            break;

        case 'review':
            // Also delete image file if exists
            $res = $conn->query("SELECT image_path FROM reviews WHERE id = $id");
            if ($row = $res->fetch_assoc()) {
                if (!empty($row['image_path']) && file_exists($row['image_path'])) {
                    unlink($row['image_path']);
                }
            }
            $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            break;
    }
}

$conn->close();
header("Location: admin.php?tab=$ref&deleted=1");
exit;
?>