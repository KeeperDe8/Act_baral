<?php
require_once __DIR__ . '/../partials/header.php';
require_roles(['staff','admin']);

$pdo = db();
$message = '';
$error = '';

if (is_post() && isset($_POST['add_product'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    if ($name === '' || $price <= 0) {
        $error = 'Invalid product.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, created_at, updated_at)
            VALUES (:n, :d, :p, :s, :t, :t)");
        $stmt->execute([
            'n' => $name,
            'd' => $desc,
            'p' => $price,
            's' => $stock,
            't' => date('Y-m-d H:i:s'),
        ]);
        audit_log($_SESSION['user']['id'], 'product_added', 'Added product ' . $name);
        $message = 'Product added.';
    }
}

if (is_post() && isset($_POST['update_product'])) {
    $id = (int)$_POST['product_id'];
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    if ($name === '' || $price <= 0) {
        $error = 'Invalid product.';
    } else {
        $stmt = $pdo->prepare("UPDATE products SET name = :n, description = :d, price = :p, stock = :s, updated_at = :t WHERE id = :id");
        $stmt->execute([
            'n' => $name,
            'd' => $desc,
            'p' => $price,
            's' => $stock,
            't' => date('Y-m-d H:i:s'),
            'id' => $id,
        ]);
        audit_log($_SESSION['user']['id'], 'product_updated', 'Updated product ' . $id);
        $message = 'Product updated.';
    }
}

if (is_post() && isset($_POST['delete_product'])) {
    $id = (int)$_POST['product_id'];
    $pdo->prepare("DELETE FROM products WHERE id = :id")->execute(['id' => $id]);
    audit_log($_SESSION['user']['id'], 'product_deleted', 'Deleted product ' . $id);
    $message = 'Product deleted.';
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<h2>Product Management</h2>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>

<div class="grid-2">
    <div class="card">
        <h3>Add Product</h3>
        <form method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description"></textarea>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" required>
                </div>
            </div>
            <input type="submit" name="add_product" value="Add">
        </form>
    </div>

    <div class="card">
        <h3>Existing Products</h3>
        <table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= h($p['name']) ?></td>
            <td>₱<?= h($p['price']) ?></td>
            <td><?= h($p['stock']) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= h($p['id']) ?>">
                    <div class="grid-2">
                        <input type="text" name="name" value="<?= h($p['name']) ?>" required>
                        <input type="text" name="description" value="<?= h($p['description']) ?>">
                    </div>
                    <div class="grid-2">
                        <input type="number" step="0.01" name="price" value="<?= h($p['price']) ?>" required>
                        <input type="number" name="stock" value="<?= h($p['stock']) ?>" required>
                    </div>
                    <button type="submit" name="update_product">Save</button>
                </form>
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= h($p['id']) ?>">
                    <button type="submit" name="delete_product" class="secondary">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
