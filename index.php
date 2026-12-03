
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

</body>
</html>
