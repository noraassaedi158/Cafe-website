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
