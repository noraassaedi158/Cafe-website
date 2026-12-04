<?php
// ===== قسم التقييمات (مشاعل) =====
// $conn جاي من db.php لأن dashboard.php مسوي له include
require_once __DIR__ . "/../db.php";
// ترجع لصفحة الـ dashboard بعد أي عملية، عشان لو حدثتي الصفحة ما تتكرر العملية
function review_redirect($msg) {
    echo "<script>location.href = 'dashboard.php?review_msg=$msg#reviews-section';</script>";
    exit;
}

// =====================================================
// 1) استقبال الإضافة والتعديل والحذف (POST)
// =====================================================
if (isset($_POST['review_action'])) {
    $action = $_POST['review_action'];

    // ----- الحذف -----
    if ($action == "delete") {
        $id = (int) $_POST['id'];
        $stmt = mysqli_prepare($conn, "DELETE FROM reviews WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        review_redirect("deleted");
    }

    // ----- الإضافة والتعديل: نتحقق من البيانات أول -----
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $rating = (int) $_POST['rating'];
    $feedback = trim($_POST['feedback']);

    if ($name == "" || $feedback == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $rating < 1 || $rating > 5) {
        review_redirect("error");
    }

    if ($action == "add") {
        $stmt = mysqli_prepare($conn, "INSERT INTO reviews (name, email, rating, feedback) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssis", $name, $email, $rating, $feedback);
        mysqli_stmt_execute($stmt);
        review_redirect("added");
    }

    if ($action == "update") {
        $id = (int) $_POST['id'];
        $stmt = mysqli_prepare($conn, "UPDATE reviews SET name = ?, email = ?, rating = ?, feedback = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssisi", $name, $email, $rating, $feedback, $id);
        mysqli_stmt_execute($stmt);
        review_redirect("updated");
    }
}

// =====================================================
// 2) إذا ضغطتي Edit: نجيب بيانات التقييم عشان تنعرض في الفورم
// =====================================================
$edit_review = null;
if (isset($_GET['review_edit'])) {
    $id = (int) $_GET['review_edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM reviews WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit_review = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// =====================================================
// 3) البحث وجلب التقييمات
// =====================================================
$review_search = isset($_GET['review_search']) ? trim($_GET['review_search']) : "";

if ($review_search !== "") {
    $stmt = mysqli_prepare($conn, "SELECT * FROM reviews WHERE name LIKE ? OR feedback LIKE ? ORDER BY id DESC");
    $like = "%" . $review_search . "%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $reviews = mysqli_stmt_get_result($stmt);
} else {
    $reviews = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC");
}

// رسائل النجاح والخطأ
$review_messages = [
    "added"   => "Review added successfully.",
    "updated" => "Review updated successfully.",
    "deleted" => "Review deleted successfully.",
    "error"   => "Please fill all fields correctly (valid email, rating 1 to 5)."
];
$review_msg = isset($_GET['review_msg']) ? $_GET['review_msg'] : "";
?>

<style>
    #reviews-section {
        max-width: 1000px;
        margin: 30px auto;
        padding: 20px;
        background-color: #c4a380;
        border: 3px solid #563B2C;
        border-radius: 10px;
        color: #563B2C;
    }
    #reviews-section h2,
    #reviews-section h3 {
        text-align: center;
    }
    .review-search {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 15px;
    }
    .review-search input,
    .review-form input,
    .review-form select,
    .review-form textarea {
        padding: 8px;
        border: 2px solid #815C43;
        border-radius: 10px;
        background-color: #E9D8C4;
        box-sizing: border-box;
    }
    .review-search input {
        width: 50%;
    }
    /* فورم الإضافة والتعديل */
    .review-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 25px;
    }
    .review-form textarea {
        grid-column: 1 / 3;
    }
    .review-buttons {
        grid-column: 1 / 3;
        text-align: center;
    }
    .review-btn {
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
    .review-btn:hover {
        background-color: #815C43;
    }
    .review-btn.delete {
        background-color: #B85B56;
    }
    .review-msg {
        text-align: center;
        font-weight: bold;
        padding: 10px;
        border-radius: 10px;
        background-color: #E9D8C4;
    }
    .review-msg.error {
        color: #B85B56;
    }
    .review-table {
        width: 100%;
        border-collapse: collapse;
        background-color: #E9D8C4;
    }
    .review-table th,
    .review-table td {
        border: 2px solid #815C43;
        padding: 8px;
        text-align: center;
    }
    .review-table th {
        background-color: #815C43;
        color: #E9D8C4;
    }
    .review-table form {
        display: inline;
    }
    @media (max-width: 767px) {
        #reviews-section {
            overflow-x: auto;
            margin: 15px;
        }
        .review-search input {
            width: 100%;
        }
        .review-form {
            grid-template-columns: 1fr;
        }
        .review-form textarea,
        .review-buttons {
            grid-column: 1;
        }
    }
