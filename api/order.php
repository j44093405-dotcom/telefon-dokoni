<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

function fail($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

$input   = json_decode(file_get_contents('php://input'), true) ?? [];
$items   = $input['items'] ?? [];
$name    = trim($input['name'] ?? '');
$phone   = preg_replace('/\D+/', '', $input['phone'] ?? '');
$address = trim($input['address'] ?? '');

if (!is_array($items) || count($items) === 0) fail('Savatcha bo‘sh');
if (mb_strlen($name) < 2) fail('Ismingizni kiriting');
if (strlen($phone) < 9) fail('Telefon raqamini to‘g‘ri kiriting');
if (mb_strlen($address) < 5) fail('Yetkazib berish manzilini kiriting');

try {
    $pdo->beginTransaction();
    $total = 0;
    $lines = [];
    $getProd = $pdo->prepare('SELECT id, price FROM products WHERE id = ?');
    foreach ($items as $it) {
        $id = (int)($it['id'] ?? 0);
        $qty = max(1, (int)($it['qty'] ?? 1));
        $getProd->execute([$id]);
        $p = $getProd->fetch();
        if (!$p) continue;
        $total += $p['price'] * $qty;
        $lines[] = [$id, $qty, $p['price']];
    }
    if (!$lines) throw new Exception('Mahsulot topilmadi');

    $pdo->prepare('INSERT INTO orders (total, customer_name, customer_phone, address, status) VALUES (?,?,?,?,?)')
        ->execute([$total, $name, $phone, $address, 'yangi']);
    $orderId = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)');
    foreach ($lines as [$pid, $qty, $price]) {
        $ins->execute([$orderId, $pid, $qty, $price]);
    }
    $pdo->commit();
    echo json_encode(['ok' => true, 'order_id' => $orderId, 'total' => $total], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fail('Buyurtma saqlanmadi', 500);
}
