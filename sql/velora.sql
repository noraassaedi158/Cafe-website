-- Velora cafe database (all tables)
-- Import this file in phpMyAdmin: it creates the database velora with 3 tables.

CREATE DATABASE IF NOT EXISTS velora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE velora;

DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS reviews;

-- ===== menu_items (Nora) =====
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category ENUM('Coffee', 'Specials', 'Savory', 'Desserts') NOT NULL,
    description VARCHAR(500) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    price DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    price_medium DECIMAL(8,2) DEFAULT NULL,
    price_large DECIMAL(8,2) DEFAULT NULL
);

INSERT INTO menu_items
(name, category, description, image, price, price_medium, price_large)
VALUES
('Espresso', 'Coffee', 'Rich concentrated coffee', 'Espresso.jpeg', 12, 14, 18),
('Cappuccino', 'Coffee', 'Espresso with steamed milk and foam', 'Cappuccino.jpeg', 12, 14, 18.00),
('Latte', 'Coffee', 'Espresso with steamed milk', 'latte.jpeg', 12.00, 14.00, 18.00),
('Flat White', 'Coffee', 'Espresso with velvety steamed milk', 'flat-white.jpeg', 12.00, 14.00, 18.00),
('Americano', 'Coffee', 'Espresso diluted with hot water', 'Americano.jpeg', 12.00, 14.00, 18.00),
('Mocha', 'Coffee', 'Coffee with chocolate and milk', 'Mocha.jpeg', 12.00, 14.00, 18.00),
('Iced Coffee', 'Coffee', 'Chilled coffee served over ice', 'ice-coffee.jpeg', 12.00, 14.00, 18.00),
('Matcha', 'Coffee', 'Japanese green tea drink', 'matcha.jpeg', 12.00, 14.00, 18.00),

('Rose Latte', 'Specials', 'A floral latte with rose flavor', 'Rose-Latte.jpeg', 12.00, 14.00, 18.00),
('Pistachio Latte', 'Specials', 'Latte with pistachio flavor', 'pistashio-latte.jpeg', 12.00, 14.00, 18.00),
('Hazelnut Latte', 'Specials', 'Latte with hazelnut flavor', 'hazelnut-latte.jpeg', 12.00, 14.00, 18.00),
('White Mocha', 'Specials', 'Espresso with white chocolate and milk', 'white-mocha.jpeg', 12.00, 14.00, 18.00),

('Chicken Pesto Panini', 'Savory', 'Toasted panini with chicken and pesto', 'chicken-pesto-panani.jpeg', 15.00, NULL, NULL),
('Avocado Toast', 'Savory', 'Toast topped with avocado', 'avocado-toast.jpeg', 20.00, NULL, NULL),
('Grilled Halloumi Sandwich', 'Savory', 'Grilled halloumi in a sandwich', 'Grilled-Halloumi-Sandwich.jpeg', 20.00, NULL, NULL),
('Spinach And Feta Pastry', 'Savory', 'Pastry filled with spinach and feta', 'Spinach-And-Feta-Pastery.jpeg', 20.00, NULL, NULL),
('Mini Margherita Pizza', 'Savory', 'Mini pizza with tomato and cheese', 'mini-margherita-pizza.jpg', 20.00, NULL, NULL),

('Cheese Cake', 'Desserts', 'Classic cheesecake', 'cheesecake.jpeg', 10.00, NULL, NULL),
('Chocolate Brownie', 'Desserts', 'Rich chocolate brownie', 'brownie.jpeg', 5.00, NULL, NULL),
('Cinnamon Rolls', 'Desserts', 'Soft cinnamon rolls', 'cinniman-roll.jpeg', 10.00, NULL, NULL),
('Tiramisu', 'Desserts', 'Coffee-flavored layered dessert', 'tiramisu.jpeg', 10.00, NULL, NULL),
('Cookies', 'Desserts', 'Freshly baked cookies', 'cookies.jpeg', 5.00, NULL, NULL),
('Mini Fruit Tart', 'Desserts', 'Mini tart topped with fruit', 'fruit-tart.jpeg', 11.00, NULL, NULL),
('Chocolate Dipped Strawberry', 'Desserts', 'Strawberry dipped in chocolate', 'chocolate-strawberry.jpeg', 5.00, NULL, NULL);

