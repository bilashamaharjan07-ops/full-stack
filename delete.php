<?php

require 'auth_check.php';
require_once 'connect.php';
require 'blade.php';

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

echo $blade->run('delete', [
    'resource' => $resource,
]);
