<?php
$message = '';
$snacks = [];

try {
    require 'Config.php';

    // Save the snack when the form is submitted.
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name']);
        $price = $_POST['price'];

        if ($name != '' && is_numeric($price) && $price > 0 && $price <= 99999999.99 && strlen($name) <= 100) {
            $sql = "INSERT INTO snacks (name, price) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$name, $price]);

            header('Location: index.php?added=1');
            exit;
        }

        $message = 'Please enter a valid name and price.';
    }

    if (isset($_GET['added'])) {
        $message = 'Snack added successfully!';
    }

    // Get all snacks from the database.
    $stmt = $conn->query("SELECT * FROM snacks ORDER BY id DESC");
    $snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = 'Could not connect to the database.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Snack Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Snack Menu</h1>
    </header>

    <main>
        <section>
            <h2>Add a Snack</h2>

            <?php if ($message != '') { ?>
                <p class="message"><?= htmlspecialchars($message) ?></p>
            <?php } ?>

            <form action="index.php" method="post">
                <label for="name">Snack Name</label>
                <input type="text" id="name" name="name" placeholder="Samosa" maxlength="100" required>

                <label for="price">Price</label>
                <input type="number" id="price" name="price" placeholder="1.50" min="0.01" max="99999999.99" step="0.01" required>

                <button type="submit">Add Snack</button>
            </form>
        </section>

        <section>
            <h2>Available Snacks</h2>
            <table>
                <tr>
                    <th>Snack Name</th>
                    <th>Price</th>
                </tr>

                <?php foreach ($snacks as $snack) { ?>
                    <tr>
                        <td><?= htmlspecialchars($snack['name']) ?></td>
                        <td><?= number_format($snack['price'], 2) ?></td>
                    </tr>
                <?php } ?>

                <?php if (empty($snacks)) { ?>
                    <tr>
                        <td colspan="2">No snacks to display.</td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
