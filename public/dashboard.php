<?php
// public/sports_booking/dashboard.php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once "../includes/auth.php";
require_once "../includes/db.php"; // provides $pdo

requireLogin(); // ensure user logged in

$userId = $_SESSION['user_id'];
$userName = $_SESSION['name'];
$userEmail = $_SESSION['email'] ?? "Not provided";

// ---- FETCH NOTIFICATIONS CORRECTLY ----
$notifStmt = $pdo->prepare("
    SELECT notification, created_at 
    FROM bookings 
    WHERE user_id = ? 
      AND notification IS NOT NULL 
    ORDER BY created_at DESC
");
$notifStmt->execute([$userId]);
$notifs = $notifStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Dashboard</title>

    <style>
        .dashboard-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 25px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            text-align: center;
        }
        .notif-box {
            margin-top: 25px;
            padding: 15px;
            background: #f6f6f6;
            border-radius: 10px;
            text-align: left;
        }
        .notif-item {
            background: white;
            padding: 12px;
            margin-bottom: 12px;
            border-left: 5px solid #ffd54f;
            border-radius: 7px;
        }
        button {
            padding: 10px 18px;
            border: none;
            background: #ff5252;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #ff1744;
        }
    </style>
</head>

<body>
<div class="dashboard-container">
    <h2>Welcome, <?= htmlspecialchars($userName) ?>!</h2>
    <p>Email: <?= htmlspecialchars($userEmail) ?></p>

    <h3>Your Notifications</h3>
    <div class="notif-box">
        <?php if (empty($notifs)): ?>
            <p>No notifications yet.</p>
        <?php else: ?>
            <?php foreach ($notifs as $n): ?>
                <div class="notif-item">
                    <?= htmlspecialchars($n['notification']) ?><br>
                    <small style="color:#555;">
                        <?= htmlspecialchars($n['created_at']) ?>
                    </small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <br>
    <button onclick="window.location.href='logout.php'">Logout</button>
</div>
</body>
</html>