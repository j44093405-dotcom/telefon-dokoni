  <?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$q     = trim($_GET['q'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$sort  = $_GET['sort'] ?? 'default';

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(p.name LIKE ? OR b.name LIKE ?)';
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($brand !== '') {
    $where[] = 'b.name = ?';
    $params[] = $brand;
}
$orderBy = [
    'price-asc'  => 'p.price ASC',
    'price-desc' => 'p.price DESC',
    'rating'     => 'p.rating DESC',
    'name'       => 'p.name ASC',
][$sort] ?? 'p.id ASC';

$sql = 'SELECT p.id, p.name, p.storage, p.price, p.rating, p.stock, b.name AS brand, b.color
        FROM products p JOIN brands b ON b.id = p.brand_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY $orderBy";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = [];
foreach ($stmt->fetchAll() as $row) {
    $file = __DIR__ . '/../images/' . $row['id'] . '.jpg';
    $products[] = [
        'id' => (int)$row['id'],
        'brand' => $row['brand'],
        'name' => $row['name'],
        'color' => $row['color'],
        'storage' => (int)$row['storage'],
        'price' => (int)$row['price'],
        'rating' => (float)$row['rating'],
        'stock' => (int)$row['stock'],
        'img' => file_exists($file) ? 'images/' . $row['id'] . '.jpg' : null,
    ];
}

$brands = array_column($pdo->query('SELECT name FROM brands ORDER BY name')->fetchAll(), 'name');

echo json_encode(['ok' => true, 'products' => $products, 'brands' => $brands], JSON_UNESCAPED_UNICODE);
