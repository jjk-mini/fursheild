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
$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("DB connection failed: ".$conn->connect_error);

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if(isset($_POST['add_pet'])){
    // sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $species = trim($_POST['species'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? '';
    $description = trim($_POST['description'] ?? '');

    // basic validation
    if($name === '' || $species === '' || $gender === ''){
        $error = "Please fill required fields (name, species, gender).";
    } else {
        // Check file upload
        if(!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK){
            $error = "Please upload an image file.";
        } else {
            $origName = basename($_FILES['image']['name']);
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];

            if(!in_array($ext, $allowed)){
                $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
            } else {
                // sanitize filename and make unique
                $safeBase = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($origName, PATHINFO_FILENAME));
                $image = time() . "_" . $safeBase . "." . $ext;
                $targetDir = __DIR__ . DIRECTORY_SEPARATOR . "images";
                if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
                $targetPath = $targetDir . DIRECTORY_SEPARATOR . $image;

                // Move file first
                if(!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)){
                    $error = "Failed to upload image.";
                } else {
                    // Insert into DB
                    $stmt = $conn->prepare("INSERT INTO pets (owner_id,name,species,age,gender,description,image) VALUES (?,?,?,?,?,?,?)");
                    if(!$stmt){
                        $error = "Prepare failed: " . $conn->error;
                        // clean up uploaded file on failure
                        @unlink($targetPath);
                    } else {
                        $stmt->bind_param("ississs", $user_id, $name, $species, $age, $gender, $description, $image);
                        if($stmt->execute()){
                            $success = "Pet added successfully!";
                        } else {
                            $error = "Failed to add pet: " . $stmt->error;
                            // remove file if DB insert failed
                            @unlink($targetPath);
                        }
                        $stmt->close();
                    }
                }
            }
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Pet</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-indigo-100">
  <div class="container py-5">
    <h2 class="mb-4">Add New Pet</h2>

    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if($success) echo "<div class='alert alert-success'>$success</div>"; ?>

    <div class="d-flex justify-content-center align-items-start">
      <div class="card shadow-lg p-4" style="max-width:700px; width:100%;">
        <form method="POST" enctype="multipart/form-data" novalidate>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Species</label>
            <input type="text" name="species" class="form-control" required value="<?php echo isset($species) ? htmlspecialchars($species) : ''; ?>">
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Age</label>
              <input type="number" name="age" class="form-control" min="0" value="<?php echo isset($age) ? intval($age) : ''; ?>">
            </div>
            <div class="col-md-8 mb-3">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-control" required>
                <option value="">Select</option>
                <option value="Male" <?php if(isset($gender) && $gender==='Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if(isset($gender) && $gender==='Female') echo 'selected'; ?>>Female</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Image (JPG/PNG/GIF)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif" class="form-control" required>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" name="add_pet" class="btn btn-success">Add Pet</button>
            <a href="owner-dashboard.php" class="btn btn-secondary">Back</a>
          </div>
        </form>
      </div>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
