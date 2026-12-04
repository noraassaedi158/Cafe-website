<?php
/*
 * Recipes dashboard section.
 * This file is included by the main dashboard.php file.
 * It uses the $conn connection created by the parent dashboard; do not include db.php here.
 */
require_once __DIR__ . "/../db.php";
function velora_recipe_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$recipeCategories = ['Coffee', 'Specials', 'Savory', 'Desserts'];
$recipeRedirect = 'dashboard.php';

if (isset($conn) && $conn instanceof mysqli && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipe_action'])) {
    $action = $_POST['recipe_action'];

    if ($action === 'delete') {
        $recipeId = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
        if ($recipeId) {
            $stmt = mysqli_prepare($conn, 'DELETE FROM recipes WHERE id = ?');
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'i', $recipeId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                header('Location: ' . $recipeRedirect . '?recipe_msg=deleted#recipes-section');
                exit;
            }
        }
        header('Location: ' . $recipeRedirect . '?recipe_msg=error#recipes-section');
        exit;
    }

    if ($action === 'add' || $action === 'update') {
        $recipeId = isset($_POST['recipe_id']) ? (int)$_POST['recipe_id'] : 0;
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $ingredientsText = trim($_POST['ingredients'] ?? '');
        $stepsText = trim($_POST['steps'] ?? '');

        if ($slug === '' && $name !== '') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));
        }

        $ingredients = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $ingredientsText)), 'strlen'));
        $steps = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $stepsText)), 'strlen'));
        $ingredientsJson = json_encode($ingredients, JSON_UNESCAPED_UNICODE);
        $stepsJson = json_encode($steps, JSON_UNESCAPED_UNICODE);

        $valid = $name !== '' && $slug !== '' && $image !== ''
            && in_array($category, $recipeCategories, true)
            && count($ingredients) > 0 && count($steps) > 0;

        if (!$valid) {
            header('Location: ' . $recipeRedirect . '?recipe_msg=required#recipes-section');
            exit;
        }

        if ($action === 'add') {
            $stmt = mysqli_prepare($conn, 'INSERT INTO recipes (slug, name, category, image, ingredients, steps) VALUES (?, ?, ?, ?, ?, ?)');
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssssss', $slug, $name, $category, $image, $ingredientsJson, $stepsJson);
                $ok = mysqli_stmt_execute($stmt);
                $errorNo = mysqli_stmt_errno($stmt);
                mysqli_stmt_close($stmt);
                $message = $ok ? 'added' : ($errorNo === 1062 ? 'duplicate' : 'error');
                header('Location: ' . $recipeRedirect . '?recipe_msg=' . $message . '#recipes-section');
                exit;
            }
        } else {
            $stmt = mysqli_prepare($conn, 'UPDATE recipes SET slug = ?, name = ?, category = ?, image = ?, ingredients = ?, steps = ? WHERE id = ?');
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssssssi', $slug, $name, $category, $image, $ingredientsJson, $stepsJson, $recipeId);
                $ok = mysqli_stmt_execute($stmt);
                $errorNo = mysqli_stmt_errno($stmt);
                mysqli_stmt_close($stmt);
                $message = $ok ? 'updated' : ($errorNo === 1062 ? 'duplicate' : 'error');
                header('Location: ' . $recipeRedirect . '?recipe_msg=' . $message . '#recipes-section');
                exit;
            }
        }

        header('Location: ' . $recipeRedirect . '?recipe_msg=error#recipes-section');
        exit;
    }
}

$recipeMessage = $_GET['recipe_msg'] ?? '';
$recipeMessages = [
    'added' => 'Recipe added successfully.',
    'updated' => 'Recipe updated successfully.',
    'deleted' => 'Recipe deleted successfully.',
    'required' => 'Please complete all fields and add at least one ingredient and one step.',
    'duplicate' => 'This recipe slug is already used. Please choose another one.',
    'error' => 'Something went wrong. Please check the recipe data and try again.'
];

$editingRecipe = null;
if (isset($conn) && $conn instanceof mysqli && isset($_GET['edit_recipe'])) {
    $editId = filter_input(INPUT_GET, 'edit_recipe', FILTER_VALIDATE_INT);
    if ($editId) {
        $editStmt = mysqli_prepare($conn, 'SELECT id, slug, name, category, image, ingredients, steps FROM recipes WHERE id = ?');
        if ($editStmt) {
            mysqli_stmt_bind_param($editStmt, 'i', $editId);
            mysqli_stmt_execute($editStmt);
            $editResult = mysqli_stmt_get_result($editStmt);
            $editingRecipe = $editResult ? mysqli_fetch_assoc($editResult) : null;
            mysqli_stmt_close($editStmt);
        }
    }
}

