<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: ".$conn->connect_error."</div>");
}

$error = '';
$success = '';

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password_input = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $role = "owner"; // force role to owner only

    if(empty($name) || empty($email) || empty($password_input) || empty($confirm_password)){
        $error = "Please fill in all fields.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format.";
    } elseif($password_input !== $confirm_password){
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $error = "Email is already registered.";
        } else {
            $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
            $stmt_insert = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $stmt_insert->bind_param("ssss", $name, $email, $hashed_password, $role);
            if($stmt_insert->execute()){
                $success = "Registration successful! You can now <a href='login.php' class='text-indigo-600 hover:underline'>Sign In</a>.";
            } else {
                $error = "Registration failed. Please try again.";
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FurShield | Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
body {
    background: linear-gradient(135deg, #cfd9ff, #e0e7ff);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    margin: 0;
    display: flex;
    flex-direction: column;
}
main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 100px;
}
.register-card {
    width: 90%;
    max-width: 600px;
    background: #fff;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.register-card:hover { transform: translateY(-5px); }
input { border-radius: 0.75rem; }
button { transition: transform 0.3s; }
button:hover { transform: translateY(-2px); }
main { flex: 1; display: flex; justify-content: center; align-items: center; }
.register-card { max-width: 450px; background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="fixed w-full bg-white/70 backdrop-blur-md shadow z-50">
<div class="container mx-auto px-6 py-4 flex items-center justify-between">
<a href="index.php" class="text-xl font-bold text-gray-800">🐾 FurShield</a>
<ul class="hidden md:flex space-x-6 font-semibold text-gray-700">
<li><a href="index.php" class="hover:text-indigo-600">Home</a></li>
<li><a href="about.php" class="hover:text-indigo-600">About</a></li>
<li><a href="pet.php" class="hover:text-indigo-600">Pet</a></li>
<li><a href="shop.php" class="hover:text-indigo-600">Shop</a></li>
<li><a href="contact.php" class="hover:text-indigo-600">Contact</a></li>
</ul>
<a href="login.php" class="hidden md:inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded">Sign In</a>
<button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">☰</button>
</div>
</nav>

<main>
  <div class="register-card mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Create Your Account</h2>
    
    <?php
    if($error != '') echo "<div class='alert alert-danger'>$error</div>";
    if($success != '') echo "<div class='alert alert-success'>$success</div>";
    ?>
    
    <form method="POST" action="" class="space-y-5">
      <div>
        <label class="block text-gray-700 font-medium mb-2">Full Name</label>
        <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" placeholder="Enter your full name" required>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Email</label>
        <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" placeholder="Enter your email" required>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div>
          <label class="block text-gray-700 font-medium mb-2">Password</label>
          <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" placeholder="Enter password" required>
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
          <input type="password" name="confirm_password" class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" placeholder="Confirm password" required>
        </div>
      </div>

      <!-- Hidden role field -->
      <input type="hidden" name="role" value="owner">

      <button type="submit" name="register" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold py-3 rounded-lg shadow-lg transition transform hover:-translate-y-1">
        Register
      </button>
    </form>

    <p class="mt-6 text-center text-gray-600 text-sm">
      Already have an account? <a href="login.php" class="text-indigo-600 hover:underline">Sign In</a>
    </p>
  </div>
</main>

<footer class="text-white py-4 text-center mt-auto" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
<p class="mb-0">&copy; 2025 FurShield. All Rights Reserved.</p>
</footer>

<script>
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
if(menuBtn){
  menuBtn.addEventListener('click', () => { mobileMenu.classList.toggle('hidden'); });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
