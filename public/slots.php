<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";

session_start();

// Redirect if user is not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Fetch all slots
$stmt = $pdo->query("
    SELECT id, venue_id, slot_date, start_time, end_time, capacity
    FROM slots
    ORDER BY slot_date, start_time
");
$slots = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Available Slots</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Venue ID</th>
        <th>Date</th>
        <th>Start</th>
        <th>End</th>
        <th>Capacity</th>
        <th>Action</th>
    </tr>

    <?php foreach ($slots as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s["venue_id"]) ?></td>
            <td><?= htmlspecialchars($s["slot_date"]) ?></td>
            <td><?= htmlspecialchars($s["start_time"]) ?></td>
            <td><?= htmlspecialchars($s["end_time"]) ?></td>
            <td><?= htmlspecialchars($s["capacity"]) ?></td>
            <td>
                <a href="book.php?slot_id=<?= $s["id"] ?>">Book</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
