<?php
require 'auth_check.php'; // sends logged out users to login
require __DIR__ . '/connect.php';
require 'blade.php';

$errors = [];

$title = '';
$description = '';
$alt = '';
$beginnerCourses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $beginnerCourses = trim($_POST['beginnerCourses'] ?? '');

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($beginnerCourses === '' || mb_strlen($beginnerCourses) > 255) {
        $errors[] = 'Beginner Courses is required and must fit the column.';
    }

    if (mb_strlen($alt) > 255) {
        $errors[] = 'Alt text is too long.';
    }

    // Secure image upload

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO LearningResources
                (title, description, image, alt, beginnerCourses)
                VALUES (:title, :description, :image, :alt, :beginnerCourses)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt' => $alt,
                'beginnerCourses' => $beginnerCourses
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

echo $blade->run('add', [
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'alt' => $alt,
    'beginnerCourses' => $beginnerCourses,
]);
