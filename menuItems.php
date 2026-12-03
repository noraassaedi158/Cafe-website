<?php
// menuItems.php
require_once __DIR__ . "/db.php";

$categories = [
    "Coffee" => [
        "title" => "Coffees",
        "image" => "coffee-item.jpg",
        "tagline" => "Enjoy our coffee",
        "anchor" => "coffees"
    ],
    "Specials" => [
        "title" => "Today's Specials",
        "image" => "Todays-special.jpg",
        "tagline" => "Fun little surprises only found in our little corner",
        "anchor" => "specials"
    ],
    "Savory" => [
        "title" => "Savory",
        "image" => "Savory-items.jpeg",
        "tagline" => "Our Chicken Pesto Panini is to die for",
        "anchor" => "savorys"
    ],
    "Desserts" => [
        "title" => "Desserts",
        "image" => "sweets-item.jpg",
        "tagline" => "You deserve a little treat",
        "anchor" => "desserts"
    ]
];

$itemsByCategory = [];
$sql = "SELECT name, category FROM menu_items ORDER BY id";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($item = mysqli_fetch_assoc($result)) {
        $itemsByCategory[$item["category"]][] = $item["name"];
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Velora Cafe - Menu Items</title>
    <link rel="stylesheet" href="main.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="cafe-images/Velora.png">
    <style>
        .title-menu { color:#563B2C; text-align:center; }
        #menu-items {
            grid-template-columns:1fr 1fr; display:grid; gap:5px;
            background-color:#815C43; padding:7px; margin:10px;
            border-color:#815C43; border-radius:10px;
        }
        .item-front {
            background-color:#c4a380; text-align:center; border:3px solid #563B2C;
            color:#563B2C; padding:30px; border-radius:10px; font-weight:bold;
            backface-visibility:hidden; position:relative;
            -webkit-backface-visibility:hidden;
        }
        .item-footer { background-color:#815C43; font-weight:bold; color:#a58a6c; }
        .item-link:link { color:#E9D8C4; }
        .image-item { border-radius:10px; }
        .item-back {
            background-color:#412a12; color:#c4a380; font-weight:bolder;
            text-align:center; justify-content:center; align-items:center;
            padding:30px; border-radius:10px; backface-visibility:hidden;
            position:absolute; transform:rotateY(180deg); inset:0;
            -webkit-backface-visibility:hidden; overflow-y:auto;
        }
        .food { perspective:1000px; }
        .inner.active { transform:rotateY(180deg); }
        .inner { position:relative; transform-style:preserve-3d; transition:transform .8s ease; cursor:pointer; }
        .item-back ul { display:inline-block; text-align:left; }
        @media(max-width:767px) {
            #menu-items { grid-template-columns:1fr 1fr; }
            .item-desc { display:none; }
            .menu-item,.item-link { font-size:15px; }
            .item-front,.item-back { padding:14px; }
        }
        @media(min-width:768px) {
            .item:hover { transform:scale(1.019); background-color:#a58a6c; color:#3a271d; transition:transform .5s ease; border:3px solid #563B2C; }
            .item-footer:hover { transform:scale(1.09); background-color:#815C43; color:#251a13; transition:transform .5s ease; }
            .title-menu:hover { transform:scale(1.1); color:#3a271d; transition:transform .5s ease; }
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
    <button style="background-color:#815C43;" class="i" type="button">
        <img src="cafe-images/Minimalist Hamburger Menu Icon.png" class="phone-burger" alt="Open navigation" width="20%">
    </button>
    <img src="cafe-images/Velora.png" height="200" width="250" class="logo" alt="Velora">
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

<br><br>
<h2 class="title-menu">Menu Items</h2>
<h3 class="title-menu">(click each card for more info)</h3>

<div id="menu-items">
<?php foreach ($categories as $categoryName => $details): ?>
    <div class="food">
        <div class="inner">
            <div class="item-front">
                <img src="cafe-images/<?= h($details["image"]) ?>" height="80%" width="80%"
                     class="image-item" alt="<?= h($details["title"]) ?>">
                <div class="card">
                    <h3 class="menu-item"><?= h($details["title"]) ?></h3>
                    <p class="item-desc"><?= h($details["tagline"]) ?></p>
                    <footer class="item-footer">
                        <a href="menu.php#<?= h($details["anchor"]) ?>" class="item-link">View</a>
                    </footer>
                </div>
            </div>
            <div class="item-back">
                <p>We have</p>
                <ul>
                    <?php if (!empty($itemsByCategory[$categoryName])): ?>
                        <?php foreach ($itemsByCategory[$categoryName] as $productName): ?>
                            <li><?= h($productName) ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>New items coming soon!</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<p><a href="menu.php">Next: Menu</a></p>
<footer><p>© 2026 Velora cafe · Umm Al-Qura University</p></footer>

<script>
   // Scroll to next page when reaching the bottom
let canLeave = false;
let startY = 0;

function atBottom() {
    return window.innerHeight + window.scrollY >=
        document.documentElement.scrollHeight - 2;
}

function goNext() {
    document.body.classList.add("leaving");
    setTimeout(function () {
        location.href = "menu.php";
    }, 500);
}

window.onscroll = function () {
    canLeave = false;

    if (atBottom()) {
        setTimeout(function () {
            canLeave = atBottom();
        }, 700);
    }
};

window.onload = window.onscroll;

window.onwheel = function (e) {
    if (canLeave && e.deltaY > 0) goNext();
};

window.ontouchstart = function (e) {
    startY = e.touches[0].clientY;
};

window.ontouchend = function (e) {
    if (canLeave && startY - e.changedTouches[0].clientY > 60) {
        goNext();
    }
};
    const images = document.querySelectorAll(".slide img");
    let currentIndex = 0;
    if (images.length) {
        images[currentIndex].classList.add("active");
        function slidess() {
            images[currentIndex].classList.remove("active");
            currentIndex = (currentIndex + 1) % images.length;
            images[currentIndex].classList.add("active");
        }
        setInterval(slidess, 3000);
    }

    document.querySelectorAll(".inner").forEach(card => {
        card.addEventListener("click", function(event) {
            if (event.target.closest("a")) return;
            card.classList.toggle("active");
        });
    });

    const burger = document.querySelector(".phone-burger");
    const nav = document.querySelector(".nav");
    if (burger && nav) {
        burger.addEventListener("click", () => nav.classList.toggle("active"));
    }
</script>
</body>
</html>