</style>

<section id="reviews-section">
    <h2>Reviews</h2>

    <!-- رسالة بعد أي عملية -->
    <?php if (isset($review_messages[$review_msg])) { ?>
        <p class="review-msg <?php echo $review_msg == 'error' ? 'error' : ''; ?>">
            <?php echo $review_messages[$review_msg]; ?>
        </p>
    <?php } ?>

    <!-- فورم الإضافة والتعديل (نفس الفورم: إذا فيه Edit يتعبى ببيانات التقييم) -->
    <h3><?php echo $edit_review ? "Edit Review #" . $edit_review['id'] : "Add New Review"; ?></h3>

    <form method="post" action="dashboard.php" class="review-form">
        <input type="hidden" name="review_action" value="<?php echo $edit_review ? 'update' : 'add'; ?>">
        <input type="hidden" name="id" value="<?php echo $edit_review ? $edit_review['id'] : ''; ?>">

        <input type="text" name="name" placeholder="Name" required
               value="<?php echo $edit_review ? htmlspecialchars($edit_review['name']) : ''; ?>">

        <input type="email" name="email" placeholder="Email" required
               value="<?php echo $edit_review ? htmlspecialchars($edit_review['email']) : ''; ?>">

        <select name="rating" required>
            <option value="">Rating</option>
            <?php for ($i = 1; $i <= 5; $i++) { ?>
                <option value="<?php echo $i; ?>"
                    <?php echo ($edit_review && $edit_review['rating'] == $i) ? 'selected' : ''; ?>>
                    <?php echo str_repeat("★", $i); ?>
                </option>
            <?php } ?>
        </select>

        <textarea name="feedback" placeholder="Feedback" required><?php echo $edit_review ? htmlspecialchars($edit_review['feedback']) : ''; ?></textarea>

        <div class="review-buttons">
            <button type="submit" class="review-btn">
                <?php echo $edit_review ? "Save Changes" : "Add Review"; ?>
            </button>
            <?php if ($edit_review) { ?>
                <a href="dashboard.php#reviews-section" class="review-btn">Cancel</a>
            <?php } ?>
        </div>
    </form>

    <!-- فورم البحث -->
    <form method="get" action="dashboard.php#reviews-section" class="review-search">
        <input type="text" name="review_search" placeholder="Search by name or feedback..."
               value="<?php echo htmlspecialchars($review_search); ?>">
        <button type="submit" class="review-btn">Search</button>
        <a href="dashboard.php#reviews-section" class="review-btn">Show all</a>
    </form>

    <!-- جدول التقييمات -->
    <table class="review-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Rating</th>
            <th>Feedback</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>

        <?php if (mysqli_num_rows($reviews) == 0) { ?>
            <tr><td colspan="7">No reviews found.</td></tr>
        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($reviews)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo str_repeat("★", $row['rating']); ?></td>
                <td><?php echo htmlspecialchars($row['feedback']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <!-- تعديل -->
                    <a href="dashboard.php?review_edit=<?php echo $row['id']; ?>#reviews-section" class="review-btn">Edit</a>

                    <!-- حذف (يسألك قبل ما يحذف) -->
                    <form method="post" action="dashboard.php"
                          onsubmit="return confirm('Delete this review?');">
                        <input type="hidden" name="review_action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="review-btn delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</section>
