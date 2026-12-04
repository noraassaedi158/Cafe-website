<?php
require_once __DIR__ . "/db.php";

$sql = "SELECT slug, name, category, image, ingredients, steps
        FROM recipes
        ORDER BY FIELD(category, 'Coffee', 'Specials', 'Savory', 'Desserts'), id ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Could not load recipes: " . htmlspecialchars(mysqli_error($conn)));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Recipes - VELORA</title>

    <link rel="icon" href="cafe-images/Velora.png">
    <link rel="stylesheet" href="main.css">

    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        body {
            animation: fadeIn 0.5s ease-in;
        }

        body.leaving {
            opacity: 0;
            transition: opacity 0.5s;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url("cafe-images/Velora.png") center / 50% no-repeat;
            filter: blur(6px);
            opacity: 0.25;
            z-index: -1;
            pointer-events: none;
        }

        h1, h2 {
            text-align: center;
            color: #563B2C;
        }

        p a {
            color: #563B2C;
            font-weight: bold;
        }

        html {
            scroll-snap-type: y proximity;
            scroll-behavior: smooth;
        }

        /* Recipe cards */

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
            from {
                opacity: 0;
                translate: 0 40px;
            }

            to {
                opacity: 1;
                translate: 0 0;
            }
        }

        .recipe:hover {
            transform: scale(1.03);
        }

        .recipe:target {
            background-color: #F4EBE1;
            border-color: #563B2C;
        }

        .recipe img {
            width: 200px;
            height: 200px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 10px;
        }

        .recipe .info {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .recipe h2 {
            text-align: left;
        }

        .recipe h3 {
            color: #815C43;
        }

        .recipe ul,
        .recipe ol {
            padding-left: 24px;
        }

        .category-title {
            margin: 35px 0 10px;
            color: #815C43;
            text-align: center;
        }

        .empty-message {
            text-align: center;
            color: #563B2C;
        }

        /* Desktop */

        @media (min-width: 1024px) {
            .recipe img {
                width: 250px;
                height: 250px;
            }
        }

        /* Tablet */

        @media (min-width: 768px) and (max-width: 1023px) {
            .recipe {
                margin: 30px 40px;
            }
        }

        /* Phone */

        @media (max-width: 767px) {

            body {
                overflow-x: hidden;
            }

            body::before {
                background-size: 85%;
                opacity: 0.16;
            }

            h1 {
                font-size: 26px;
                margin: 20px 10px;
            }

            .category-title {
                font-size: 22px;
                margin: 30px 0 15px;
            }

            .recipe {
                display: flex;
                flex-direction: column;
                gap: 12px;
                width: calc(100% - 20px);
                max-width: 500px;
                margin: 20px auto;
                padding: 14px;
                border-radius: 10px;
            }

            .recipe:hover {
                transform: none;
            }

            .recipe img {
                width: 100%;
                height: auto;
                aspect-ratio: 16 / 11;
                flex-shrink: 0;
                object-fit: cover;
                border-radius: 10px;
            }

            .recipe .info {
                width: 100%;
            }

            .recipe h2 {
                text-align: center;
                font-size: 19px;
                margin: 8px 0 15px;
            }

            .recipe h3 {
                font-size: 16px;
                margin: 15px 0 7px;
            }

            .recipe ul,
            .recipe ol {
                padding-left: 22px;
                font-size: 14px;
                line-height: 1.6;
                margin-top: 5px;
            }

            .recipe li {
                margin-bottom: 5px;
            }

            p {
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        /* Very small phones */

        @media (max-width: 380px) {

            .recipe {
                width: calc(100% - 16px);
                padding: 11px;
            }

            .recipe img {
                aspect-ratio: 4 / 3;
            }

            .recipe h2 {
                font-size: 18px;
            }

            .recipe ul,
            .recipe ol {
                font-size: 13px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .recipe,
            body {
                animation: none;
            }

            html {
                scroll-behavior: auto;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="slideShow">
        <ul class="slide">
            <li id="slideOne">
                <img src="cafe-images/slideshow1.png" alt="VELORA cafe">
            </li>

            <li id="slideTwo">
                <img src="cafe-images/slideshow2.png" alt="VELORA cafe">
            </li>

            <li id="slideThree">
                <img src="cafe-images/slideshow3.png" alt="VELORA cafe">
            </li>

            <li id="slideFour">
                <img src="cafe-images/slideshow4.png" alt="VELORA cafe">
            </li>
        </ul>
    </div>

    <button style="background-color:#815C43;" class="i" type="button">
    <img
        src="cafe-images/Minimalist Hamburger Menu Icon.png"
        class="phone-burger"
        alt="Open navigation"
        width="20%"
    >
</button>
    <img
        src="cafe-images/Velora.png"
        height="200"
        width="250"
        class="logo"
        alt="VELORA logo"
    >

     <nav class="nav">
        <a href="home.html" class="page">Home</a>
        <a href="intro.html" class="page">Intro</a>
        <a href="menuItems.php" class="page">Menu Items</a>
        <a href="menu.php" class="page">Menu</a>
        <a href="Recipe.php" class="page">Recipe</a>
        <a href="about-us.html" class="page">About Us</a>
        <a href="rate-us.html" class="page">Rate Us</a>
        <a href="faq.html" class="page">FAQ</a>
    </nav>

</header>

<h1>Recipes</h1>

<?php

$currentCategory = "";

if (mysqli_num_rows($result) > 0):

    while ($recipe = mysqli_fetch_assoc($result)):

        if ($currentCategory !== $recipe["category"]):

            $currentCategory = $recipe["category"];

            $categoryTitle = ($currentCategory === "Desserts")
                ? "Sweets"
                : $currentCategory;
?>

    <h2 class="category-title">
        <?php echo h($categoryTitle); ?>
    </h2>

<?php
        endif;

        $ingredients = json_decode($recipe["ingredients"], true);
        $steps = json_decode($recipe["steps"], true);

        if (!is_array($ingredients)) {
            $ingredients = [];
        }

        if (!is_array($steps)) {
            $steps = [];
        }
?>

    <div class="recipe" id="<?php echo h($recipe["slug"]); ?>">

        <img
            src="cafe-images/<?php echo h($recipe["image"]); ?>"
            alt="<?php echo h($recipe["name"]); ?>"
            loading="lazy"
        >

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

    <p class="empty-message">
        No recipes are available yet.
    </p>

<?php endif; ?>

<p style="text-align:center;">
    <a href="about-us.html">Next: About Us</a>
</p>

<footer>
    <p>© 2026 VELORA · Umm Al-Qura University</p>
</footer>

<script>

    // Slideshow

    const images = document.querySelectorAll(".slide img");
    let currentIndex = 0;

    if (images.length > 0) {

        images[currentIndex].classList.add("active");

        function slidess() {

            images[currentIndex].classList.remove("active");

            currentIndex = (currentIndex + 1) % images.length;

            images[currentIndex].classList.add("active");
        }

        setInterval(slidess, 3000);
    }


    // Hamburger menu

    const burgerButton = document.querySelector(".i");
    const nav = document.querySelector(".nav");

    if (burgerButton && nav) {

        burgerButton.addEventListener("click", function () {

            const isActive = nav.classList.toggle("active");

            burgerButton.setAttribute("aria-expanded", isActive);
        });
    }


    // Navigate to the next page when scrolling past the bottom

    let canLeave = false;
    let startY = 0;
    let leaving = false;

    function atBottom() {

        return window.innerHeight + window.scrollY >=
            document.documentElement.scrollHeight - 2;
    }

    function goNext() {

        if (leaving) return;

        leaving = true;

        document.body.classList.add("leaving");

        setTimeout(function () {

            location.href = "about-us.html";

        }, 500);
    }

    window.addEventListener("scroll", function () {

        canLeave = false;

        if (atBottom()) {

            setTimeout(function () {

                canLeave = atBottom();

            }, 700);
        }
    });

    window.addEventListener("wheel", function (e) {

        if (canLeave && e.deltaY > 0) {
            goNext();
        }
    });

    window.addEventListener("touchstart", function (e) {

        startY = e.touches[0].clientY;

    });

    window.addEventListener("touchend", function (e) {

        if (canLeave && startY - e.changedTouches[0].clientY > 60) {

            goNext();
        }
    });

</script>

</body>
</html>