-- ===== recipes (Razan) =====
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    category ENUM('Coffee', 'Specials', 'Savory', 'Desserts') NOT NULL,
    image VARCHAR(255) NOT NULL,
    ingredients LONGTEXT NOT NULL,
    steps LONGTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Recipe data. Ingredients and steps are stored as JSON arrays.
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('espresso', 'Espresso', 'Coffee', 'Espresso.jpeg', '["18 g finely ground coffee", "Hot water (about 93°C)"]', '["Fill the portafilter with the ground coffee and press it down firmly.", "Brew for 25 to 30 seconds.", "Serve right away in a small cup."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('cappuccino', 'Cappuccino', 'Coffee', 'Cappuccino.jpeg', '["1 shot of espresso (30 ml)", "60 ml steamed milk", "60 ml milk foam"]', '["Brew the espresso shot into a cup.", "Steam the milk and keep the foam on top.", "Add the steamed milk, then spoon the foam over it."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('latte', 'Latte', 'Coffee', 'latte.jpeg', '["1 shot of espresso (30 ml)", "200 ml milk", "1 tsp sugar (optional)"]', '["Brew the espresso shot into a cup.", "Steam the milk until hot and smooth.", "Pour the milk over the espresso and top with a thin layer of foam."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('flat-white', 'Flat white', 'Coffee', 'flat-white.jpeg', '["2 shots of espresso (60 ml)", "120 ml milk"]', '["Brew the two espresso shots into a cup.", "Steam the milk until it is smooth with very little foam.", "Pour the milk slowly over the espresso."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('americano', 'Americano', 'Coffee', 'americano.jpeg', '["1 to 2 shots of espresso (30 to 60 ml)", "150 ml hot water"]', '["Brew the espresso into a cup.", "Add the hot water.", "Stir gently and serve."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('mocha', 'Mocha', 'Coffee', 'Mocha.jpeg', '["1 shot of espresso (30 ml)", "2 tbsp chocolate sauce", "180 ml milk", "Whipped cream (optional)"]', '["Mix the espresso with the chocolate sauce in a cup.", "Steam the milk until hot.", "Pour the milk into the cup and top with whipped cream."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('iced-coffee', 'Iced coffee', 'Coffee', 'ice-coffee.jpeg', '["1 shot of espresso or 120 ml strong coffee", "120 ml cold milk", "1 tbsp sugar syrup", "A cup of ice"]', '["Mix the coffee with the sugar syrup.", "Fill a glass with ice.", "Pour in the coffee, then add the cold milk."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('matcha', 'Matcha', 'Coffee', 'matcha.jpeg', '["2 g matcha powder", "60 ml hot water (about 80°C)", "180 ml milk", "1 tsp honey or sugar"]', '["Whisk the matcha powder with the hot water until smooth.", "Warm the milk and add the honey.", "Pour the milk over the matcha."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('rose-latte', 'Rose latte', 'Specials', 'Rose-Latte.jpeg', '["1 shot of espresso (30 ml)", "200 ml milk", "1 tbsp rose syrup", "Dried rose petals"]', '["Stir the rose syrup into the espresso.", "Steam the milk until hot and smooth.", "Pour the milk into the cup and decorate with rose petals."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('pistachio-latte', 'Pistachio latte', 'Specials', 'pistashio-latte.jpeg', '["1 shot of espresso (30 ml)", "200 ml milk", "1 tbsp pistachio sauce", "Crushed pistachios"]', '["Stir the pistachio sauce into the espresso.", "Steam the milk until hot and smooth.", "Pour the milk into the cup and sprinkle with crushed pistachios."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('hazelnut-latte', 'Hazelnut latte', 'Specials', 'hazelnut-latte.jpeg', '["1 shot of espresso (30 ml)", "200 ml milk", "1 tbsp hazelnut syrup"]', '["Stir the hazelnut syrup into the espresso.", "Steam the milk until hot and smooth.", "Pour the milk into the cup and serve."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('white-mocha', 'White mocha', 'Specials', 'white-mocha.jpeg', '["1 shot of espresso (30 ml)", "2 tbsp white chocolate sauce", "200 ml milk", "Whipped cream (optional)"]', '["Mix the espresso with the white chocolate sauce.", "Steam the milk until hot.", "Pour the milk into the cup and top with whipped cream."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('cheesecake', 'Cheesecake', 'Desserts', 'cheesecake.jpeg', '["200 g biscuits, crushed", "100 g melted butter", "500 g cream cheese", "100 g sugar", "2 eggs", "1 tsp vanilla"]', '["Mix the crushed biscuits with the butter and press them into a round pan.", "Beat the cream cheese with the sugar, eggs and vanilla until smooth.", "Pour the mix over the base and bake at 160°C for 40 to 45 minutes.", "Let it cool, then chill it for at least 4 hours."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('chocolate-brownie', 'Chocolate brownie', 'Desserts', 'chocolate-strawberry.jpeg', '["150 g dark chocolate", "120 g butter", "150 g sugar", "2 eggs", "80 g flour", "A pinch of salt"]', '["Melt the chocolate with the butter and let it cool a little.", "Stir in the sugar and eggs, then fold in the flour and salt.", "Pour into a lined pan and bake at 175°C for 20 to 25 minutes."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('cinnamon-rolls', 'Cinnamon rolls', 'Desserts', 'cinniman-roll.jpeg', '["300 g flour", "7 g instant yeast", "120 ml warm milk", "50 g sugar", "1 egg", "50 g butter", "Filling: soft butter, brown sugar and cinnamon", "Icing: powdered sugar and cream cheese"]', '["Mix the dough ingredients and knead until smooth, then let it rise for 1 hour.", "Roll the dough out, spread the filling, roll it up and cut into slices.", "Let the rolls rise for 30 minutes, then bake at 180°C for 20 minutes.", "Spread the icing on the warm rolls."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('tiramisu', 'Tiramisu', 'Desserts', 'tiramisu.jpeg', '["250 g mascarpone", "200 ml whipping cream", "50 g sugar", "200 ml strong coffee, cooled", "200 g ladyfinger biscuits", "Cocoa powder"]', '["Whip the cream with the sugar, then fold in the mascarpone.", "Dip the biscuits quickly in the coffee and arrange a layer in a dish.", "Cover with half of the cream, then repeat the layers.", "Chill for 4 hours and dust with cocoa powder before serving."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('cookies', 'Cookies', 'Desserts', 'cookies.jpeg', '["125 g butter", "100 g brown sugar", "50 g sugar", "1 egg", "180 g flour", "1/2 tsp baking soda", "150 g chocolate chips"]', '["Beat the butter with both sugars, then add the egg.", "Mix in the flour and baking soda, then fold in the chocolate chips.", "Place spoonfuls of dough on a tray and bake at 180°C for 10 to 12 minutes."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('mini-fruit-tarts', 'Mini fruit tarts', 'Desserts', 'fruit-tart.jpeg', '["12 mini tart shells", "200 ml pastry cream or whipped cream", "Strawberries, kiwi and blueberries", "2 tbsp apricot jam"]', '["Fill each tart shell with cream.", "Arrange the fruit on top.", "Warm the jam with a little water and brush it over the fruit."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('chocolate-dipped-strawberries', 'Chocolate dipped strawberries', 'Desserts', 'chocolate-strawberry.jpeg', '["12 strawberries", "150 g dark or milk chocolate", "Sprinkles (optional)"]', '["Wash the strawberries and dry them well.", "Melt the chocolate and dip each strawberry in it.", "Place them on baking paper, add sprinkles, and chill for 20 minutes."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('chicken-pesto-panini', 'Chicken pesto panini', 'Savory', 'cheesecake.jpeg', '["2 slices of panini or ciabatta bread", "100 g cooked chicken", "1 tbsp pesto", "Mozzarella slices", "Tomato slices"]', '["Spread the pesto on the bread.", "Add the chicken, tomato and mozzarella, then close the sandwich.", "Press it in a hot panini press or pan for 3 to 4 minutes on each side."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('avocado-toast', 'Avocado toast', 'Savory', 'avocado-toast.jpeg', '["2 slices of bread", "1 ripe avocado", "1 tsp lemon juice", "Salt and pepper", "Chili flakes (optional)"]', '["Toast the bread.", "Mash the avocado with the lemon juice, salt and pepper.", "Spread it on the toast and add chili flakes."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('mini-margherita-pizza', 'Mini margherita pizza', 'Savory', 'mini-margherita-pizza.jpg', '["150 g pizza dough", "3 tbsp tomato sauce", "60 g mozzarella", "Fresh basil leaves", "1 tsp olive oil"]', '["Heat the oven to 220°C.", "Roll the dough into a small circle and spread the sauce on it.", "Add the mozzarella and bake for 8 to 10 minutes.", "Top with basil and olive oil."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('grilled-halloumi-sandwich', 'Grilled halloumi sandwich', 'Savory', 'Grilled-Halloumi-Sandwich.jpeg', '["100 g halloumi slices", "2 slices of bread or a bun", "Tomato and rocket leaves", "1 tsp olive oil"]', '["Grill the halloumi for 2 minutes on each side.", "Toast the bread.", "Add the halloumi, tomato and rocket to the bread and serve warm."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('spinach-feta-pastry', 'Spinach and feta pastry', 'Savory', 'Spinach-And-Feta-Pastery.jpeg', '["1 sheet of puff pastry", "150 g spinach", "100 g feta cheese", "1 egg, beaten"]', '["Cook the spinach until soft, squeeze out the water and mix it with the feta.", "Cut the pastry into squares, add the filling and fold them closed.", "Brush with the egg and bake at 200°C for 15 to 20 minutes."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);
INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES ('turkey-cheese-croissant', 'Turkey and cheese croissant', 'Savory', 'Turkey-and-cheese-corrisant.jpeg', '["1 croissant", "3 slices of turkey", "2 slices of cheese"]', '["Cut the croissant in half.", "Add the turkey and cheese.", "Warm it in the oven at 180°C for 5 minutes until the cheese melts."]') ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), image=VALUES(image), ingredients=VALUES(ingredients), steps=VALUES(steps);

-- ===== reviews (Mashael) =====
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- مضيف: 127.0.0.1
-- وقت الجيل: 29 نوفمبر 2026 الساعة 15:17
-- إصدار الخادم: 10.11.16-MariaDB
-- نسخة PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- قاعدة بيانات: `velora`
--

-- --------------------------------------------------------

--
-- بنية الجدول `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `rating`, `feedback`, `created_at`) VALUES
(1, 'Sara', 'sara@example.com', 5, 'The pistachio latte is amazing!', '2026-11-28 14:26:20'),
(2, 'Ahmed', 'ahmed@example.com', 4, 'Great coffee, but the place was a bit crowded.', '2026-11-28 14:26:20'),
(3, 'Lama', 'lama@example.com', 5, 'Loved the cozy atmosphere and the cheesecake.', '2026-11-28 14:26:20'),
(4, 'Omar', 'omar@example.com', 3, 'Good drinks, slow service.', '2026-11-28 14:26:20'),
(5, 'Noura', 'noura@example.com', 5, 'Best matcha in town.', '2026-11-28 14:26:20'),
(6, 'Faisal', 'faisal@example.com', 4, 'The chicken pesto panini is delicious.', '2026-11-28 14:26:20'),
(7, 'Reem', 'reem@example.com', 5, 'Friendly staff and beautiful design.', '2026-11-28 14:26:20'),
(8, 'Khalid', 'khalid@example.com', 2, 'My order came cold.', '2026-11-28 14:26:20'),
(9, 'Hind', 'hind@example.com', 4, 'Nice desserts, a little pricey.', '2026-11-28 14:26:20'),
(10, 'Yousef', 'yousef@example.com', 5, 'Perfect place to study.', '2026-11-28 14:26:20');

--
-- Indexes for dumped tables
--

--
-- فهارس للجدول `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
