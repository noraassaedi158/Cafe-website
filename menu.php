<?php
// my menu.php
//NORA ASSAEDI PAGE
//i need the connection database once, and having it connected can make my php and my SQL connected
//only need it once 
require_once __DIR__ . "/db.php";
//nested associative array with key and value inside it 
$categories = [
"Coffee"=>["title" => "Coffee", "anchor" => "coffees", "hasSizes" => true],
  "Specials" =>["title" => "Valores specials", "anchor" => "specials", "hasSizes" => true],
  //these foods dont have sizing thats why its false here
 "Savory"=>["title" => "Savory", "anchor" => "savorys", "hasSizes" => false],
 "Desserts"=>["title" => "Desserts", "anchor" => "desserts", "hasSizes" => false]
];

//the sql query that will get me the things i want from my menu_item  SQL
$sql = "SELECT id, name, category, description, image, price, price_medium, price_large FROM menu_items ORDER BY id";
//i passed the query here to excute it to get imaginary table
$result = mysqli_query($conn, $sql);
$itemsByCategory = [];
if ($result) {
    //if there is a table put each row in item 
    while ($item = mysqli_fetch_assoc($result)) {
//then make category the key and put values inside it, this makes accosiative array!!
     $itemsByCategory[$item["category"]][] = $item;
    }
}
//i made a function, this is called the output escaping
//i used this method all over my code and its usually used when you want the browser to not
//understand something as html but as normal text
function h($value) {
return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
//  i convert it to string, let it interpert " ' , and make special characters in html like < and > be interperted
//as normal text
}
?>
<!DOCTYPE html> <!--HTML NOW -->
<html lang="en"> <!--in english-->
<head>
<meta charset="UTF-8">


    <title>Menu - VELORA</title> <!--my title-->
    <!--get my style from main.css-->
<link rel="stylesheet" href="main.css">
<!--already explained this is my menu items.php code, go see it there -->

    <meta name="viewport" content="width=device-width, initial-scale=1">
<!--my FAVICON-->
<link rel="icon" type="image/png" href="cafe-images/Velora.png">
    <style> /*CSSSSS TIME*/
    td {
    border-color:#815C43; 
 border-collapse:collapse; 
  color:#815C43;
 font-weight:bold; 
 border-radius:20px;

border:3px solid;

            font-size:1.5em;
}
p { color:#563B2C;
 font-weight:bolder;
  align-items:center; 
  font-size:1.5em; 
}
table { width:auto;
 margin:auto; 
 text-align:center; 
}
        
th {
         width:10%;
        height:10%;
         border:3px solid #815C43;
            border-collapse:collapse;
             color:#563B2C; 
             font-weight:bold;
            border-radius:10px; 
            font-size:1.5em; }

.price { font-size:1.5em; 
}
    @media(max-width:800px) { 
        th,td { width:10%; height:10%; 
        }}
 @media(min-width:768px) {
            td:hover, th:hover { 
                box-shadow:0 12px 12px #0002; 
                background-color:#E9D8C4; }
            .menu:hover { transform:scale(1.01);
             transition:transform .5s ease;
             }
        }
        .s,.m,.l {
            background-color:#563B2C;
             color:#E9D8C4; 
             width:20%;
              height:20%;
            padding:10%; margin:10%;
             font-size:20px;

              border-radius:10px;
 }
    .menu img { max-width:70%;
     height:auto;
      border-radius:10px; }
    td,th {
         transition:box-shadow .3s ease; 
        }
    .size-buttons {
         min-width:130px; 
        }
        .size-buttons button { cursor:pointer; }
        .menu-table { margin-bottom:24px; }
    </style>
</head>
<body>
<header> <!--i wont explain stuff i already explaind inm my menu item page duh! -->
<div class="slideShow">
    <ul class="slide">
      <li id="slideOne"><img src="cafe-images/slideshow1.png" alt="imagine coffee image here"></li>
     <li id="slideTwo"><img src="cafe-images/slideshow2.png" alt="imagine coffee image here"></li>
    <li id="slideThree"><img src="cafe-images/slideshow3.png" alt="imagine coffee image here"></li>
    <li id="slideFour"><img src="cafe-images/slideshow4.png" alt="imagine coffee image here"></li>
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
<!--go through the inner inner of the nested array -->
<?php foreach ($categories as $categoryKey => $categoryDetails): ?>
<p class="<?= h($categoryKey) ?>-title"><?= h($categoryDetails["title"]) ?></p>
<table class="menu-table" id="<?= h($categoryDetails["anchor"]) ?>"> <!-- i used anchor for ids because my original code without php had id like that-->
        <thead>
    <tr>
<!-- making the tables-->
        <th><?= h($categoryDetails["title"]) ?></th>
        <!-- not everything we have has size, so if ot doesnt dont add this row--><?php if ($categoryDetails["hasSizes"]): ?><th>Size</th><?php endif; ?>n 
    <th>Price</th>
</tr></thead>
    <tbody>
<?php if (!empty($itemsByCategory[$categoryKey])): ?>  <!--if there is a category -->
            <?php foreach ($itemsByCategory[$categoryKey] as $item): ?> <!-- go inside one by one-->
        <tr>
     <td class="menu">
        <div>
    <?php if (!empty($item["image"])): ?> <!-- if there is images display them-->
    <img src="cafe-images/<?= h($item["image"]) ?>" alt="<?= h($item["name"]) ?>">
     <?php endif; ?>
        </div>
     <?= h($item["name"]) ?>
<?php if (!empty($item["description"])): ?> <!-- if there is description add it-->

                            <div><small><?= h($item["description"]) ?></small></div>

            <?php endif; ?>

                    </td>
                    <?php if ($categoryDetails["hasSizes"]): ?> <!--if it has sizes, add these buttons-->
                        <td class="size-buttons">
                            <button type="button" class="s" data-size="small">S</button>
                            <button type="button" class="m" data-size="medium">M</button>
                            <button type="button" class="l" data-size="large">L</button>
            </td>
                <td class="price"></td>
                <!--get prices from insie items-->
                data-small="<?= h($item["price"]) ?>"
                data-medium="<?= h($item["price_medium"]) ?>"
                data-large="<?= h($item["price_large"]) ?>">
                <!-- this isw short for ewcho btw-->
                <?= h($item["price"]) ?> SAR
            </td>
        <?php else: ?>
                        <!--this is if there is no buttons just show[proces--><td class="price"><?= h($item["price"]) ?> SAR</td>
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
    //already explaind this one in menu-item.php
    const images = document.querySelectorAll(".slide img");
    let currentIndex = 0;
    if (images.length) {
 images[currentIndex].classList.add("active");
function slidess() {
 images[currentIndex].classList.remove("active");
currentIndex = (currentIndex + 1) % images.length;
images[currentIndex].classList.add("active");
 }
setInterval(slidess, 3000);}
//this part is for when you click a button of s m l you get price
    document.querySelectorAll(".size-buttons button").forEach(button => {
    button.addEventListener("click", function() {
     const row = button.closest("tr");
    const priceCell = row.querySelector(".price");
     const size = button.dataset.size;
     //this whole thing is just to switch the call to the sql to show different sizes
    priceCell.textContent = priceCell.dataset[size] + " SAR";
        });
    });
//even this one i already explained
const burger = document.querySelector(".phone-burger");
const nav = document.querySelector(".nav");
    if (burger && nav) {
  burger.addEventListener("click", () => nav.classList.toggle("active"));
}
    // Scroll to next page when reaching the bottom
    //AGAIN i got this part from razan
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
