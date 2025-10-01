<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner'){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: owner-dashboard.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";
$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error) die("DB connection failed: ".$conn->connect_error);

$user_id = $_SESSION['user_id'];
$pet_id = intval($_GET['id']);
$error = '';
$success = '';

// Fetch pet data
$stmt = $conn->prepare("SELECT * FROM pets WHERE id=? AND owner_id=?");
$stmt->bind_param("ii", $pet_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows === 0){
    die("Pet not found or you do not have permission to edit it.");
}
$pet = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if(isset($_POST['update_pet'])){
    $name = $_POST['name'];
    $species = $_POST['species'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $description = $_POST['description'];

    $image = $pet['image']; // default current image

    if(!empty($_FILES['image']['name'])){
        // Validate extension
        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if(in_array($ext, $allowed)){
            $target = __DIR__ . "/images/" . $fileName;

            if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
                // Delete old image if exists
                if($pet['image'] && file_exists(__DIR__ . "/images/" . $pet['image'])){
                    unlink(__DIR__ . "/images/" . $pet['image']);
                }
                $image = $fileName;
            } else {
                $error = "Failed to upload new image. Keeping old one.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    if(empty($error)){
        $stmt = $conn->prepare("UPDATE pets SET name=?, species=?, age=?, gender=?, description=?, image=? WHERE id=? AND owner_id=?");
        $stmt->bind_param("ssisssii",$name,$species,$age,$gender,$description,$image,$pet_id,$user_id);

        if($stmt->execute()){
            $success = "Pet updated successfully!";
            $pet['name']=$name;
            $pet['species']=$species;
            $pet['age']=$age;
            $pet['gender']=$gender;
            $pet['description']=$description;
            $pet['image']=$image;
        } else {
            $error = "Failed to update pet.";
        }
        $stmt->close();
    }
}
$conn->close();
?>
