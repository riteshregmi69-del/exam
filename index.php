<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);

    header('Location: index.php');
    exit;
}

$books = $conn->query('SELECT * FROM exam_books')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Books</h1>

    <form method="post">
        <label>Title: <input type="text" name="title" maxlength="100" required></label>
        <label>Pages: <input type="number" name="pages" required></label>
        <button type="submit">Add Book</button>
    </form>

    <div class="books">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>Book ID: <?= htmlspecialchars($book['bookID']) ?></p>
                <p>Title: <?= htmlspecialchars($book['title']) ?></p>
                <p>Pages: <?= htmlspecialchars($book['pages']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
