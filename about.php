<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FurShield | About</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-indigo-100 to-indigo-200">

  <!-- Navbar -->
  <header class="fixed w-full top-0 left-0 bg-white/70 backdrop-blur-md shadow z-50">
    <nav class="container mx-auto flex items-center justify-between py-4 px-6">
      <a href="index.php" class="text-2xl font-bold text-indigo-700">🐾 FurShield</a>
      <div class="hidden md:flex gap-6 font-semibold">
        <a href="index.php" class="text-gray-800 hover:text-indigo-600">Home</a>
        <a href="about.php" class="text-indigo-600 font-bold">About</a>
        <a href="pet.php" class="text-gray-800 hover:text-indigo-600">Pet</a>
        <a href="shop.php" class="text-gray-800 hover:text-indigo-600">Shop</a>
        <a href="contact.php" class="text-gray-800 hover:text-indigo-600">Contact</a>
      </div>
      <a href="register.php" class="hidden md:inline-block bg-yellow-400 text-gray-900 px-5 py-2 rounded-lg font-semibold hover:bg-yellow-500">Sign Up</a>
      <!-- Mobile Menu Button -->
      <button id="menu-btn" class="md:hidden text-gray-800 focus:outline-none text-2xl">☰</button>
    </nav>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white/90 backdrop-blur-md shadow px-6 py-4 space-y-3">
      <a href="index.php" class="block text-gray-800 font-semibold">Home</a>
      <a href="about.php" class="block text-indigo-600 font-bold">About</a>
      <a href="pet.php" class="block text-gray-800 font-semibold">Pet</a>
      <a href="shop.php" class="block text-gray-800 font-semibold">Shop</a>
      <a href="contact.php" class="block text-gray-800 font-semibold">Contact</a>
      <a href="register.php" class="block bg-yellow-400 text-gray-900 px-5 py-2 rounded-lg font-semibold text-center hover:bg-yellow-500">Sign Up</a>
    </div>
  </header>

  <!-- Hero -->
  <section class="pt-32 pb-16 bg-gradient-to-br from-indigo-200 to-indigo-100 text-center">
    <div class="container mx-auto px-6">
      <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">About Us</h1>
      <p class="text-lg text-gray-700 max-w-2xl mx-auto">At FurShield, we believe every pet deserves love, care, and a safe home. Learn more about who we are and what drives us.</p>
    </div>
  </section>

  <!-- About Content -->
  <section class="py-16 container mx-auto px-6 flex flex-col md:flex-row items-center gap-12">
    <div class="md:w-1/2">
      <img src="images/ob1.webp" alt="About FurShield" class="rounded-lg shadow-lg w-full">
    </div>
    <div class="md:w-1/2">
      <h2 class="text-3xl font-bold mb-4">Who We Are</h2>
      <p class="text-gray-700 mb-4">FurShield is a community-driven platform dedicated to connecting pet owners, veterinarians, and shelters. Our mission is to make pet adoption and care simple, transparent, and accessible for everyone.</p>
      <p class="text-gray-700">We focus on building a world where every pet has a home, and every owner has the tools they need to care for their furry companions.</p>
    </div>
  </section>

  <!-- Mission / Vision -->
  <section class="py-16 bg-white">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold mb-12">Our Mission & Values</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="p-6 shadow-lg rounded-lg bg-gradient-to-br from-indigo-100 to-indigo-200">
          <h4 class="text-xl font-semibold mb-3">🌟 Our Mission</h4>
          <p>To ensure every pet finds a loving home and receives the best care possible.</p>
        </div>
        <div class="p-6 shadow-lg rounded-lg bg-gradient-to-br from-indigo-100 to-indigo-200">
          <h4 class="text-xl font-semibold mb-3">💡 Our Vision</h4>
          <p>A world where pets and people thrive together in harmony.</p>
        </div>
        <div class="p-6 shadow-lg rounded-lg bg-gradient-to-br from-indigo-100 to-indigo-200">
          <h4 class="text-xl font-semibold mb-3">❤️ Our Values</h4>
          <p>Compassion, responsibility, and community are at the heart of what we do.</p>
        </div>
      </div>
    </div>
  </section>

 <!-- Join Our Mission Section -->
<section class="py-16 bg-gradient-to-r from-indigo-100 to-indigo-200">
  <div class="container mx-auto px-6 lg:px-20">
    <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12">

      <!-- Left Image -->
      <div class="flex justify-center">
        <img src="images/ob2.png" 
             alt="Join Our Mission" 
             class="rounded-2xl shadow-lg max-w-md w-full">
      </div>

      <!-- Right Content -->
      <div>
        <h2 class="text-4xl font-bold text-gray-800 mb-6">Join Our Mission</h2>
        <p class="text-lg text-gray-700 mb-6 leading-relaxed">
          At <span class="font-semibold text-indigo-600">FurShield</span>, our mission is simple — 
          to build a world where every pet finds a loving home and receives the care they deserve.  
          We work with passionate veterinarians, shelters, and pet owners to create a safe and happy 
          environment for all animals.
        </p>
        <ul class="space-y-4 mb-6">
          <li class="flex items-start gap-3">
            <span class="text-indigo-600 text-xl">🐾</span>
            <span>Support pet adoption and give them a second chance at life.</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="text-indigo-600 text-xl">👨‍⚕️</span>
            <span>Provide trusted veterinary care for every pet in need.</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="text-indigo-600 text-xl">❤️</span>
            <span>Build stronger bonds between pets and their families.</span>
          </li>
        </ul>
        <a href="contact.php" 
           class="px-6 py-3 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700 transition">
          Be Part of the Change
        </a>
      </div>

    </div>
  </div>
</section>


  <!-- Footer -->
  <footer class="py-6 bg-indigo-900 text-white text-center">
    <p>&copy; 2025 FurShield. All Rights Reserved.</p>
  </footer>

  <!-- Mobile Menu Script -->
  <script>
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    menuBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  </script>

</body>
</html>
