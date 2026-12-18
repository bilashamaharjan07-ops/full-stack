<?php

require 'auth_check.php';
require_once 'connect.php';



$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die('Invalid resource ID.');
}

$stmt = $pdo->prepare(
    'SELECT * FROM LearningResources WHERE id = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    die('Resource not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM LearningResources WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        // Delete uploaded image

        if (!empty($resource['image'])) {

            $path = __DIR__ . '/uploads/'
                . basename($resource['image']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        die('The resource could not be deleted.');
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Learning Resource</title>
    <link rel="stylesheet" href="ws.css">
</head>

<body>
    <header>
        <a href="logout.php">Logout</a>
    </header>

    <h1>Delete Learning Resource</h1>

    <p>Are you sure you want to delete this resource?</p>

    <h3><?= htmlspecialchars($resource['title']) ?></h3>

    <form method="post">
        <button type="submit">Confirm Delete</button>
    </form>

    <p><a href="index.php">Cancel</a></p>

</body>
</html>