$formIngredients = '';
$formSteps = '';
if ($editingRecipe) {
    $decodedIngredients = json_decode($editingRecipe['ingredients'], true);
    $decodedSteps = json_decode($editingRecipe['steps'], true);
    $formIngredients = is_array($decodedIngredients) ? implode("\n", $decodedIngredients) : $editingRecipe['ingredients'];
    $formSteps = is_array($decodedSteps) ? implode("\n", $decodedSteps) : $editingRecipe['steps'];
}

$recipeSearch = trim($_GET['recipe_search'] ?? '');
$recipeRows = [];
$recipeQueryError = false;
if (isset($conn) && $conn instanceof mysqli) {
    if ($recipeSearch !== '') {
        $like = '%' . $recipeSearch . '%';
        $listStmt = mysqli_prepare($conn, 'SELECT id, slug, name, category, image FROM recipes WHERE name LIKE ? OR slug LIKE ? OR category LIKE ? ORDER BY id DESC');
        if ($listStmt) {
            mysqli_stmt_bind_param($listStmt, 'sss', $like, $like, $like);
            mysqli_stmt_execute($listStmt);
            $listResult = mysqli_stmt_get_result($listStmt);
            if ($listResult) {
                while ($row = mysqli_fetch_assoc($listResult)) $recipeRows[] = $row;
            }
            mysqli_stmt_close($listStmt);
        } else {
            $recipeQueryError = true;
        }
    } else {
        $listResult = mysqli_query($conn, 'SELECT id, slug, name, category, image FROM recipes ORDER BY id DESC');
        if ($listResult) {
            while ($row = mysqli_fetch_assoc($listResult)) $recipeRows[] = $row;
        } else {
            $recipeQueryError = true;
        }
    }
}
?>

