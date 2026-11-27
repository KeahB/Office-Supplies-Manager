<?php
require 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query = mysqli_prepare($conn, 'SELECT * FROM supplies WHERE id = ?');
mysqli_stmt_bind_param($query, 'i', $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$supply = mysqli_fetch_assoc($result);

if (!$supply) {
    exit('Supply not found. <a href="index.php">Go back</a>.');
}

$error = '';
$name = $supply['name'];
$quantityInput = $supply['quantity'];
$categories = ['Paper', 'Writing', 'Equipment', 'Other'];
$category = $supply['category'];
$otherCategory = '';

if (!in_array(strtolower($category), ['paper', 'writing', 'equipment', 'other'], true)) {
    $category = 'Other';
    $otherCategory = $supply['category'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $quantityInput = is_string($_POST['quantity'] ?? null) ? $_POST['quantity'] : '';
    $quantity = filter_var($quantityInput, FILTER_VALIDATE_INT);
    $category = is_string($_POST['category'] ?? null) ? $_POST['category'] : '';
    $otherCategory = trim(is_string($_POST['other_category'] ?? null) ? $_POST['other_category'] : '');

    if ($name === '' || strlen($name) > 100) {
        $error = 'Enter a name between 1 and 100 characters.';
    } elseif (!preg_match('/[a-zA-Z]/', $name)) {
        $error = 'The name must include at least one letter, like Bond Paper or A4 Paper.';
    } elseif ($quantity === false || $quantity < 0 || $quantity > 2147483647) {
        $error = 'Quantity must be a whole number between 0 and 2,147,483,647.';
    } elseif (!in_array($category, $categories, true)) {
        $error = 'Choose a category from the list.';
    } elseif ($category === 'Other' && $otherCategory === '') {
        $error = 'Please specify the category.';
    } elseif ($category === 'Other' && strlen($otherCategory) > 50) {
        $error = 'The category must be 50 characters or fewer.';
    } else {
        if ($category === 'Other') {
            $category = $otherCategory;
        }

        $update = mysqli_prepare($conn, 'UPDATE supplies SET name = ?, quantity = ?, category = ? WHERE id = ?');
        mysqli_stmt_bind_param($update, 'sisi', $name, $quantity, $category, $id);
        mysqli_stmt_execute($update);

        header('Location: index.php?status=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Supply</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card">
            <h1>Edit Supply</h1>

            <?php if ($error !== ''): ?>
                <p class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="edit.php?id=<?= $id ?>">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" maxlength="100" required
                       value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">

                <label for="quantity">Quantity</label>
                <input id="quantity" type="number" name="quantity" min="0" step="1" required
                       value="<?= htmlspecialchars((string) $quantityInput, ENT_QUOTES, 'UTF-8') ?>">

                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <?php foreach ($categories as $option): ?>
                        <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                            <?= strcasecmp($category, $option) === 0 ? 'selected' : '' ?>>
                            <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div id="otherCategoryField" <?= $category === 'Other' ? '' : 'hidden' ?>>
                    <label for="otherCategory">Specify category</label>
                    <input id="otherCategory" type="text" name="other_category" maxlength="50"
                           value="<?= htmlspecialchars($otherCategory, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <button type="submit" class="button">Save Changes</button>
                <a href="index.php" class="cancel-link">Cancel</a>
            </form>
        </section>
    </main>
    <script>
        const categorySelect = document.getElementById('category');
        const otherCategoryField = document.getElementById('otherCategoryField');
        const otherCategoryInput = document.getElementById('otherCategory');

        function showOtherCategory() {
            const isOther = categorySelect.value === 'Other';
            otherCategoryField.hidden = !isOther;
            otherCategoryInput.required = isOther;
        }

        categorySelect.addEventListener('change', showOtherCategory);
        showOtherCategory();
    </script>
</body>
</html>
