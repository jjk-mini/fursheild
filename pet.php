<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: ".$conn->connect_error."</div>");
}

// Fetch pets
$sql = "SELECT * FROM pets";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FurShield | Pets</title>
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(135deg, #cfd9ff, #e0e7ff);
      font-family: 'Poppins', sans-serif;
    }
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
      <li><a href="pet.php" class="hover:text-indigo-600 text-indigo-700 font-bold">Pet</a></li>
      <li><a href="shop.php" class="hover:text-indigo-600">Shop</a></li>
      <li><a href="contact.php" class="hover:text-indigo-600">Contact</a></li>
    </ul>
    <a href="register.php" class="hidden md:inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded">Sign Up</a>
    <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">☰</button>
  </div>
  <div id="mobile-menu" class="hidden md:hidden bg-white/90 backdrop-blur-md px-6 py-4 space-y-4 text-gray-700 font-semibold">
    <a href="index.php" class="block hover:text-indigo-600">Home</a>
    <a href="about.php" class="block hover:text-indigo-600">About</a>
    <a href="pet.php" class="block text-indigo-700 font-bold">Pet</a>
    <a href="shop.php" class="block hover:text-indigo-600">Shop</a>
    <a href="contact.php" class="block hover:text-indigo-600">Contact</a>
    <a href="register.php" class="block bg-yellow-400 hover:bg-yellow-500 text-center py-2 rounded">Sign Up</a>
  </div>
</nav>

<!-- Hero Section -->
<section class="text-center pt-32 pb-12">
  <div class="container mx-auto">
    <h1 class="text-4xl font-extrabold mb-4 text-gray-800">🐕 Meet Your Future Friend 🐾</h1>
    <p class="text-lg text-gray-600 mb-6">Browse our lovely pets available for adoption</p>
    <a href="#pet-list" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-lg shadow">View Pets</a>
  </div>
</section>

<!-- Pet Listing -->
<section id="pet-list" class="py-16">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Available Pets</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      if ($result && $result->num_rows > 0) {
        while($pet = $result->fetch_assoc()) {
          echo '<div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition">';
          echo '<img src="images/'.$pet['image'].'" alt="'.$pet['name'].'" class="w-full h-60 object-cover">';
          echo '<div class="p-5 text-center">';
          echo '<h3 class="text-xl font-semibold mb-2 text-gray-800">'.$pet['name'].'</h3>';
          echo '<p class="text-gray-600 mb-1">'.$pet['species'].' | '.$pet['age'].' years | '.$pet['gender'].'</p>';
          echo '<p class="text-gray-500 mb-4">'.substr($pet['description'],0,70).'...</p>';
          echo '<a href="pet-details.php?id='.$pet['id'].'" class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg">View Details</a>';
          echo '</div></div>';
        }
      } else {
        echo "<p class='text-center text-gray-600 col-span-3'>No pets available for adoption at the moment.</p>";
      }
      $conn->close();
      ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="text-white py-4 text-center mt-16" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
  <p class="mb-0">&copy; 2025 FurShield. All Rights Reserved.</p>
</footer>

<script>
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
menuBtn.addEventListener('click', () => {
  mobileMenu.classList.toggle('hidden');
});
</script>

</body>
</html>