<section id="recipes-section" class="dashboard-section recipes-dashboard-section">
    <div class="recipes-section-heading">
        <div>
            <h2>Recipes</h2>
            <p>Manage the recipes displayed on the VELORA website.</p>
        </div>
        <a class="recipes-add-button" href="dashboard.php#recipe-form">Add Recipe</a>
    </div>

    <?php if (isset($recipeMessages[$recipeMessage])): ?>
        <div class="recipes-alert" role="status"><?php echo velora_recipe_h($recipeMessages[$recipeMessage]); ?></div>
    <?php endif; ?>

    <?php if (!isset($conn) || !($conn instanceof mysqli)): ?>
        <div class="recipes-alert recipes-alert-error">Database connection was not found. Make sure dashboard.php loads db.php before including this section.</div>
    <?php elseif ($recipeQueryError): ?>
        <div class="recipes-alert recipes-alert-error">Could not load recipes. Check that the recipes table exists in the velora database.</div>
    <?php else: ?>
        <div class="recipes-form-card" id="recipe-form">
            <h3><?php echo $editingRecipe ? 'Edit Recipe' : 'Add New Recipe'; ?></h3>
            <form method="post" action="dashboard.php#recipes-section" class="recipes-form">
                <input type="hidden" name="recipe_action" value="<?php echo $editingRecipe ? 'update' : 'add'; ?>">
                <?php if ($editingRecipe): ?>
                    <input type="hidden" name="recipe_id" value="<?php echo (int)$editingRecipe['id']; ?>">
                <?php endif; ?>

                <div class="recipes-form-grid">
                    <label>Recipe Name
                        <input type="text" name="name" maxlength="150" required value="<?php echo velora_recipe_h($editingRecipe['name'] ?? ''); ?>">
                    </label>
                    <label>Slug (URL ID)
                        <input type="text" name="slug" maxlength="100" placeholder="Example: iced-latte" value="<?php echo velora_recipe_h($editingRecipe['slug'] ?? ''); ?>">
                    </label>
                    <label>Category
                        <select name="category" required>
                            <option value="">Choose category</option>
                            <?php foreach ($recipeCategories as $categoryOption): ?>
                                <option value="<?php echo velora_recipe_h($categoryOption); ?>" <?php echo (($editingRecipe['category'] ?? '') === $categoryOption) ? 'selected' : ''; ?>><?php echo velora_recipe_h($categoryOption); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Image File Name
                        <input type="text" name="image" maxlength="255" placeholder="Example: iced-latte.jpeg" required value="<?php echo velora_recipe_h($editingRecipe['image'] ?? ''); ?>">
                        <small>Enter the image filename inside the cafe-images folder.</small>
                    </label>
                    <label class="recipes-wide-field">Ingredients <small>Write one ingredient per line.</small>
                        <textarea name="ingredients" rows="5" required><?php echo velora_recipe_h($formIngredients); ?></textarea>
                    </label>
                    <label class="recipes-wide-field">Preparation Steps <small>Write one step per line.</small>
                        <textarea name="steps" rows="5" required><?php echo velora_recipe_h($formSteps); ?></textarea>
                    </label>
                </div>
                <div class="recipes-form-actions">
                    <button type="submit" class="recipes-save-button"><?php echo $editingRecipe ? 'Save Changes' : 'Add Recipe'; ?></button>
                    <?php if ($editingRecipe): ?>
                        <a class="recipes-cancel-button" href="dashboard.php#recipes-section">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <form method="get" action="dashboard.php#recipes-section" class="recipes-search-form">
            <input type="search" name="recipe_search" placeholder="Search by recipe name, slug, or category" value="<?php echo velora_recipe_h($recipeSearch); ?>">
            <button type="submit">Search</button>
            <?php if ($recipeSearch !== ''): ?><a href="dashboard.php#recipes-section">Clear</a><?php endif; ?>
        </form>

        <div class="recipes-table-wrap">
            <table class="recipes-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Recipe</th>
                        <th>Category</th>
                        <th>Slug</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recipeRows) > 0): ?>
                        <?php foreach ($recipeRows as $recipeRow): ?>
                            <tr>
                                <td><?php echo (int)$recipeRow['id']; ?></td>
                                <td><?php echo velora_recipe_h($recipeRow['name']); ?></td>
                                <td><?php echo velora_recipe_h($recipeRow['category']); ?></td>
                                <td><?php echo velora_recipe_h($recipeRow['slug']); ?></td>
                                <td><?php echo velora_recipe_h($recipeRow['image']); ?></td>
                                <td class="recipes-row-actions">
                                    <a href="dashboard.php?edit_recipe=<?php echo (int)$recipeRow['id']; ?>#recipe-form">Edit</a>
                                    <form method="post" action="dashboard.php#recipes-section" onsubmit="return confirm('Delete this recipe?');">
                                        <input type="hidden" name="recipe_action" value="delete">
                                        <input type="hidden" name="recipe_id" value="<?php echo (int)$recipeRow['id']; ?>">
                                        <button type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="recipes-empty">No recipes found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<style>
    .recipes-dashboard-section { color: #563B2C; }
    .recipes-section-heading { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; }
    .recipes-section-heading h2 { margin:0 0 6px; color:#563B2C; }
    .recipes-section-heading p { margin:0; color:#806653; }
    .recipes-add-button, .recipes-save-button, .recipes-search-form button { display:inline-block; border:0; border-radius:7px; padding:10px 16px; background:#815C43; color:#fff; text-decoration:none; cursor:pointer; font:inherit; }
    .recipes-form-card { background:#FDF8F2; border:1px solid #D8C3B0; border-radius:10px; padding:20px; margin:18px 0; }
    .recipes-form-card h3 { margin-top:0; color:#563B2C; }
    .recipes-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .recipes-form-grid label { display:flex; flex-direction:column; gap:7px; font-weight:600; }
    .recipes-form-grid input, .recipes-form-grid select, .recipes-form-grid textarea, .recipes-search-form input { width:100%; box-sizing:border-box; padding:10px; border:1px solid #CBB39E; border-radius:6px; background:#fff; color:#563B2C; font:inherit; }
    .recipes-form-grid small { font-weight:400; color:#806653; }
    .recipes-wide-field { grid-column:1/-1; }
    .recipes-form-actions { display:flex; align-items:center; gap:10px; margin-top:15px; }
    .recipes-cancel-button, .recipes-search-form a { color:#6F4D38; }
    .recipes-search-form { display:flex; gap:10px; align-items:center; margin:20px 0; }
    .recipes-search-form input { max-width:420px; }
    .recipes-table-wrap { overflow-x:auto; }
    .recipes-table { width:100%; border-collapse:collapse; background:#fff; }
    .recipes-table th, .recipes-table td { padding:12px 10px; border-bottom:1px solid #E5D8CC; text-align:left; vertical-align:middle; }
    .recipes-table th { background:#F4EBE1; color:#563B2C; }
    .recipes-row-actions { white-space:nowrap; }
    .recipes-row-actions a { color:#6F4D38; margin-right:10px; }
    .recipes-row-actions form { display:inline; }
    .recipes-row-actions button { border:0; background:none; color:#A13E32; text-decoration:underline; cursor:pointer; font:inherit; padding:0; }
    .recipes-empty { text-align:center !important; color:#806653; }
    .recipes-alert { padding:12px 15px; margin:12px 0; border-radius:7px; background:#F4EBE1; color:#563B2C; }
    .recipes-alert-error { background:#FBE9E6; color:#8A2F25; }
    @media(max-width:700px) { .recipes-section-heading { align-items:flex-start; flex-direction:column; } .recipes-form-grid { grid-template-columns:1fr; } .recipes-search-form { align-items:stretch; flex-direction:column; } .recipes-search-form input { max-width:none; } }
</style>
