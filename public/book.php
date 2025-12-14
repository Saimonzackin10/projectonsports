<?php
// public/book.php
require_once "../includes/db.php";
session_start();
header("Content-Type: application/json; charset=utf-8");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Not logged in. Please login and try again."
    ]);
    exit;
}

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Extract incoming data
$sport        = trim($data['sport'] ?? '');
$slot_date    = trim($data['date'] ?? '');
$start_time   = trim($data['time'] ?? '');
$players_count = intval($data['players'] ?? 1);
$user_id       = intval($_SESSION['user_id']);

// Basic validation
if (!$sport || !$slot_date || !$start_time || $players_count < 1) {
    echo json_encode(["success" => false, "message" => "Invalid input."]);
    exit;
}

try {
    // ---- Fetch matching slot (NO sport column used) ----
    $stmt = $pdo->prepare("
        SELECT s.*, v.name AS venue_name
        FROM slots s
        LEFT JOIN venues v ON s.venue_id = v.id
        WHERE s.slot_date = ? 
          AND (s.start_time = ? OR s.start_time LIKE ?)
        LIMIT 1
    ");
    $stmt->execute([$slot_date, $start_time, $start_time . "%"]);
    $slot = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$slot) {
        echo json_encode([
            "success" => false,
            "message" => "No available slot found for this date/time."
        ]);
        exit;
    }

    // Extract slot info
    $slot_id   = $slot["id"];
    $venue_id  = $slot["venue_id"] ?? null;
    $capacity  = intval($slot["capacity"] ?? 0);

    // ---- Check current booking count ----
    $countStmt = $pdo->prepare("
        SELECT COALESCE(SUM(players_count), 0) AS total
        FROM bookings
        WHERE slot_id = ? AND status <> 'rejected'
    ");
    $countStmt->execute([$slot_id]);
    $totalBooked = intval($countStmt->fetchColumn());

    if ($capacity > 0 && ($totalBooked + $players_count) > $capacity) {
        $left = max(0, $capacity - $totalBooked);
        echo json_encode([
            "success" => false,
            "message" => "Slot capacity exceeded. Only $left seats left."
        ]);
        exit;
    }

    // ---- Insert booking ----
    $insert = $pdo->prepare("
        INSERT INTO bookings (user_id, venue_id, slot_id, players_count, status, created_at)
        VALUES (?, ?, ?, ?, 'pending', NOW())
    ");
    $insert->execute([$user_id, $venue_id, $slot_id, $players_count]);

    echo json_encode([
        "success" => true,
        "message" => "Booking created successfully.",
        "booking_id" => $pdo->lastInsertId(),
        "status" => "pending"
    ]);
    exit;

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Server error: " . $e->getMessage()
    ]);
    exit;
}
