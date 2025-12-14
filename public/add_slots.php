<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";

session_start();
requireAdmin(); // only admin can access

$message = "";
$error = "";

// Fetch all venues
try {
    $venues = $pdo->query("SELECT id, name FROM venues ORDER BY id ASC")
                  ->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error fetching venues: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $venue_id   = $_POST["venue_id"] ?? "";
    $slot_date  = $_POST["slot_date"] ?? "";
    $start_time = $_POST["start_time"] ?? "";
    $end_time   = $_POST["end_time"] ?? "";
    $capacity   = $_POST["capacity"] ?? "";

    if ($venue_id === "" || $slot_date === "" || $start_time === "" || $end_time === "" || $capacity === "") {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO slots (venue_id, slot_date, start_time, end_time, capacity)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$venue_id, $slot_date, $start_time, $end_time, $capacity]);

            $message = "Slot added successfully!";
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Slot</title>
    <style>
        body {
            background: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 450px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #43a047;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-left: 5px solid #28a745;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-left: 5px solid #dc3545;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #333;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Add Slot</h2>

    <?php if ($message): ?>
        <div class="success"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Venue:</label>
        <select name="venue_id" required>
            <option value="">-- Select Venue --</option>
            <?php foreach ($venues as $v): ?>
                <option value="<?= $v['id'] ?>"><?= $v['name'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Date:</label>
        <input type="date" name="slot_date" required>

        <label>Start Time:</label>
        <input type="time" name="start_time" required>

        <label>End Time:</label>
        <input type="time" name="end_time" required>

        <label>Capacity:</label>
        <input type="number" name="capacity" required min="1">

        <button type="submit">Add Slot</button>
    </form>

    <a class="back-link" href="admin_dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>
