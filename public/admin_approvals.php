<?php
// public/admin_approvals.php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once "../includes/db.php";    // provides $pdo (PDO)
require_once "../includes/auth.php";  // provides requireAdmin()

requireAdmin(); // ensure admin only

// Handle approve / reject action
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = ($_GET['action'] === 'approve') ? 'accepted' : 'rejected';

    $msg = ($action === 'accepted')
        ? "Your booking #$id has been accepted."
        : "Your booking #$id has been rejected.";

    $update = $pdo->prepare("UPDATE bookings SET status=?, notification=? WHERE id=?");
    $update->execute([$action, $msg, $id]);

    header("Location: admin_approvals.php");
    exit;
}

// Fetch bookings
$stmt = $pdo->query("
    SELECT b.id, u.name AS user_name, v.name AS venue_name,
           s.slot_date, s.start_time, s.end_time,
           b.players_count, b.status
    FROM bookings b
    LEFT JOIN users u ON b.user_id = u.id
    LEFT JOIN slots s ON b.slot_id = s.id
    LEFT JOIN venues v ON b.venue_id = v.id
    ORDER BY b.id DESC
");
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Admin Approvals</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            background: #ffd54f;
            padding: 20px 0;
            margin: 0;
            color: #333;
            border-bottom: 3px solid #f0c430;
        }

        .container {
            width: 95%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: #333;
            color: white;
            padding: 12px;
            font-size: 15px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            background: #fafafa;
        }

        tr:hover td {
            background: #f1f1f1;
        }

        a.btn {
            padding: 7px 12px;
            background: #ffd54f;
            color: black;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.2s;
        }

        a.btn:hover {
            background: #ffca28;
        }

        a.reject {
            background: #ff5252;
            color: white;
        }

        a.reject:hover {
            background: #ff1744;
        }

        .top-links {
            text-align: center;
            margin-top: 15px;
        }

        .top-links a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 10px 14px;
            border-radius: 6px;
            background: #e0e0e0;
            transition: 0.2s;
        }

        .top-links a:hover {
            background: #bdbdbd;
        }
    </style>
</head>

<body>

<h2>Admin Booking Approvals</h2>

<div class="top-links">
    <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">
    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Venue</th>
            <th>Date</th>
            <th>Time</th>
            <th>Players</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['user_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($b['venue_name'] ?? '—') ?></td>
            <td><?= $b['slot_date'] ?? '—' ?></td>
            <td><?= ($b['start_time'] ?? '') . ' - ' . ($b['end_time'] ?? '') ?></td>
            <td><?= $b['players_count'] ?></td>
            <td><?= ucfirst($b['status']) ?></td>

            <td>
                <?php if ($b['status'] === 'pending'): ?>
                    <a class="btn" href="admin_approvals.php?action=approve&id=<?= $b['id'] ?>">Approve</a>
                    &nbsp;
                    <a class="btn reject" href="admin_approvals.php?action=reject&id=<?= $b['id'] ?>">Reject</a>
                <?php else: ?>
                    <span style="color:#666;">No action</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>
