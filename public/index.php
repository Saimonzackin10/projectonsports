<?php
require "../includes/db.php";
require "../includes/auth.php";

$stmt = $pdo->query("SELECT * FROM venues");
$venues = $stmt->fetchAll();
?>
<h1>Available Venues</h1>

<?php foreach($venues as $v): ?>
  <p>
    <strong><?= $v["name"] ?></strong><br>
    <?= $v["location"] ?><br>
    <a href="slots.php?venue_id=<?= $v["id"] ?>">View Slots</a>
  </p>
<?php endforeach; ?>
