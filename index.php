<?php
require 'db.php';

$error = '';
$message = '';
$name = '';
$quantityInput = '';
$category = '';
$otherCategory = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $quantityInput = is_string($_POST['quantity'] ?? null) ? $_POST['quantity'] : '';
    $quantity = filter_var($quantityInput, FILTER_VALIDATE_INT);
    $category = is_string($_POST['category'] ?? null) ? $_POST['category'] : '';
    $otherCategory = trim(is_string($_POST['other_category'] ?? null) ? $_POST['other_category'] : '');
    $categories = ['Paper', 'Writing', 'Equipment', 'Other'];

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

        $query = mysqli_prepare($conn, 'INSERT INTO supplies (name, quantity, category) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($query, 'sis', $name, $quantity, $category);
        mysqli_stmt_execute($query);

        header('Location: index.php?status=added');
        exit;
    }
}

$result = mysqli_query($conn, 'SELECT id, name, quantity, category FROM supplies ORDER BY id DESC');

if (($_GET['status'] ?? '') === 'added') {
    $message = 'Supply added successfully.';
} elseif (($_GET['status'] ?? '') === 'updated') {
    $message = 'Supply updated successfully.';
} elseif (($_GET['status'] ?? '') === 'deleted') {
    $message = 'Supply deleted successfully.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Office Supplies Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Office Supplies Manager</h1>

        <?php if ($error !== ''): ?>
            <p class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if ($message !== ''): ?>
            <p class="message success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <section class="card">
            <h2>Add a supply</h2>
            <form method="post" action="index.php">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" maxlength="100" placeholder="e.g., Bond Paper" required
                       value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">

                <label for="quantity">Quantity</label>
                <input id="quantity" type="number" name="quantity" min="0" step="1" placeholder="e.g., 10" required
                       value="<?= htmlspecialchars($quantityInput, ENT_QUOTES, 'UTF-8') ?>">

                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="Paper" <?= $category === 'Paper' ? 'selected' : '' ?>>Paper</option>
                    <option value="Writing" <?= $category === 'Writing' ? 'selected' : '' ?>>Writing</option>
                    <option value="Equipment" <?= $category === 'Equipment' ? 'selected' : '' ?>>Equipment</option>
                    <option value="Other" <?= $category === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>

                <div id="otherCategoryField" <?= $category === 'Other' ? '' : 'hidden' ?>>
                    <label for="otherCategory">Specify category</label>
                    <input id="otherCategory" type="text" name="other_category" maxlength="50"
                           value="<?= htmlspecialchars($otherCategory, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <button type="submit" class="button">Add Supply</button>
            </form>
        </section>

        <section class="card">
            <h2>Saved Supplies</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php $lowStock = $row['quantity'] <= 5; ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= (int) $row['quantity'] ?></td>
                                    <td><?= htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?php if ($lowStock): ?>
                                            <span class="badge">Low Stock</span>
                                        <?php else: ?>
                                            In Stock
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                                        <form method="post" action="delete.php" class="inline-form"
                                              onsubmit="return confirm('Are you sure you want to delete this supply?');">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button type="submit" class="link-button">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No supplies found. Add one above.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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
