<?php
// menu.php
require_once __DIR__ . "/db.php";

$categories = [
    "Coffee" => ["title" => "Coffee", "anchor" => "coffees", "hasSizes" => true],
    "Specials" => ["title" => "Valores specials", "anchor" => "specials", "hasSizes" => true],
    "Savory" => ["title" => "Savory", "anchor" => "savorys", "hasSizes" => false],
    "Desserts" => ["title" => "Desserts", "anchor" => "desserts", "hasSizes" => false]
];

$itemsByCategory = [];
$sql = "SELECT id, name, category, description, image, price, price_medium, price_large
        FROM menu_items ORDER BY id";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($item = mysqli_fetch_assoc($result)) {
        $itemsByCategory[$item["category"]][] = $item;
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
    <title>Menu - VELORA</title>
    <link rel="stylesheet" href="main.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="cafe-images/Velora.png">
    <style>
        td {
            border-color:#815C43; border-collapse:collapse; color:#815C43;
            font-weight:bold; border-radius:20px; border:3px solid;
            font-size:1.5em;
        }
        p { color:#563B2C; font-weight:bolder; align-items:center; font-size:1.5em; }
        table { width:auto; margin:auto; text-align:center; }
        th {
            width:10%; height:10%; border:3px solid #815C43;
            border-collapse:collapse; color:#563B2C; font-weight:bold;
            border-radius:10px; font-size:1.5em;
        }
        .price { font-size:1.5em; }
        @media(max-width:767px) { th,td { width:10%; height:10%; } }
        @media(min-width:768px) {
            td:hover, th:hover { box-shadow:0 12px 12px #0002; background-color:#E9D8C4; }
            .menu:hover { transform:scale(1.01); transition:transform .5s ease; }
        }
        .s,.m,.l {
            background-color:#563B2C; color:#E9D8C4; width:20%; height:20%;
            padding:10%; margin:10%; font-size:20px; border-radius:10px;
        }
        .menu img { max-width:70%; height:auto; border-radius:10px; }
        td,th { transition:box-shadow .3s ease; }
        .size-buttons { min-width:130px; }
        .size-buttons button { cursor:pointer; }
        .menu-table { margin-bottom:24px; }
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
    <img src="cafe-images/Velora.png" height="20%" width="20%" class="logo" alt="Velora">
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

<?php foreach ($categories as $categoryKey => $categoryDetails): ?>
    <p class="<?= h($categoryKey) ?>-title"><?= h($categoryDetails["title"]) ?></p>
    <table class="menu-table" id="<?= h($categoryDetails["anchor"]) ?>">
        <thead>
            <tr>
                <th><?= h($categoryDetails["title"]) ?></th>
                <?php if ($categoryDetails["hasSizes"]): ?><th>Size</th><?php endif; ?>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($itemsByCategory[$categoryKey])): ?>
            <?php foreach ($itemsByCategory[$categoryKey] as $item): ?>
                <tr>
                    <td class="menu">
                        <div>
                            <?php if (!empty($item["image"])): ?>
                                <img src="cafe-images/<?= h($item["image"]) ?>" alt="<?= h($item["name"]) ?>">
                            <?php endif; ?>
                        </div>
                        <?= h($item["name"]) ?>
                        <?php if (!empty($item["description"])): ?>
                            <div><small><?= h($item["description"]) ?></small></div>
                        <?php endif; ?>
                    </td>
                    <?php if ($categoryDetails["hasSizes"]): ?>
                        <td class="size-buttons">
                            <button type="button" class="s" data-size="small">S</button>
                            <button type="button" class="m" data-size="medium">M</button>
                            <button type="button" class="l" data-size="large">L</button>
                        </td>
                        <td class="price"
                            data-small="<?= h($item["price"]) ?>"
                            data-medium="<?= h($item["price_medium"]) ?>"
                            data-large="<?= h($item["price_large"]) ?>">
                            <?= h($item["price"]) ?> SAR
                        </td>
                    <?php else: ?>
                        <td class="price"><?= h($item["price"]) ?> SAR</td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="<?= $categoryDetails["hasSizes"] ? 3 : 2 ?>">No items in this category yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
<?php endforeach; ?>

<br>
<p style="font-size:1em;">Hope you enjoy :3</p>
<p style="font-size:1em;"><a href="Recipe.html">Next: Recipe</a></p>
<footer><p style="font-size:1em;">© 2026 Valora · Umm Al-Qura University</p></footer>

<script>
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

    document.querySelectorAll(".size-buttons button").forEach(button => {
        button.addEventListener("click", function() {
            const row = button.closest("tr");
            const priceCell = row.querySelector(".price");
            const size = button.dataset.size;
            priceCell.textContent = priceCell.dataset[size] + " SAR";
        });
    });

    const burger = document.querySelector(".phone-burger");
    const nav = document.querySelector(".nav");
    if (burger && nav) {
        burger.addEventListener("click", () => nav.classList.toggle("active"));
    }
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
        location.href = "Recipe.html";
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
</script>
</body>
</html>
