<?php
$parents = $pdo->query('SELECT * FROM exam_cities ORDER BY name')->fetchAll();
?>
<p><?= htmlspecialchars($error) ?></p>
<form method="post">
    <label>Festival</label>
    <input type="text" name="festivals" value="<?= htmlspecialchars($festivals) ?>">
    <label>Day</label>
    <input type="number" name="day" value="<?= htmlspecialchars($day) ?>">
    <label>City</label>
    <select name="parent_id">
        <?php foreach ($parents as $p): ?>
            <option value="<?= (int) $p['id'] ?>" <?= $p['id'] == $parent ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Save</button>
</form>