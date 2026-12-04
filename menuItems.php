<?php
//my menuItems.php
//NORA ASSAEDIS PAGE 
//i need the connection database once, and having it connected can make my php and my SQL connected
//only need it once 
require_once __DIR__ . "/db.php";
//this is called an accossiative array, what i made here is a nested one,
// is it has keys and value so that its easy to get info
$categories = [
    "Coffee" => [
 "title" => "Coffees",
"image" => "coffee-item.jpg",
"tagline" => "Enjoy our coffee",
  "anchor" => "coffees"
],
"Specials" => [
 "title" =>"Today's Specials",
"image" =>"Todays-special.jpg",
"tagline" =>"Fun little surprises only found in our little corner",
 "anchor" => "specials"
    ],
  "Savory"=> [
"title" =>"Savory",
"image" =>"Savory-items.jpeg",
 "tagline"=> "Our Chicken Pesto Panini is to die for",
  "anchor"=> "savorys"
],
"Desserts" => [
"title"=> "Desserts",
 "image"=> "sweets-item.jpg",
"tagline"=> "You deserve a little treat",
"anchor"=> "desserts"
]
];


//this is to get the names and the categories from my menu_items sql 
//i get all the values ordered by there ids and it will come out from smallest id to biggest
$sql = "SELECT name, category FROM menu_items ORDER BY id";
//i pass the SQL query and the databse connection into mysqli_query() because i tell php which
//database connection to use and the instruction on what to extract 
//this gives me an imaginary table with info of category and name 
$result = mysqli_query($conn, $sql);
$itemsByCategory = [];
//if there is a row in my imaginary table i place them in item 
if ($result) {
    while ($item = mysqli_fetch_assoc($result)) {
// and then i put item inside itemByCategory array i made, and making category the key and name the value
 $itemsByCategory[$item["category"]][] = $item["name"];
}
}
//i made a function, this is called the output escaping
//i used this method all over my code and its usually used when you want the browser to not
//understand something as html but as normal text
function h($value) {
    //i convert it to string, let it interpert " ' , and make special characters in html like < and > be interperted
    //as normal text
return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<!--th language of my page is english-->
<html lang="en">

<head>
    <!--its ok if i dont put this i just wamt my page to be more professional-->
    <meta charset="UTF-8">
 <!--title of the page-->   
<title>Velora Cafe-Menu Items</title>
<!--to get the overall styele of my page i link it to the main.css -->
    <link rel="stylesheet" href="main.css">
<!--my page view should be on the visible are of the screen. and it should fit the screen. ANDDD my page is scaled to one that means its not zxoomed in or out -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<!--favicon i made it like the logo -->
    <link rel="icon" type="image/png" href="cafe-images/Velora.png">
<!--CSS!!!!!!!!!!!!! -->
    <style>
/*title of the menu decoration heheh */
.title-menu { color:#563B2C; text-align:center; }
/*I USED GRID FOR THE CARDS HHEHEHEHEHE */
#menu-items {
    /* two columns*/
    grid-template-columns:1fr 1fr; 
    /*grid style*/
     display:grid; 
gap:5px;
    background-color:#815C43; 
    padding:7px; 
    margin:10px;
     border-color:#815C43;
 border-radius:10px;
}
/* decorating the front of the card */

 .item-front {
 background-color:#c4a380; 
 text-align:center; 
 
 border:3px solid #563B2C;
    color:#563B2C;
     padding:30px; 
     border-radius:10px; 
     font-weight:bold;
/* this is important, i added it because when the cards spin, i dont want this side to show */
            backface-visibility:hidden;
             position:relative;
/* this us exactly like the earlier stuff except it has -webkit because some browser are annoying and need there own keywords to work */
            -webkit-backface-visibility:hidden;
 }
.item-footer { background-color:#815C43; 
font-weight:bold;
 color:#a58a6c; }
 /* color of the link,im too lazy to code color changes after pressing */
.item-link:link { color:#E9D8C4; }

.image-item { 
    border-radius:10px;
 }
    .item-back {
        background-color:#412a12; 
    color:#c4a380; 
    font-weight:bolder;
 text-align:center; 
    justify-content:center;
    align-items:center;
padding:30px; 
border-radius:10px; 
backface-visibility:hidden;
    position:absolute;
            /* this makes the back card face away so its not goofy */.
transform:rotateY(180deg);
    inset:0; /* top: 0;
right: 0;
bottom: 0;
left: 0; this is what it means, i want it to fill the page and match thew size of inner */
            -webkit-backface-visibility:hidden;
            /* if there is toooooo much thinsg add scroll bar */
             overflow-y:auto;
        }
        /* this makes it three d */
.food { perspective:1000px; }
        /* spin again to show the back */
    .inner.active { transform:rotateY(180deg); }
        .inner { position:relative; 
        transform-style:preserve-3d; 
        /* when it spins back i want it to also be smooth */
    transition:transform .8s ease; 
    cursor:pointer; }
.item-back ul { display:inline-block; text-align:left; }
/* on my phone */
 @media(max-width:800px) {
        #menu-items { grid-template-columns:1fr 1fr; }
        .item-desc { display:none; }
        .menu-item,.item-link { 
            font-size:15px;
         }
            .item-front,.item-back { padding:14px; }
    }@media(min-width:801px) { /* i put all the hovering here cause you cant hover on the phone, HELLO? */
         .item-font:hover  .item-back:hover{ transform:scale(1.019); 

         background-color:#a58a6c; 
         color:#3a271d;
          transition:transform .5s ease; 
          border:3px solid #563B2C; }
            .item-footer:hover { transform:scale(1.09); 
            background-color:#815C43; color:#251a13; 
            transition:transform .5s ease; 
        }
    .title-menu:hover { transform:scale(1.1); 
    color:#3a271d;
     transition:transform 
     .5s ease; }
}
</style>
</head>
<body>
<!--HEADER!!!! i made it have the logo, slideshow and the navigation -->
<header>
<!--my js slideshow i added this to every page, and its png so its works beautifully on phone and laptop -->
<div class="slideShow">
    <ul class="slide">
        <li id="slideOne"><img src="cafe-images/slideshow1.png" alt="imagine coffee image here hehehe"></li>
         <li id="slideTwo"><img src="cafe-images/slideshow2.png" alt="imagine coffee image here hehehe"></li>
         <li id="slideThree"><img src="cafe-images/slideshow3.png" alt="imagine coffee image here hehehe"></li>
     <li id="slideFour"><img src="cafe-images/slideshow4.png" alt="imagine coffee image here hehehe"></li>
 </ul>
  </div>
<!--look i love how this is called a hanburger button lol, i dont see a hamburger its just three lines, whatever ig hehe -->
<!-- this took me a long time to code, its supposed to only show up only on phone and it workeddddddddd  -->
<button style="background-color:#815C43;" class="i" type="button">
     <img src="cafe-images/Minimalist Hamburger Menu Icon.png" class="phone-burger" alt="navigation" width="20%">
</button>
<!--LOGOOOOO -->
<img src="cafe-images/Velora.png" height="200" width="250" class="logo" alt="Velora">
<!-- NAVIGATION BARRRRRR-->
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
<!--header done <333 -->
<!--- brrrrrrrrrrr-->
<br><br>
<!-- title -->
<h2 class="title-menu">Menu Items</h2>
<!-- IF YOU CLICK THE CARDS THEY TURN AROUND I DID THAT MYSELF IM SO COOL-->
<h3 class="title-menu">(click each card for more info)</h3>
<div id="menu-items">
    <!-- hehehe php-->
    <!-- going through the categroy nested array, the key is called categoryName and the key of that array is called details-->
<?php foreach ($categories as $categoryName => $details): ?>
<!-- lol the main use of my food div isto make the cards look 3d hehe -->
<div class="food">
    <!-- inner is important, what i made it do is be in charge of the spining -->
    <div class="inner">
        <!-- the front of the card -->
     <div class="item-front">
    <!-- from the inner key we get thw info from like title and stuff -->
    <img src="cafe-images/<?= h($details["image"]) ?>" height="80%" width="80%" class="image-item" alt="<?= h($details["title"]) ?>">
<div class="card">
<h3 class="menu-item"><?= h($details["title"]) ?></h3>
     <p class="item-desc"><?= h($details["tagline"]) ?></p>
        <footer class="item-footer">
     <a href="menu.php#<?= h($details["anchor"]) ?>" class="item-link">View</a>
    </footer>
    </div>
 </div>
 <!--this is the back of the cards-->
    <div class="item-back">
        <p>We have</p>
        <ul>
    <!-- if the category is not empty then display info -->
     <?php if (!empty($itemsByCategory[$categoryName])): ?>
        <!-- go inside categoryName and extract info--> 
            <?php foreach ($itemsByCategory[$categoryName] as $productName): ?>
                <!-- put the extracted info in a list un ordered btw-->
        <li><?= h($productName) ?></li>
                    <?php endforeach; ?>
        <!-- if no items-->
            <?php else: ?>
        <li>New items coming soon!</li>
<!-- why does php hav these extra tags gosh -->
    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<p><a href="menu.php">Next: Menu</a></p>
<!--footer!!!! -->
<footer><p>© 2026 Velora cafe · Umm Al-Qura University</p></footer>
<script>
// Scroll to next page when reaching the bottom
//RAZAN MADE THIS I STOLE IT FROM HER PAGE hehehe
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
//these two are mine, i made them
//selects all the images in div slide
const images = document.querySelectorAll(".slide img");
    //this is for position tracking
    let currentIndex = 0;
    //if the image list has something we go in if
 if (images.length) {
    //show the first image 
   images[currentIndex].classList.add("active");

    function slidess() {
            //remove the active from the current page
images[currentIndex].classList.remove("active");
// the next index is +1 mode the length, why? so that it can go back to zero when it reaches the next
         currentIndex = (currentIndex + 1) % images.length;
         //make that imge active 
            images[currentIndex].classList.add("active");
        }
        
    //every 3 seconds change image by calling my image function
        setInterval(slidess, 3000); //in ms
    }


//select all inner div
    document.querySelectorAll(".inner").forEach(card => { //call it card, add a listener to it 

        card.addEventListener("click", function(event) { //listens to clicj and passes the clicked object into event
            if (event.target.closest("a")) return; //if the link is clicked leave this function why?>?? BECAUSE link has a differnt functionj
            card.classList.toggle("active"); //else activate card!!
        });
    });
//like select the mavigation and the burger (three lines)
    const burger = document.querySelector(".phone-burger");
    const nav = document.querySelector(".nav");
    //if there is burgere and nav
    if (burger && nav) {
        //and theyre clicked? ACTIVE (MAKE NAV SHOW ON PHONE)
        burger.addEventListener("click", () => nav.classList.toggle("active"));
    }
</script>
</body>
</html>
