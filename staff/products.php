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

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Product Management</h2>
        <div class="text-muted">Add, update, and manage PC parts inventory</div>
    </div>
</div>

<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header fw-semibold">Add Product</div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Name</label>
                        <input class="form-control" type="text" name="name" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Price</label>
                        <input class="form-control" type="number" step="0.01" name="price" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stock</label>
                        <input class="form-control" type="number" name="stock" required>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit" name="add_product">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header fw-semibold">Existing Products</div>
            <div class="card-body">
                <?php if (!$products): ?>
                    <div class="text-muted">No products found.</div>
                <?php else: ?>
                    <div class="accordion" id="productsAccordion">
                        <?php foreach ($products as $p): $collapseId = 'collapseProduct' . $p['id']; $headingId = 'headingProduct' . $p['id']; ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="<?= h($headingId) ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= h($collapseId) ?>" aria-expanded="false" aria-controls="<?= h($collapseId) ?>">
                                        <div class="d-flex flex-wrap align-items-center gap-2 w-100">
                                            <span class="fw-semibold"><?= h($p['name']) ?></span>
                                            <span class="text-muted">₱<?= h($p['price']) ?></span>
                                            <span class="ms-auto badge text-bg-secondary">Stock: <?= h($p['stock']) ?></span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="<?= h($collapseId) ?>" class="accordion-collapse collapse" aria-labelledby="<?= h($headingId) ?>" data-bs-parent="#productsAccordion">
                                    <div class="accordion-body">
                                        <form method="post" class="row g-2 align-items-end">
                                            <input type="hidden" name="product_id" value="<?= h($p['id']) ?>">
                                            <div class="col-12">
                                                <label class="form-label">Name</label>
                                                <input class="form-control" type="text" name="name" value="<?= h($p['name']) ?>" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Description</label>
                                                <input class="form-control" type="text" name="description" value="<?= h((string)$p['description']) ?>">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Price</label>
                                                <input class="form-control" type="number" step="0.01" name="price" value="<?= h($p['price']) ?>" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Stock</label>
                                                <input class="form-control" type="number" name="stock" value="<?= h($p['stock']) ?>" required>
                                            </div>
                                            <div class="col-12 d-flex gap-2 mt-2">
                                                <button class="btn btn-outline-primary" type="submit" name="update_product">Save</button>
                                                <button class="btn btn-outline-danger" type="submit" name="delete_product" onclick="return confirm('Delete this product?');">Delete</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
