<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FurShield | Home</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
  <!-- Custom CSS -->
  <style>
    body {
      background: linear-gradient(135deg, #cfd9ff, #e0e7ff);
      font-family: 'Poppins', sans-serif;
    }
    .hero {
      padding: 120px 0 80px; /* space because of fixed navbar */
    }
    .hero-img {
      max-width: 400px;
    }

 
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
      <!-- Logo -->
      <a href="index.php" class="text-xl font-bold text-gray-800">🐾 FurShield</a>

      <!-- Desktop Menu -->
      <ul class="hidden md:flex space-x-6 font-semibold text-gray-700">
        <li><a href="index.php" class="hover:text-indigo-600">Home</a></li>
        <li><a href="about.php" class="hover:text-indigo-600">About</a></li>
        <li><a href="pet.php" class="hover:text-indigo-600">Pet</a></li>
        <li><a href="shop.php" class="hover:text-indigo-600">Shop</a></li>
        <li><a href="contact.php" class="hover:text-indigo-600">Contact</a></li>
      </ul>

      <!-- Sign Up Button (Desktop) -->
      <a href="register.php" class="hidden md:inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded">
        Sign Up
      </a>

      <!-- Mobile Hamburger -->
      <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">
        ☰
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white/90 backdrop-blur-md px-6 py-4 space-y-4 text-gray-700 font-semibold">
      <a href="index.php" class="block hover:text-indigo-600">Home</a>
      <a href="about.php" class="block hover:text-indigo-600">About</a>
      <a href="pet.php" class="block hover:text-indigo-600">Pet</a>
      <a href="shop.php" class="block hover:text-indigo-600">Shop</a>
      <a href="contact.php" class="block hover:text-indigo-600">Contact</a>
      <a href="register.php" class="block bg-yellow-400 hover:bg-yellow-500 text-center py-2 rounded">Sign Up</a>
    </div>
  </nav>



  


  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <!-- Left Text -->
        <div class="col-md-6 text-center text-md-start">
          <h1 class="fw-bold text-4xl mb-3">Your New Best Friend,<br> Delivered to Your Door</h1>
          <p class="text-lg text-gray-700 mb-4">Adopt, care and love — all in one place</p>
          <a href="#" class="btn btn-warning btn-lg fw-semibold">View Friends</a>
        </div>
        <!-- Right Image -->
        <div class="col-md-6 text-center">
          <img src="images/ig 1.png" alt="Dog and Cat" class="hero-img img-fluid">
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="py-5 bg-white">
    <div class="container">
      <h2 class="text-center fw-bold mb-5">What We Offer</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 shadow rounded text-center h-100" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">
            <h4 class="fw-semibold mb-3">🐾 Pet Owners</h4>
            <p>Manage pet profiles, vaccination history, appointments, and reminders in one place.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 shadow rounded text-center h-100" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">
            <h4 class="fw-semibold mb-3">👨‍⚕️ Veterinarians</h4>
            <p>Log treatments, view medical histories, and manage appointments with pet owners.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 shadow rounded text-center h-100" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">
            <h4 class="fw-semibold mb-3">🏠 Shelters</h4>
            <p>List adoptable pets, update care status, and coordinate with potential adopters.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Adoption Section -->
 <!-- Adoption Section -->
<section class="py-16 bg-gradient-to-br from-indigo-100 to-indigo-200">
  <div class="container mx-auto flex flex-col md:flex-row items-center gap-10 px-6">
     <!-- Right: Image -->
    <div class="flex-1 text-center">
      <img src="images/ig2.png" alt="Adopt Pets" class="max-w-md mx-auto">
    </div>


    <!-- Left: Text -->
    <div class="flex-1 text-center md:text-left">
      <h2 class="text-4xl font-bold mb-4">Adopt a New Friend</h2>
      <p class="text-lg text-gray-700 mb-6">
        Give a loving home to pets waiting for adoption.
      </p>
      <a href="#" 
         class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-lg shadow-md">
         Find Your Friend
      </a>
    </div>

   

  </div>
</section>


 <!-- Shop Section -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Pet Shop</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-3 shadow rounded text-center" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">
          <img src="images/ig3.png" alt="Food" class="img-fluid mb-3 mx-auto d-block" style="max-height:150px;">
          <h5 class="fw-semibold">Pet Food</h5>
          <p class="text-sm">Nutritious food for your furry friends.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 shadow rounded text-center" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">
          <img src="images/ig4.png" alt="Grooming" class="img-fluid mb-3 mx-auto d-block" style="max-height:150px;">
          <h5 class="fw-semibold">Grooming</h5>
          <p class="text-sm">Keep your pets fresh and clean.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 shadow rounded text-center" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">
          <img src="images/ig5.png" alt="Toys" class="img-fluid mb-3 mx-auto d-block" style="max-height:150px;">
          <h5 class="fw-semibold">Toys</h5>
          <p class="text-sm">Fun and playful toys for your pets.</p>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- Contact CTA -->
  <!-- Contact Section -->
<section class="py-16 bg-gradient-to-br from-indigo-50 to-indigo-100">
  <div class="container mx-auto px-6 lg:px-20 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
    
    <!-- Left: Info -->
    <div>
      <h2 class="text-4xl font-bold mb-6">Get in Touch</h2>
      <p class="text-gray-700 mb-8">
        Have questions or want to adopt a pet? Reach out to us anytime — we’d love to hear from you.
      </p>

      <ul class="space-y-4 text-gray-800">
        <li class="flex items-center gap-3">
          <span class="bg-indigo-500 text-white p-3 rounded-full">📍</span>
          123 Pet Street, Animal City
        </li>
        <li class="flex items-center gap-3">
          <span class="bg-indigo-500 text-white p-3 rounded-full">📞</span>
          +1 234 567 890
        </li>
        <li class="flex items-center gap-3">
          <span class="bg-indigo-500 text-white p-3 rounded-full">✉️</span>
          contact@petcare.com
        </li>
      </ul>
    </div>

    <!-- Right: Form -->
    <div class="bg-white shadow-lg rounded-xl p-8">
      <form action="#" method="POST" class="space-y-6">
        <div>
          <label class="block text-gray-700 font-medium mb-2">Name</label>
          <input type="text" name="name" 
                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" 
                 placeholder="Enter your name">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-2">Email</label>
          <input type="email" name="email" 
                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none" 
                 placeholder="Enter your email">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-2">Message</label>
          <textarea name="message" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    placeholder="Write your message"></textarea>
        </div>

        <button type="submit" 
                class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-3 rounded-lg transition">
          Send Message
        </button>
      </form>
    </div>

  </div>
</section>


  <!-- Footer -->
  <footer class="text-white py-4 text-center" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
    <p class="mb-0">&copy; 2025 FurShield. All Rights Reserved.</p>
  </footer>
 <!--  JS -->
<script>
    // Mobile Menu Toggle
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
  </script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
