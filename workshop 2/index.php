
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
require_once 'info.php';
require_once 'function.php';
?>

<header class="header">
    <nav class="nav">
        <h1 class="logo">LearnIT</h1>

        <ul class="navbar">
            <li><a href="#resources">Resources</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#modules">Modules</a></li>
            <li><a href="#tutorials">Tutorials</a></li>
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

            <div class="resource-grid">

                <?php foreach ($resources as $resource): ?>

                    <article class="card">

                        <img src="<?= $resource["image"] ?>" class="img" alt="<?= $resource["alt"] ?>">

                        <h3><?= $resource["title"] ?></h3>

                        <p><?= $resource["description"] ?></p>

                        <p class="btn">Learn <?= $resource["title"] ?></p>

                    </article>

                <?php endforeach; ?>

            </div>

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
