<?php
session_start();
require_once "../includes/auth.php";
requireAdmin();
require_once "../db_connection.php";

if (!isset($_GET["id"]) || !isset($_GET["status"])) {
    die("Invalid request");
}

$booking_id = $_GET["id"];
$status = $_GET["status"];

// 1. Update booking status
$stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $booking_id);
$stmt->execute();

// 2. Get user id of booking owner
$stmt2 = $conn->prepare("SELECT user_id FROM bookings WHERE id = ?");
$stmt2->bind_param("i", $booking_id);
$stmt2->execute();
$stmt2->bind_result($user_id);
$stmt2->fetch();
$stmt2->close();

// 3. Insert notification
$msg = ($status === "accepted") ? "Your booking was ACCEPTED!" : "Your booking was REJECTED!";
$stmt3 = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
$stmt3->bind_param("is", $user_id, $msg);
$stmt3->execute();

header("Location: admin_approvals.php?updated=1");
exit;
?>
