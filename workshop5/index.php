<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="ws.css">
    <title>Full Stack</title>
</head>

<body>
<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.beginnerCourses = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM LearningResources m';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.id, m.title, m.description, m.image, m.alt, m.beginnerCourses'
     . $fromSql . $whereSql
     . ' ORDER BY m.id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();
?>

<header class="header">
    <nav class="nav">
        <h1 class="logo">LearnIT</h1>

        <ul class="navbar">
            <li><a href="#resources">Resources</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#modules">Modules</a></li>
            <li><a href="#tutorials">Tutorials</a></li>
            <li><a href="add.php">Add Learning Resource</a></li>
        </ul>
    </nav>
</header>

<main>

    <section class="hero">
        <figure>
            <img src="audio, img/LearnIT.jpg" class="hero-img" alt="hero">
        </figure>

        <div class="hero-text">
            <p>WELCOME TO THE LearnIT</p>
            <h1>Learn. Build. Grow.</h1>
            <p>Explore programming resources, learn new skills and build your knowledge in web development.</p>
            <a href="#resources" class="btn">Explore Resources</a>
        </div>
    </section>

    <section id="resources" class="resources">

        <div class="main-content">

            <h2>Learning Resources</h2>
            <p>Explore different topics in web development.</p>

            <form method="get" action="index.php">

                <input type="search" name="q"
                       placeholder="Search resources"
                       value="<?= htmlspecialchars($search) ?>">

                <select name="filter">
                    <option value="">All Levels</option>

                    <option value="Beginner"
                        <?= $filter === 'Beginner' ? 'selected' : '' ?>>
                        Beginner
                    </option>

                    <option value="Intermediate"
                        <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
                        Intermediate
                    </option>
                </select>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <div class="resource-grid">

                <?php if (!$resources): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($resources as $resource): ?>

                    <article class="card">

                        <img src="<?= htmlspecialchars(
                            (strpos($resource['image'], '/') === false && strpos($resource['image'], '\\') === false)
                                ? 'uploads/' . $resource['image']
                                : $resource['image'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="img"
                        alt="<?= htmlspecialchars($resource['alt'], ENT_QUOTES, 'UTF-8') ?>">

                        <h3><?= htmlspecialchars($resource["title"], ENT_QUOTES, 'UTF-8') ?></h3>

                        <p><?= htmlspecialchars($resource["description"], ENT_QUOTES, 'UTF-8') ?></p>

                        <p class="btn">Learn <?= htmlspecialchars($resource["title"], ENT_QUOTES, 'UTF-8') ?></p>

                        <a href="edit.php?id=<?= (int)$resource['id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int)$resource['id'] ?>">Delete</a>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php
            for ($i = 1; $i <= $totalPages; $i++) {

                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);

                echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
            }
            ?>

            <section class="modules">
                <h2>Study Modules</h2>

                <ul>
                    <li>Introduction to Web Development</li>
                    <li>HTML Structure and Elements</li>
                    <li>CSS Styling and Layout</li>
                    <li>Flexbox and CSS Grid</li>
                    <li>Responsive Web Design</li>
                </ul>
            </section>

            <section id="tutorials" class="tutorials">

                <h2>Video Tutorial</h2>

                <figure>
                    <video controls width="100%">
                        <source src="audio, img/Vid.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>

                    <figcaption>Watch a video tutorial to improve your web development knowledge.</figcaption>
                </figure>

                <h2>Audio Learning</h2>
                <p>Listen to an audio learning resource.</p>

                <audio controls>
                    <source src="audio, img/audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>

            </section>

        </div>

        <aside class="sidebar">

            <h2>Study Tips</h2>

            <ul>
                <li>Practice coding every day.</li>
                <li>Take notes while learning.</li>
                <li>Build small projects.</li>
                <li>Review what you learned.</li>
            </ul>

            <h3>Announcements</h3>
            <p>New web development learning materials are available this week.</p>

            <h3>Useful Websites</h3>

            <ul>
                <li>
                    <a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a>
                </li>

                <li>
                    <a href="https://www.w3schools.com/" target="_blank">W3Schools</a>
                </li>

                <li>
                    <a href="https://www.freecodecamp.org/" target="_blank">freeCodeCamp</a>
                </li>
            </ul>

        </aside>

    </section>

</main>

<footer>
    <p>Learning today, building tomorrow.</p>
    <p>2026 Full Stack Learning Hub</p>
</footer>

</body>
</html>
```