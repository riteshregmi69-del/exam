<?php
$name = '';
$price = '';
$message = '';
$snacks = [];

try {
    require __DIR__ . '/Config.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $price = trim($_POST['price'] ?? '');

        if ($name === '' || strlen($name) > 100 ||
            !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price) || (float) $price <= 0) {
            $message = 'Enter a snack name and a valid positive price.';
        } else {
            $stmt = $conn->prepare('INSERT INTO snacks (name, price) VALUES (?, ?)');
            $stmt->execute([$name, $price]);
            header('Location: index.php?added=1');
            exit;
        }
    }

    if (isset($_GET['added'])) {
        $message = 'Snack added successfully.';
    }
    $snacks = $conn->query('SELECT name, price FROM snacks ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = 'Database unavailable. Please check the connection settings.';
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EXAM_SNACK</title>
</head>
<body>
    <h1>Snack Menu</h1>
    <?php if ($message !== ''): ?>
        <p role="status"><?= escape($message) ?></p>
    <?php endif; ?>
    <form action="index.php" method="post">
        <label for="name">Name</label>
        <input id="name" type="text" name="name" placeholder="Samosa" maxlength="100" value="<?= escape($name) ?>" required>
        <br>
        <label for="price">Price</label>
        <input id="price" type="number" name="price" placeholder="1.50" min="0.01" max="99999999.99" step="0.01" value="<?= escape($price) ?>" required>
        <br>
        <button type="submit">Add Snack</button>
    </form>
    <h2>Available Snacks</h2>
    <table border="1">
        <thead><tr><th>Name</th><th>Price</th></tr></thead>
        <tbody>
            <?php foreach ($snacks as $snack): ?>
                <tr><td><?= escape($snack['name']) ?></td><td><?= number_format((float) $snack['price'], 2) ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
