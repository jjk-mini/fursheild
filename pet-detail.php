<?php
session_start();

// --- DB Connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// --- Validate pet ID ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Pet ID.");
}
$pet_id = intval($_GET['id']);

// --- Fetch pet details ---
$petStmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
$petStmt->bind_param("i", $pet_id);
$petStmt->execute();
$petResult = $petStmt->get_result();
$pet = $petResult->fetch_assoc();
$petStmt->close();

if (!$pet) {
    die("Pet not found.");
}

// --- Fetch pet health details ---
$healthStmt = $conn->prepare("SELECT * FROM pet_health WHERE pet_id = ?");
$healthStmt->bind_param("i", $pet_id);
$healthStmt->execute();
$healthResult = $healthStmt->get_result();
$healthStmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pet Profile - <?php echo htmlspecialchars($pet['name']); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- Navbar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <a href="index.php" class="text-2xl font-bold text-indigo-600">🐾 FurShield</a>
    <a href="pet.php" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg shadow">
      Back to Pets
    </a>
  </div>
</nav>

<!-- Pet Profile Section -->
<div class="max-w-5xl mx-auto mt-10 bg-white rounded-2xl shadow-lg p-8 flex flex-col md:flex-row gap-10">
  
  <!-- Pet Image -->
  <div class="flex-shrink-0">
    <img src="images/<?php echo htmlspecialchars($pet['image']); ?>" 
         alt="<?php echo htmlspecialchars($pet['name']); ?>" 
         class="rounded-2xl shadow-md w-80 h-80 object-cover">
  </div>

  <!-- Pet Info -->
  <div class="flex-1">
    <h1 class="text-4xl font-bold text-gray-800 mb-4">
      <?php echo htmlspecialchars($pet['name']); ?>
    </h1>
    <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($pet['description']); ?></p>

    <div class="grid grid-cols-2 gap-4 text-gray-700 mb-6">
      <div class="bg-indigo-50 p-4 rounded-lg shadow-sm">
        <span class="font-semibold">Species:</span> <?php echo htmlspecialchars($pet['species']); ?>
      </div>
      <div class="bg-indigo-50 p-4 rounded-lg shadow-sm">
        <span class="font-semibold">Age:</span> <?php echo htmlspecialchars($pet['age']); ?> years
      </div>
      <div class="bg-indigo-50 p-4 rounded-lg shadow-sm">
        <span class="font-semibold">Gender:</span> <?php echo htmlspecialchars($pet['gender']); ?>
      </div>
    </div>

    <!-- Adopt Now Button -->
    <button onclick="openModal()" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-lg shadow-lg transition transform hover:-translate-y-1">
      🐶 Adopt Now
    </button>
  </div>
</div>

<!-- Health Records -->
<div class="max-w-5xl mx-auto mt-10 bg-white rounded-2xl shadow-lg p-8">
  <h2 class="text-2xl font-bold text-gray-800 mb-6">📋 Health Records</h2>

  <?php if($healthResult->num_rows > 0): ?>
    <div class="overflow-x-auto">
      <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-indigo-500 text-white">
          <tr>
            <th class="py-3 px-4 text-left">Checkup Date</th>
            <th class="py-3 px-4 text-left">Vaccination</th>
            <th class="py-3 px-4 text-left">Notes</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php while($health = $healthResult->fetch_assoc()): ?>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4"><?php echo htmlspecialchars($health['checkup_date']); ?></td>
            <td class="py-3 px-4"><?php echo htmlspecialchars($health['vaccination']); ?></td>
            <td class="py-3 px-4"><?php echo htmlspecialchars($health['notes']); ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-gray-600">No health records found for this pet.</p>
  <?php endif; ?>
</div>

<!-- Adopt Modal -->
<div id="adoptModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8 relative">
    <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">✖</button>
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Adopt <?php echo htmlspecialchars($pet['name']); ?></h2>

    <form action="adopt-request.php" method="POST" class="space-y-4">
      <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">

      <div>
        <label class="block text-gray-700 mb-2">Your Name</label>
        <input type="text" name="name" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label class="block text-gray-700 mb-2">Email</label>
        <input type="email" name="email" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label class="block text-gray-700 mb-2">Phone</label>
        <input type="text" name="phone" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label class="block text-gray-700 mb-2">Message</label>
        <textarea name="message" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400"></textarea>
      </div>

      <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold py-3 rounded-lg shadow-lg">
        Submit Adoption Request
      </button>
    </form>
  </div>
</div>

<!-- Footer -->
<footer class="mt-10 py-6 text-center bg-indigo-600 text-white">
  <p>&copy; 2025 FurShield. All rights reserved.</p>
</footer>

<!-- JS -->
<script>
function openModal() {
  document.getElementById('adoptModal').classList.remove('hidden');
}
function closeModal() {
  document.getElementById('adoptModal').classList.add('hidden');
}
</script>

</body>
</html>
