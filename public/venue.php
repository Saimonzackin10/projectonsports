<?php
require_once "../includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $location = trim($_POST["location"]);
    $description = trim($_POST["description"]);

    $stmt = $pdo->prepare("INSERT INTO venues(name, location, description) VALUES (?, ?, ?)");
    $stmt->execute([$name, $location, $description]);

    $message = "Venue added successfully!";
}
?>

<h2>Add Venue</h2>

<?php if ($message): ?>
<p style="color: green;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Location:</label>
    <input type="text" name="location" required><br>

    <label>Description:</label>
    <textarea name="description"></textarea><br>

    <button type="submit">Add Venue</button>
</form>
