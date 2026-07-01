<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }

        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
        }

        .sidebar {
            width: 200px;
            height: 100vh;
            background: #34495e;
            position: fixed;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #1abc9c;
        }

        .content {
            margin-left: 210px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .logout {
            background: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>
        <strong>Network Simulation System</strong>
    </div>

    <div>
        Welcome, {{ $admin->admin_name }} |
        <a href="/admin/logout" class="logout">Logout</a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="/dashboard">Dashboard</a>
    <a href="/users/register">Register User</a>
    <a href="#">View Users</a>
    <a href="#">Transactions</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="card">
        <h3>Admin Information</h3>
        <p><strong>Name:</strong> {{ $admin->admin_name }}</p>
        <p><strong>Employee ID:</strong> {{ $admin->employee_id }}</p>
        <p><strong>Role:</strong> {{ $admin->role }}</p>
    </div>

    <div class="card">
        <h3>Quick Actions</h3>
        <a href="/users/register">➕ Register New User</a>
    </div>

    <div class="card">
        <h3>System Overview</h3>
        <p>✔ Manage Users</p>
        <p>✔ Simulate Transactions</p>
        <p>✔ Monitor Network Operations</p>
    </div>

</div>

</body>
</html>