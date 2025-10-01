<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner'){
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("DB connection failed: ".$conn->connect_error);

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Owner Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card:hover { transform: translateY(-5px); transition: 0.3s; }
</style>
</head>
<body class="bg-gradient-to-br from-indigo-100 to-indigo-200">

<div class="container py-5">
<h2 class="text-3xl mb-4">Welcome, <?php echo $_SESSION['name']; ?>!</h2>
<a href="add-pet.php" class="btn btn-success mb-4">+ Add New Pet</a>

<div class="row g-4">
<?php
$sql = "SELECT * FROM pets WHERE owner_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    while($pet = $result->fetch_assoc()){
        echo '<div class="col-md-4">';
        echo '<div class="card h-100 shadow">';
        echo '<img src="images/'.$pet['image'].'" class="card-img-top">';
        echo '<div class="card-body">';
        echo '<h5 class="card-title">'.$pet['name'].'</h5>';
        echo '<p>'.$pet['species'].' | '.$pet['age'].' | '.$pet['gender'].'</p>';
        echo '<p>'.substr($pet['description'],0,60).'...</p>';
        echo '<a href="edit-pet.php?id='.$pet['id'].'" class="btn btn-primary btn-sm me-2">Edit</a>';
        echo '<a href="delete-pet.php?id='.$pet['id'].'" class="btn btn-danger btn-sm">Delete</a>';
        echo '</div></div></div>';
    }
}else{
    echo "<p class='text-muted'>No pets added yet.</p>";
}
$stmt->close();
$conn->close();
?>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
