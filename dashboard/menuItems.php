<?php

require_once __DIR__ . "/../db.php";

$message = "";
$error = "";
$categories = ["Coffee", "Specials", "Savory", "Desserts"];
$scriptName = htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8");

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Handle form submissions.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "add" || $action === "update") {
        $name = trim($_POST["name"] ?? "");
        $category = $_POST["category"] ?? "";
        $description = trim($_POST["description"] ?? "");
        $image = trim($_POST["image"] ?? "");
        $price = $_POST["price"] ?? "";
        $priceMedium = $_POST["price_medium"] ?? "";
        $priceLarge = $_POST["price_large"] ?? "";

        if ($name === "" || !in_array($category, $categories, true) || !is_numeric($price)) {
            $error = "Please enter a name, choose a valid category, and enter a valid price.";
        } elseif (($category === "Coffee" || $category === "Specials") &&
                  (!is_numeric($priceMedium) || !is_numeric($priceLarge))) {
            $error = "For drinks, enter valid small, medium, and large prices.";
        } else {
            $price = (float)$price;
            $priceMedium = ($category === "Coffee" || $category === "Specials") ? (float)$priceMedium : null;
            $priceLarge = ($category === "Coffee" || $category === "Specials") ? (float)$priceLarge : null;

            if ($action === "add") {
                $stmt = mysqli_prepare($conn,
                    "INSERT INTO menu_items (name, category, description, image, price, price_medium, price_large)
                     VALUES (?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssddd", $name, $category, $description, $image, $price, $priceMedium, $priceLarge);
            } else {
                $id = (int)($_POST["id"] ?? 0);
                $stmt = mysqli_prepare($conn,
                    "UPDATE menu_items
                     SET name=?, category=?, description=?, image=?, price=?, price_medium=?, price_large=?
                     WHERE id=?");
                mysqli_stmt_bind_param($stmt, "ssssdddi", $name, $category, $description, $image, $price, $priceMedium, $priceLarge, $id);
            }

            if ($stmt && mysqli_stmt_execute($stmt)) {
                // This file is included inside dashboard.php, which may already have sent HTML.
                // Set a message instead of using header() after output has started.
                $message = "Menu item saved successfully.";
                $editItem = null;
            } else {
                $error = "The item could not be saved. Please check the database and try again.";
            }
            if ($stmt) mysqli_stmt_close($stmt);
        }
    } elseif ($action === "delete") {
        $id = (int)($_POST["id"] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM menu_items WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Menu item deleted successfully.";
        } else {
            $error = "The item could not be deleted.";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_GET["saved"])) $message = "Menu item saved successfully.";
if (isset($_GET["deleted"])) $message = "Menu item deleted successfully.";

$editItem = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];
    $stmt = mysqli_prepare($conn, "SELECT * FROM menu_items WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);
    $editResult = mysqli_stmt_get_result($stmt);
    $editItem = mysqli_fetch_assoc($editResult);
    mysqli_stmt_close($stmt);
}

$search = trim($_GET["search"] ?? "");
if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM menu_items
         WHERE name LIKE ? OR category LIKE ? OR description LIKE ?
         ORDER BY category, name");
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $itemsResult = mysqli_stmt_get_result($stmt);
} else {
    $itemsResult = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY category, name");
}
?>
<style>
    
    .menu-crud {
        max-width: 1000px;
        margin: 30px auto;
        padding: 20px;
        background-color: #c4a380;
        border: 3px solid #563B2C;
        border-radius: 10px;
        color: #563B2C;
    }
    .menu-crud h2,
    .menu-crud h3 {
        text-align: center;
    }
    .menu-crud hr {
        border: 1px solid #815C43;
        margin: 25px 0;
    }
   
    .menu-crud form[method="post"]:not([style]) {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .menu-crud form[method="post"]:not([style]) p {
        margin: 0;
        text-align: left;
    }
    #drink-prices {
        display: contents;
    }
    .menu-crud label {
        font-weight: bold;
    }
    .menu-crud input[type="text"],
    .menu-crud input[type="number"],
    .menu-crud input[type="search"],
    .menu-crud select,
    .menu-crud textarea {
        width: 100%;
        padding: 8px;
        border: 2px solid #815C43;
        border-radius: 10px;
        background-color: #E9D8C4;
        box-sizing: border-box;
    }
    .menu-crud form[method="post"]:not([style]) button {
        grid-column: 1 / 3;
        justify-self: center;
    }
 
    .menu-crud form[method="get"] {
        display: flex;
        gap: 10px;
        justify-content: center;
        align-items: center;
        margin-bottom: 15px;
    }
    .menu-crud form[method="get"] input {
        width: 50%;
    }
  
    .menu-crud button,
    .menu-crud td a,
    .menu-crud form[method="get"] a {
        padding: 8px 15px;
        background-color: #563B2C;
        color: #E9D8C4;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s ease;
    }
    .menu-crud button:hover,
    .menu-crud td a:hover {
        background-color: #815C43;
    }
    .menu-crud td form button {
        background-color: #B85B56;
    }
    
    .menu-crud table {
        width: 100%;
        border-collapse: collapse;
        background-color: #E9D8C4;
    }
    .menu-crud th,
    .menu-crud td {
        border: 2px solid #815C43;
        padding: 8px;
        text-align: center;
    }
    .menu-crud th {
        background-color: #815C43;
        color: #E9D8C4;
    }
    @media (max-width: 767px) {
        .menu-crud {
            margin: 15px;
            overflow-x: auto;
        }
        .menu-crud form[method="post"]:not([style]) {
            grid-template-columns: 1fr;
        }
        .menu-crud form[method="post"]:not([style]) button {
            grid-column: 1;
        }
        .menu-crud form[method="get"] input {
            width: 100%;
        }
    }
</style>

<section class="menu-crud">
    <h2>Manage Menu Items</h2>

    <?php if ($message): ?><p style="color:green;"><?= h($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p style="color:#b00020;"><?= h($error) ?></p><?php endif; ?>

    <h3><?= $editItem ? "Edit Menu Item" : "Add a Menu Item" ?></h3>
    <form method="post" action="<?= $scriptName ?>">
        <input type="hidden" name="action" value="<?= $editItem ? "update" : "add" ?>">
        <?php if ($editItem): ?><input type="hidden" name="id" value="<?= (int)$editItem["id"] ?>"><?php endif; ?>

        <p>
            <label>Item name</label><br>
            <input type="text" name="name" required value="<?= h($editItem["name"] ?? "") ?>">
        </p>
        <p>
            <label>Category</label><br>
            <select name="category" id="category" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= h($category) ?>" <?= (($editItem["category"] ?? "Coffee") === $category) ? "selected" : "" ?>>
                        <?= h($category) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label>Description</label><br>
            <textarea name="description" rows="3"><?= h($editItem["description"] ?? "") ?></textarea>
        </p>
        <p>
            <label>Image filename (example: latte.jpeg)</label><br>
            <input type="text" name="image" value="<?= h($editItem["image"] ?? "") ?>">
        </p>
        <p>
            <label>Small / regular price (SAR)</label><br>
            <input type="number" name="price" min="0" step="0.01" required value="<?= h($editItem["price"] ?? "12.00") ?>">
        </p>
        <div id="drink-prices">
            <p>
                <label>Medium price (SAR)</label><br>
                <input type="number" name="price_medium" min="0" step="0.01"
                       value="<?= h($editItem["price_medium"] ?? "14.00") ?>">
            </p>
            <p>
                <label>Large price (SAR)</label><br>
                <input type="number" name="price_large" min="0" step="0.01"
                       value="<?= h($editItem["price_large"] ?? "18.00") ?>">
            </p>
        </div>
        <button type="submit"><?= $editItem ? "Save Changes" : "Add Item" ?></button>
        <?php if ($editItem): ?><a href="<?= $scriptName ?>">Cancel edit</a><?php endif; ?>
    </form>

    <hr>
    <h3>Existing Menu Items</h3>
    <form method="get" action="<?= $scriptName ?>">
        <input type="search" name="search" placeholder="Search name, category, or description" value="<?= h($search) ?>">
        <button type="submit">Search</button>
        <a href="<?= $scriptName ?>">Clear</a>
    </form>

    <div style="overflow-x:auto;">
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Category</th><th>Small / Regular</th>
                <th>Medium</th><th>Large</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($itemsResult && mysqli_num_rows($itemsResult) > 0): ?>
            <?php while ($item = mysqli_fetch_assoc($itemsResult)): ?>
                <tr>
                    <td><?= (int)$item["id"] ?></td>
                    <td><?= h($item["name"]) ?></td>
                    <td><?= h($item["category"]) ?></td>
                    <td><?= h($item["price"]) ?> SAR</td>
                    <td><?= $item["price_medium"] !== null ? h($item["price_medium"]) . " SAR" : "—" ?></td>
                    <td><?= $item["price_large"] !== null ? h($item["price_large"]) . " SAR" : "—" ?></td>
                    <td>
                        <a href="<?= $scriptName ?>?edit=<?= (int)$item["id"] ?>">Edit</a>
                        <form method="post" action="<?= $scriptName ?>" style="display:inline;"
                              onsubmit="return confirm('Delete this menu item?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$item["id"] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No menu items found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</section>

<script>
    const categorySelect = document.getElementById("category");
    const drinkPrices = document.getElementById("drink-prices");

    function showDrinkPrices() {
        const isDrink = categorySelect.value === "Coffee" || categorySelect.value === "Specials";
        drinkPrices.style.display = isDrink ? "block" : "none";
    }

    categorySelect.addEventListener("change", showDrinkPrices);
    showDrinkPrices();
</script>
