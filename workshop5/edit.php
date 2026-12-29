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

$errors = [];

$title = $resource['title'];
$description = $resource['description'];
$alt = $resource['alt'];
$beginnerCourses = $resource['beginnerCourses'];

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
                'UPDATE LearningResources
                 SET title = :title,
                     description = :description,
                     image = COALESCE(:image, image),
                     alt = :alt,
                     beginnerCourses = :beginnerCourses
                 WHERE id = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt' => $alt,
                'beginnerCourses' => $beginnerCourses,
                'id' => $id
            ]);

            // Delete old image after successful update

            if ($imageFile !== null && !empty($resource['image'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Learning Resource</title>
    <link rel="stylesheet" href="ws.css">
</head>

<body>
    <header>
        <a href="logout.php">Logout</a>
    </header>

    <h1>Edit Learning Resource</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Title</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($title) ?>">
        <br><br>

        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
        <br><br>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">
        <br><br>

        <label for="alt">Alt Text</label>
        <input type="text" id="alt" name="alt"
               value="<?= htmlspecialchars($alt) ?>">
        <br><br>

        <label for="beginnerCourses">Beginner Courses</label>
        <input type="text" id="beginnerCourses" name="beginnerCourses"
               value="<?= htmlspecialchars($beginnerCourses) ?>">
        <br><br>

        <button type="submit">Save changes</button>

    </form>

    <p><a href="index.php">Back to Resources</a></p>

</body>
</html>
