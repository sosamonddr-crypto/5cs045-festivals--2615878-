<?php
require 'connect.php';
$rows = $pdo->query('SELECT exam_festivals.*, exam_cities.city_name
    FROM exam_festivals
    JOIN exam_cities ON exam_festivals.city_id = exam_cities.city_id
    ORDER BY exam_festivals.festival_id')->fetchAll();
require 'header.php';
?>
<div class="cards">
    <?php foreach ($rows as $row): ?>
        <div class="card">
            <h3><?= htmlspecialchars($row['festival_name']) ?></h3>
            <p>Days: <?= htmlspecialchars($row['days']) ?></p>
            <p>City: <?= htmlspecialchars($row['city_name']) ?></p>
            <a href="edit.php?id=<?= (int) $row['festival_id'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $row['festival_id'] ?>">Delete</a>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>