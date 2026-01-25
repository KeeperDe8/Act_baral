<?php
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/audit.php';

function get_products(): array {
    $pdo = db();
    return $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
}

function get_or_create_cart(int $userId): int {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id = :u LIMIT 1");
    $stmt->execute(['u' => $userId]);
    $row = $stmt->fetch();
    if ($row) {
        return (int)$row['id'];
    }
    $now = date('Y-m-d H:i:s');
    $ins = $pdo->prepare("INSERT INTO carts (user_id, created_at, updated_at) VALUES (:u, :c, :c)");
    $ins->execute(['u' => $userId, 'c' => $now]);
    return (int)$pdo->lastInsertId();
}

function add_to_cart(int $userId, int $productId, int $qty): void {
    $pdo = db();
    $cartId = get_or_create_cart($userId);
    $now = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = :c AND product_id = :p");
    $stmt->execute(['c' => $cartId, 'p' => $productId]);
    $item = $stmt->fetch();

    if ($item) {
        $newQty = (int)$item['quantity'] + $qty;
        $upd = $pdo->prepare("UPDATE cart_items SET quantity = :q, updated_at = :u WHERE id = :id");
        $upd->execute(['q' => $newQty, 'u' => $now, 'id' => $item['id']]);
    } else {
        $ins = $pdo->prepare("INSERT INTO cart_items (cart_id, product_id, quantity, created_at, updated_at)
            VALUES (:c, :p, :q, :t, :t)");
        $ins->execute(['c' => $cartId, 'p' => $productId, 'q' => $qty, 't' => $now]);
    }

    audit_log($userId, 'add_to_cart', 'Added product ' . $productId . ' qty ' . $qty);
}

function get_cart_items(int $userId): array {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT ci.id, ci.quantity, p.name, p.price, p.stock, p.id AS product_id
        FROM carts c
        JOIN cart_items ci ON ci.cart_id = c.id
        JOIN products p ON p.id = ci.product_id
        WHERE c.user_id = :u");
    $stmt->execute(['u' => $userId]);
    return $stmt->fetchAll();
}

function update_cart_item(int $itemId, int $qty): void {
    $pdo = db();
    $stmt = $pdo->prepare("UPDATE cart_items SET quantity = :q, updated_at = :u WHERE id = :id");
    $stmt->execute(['q' => $qty, 'u' => date('Y-m-d H:i:s'), 'id' => $itemId]);
}

function delete_cart_item(int $itemId): void {
    $pdo = db();
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = :id");
    $stmt->execute(['id' => $itemId]);
}

function checkout_cart(int $userId): int {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT ci.id, ci.quantity, p.id AS product_id, p.price, p.stock
            FROM carts c
            JOIN cart_items ci ON ci.cart_id = c.id
            JOIN products p ON p.id = ci.product_id
            WHERE c.user_id = :u FOR UPDATE");
        $stmt->execute(['u' => $userId]);
        $items = $stmt->fetchAll();
        if (!$items) {
            $pdo->rollBack();
            return 0;
        }

        foreach ($items as $item) {
            if ((int)$item['stock'] < (int)$item['quantity']) {
                $pdo->rollBack();
                return -1; // insufficient stock
            }
        }

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $now = date('Y-m-d H:i:s');
        $ins = $pdo->prepare("INSERT INTO orders (user_id, status, total, created_at) VALUES (:u, 'pending', :t, :c)");
        $ins->execute(['u' => $userId, 't' => $total, 'c' => $now]);
        $orderId = (int)$pdo->lastInsertId();

        $itemIns = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price)
            VALUES (:o, :p, :q, :pr)");
        $stockUpd = $pdo->prepare("UPDATE products SET stock = stock - :q, updated_at = :t WHERE id = :p");
        foreach ($items as $item) {
            $itemIns->execute([
                'o' => $orderId,
                'p' => $item['product_id'],
                'q' => $item['quantity'],
                'pr' => $item['price'],
            ]);
            $stockUpd->execute([
                'q' => $item['quantity'],
                't' => $now,
                'p' => $item['product_id'],
            ]);
        }

        $pdo->prepare("DELETE FROM cart_items WHERE cart_id IN (SELECT id FROM carts WHERE user_id = :u)")
            ->execute(['u' => $userId]);

        $pdo->commit();
        audit_log($userId, 'checkout', 'Order created #' . $orderId);
        return $orderId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function get_orders(): array {
    $pdo = db();
    $stmt = $pdo->query("SELECT o.*, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.id DESC");
    return $stmt->fetchAll();
}

function get_orders_for_user(int $userId): array {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = :u ORDER BY id DESC");
    $stmt->execute(['u' => $userId]);
    return $stmt->fetchAll();
}

function approve_order(int $orderId, int $staffId): void {
    $pdo = db();
    $stmt = $pdo->prepare("UPDATE orders
        SET status = 'approved', approved_at = :a, approved_by = :s
        WHERE id = :id AND status = 'pending'");
    $stmt->execute([
        'a' => date('Y-m-d H:i:s'),
        's' => $staffId,
        'id' => $orderId,
    ]);
    audit_log($staffId, 'order_approved', 'Order approved #' . $orderId);
}

function ship_order(int $orderId, int $staffId): void {
    $pdo = db();
    $stmt = $pdo->prepare("UPDATE orders
        SET status = 'shipped'
        WHERE id = :id AND status IN ('approved','pending')");
    $stmt->execute([
        'id' => $orderId,
    ]);
    audit_log($staffId, 'order_shipped', 'Order shipped #' . $orderId);
}
