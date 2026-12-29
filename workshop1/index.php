<<<<<<< HEAD

<?php
require_once __DIR__ . "/functions.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php
        echo "<h2>Exercise 1:</h2>";

        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        foreach ($categories as $category) {
            echo $category . "<br>";
        }

        echo "<br>";

        echo "<h2>Exercise 2:</h2>";

        $product = ["name" => "Wireless Mouse", "price" => 850, "stock" => 12];

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Product Price: " . $product["price"] . "<br>";
        echo "Product Stock: " . $product["stock"] . "<br><br>";

        echo "<h2>Exercise 3:</h2>";

        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"PC", "category"=>"Accessories", "price"=>4000, "stock"=>10],
            ["id"=>104, "name"=>"Keyboard", "category"=>"Accessories", "price"=>300, "stock"=>8],
            ["id"=>105, "name"=>"CPU", "category"=>"Accessories", "price"=>3500, "stock"=>18]
        ];

        foreach ($products as $product) {
            echo "ID: " . $product["id"] . "<br>";
            echo "Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br><br>";
        }

        echo "<h2>Exercise 5:</h2>";

        $result = array_filter($products, function($product) {
            return $product["price"] > 500;
        });

        foreach ($result as $product) {
            echo "Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br><br>";
        }

        echo "<h2>Exercise 6:</h2>";

        $result = array_filter($products, function($product) {
            return $product["stock"] < 10;
        });

        foreach ($result as $product) {
            echo "Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br><br>";
        }

        echo "<h2>Exercise 7:</h2>";

        $names = array_map(function($product) {
            return $product["name"];
        }, $products);

        foreach ($names as $name) {
            echo $name . "<br>";
        }

        echo "<br>";

        echo "<h2>Exercise 8:</h2>";

        $news = array_map(function($product) {
            return $product["name"] . " : Rs. " . $product["price"];
        }, $products);

        foreach ($news as $new) {
            echo $new . "<br>";
        }

        echo "<br>";

        echo "<h2>Exercise 9:</h2>";

        $total = array_reduce($products, function($sum, $product) {
            return $sum + ($product["price"] * $product["stock"]);
        }, 0);

        echo "Total: Rs. " . $total;
        echo "<br><br>";

        echo "<h2>Exercise 10:</h2>";

        $total_s = array_reduce($products, function($sum, $product) {
            return $sum + ($product["stock"] > 0 ? 1 : 0);
        }, 0);

        echo "Product in stock: " . $total_s;
        echo "<br><br>";

        echo "<h2>Exercise 11:</h2>";

        $reversed = array_reverse($products);

        foreach ($reversed as $product) {
            echo $product["name"] . "<br>";
        }

        echo "<br><br>";

        echo "<h2>Exercise 12:</h2>";

        foreach ($products as $product) {
            echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
        }

        echo "<br><br>";

        echo "<h2>Exercise 13:</h2>";

        $result = getProductsUnderPrice($products, 1000);

        foreach ($result as $product) {
            echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
        }
    ?>
=======
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="ws.css">
    <title>Full Stack</title>
</head>

<body>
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
                <img src="LearnIT.jpg" class="hero-img">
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
                    <article class="card">
                        <img src="HTML.jpg" class="img">
                        <h3>HTML</h3>
                        <p>Learn how to structure webpages using HTML elements and semantic tags.</p>
                        <p class="btn">Learn HTML</p>
                    </article>


                    <article class="card">
                        <img src="css.jpg" class="img">
                        <h3>CSS</h3>
                        <p>Learn how to style webpages using colors, layouts, fonts and responsive design.</p>
                        <p class="btn">Learn CSS</p>
                    </article>


                    <article class="card">
                        <img src="java.jpg" class="img">
                        <h3>JavaScript</h3>
                        <p>Learn how to make webpages interactive using JavaScript programming.</p>
                        <p class="btn">Learn Javascript</p>
                    </article>


                    <article class="card">
                        <img src="Python.jpg" class="img">
                        <h3>Python</h3>
                        <p>Learn Python basics, variables, loops and programming concepts.</p>
                        <p class="btn">Learn Python</p>
                    </article>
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
                        <video controls width="100%"><source src="Vid.mp4" type="video/mp4"> Your browser does not support video.
                        </video>
                        <figcaption>Watch a video tutorial to improve your web development knowledge.</figcaption>
                    </figure>


                    <h2>Audio Learning</h2>
                    <p>Listen to an audio learning resource.</p>
                    <audio controls><source src="audio.mp3" type="audio/mpeg"> Your browser does not support audio.</audio>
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
                        <a href="https://developer.mozilla.org/"
                           target="_blank">MDN Web Docs</a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/"
                           target="_blank">W3Schools</a>
                    </li>

                    <li>
                        <a href="https://www.freecodecamp.org/"
                           target="_blank">freeCodeCamp</a>
                    </li>
                </ul>

            </aside>

        </section>

    </main>

    <footer>
        <p>Learning today, building tomorrow.</p>
        <p>2026 Full Stack Learning Hub</p>
    </footer>
>>>>>>> afad7ef47ea3d0e2a0088c38a6e6844cb47e9794

</body>
</html>
