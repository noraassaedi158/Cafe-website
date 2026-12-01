<?php
require_once __DIR__ . "/db.php";

$sql = "SELECT slug, name, category, image, ingredients, steps FROM recipes ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Could not load recipes: " . htmlspecialchars(mysqli_error($conn)));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recipes - VELORA</title>
    <link rel="icon" href="cafe-images/Velora.png">
    <link rel="stylesheet" href="main.css">
    <style>
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        body { animation: fadeIn 0.5s ease-in; }
        body.leaving { opacity: 0; transition: opacity 0.5s; }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url("cafe-images/Velora.png") center / 50% no-repeat;
            filter: blur(6px);
            opacity: 0.25;
            z-index: -1;
        }
        h1, h2 { text-align: center; color: #563B2C; }
        p a { color: #563B2C; font-weight: bold; }
        html { scroll-snap-type: y proximity; }
        .recipe {
            display: flex;
            gap: 20px;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #FDF8F2;
            color: #563B2C;
            border: 2px solid #815C43;
            border-radius: 10px;
            scroll-snap-align: center;
            transition: transform 0.4s ease;
            animation: reveal linear both;
            animation-timeline: view();
            animation-range: entry 0% cover 30%;
        }
        @keyframes reveal {
            from { opacity: 0; translate: 0 40px; }
            to { opacity: 1; translate: 0 0; }
        }
        .recipe:hover { transform: scale(1.03); }
        .recipe:target { background-color: #F4EBE1; }
        .recipe img {
            width: 200px;
            height: 200px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 10px;
        }
        .recipe .info { flex: 1; min-width: 0; }
        .recipe h2 { text-align: left; }
        .recipe h3 { color: #815C43; }
        .recipe ul, .recipe ol { padding-left: 24px; }
        .category-title { margin: 35px 0 10px; color: #815C43; text-align: center; }
        .empty-message { text-align: center; color: #563B2C; }
        @media (min-width: 1024px) {
            .recipe img { width: 250px; height: 250px; }
        }
        @media (min-width: 768px) and (max-width: 1023px) {
            .recipe { margin: 30px 40px; }
        }
        @media (max-width: 767px) {
            .recipe { flex-direction: column; margin: 30px 15px; }
            .recipe img { width: 100%; height: 220px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="slideShow">
            <ul class="slide">
                <li id="slideOne"><img src="cafe-images/slideshow1.png" alt=""></li>
                <li id="slideTwo"><img src="cafe-images/slideshow2.png" alt=""></li>
                <li id="slideThree"><img src="cafe-images/slideshow3.png" alt=""></li>
                <li id="slideFour"><img src="cafe-images/slideshow4.png" alt=""></li>
            </ul>
        </div>
        <button style="background-color: #815C43;" class="i" type="button">
            <img src="cafe-images/Minimalist Hamburger Menu Icon.png" class="phone-burger" height="20%" width="20%" alt="Menu">
        </button>
        <img src="cafe-images/Velora.png" height="200" width="250" class="logo" alt="VELORA logo">
        <nav class="nav">
            <a href="home.php" class="page">Home</a>
            <a href="intro.php" class="page">intro</a>
            <a href="menuItems.php" class="page">Menu Items</a>
            <a href="menu.php" class="page">Menu</a>
            <a href="Recipe.php" class="page">Recipe</a>
            <a href="about-us.php" class="page">About Us</a>
            <a href="rate-us.php" class="page">Rate Us</a>
            <a href="faq.php" class="page">FAQ</a>
        </nav>
    </header>

    <h1>Recipes</h1>

    <?php
    $currentCategory = "";
    if (mysqli_num_rows($result) > 0):
        while ($recipe = mysqli_fetch_assoc($result)):
            if ($currentCategory !== $recipe["category"]):
                $currentCategory = $recipe["category"];
    ?>
                <h2 class="category-title"><?php echo h($currentCategory); ?></h2>
    <?php
            endif;
            $ingredients = json_decode($recipe["ingredients"], true);
            $steps = json_decode($recipe["steps"], true);
            if (!is_array($ingredients)) $ingredients = [];
            if (!is_array($steps)) $steps = [];
    ?>
        <div class="recipe" id="<?php echo h($recipe["slug"]); ?>">
            <img src="cafe-images/<?php echo h($recipe["image"]); ?>" alt="<?php echo h($recipe["name"]); ?>">
            <div class="info">
                <h2><?php echo h($recipe["name"]); ?></h2>
                <h3>Ingredients</h3>
                <ul>
                    <?php foreach ($ingredients as $ingredient): ?>
                        <li><?php echo h($ingredient); ?></li>
                    <?php endforeach; ?>
                </ul>
                <h3>Steps</h3>
                <ol>
                    <?php foreach ($steps as $step): ?>
                        <li><?php echo h($step); ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    <?php
        endwhile;
    else:
    ?>
        <p class="empty-message">No recipes are available yet.</p>
    <?php endif; ?>
