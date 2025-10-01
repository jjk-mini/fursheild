<?php
session_start();
include 'config.php';

// Agar user login nahi hai ya role admin nahi hai → redirect
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - FurShield</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f5f6fa;
      color: #2c3e50;
    }
    /* Sidebar */
    .sidebar {
      width: 240px;
      height: 100vh;
      background: #2C3E50;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
    }
    .sidebar h2 {
      color: #ecf0f1;
      text-align: center;
      margin-bottom: 30px;
    }
    .sidebar a {
      color: #ecf0f1;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
      border-radius: 6px;
      transition: 0.3s;
      margin: 4px 12px;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #34495e;
    }

    /* Main content */
    .main-content {
      margin-left: 240px;
      padding: 20px;
      background: #f9f9f9;
      min-height: 100vh;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 15px 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    .header h1 {
      font-size: 22px;
      color: #2c3e50;
    }
    .header a {
      padding: 8px 16px;
      background: #e74c3c;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }
    .header a:hover {
      background: #c0392b;
    }

    /* Dashboard cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h3 {
      font-size: 18px;
      margin-bottom: 10px;
    }
    .card p {
      font-size: 14px;
      color: #7f8c8d;
    }
    .card button {
      margin-top: 10px;
      padding: 8px 14px;
      background: #3498db;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .card button:hover {
      background: #2980b9;
    }

    /* Table Section */
    .table-section {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    .table-section h2 {
      margin-bottom: 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table th, table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    table th {
      background: #3498db;
      color: #fff;
    }
    table tr:nth-child(even) {
      background: #f2f2f2;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#" class="active">Dashboard</a>
    <a href="#">Manage Vets</a>
    <a href="#">Manage Shelters</a>
    <a href="#">Manage Owners</a>
    <a href="#">Pets</a>
    <a href="#">Appointments</a>
    <a href="#">Reports</a>
    <a href="#">Settings</a>
  </div>

  <!-- Main content -->
  <div class="main-content">
    <div class="header">
      <h1>Welcome, Admin</h1>
      <a href="logout.php">Logout</a>
    </div>

    <!-- Top cards -->
    <div class="cards">
      <div class="card">
        <h3>Total Vets</h3>
        <p>12 Registered</p>
        <button>View</button>
      </div>

      <div class="card">
        <h3>Total Shelters</h3>
        <p>8 Active</p>
        <button>View</button>
      </div>

      <div class="card">
        <h3>Total Owners</h3>
        <p>50 Registered</p>
        <button>View</button>
      </div>

      <div class="card">
        <h3>Total Pets</h3>
        <p>90 Listed</p>
        <button>View</button>
      </div>
    </div>

    <!-- Recent Users -->
    <div class="table-section">
      <h2>Recent User Registrations</h2>
      <table>
        <tr>
          <th>Name</th>
          <th>Role</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
        <tr>
          <td>Dr. Ali</td>
          <td>Vet</td>
          <td>ali@example.com</td>
          <td><button>Manage</button></td>
        </tr>
        <tr>
          <td>Shelter Care</td>
          <td>Shelter</td>
          <td>shelter@example.com</td>
          <td><button>Manage</button></td>
        </tr>
      </table>
    </div>

    <!-- Appointments -->
    <div class="table-section">
      <h2>Pending Appointments</h2>
      <table>
        <tr>
          <th>Pet</th>
          <th>Owner</th>
          <th>Vet</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
        <tr>
          <td>Buddy</td>
          <td>Ahmed</td>
          <td>Dr. Ali</td>
          <td>2025-09-20</td>
          <td><span style="color:orange;">Pending</span></td>
        </tr>
      </table>
    </div>

  </div>

</body>
</html>
