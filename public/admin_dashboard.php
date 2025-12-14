<?php
session_start();
require_once "../includes/auth.php";  // ensures admin login required
requireAdmin();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .topbar {
            background: #333;
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            max-width: 700px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 10px;
        }

        .btn-box {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        a.btn {
            padding: 14px;
            background: #ffd54f;
            border-radius: 8px;
            color: black;
            font-size: 18px;
            text-decoration: none;
            display: block;
        }

        a.btn:hover {
            background: #ffca28;
        }

        a.logout {
            background: #ff5252;
            color: white;
        }

        a.logout:hover {
            background: #ff1744;
        }
    </style>

</head>
<body>

<div class="topbar">
    <strong>Admin Dashboard</strong>
    <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
</div>

<div class="container">
    <h2>Welcome Admin, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>
    <p>Manage everything related to sports bookings easily.</p>

    <div class="btn-box">
        <a class="btn" href="admin_approvals.php">📋 Manage Booking Requests</a>
        <a class="btn logout" href="logout.php">🚪 Logout</a>
    </div>
</div>

</body>
</html>
