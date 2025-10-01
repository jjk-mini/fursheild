<?php
session_start();
if(!isset($_SESSION['user_id']) || !isset($_SESSION['role'])){
    header("Location: login.php"); // Not logged in
    exit;
}

// Example: Restrict access by role
if($_SESSION['role'] !== 'owner'){ // change 'owner' for vet/shelter pages
    header("Location: login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fursheild";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: ".$conn->connect_error);
}
?>
<?php
$user_id = $_SESSION['user_id'];

// Fetch upcoming appointments
$sql = "SELECT a.*, p.name AS pet_name, u.name AS owner_name 
        FROM appointments a 
        JOIN pets p ON a.pet_id = p.id
        JOIN users u ON p.owner_id = u.id
        WHERE a.vet_id = ? AND a.status='pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Upcoming Appointments</h2>
<table class="table table-bordered">
<tr>
<th>Pet</th><th>Owner</th><th>Date & Time</th><th>Action</th>
</tr>
<?php
while($row = $result->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['pet_name']."</td>";
    echo "<td>".$row['owner_name']."</td>";
    echo "<td>".$row['appointment_time']."</td>";
    echo "<td>";
    echo "<a href='approve-appointment.php?id=".$row['id']."' class='btn btn-success btn-sm me-2'>Approve</a>";
    echo "<a href='reschedule-appointment.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Reschedule</a>";
    echo "</td>";
    echo "</tr>";
}
?>
</table>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shelter Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md h-screen">
    <div class="p-6 text-center border-b">
      <h2 class="text-xl font-bold text-blue-600">FurShield</h2>
      <p class="text-gray-500 text-sm">Shelter Dashboard</p>
    </div>
    <nav class="mt-6">
      <ul>
        <li><a href="#" class="block px-6 py-3 text-gray-700 hover:bg-blue-100">🏠 Dashboard</a></li>
        <li><a href="#" class="block px-6 py-3 text-gray-700 hover:bg-blue-100">🐶 Manage Pets</a></li>
        <li><a href="#" class="block px-6 py-3 text-gray-700 hover:bg-blue-100">📩 Adoption Requests</a></li>
        <li><a href="#" class="block px-6 py-3 text-gray-700 hover:bg-blue-100">💬 Messages</a></li>
        <li><a href="logout.php" class="block px-6 py-3 text-red-500 hover:bg-red-100">🚪 Logout</a></li>
      </ul>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8">
    <h1 class="text-2xl font-bold text-gray-700 mb-6">Welcome, Shelter Admin</h1>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg">
        <p class="text-gray-500">Total Pets</p>
        <h2 class="text-2xl font-bold text-blue-600">45</h2>
      </div>
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg">
        <p class="text-gray-500">Pending Requests</p>
        <h2 class="text-2xl font-bold text-yellow-500">12</h2>
      </div>
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg">
        <p class="text-gray-500">Approved Adoptions</p>
        <h2 class="text-2xl font-bold text-green-600">30</h2>
      </div>
    </div>

    <!-- Pets List -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
      <h2 class="text-xl font-semibold mb-4">Your Pets</h2>
      <table class="w-full border">
        <thead>
          <tr class="bg-gray-100">
            <th class="p-3 text-left">ID</th>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Breed</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b">
            <td class="p-3">1</td>
            <td class="p-3">Buddy</td>
            <td class="p-3">Golden Retriever</td>
            <td class="p-3 text-green-600">Available</td>
            <td class="p-3">
              <button class="px-3 py-1 bg-yellow-400 text-white rounded">Edit</button>
              <button class="px-3 py-1 bg-red-500 text-white rounded">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Adoption Requests -->
    <div class="bg-white p-6 rounded-lg shadow">
      <h2 class="text-xl font-semibold mb-4">Adoption Requests</h2>
      <table class="w-full border">
        <thead>
          <tr class="bg-gray-100">
            <th class="p-3 text-left">Request ID</th>
            <th class="p-3 text-left">Pet</th>
            <th class="p-3 text-left">Owner</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b">
            <td class="p-3">101</td>
            <td class="p-3">Buddy</td>
            <td class="p-3">John Doe</td>
            <td class="p-3 text-yellow-500">Pending</td>
            <td class="p-3">
              <button class="px-3 py-1 bg-green-500 text-white rounded">Approve</button>
              <button class="px-3 py-1 bg-red-500 text-white rounded">Reject</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </main>
</body>
</html>
