<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner'){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    // invalid request, redirect safely
    header("Location: owner-dashboard.php");
    exit;
}

$pet_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$conn = new mysqli("localhost","root","","fursheild");
if($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// First get the pet image to delete from folder
$stmt = $conn->prepare("SELECT image FROM pets WHERE id=? AND owner_id=?");
$stmt->bind_param("ii", $pet_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$pet = $result->fetch_assoc();
$stmt->close();

if($pet){
    // Delete from DB
    $stmt = $conn->prepare("DELETE FROM pets WHERE id=? AND owner_id=?");
    $stmt->bind_param("ii", $pet_id, $user_id);
    $stmt->execute();
    $stmt->close();

    // Remove image file from server (if exists)
    $imagePath = __DIR__ . "/images/" . $pet['image'];
    if(is_file($imagePath)){
        unlink($imagePath);
    }
}

$conn->close();
header("Location: owner-dashboard.php");
exit;
?>
