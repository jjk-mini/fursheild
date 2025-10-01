<?php
session_start();

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "fursheild");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Check if pet_id is passed
if (!isset($_POST['pet_id'])) {
    die("Invalid request.");
}

$pet_id = intval($_POST['pet_id']);
$user_id = $_SESSION['user_id'];
$status = "pending";  // default status for adoption

// ✅ Insert adoption request
$stmt = $conn->prepare("INSERT INTO adoptions (pet_id, user_id, status) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $pet_id, $user_id, $status);

if ($stmt->execute()) {
    // ✅ Redirect with success message
    header("Location: pet-profile.php?id=" . $pet_id . "&success=1");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
