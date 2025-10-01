<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database connection failed: ".$conn->connect_error."</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FurShield | Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html, body {
      height: 100%;
    }
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1 0 auto;
    }
    footer {
      flex-shrink: 0;
    }
    body {
      background: linear-gradient(135deg, #cfd9ff, #e0e7ff);
      font-family: 'Poppins', sans-serif;
    }
    .shop-card {
      transition: 0.3s;
      border: none;
      position: relative;
      overflow: hidden;
    }
    .shop-card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 8px 32px rgba(80,80,180,0.12);
    }
    .price-badge {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: #facc15;
      color: #1e293b;
      font-weight: 600;
      padding: 0.4rem 1rem;
      border-radius: 999px;
      font-size: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }
  </style>
</head>
<body>

<!-- Navbar (reuse from other pages) -->
<!-- Navbar (reuse your navbar from home page) -->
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
<!-- Hero Section -->
<section class="hero text-center py-16">
  <div class="container">
    <h1 class="text-4xl fw-bold mb-3">Shop for Your Pets</h1>
    <p class="text-lg text-gray-700 mb-4">Browse our products for happy and healthy pets</p>
  </div>
</section>

<!-- Products Listing -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Available Products</h2>
    <div class="row g-4">
<?php
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while($product = $result->fetch_assoc()){
        echo '<div class="col-12 col-sm-6 col-md-4 col-lg-3">';
        echo '<div class="p-4 shadow rounded shop-card bg-white text-center h-100 position-relative" style="background: linear-gradient(135deg, #cfd9ff, #e0e7ff);">';
        echo '<span class="price-badge">$'.number_format($product['price'],2).'</span>';
        echo '<img src="images/'.$product['image'].'" alt="'.$product['name'].'" class="img-fluid mb-3 rounded mx-auto d-block" style="max-height:140px;object-fit:contain;">';
        echo '<h4 class="fw-semibold mb-2">'.htmlspecialchars($product['name']).'</h4>';
        echo '<p class="mb-1 text-indigo-600 text-sm">'.htmlspecialchars($product['category']).'</p>';
        echo '<p class="mb-3 text-gray-700">'.htmlspecialchars(substr($product['description'],0,60)).'...</p>';
        echo '<a href="product-details.php?id='.$product['id'].'" class="btn btn-warning fw-semibold px-4 py-2 mt-2">View Details</a>';
        echo '</div></div>';
    }
} else {
    echo "<div class='col-12 text-center text-muted'>No products available at the moment.</div>";
}
$conn->close();
?>
    </div>
  </div>
</section>
</main>
<!-- Footer -->
<!-- Footer -->
  <footer class="text-white py-4 text-center" style="background: linear-gradient(135deg, #4f46e5, #6366f1);">
    <p class="mb-0">&copy; 2025 FurShield. All Rights Reserved.</p>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
