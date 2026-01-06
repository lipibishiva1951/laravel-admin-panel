<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: #f4f6f9;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: #1e1e2f;
      color: #fff;
      padding: 20px;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: #ddd;
      padding: 12px;
      text-decoration: none;
      border-radius: 5px;
      margin-bottom: 10px;
    }

    .sidebar a:hover {
      background: #34344e;
      color: #fff;
    }

    /* Main */
    .main {
      flex: 1;
      padding: 20px;
    }

    /* Navbar */
    .navbar {
      background: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    .card h3 {
      margin-bottom: 10px;
      font-size: 18px;
    }

    .card p {
      font-size: 24px;
      font-weight: bold;
      color: #4f46e5;
    }

    /* Table */
    table {
      width: 100%;
      background: #fff;
      border-radius: 8px;
      border-collapse: collapse;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #f0f0f0;
    }

    /* Responsive */
    @media(max-width: 768px) {
      .sidebar {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin</h2>
    <a href="{{ route('admin.dashboard')}}">Dashboard</a>
    <a href="{{ route('admin.driver_management')}}">Driver Management</a>
    <a href="{{ route('admin.vehicle_management')}}">Vehicle Management</a>
    <a href="{{ route('admin.trip_management')}}">Trip Management</a>
    <a href="{{ route('admin.fuel _reports')}}">Fuel Reports</a>
    <a href="{{ route('admin.maintenance_reports')}}">Maintenance Reports</a>
    <a href="{{ route('admin.driver_expenses')}}">Driver Expenses</a>
    <a href="{{ route('admin.reports _& _export')}}">Reports & Export</a>
    <a href="{{ route('admin.admin _profile')}}">Admin Profile</a>
  </div>

  <!-- Main Content -->
  <div class="main">

    <!-- Navbar -->
    <div class="navbar">
      <h3>Dashboard</h3>
      <span>Welcome, Admin</span>
    </div>

    <!-- Cards -->
    <div class="cards">
      <div class="card">
        <h3>Total Drivers</h3>
        <p id="users">120</p>
      </div>
      <div class="card">
        <h3>Active Trips</h3>
        <p>$5,400</p>
      </div>
      <div class="card">
        <h3>Monthly Fuel Cost</h3>
        <p>$5,400</p>
      </div>
      <div class="card">
        <h3>Monthly Maintenance Cost</h3>
        <p>$5,400</p>
      </div>
      <div class="card">
        <h3>Total Earnings / Expenses</h3>
        <p>320</p>
      </div>
    </div>

    <!-- Table -->
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="userTable">
        <tr>
          <td>1</td>
          <td>John Doe</td>
          <td>john@example.com</td>
          <td>Active</td>
        </tr>
        <tr>
          <td>2</td>
          <td>Jane Smith</td>
          <td>jane@example.com</td>
          <td>Inactive</td>
        </tr>
      </tbody>
    </table>

  </div>

  <script>
    // Example JS
    console.log("Admin Panel Loaded");

    // Dynamic users count example
    const userTable = document.querySelectorAll("#userTable tr");
    document.getElementById("users").innerText = userTable.length;
  </script>

</body>
</html>
