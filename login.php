<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: ".$conn->connect_error."</div>");
}

$error = "";

// Handle form submission
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password_input = trim($_POST['password']);

    // Prepare statement to prevent SQL injection
    $sql = "SELECT * FROM users WHERE email=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user){
        // Verify password
        if(password_verify($password_input, $user['password'])){
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = strtolower($user['role']); // ensure lowercase
            $_SESSION['name'] = $user['name'];

            // Redirect based on role
            switch($_SESSION['role']){
                case 'owner':
                    header("Location: owner-dashboard.php"); break;
                case 'vet':
                    header("Location: vet-dashboard.php"); break;
                case 'shelter':
                    header("Location: shelter-dashboard.php"); break;
                case 'admin':
                    header("Location: admin-dashboard.php"); break;
                default:
                    $error = "Your account role is invalid. Contact admin.";
                    break;
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FurShield | Login</title>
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
    padding-top: 100px; /* space for fixed navbar */
}
.login-card {
    width: 90%;
    max-width: 600px;
    background: #fff;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.login-card:hover { transform: translateY(-5px); }
input, select { border-radius: 0.75rem; }
button { transition: transform 0.3s; }
button:hover { transform: translateY(-2px); }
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
    <a href="register.php" class="hidden md:inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded">Sign Up</a>
    <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">☰</button>
  </div>
  <div id="mobile-menu" class="hidden md:hidden bg-white/90 backdrop-blur-md px-6 py-4 space-y-4 text-gray-700 font-semibold">
      <a href="index.php" class="block hover:text-indigo-600">Home</a>
      <a href="about.php" class="block hover:text-indigo-600">About</a>
      <a href="pet.php" class="block hover:text-indigo-600">Pet</a>
      <a href="shop.php" class="block hover:text-indigo-600">Shop</a>
      <a href="contact.php" class="block hover:text-indigo-600">Contact</a>
      <a href="register.php" class="block bg-yellow-400 hover:bg-yellow-500 text-center py-2 rounded">Sign Up</a>
  </div>
</nav>

<main>
<div class="login-card mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Sign In</h2>
    
    <?php if($error != '') echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" action="" class="space-y-5">
        <div>
            <label class="block text-gray-700 font-medium mb-2">Email</label>
            <input type="email" name="email" class="w-full border border-gray-300 px-5 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" placeholder="Enter your email" required>
        </div>
        <div>
            <label class="block text-gray-700 font-medium mb-2">Password</label>
            <input type="password" name="password" class="w-full border border-gray-300 px-5 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" placeholder="Enter your password" required>
        </div>
        <button type="submit" name="login" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold py-3 rounded-lg shadow-lg">Sign In</button>
    </form>
    <p class="mt-6 text-center text-gray-600 text-sm">
        Don't have an account? <a href="register.php" class="text-indigo-600 hover:underline">Register here</a>
    </p>
</div>
</main>

<footer class="text-white py-4 text-center" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
    <p class="mb-0">&copy; 2025 FurShield. All Rights Reserved.</p>
</footer>

<script>
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
menuBtn.addEventListener('click', () => { mobileMenu.classList.toggle('hidden'); });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
