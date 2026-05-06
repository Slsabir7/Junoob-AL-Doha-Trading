<?php
// api.php - REST API Handler
require_once 'includes/db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'search':
        $q = '%' . sanitize($_GET['q'] ?? '') . '%';
        $stmt = $pdo->prepare("SELECT id, name, price, sale_price, image FROM products WHERE (name LIKE ? OR description LIKE ?) AND is_active = 1 LIMIT 8");
        $stmt->execute([$q, $q]);
        echo json_encode(['products' => $stmt->fetchAll()]);
        break;

    case 'coupon':
        $code = sanitize($_GET['code'] ?? '');
        $total = floatval($_GET['total'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) AND used_count < max_uses");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        if (!$coupon) { echo json_encode(['success' => false, 'message' => 'Invalid or expired coupon']); break; }
        if ($total < $coupon['min_order']) { echo json_encode(['success' => false, 'message' => 'Minimum order ر.ق' . $coupon['min_order'] . ' required']); break; }
        $discount = $coupon['type'] === 'percentage' ? $total * ($coupon['value'] / 100) : $coupon['value'];
        echo json_encode(['success' => true, 'discount' => $discount, 'type' => $coupon['type'], 'value' => $coupon['value']]);
        break;

    case 'place_order':
        if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Please login']); break; }
        $cart = json_decode($_POST['cart'] ?? '[]', true);
        if (empty($cart)) { echo json_encode(['success' => false, 'message' => 'Cart is empty']); break; }

        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
        $shipping = $subtotal > 200 ? 0 : 10;
        $discount = 0;

        // Apply coupon
        $coupon_code = sanitize($_POST['coupon'] ?? '');
        if ($coupon_code) {
            $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1");
            $stmt->execute([$coupon_code]);
            $coupon = $stmt->fetch();
            if ($coupon) {
                $discount = $coupon['type'] === 'percentage' ? $subtotal * ($coupon['value']/100) : $coupon['value'];
                $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?")->execute([$coupon['id']]);
            }
        }

        $final = max(0, $subtotal - $discount + $shipping);
        $order_number = generateOrderNumber();

        try {
            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO orders (user_id, order_number, total_price, discount, shipping_fee, final_price, payment_method, shipping_name, shipping_phone, shipping_address, shipping_city, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
                ->execute([$_SESSION['user_id'], $order_number, $subtotal, $discount, $shipping, $final,
                    sanitize($_POST['payment_method'] ?? 'cod'),
                    sanitize($_POST['shipping_name'] ?? ''),
                    sanitize($_POST['shipping_phone'] ?? ''),
                    sanitize($_POST['shipping_address'] ?? ''),
                    sanitize($_POST['shipping_city'] ?? ''),
                    sanitize($_POST['notes'] ?? '')]);
            $order_id = $pdo->lastInsertId();
            foreach ($cart as $item) {
                $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$order_id, $item['id'], $item['name'], $item['image'], $item['qty'], $item['price'], $item['price'] * $item['qty']]);
                $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?")->execute([$item['qty'], $item['id']]);
            }
            $pdo->commit();
            echo json_encode(['success' => true, 'order_number' => $order_number, 'order_id' => $order_id]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Order failed: ' . $e->getMessage()]);
        }
        break;

    case 'add_review':
        if (!isLoggedIn()) { echo json_encode(['success' => false]); break; }
        $product_id = intval($_POST['product_id'] ?? 0);
        $rating = intval($_POST['rating'] ?? 5);
        $title = sanitize($_POST['title'] ?? '');
        $comment = sanitize($_POST['comment'] ?? '');
        try {
            $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, title, comment) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), title=VALUES(title), comment=VALUES(comment)")
                ->execute([$product_id, $_SESSION['user_id'], $rating, $title, $comment]);
            redirect("product.php?id=$product_id");
        } catch (Exception $e) {
            redirect("product.php?id=$product_id");
        }
        break;

    case 'toggle_wishlist':
        if (!isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Login required']); break; }
        $product_id = intval($_POST['product_id'] ?? 0);
        $check = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
        $check->execute([$_SESSION['user_id'], $product_id]);
        if ($check->fetch()) {
            $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$_SESSION['user_id'], $product_id]);
            echo json_encode(['success' => true, 'action' => 'removed']);
        } else {
            $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $product_id]);
            echo json_encode(['success' => true, 'action' => 'added']);
        }
        break;

    default:
        echo json_encode(['error' => 'Unknown action']);
}
