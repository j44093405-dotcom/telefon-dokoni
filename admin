<?php
// Admin paneli: telefonlar, brendlar va buyurtmalarni ko‘rish/boshqarish
session_start();
require __DIR__ . '/../config.php';

const ADMIN_PASSWORD = 'javoxir legenda';
const ORDER_STATUSES = ['yangi' => 'Yangi', 'yetkazilmoqda' => 'Yetkazilmoqda', 'yetkazildi' => 'Yetkazildi', 'bekor' => 'Bekor qilindi'];
define('IMG_DIR', __DIR__ . '/../images/');

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n) { return number_format((int)$n, 0, '.', ' ') . ' so‘m'; }

$msg = $_GET['msg'] ?? '';
$error = '';

// ---------- Chiqish ----------
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// ---------- Kirish ----------
if (isset($_POST['login'])) {
    if (hash_equals(ADMIN_PASSWORD, (string)($_POST['password'] ?? ''))) {
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Parol noto‘g‘ri';
}

if (empty($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html lang="uz"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — kirish</title>
<style>
body{font-family:system-ui,sans-serif;background:#F7F4FF;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0}
form{background:#fff;padding:32px;border-radius:16px;box-shadow:0 8px 24px rgba(26,20,51,.12);width:320px}
h1{font-family:Georgia,serif;margin:0 0 18px;font-size:22px;color:#1A1433}
input{width:100%;padding:12px;border:1px solid #E7E2F5;border-radius:10px;font-size:16px;box-sizing:border-box;margin-bottom:12px}
button{width:100%;padding:12px;border:0;border-radius:10px;background:#FF5A36;color:#fff;font-weight:700;font-size:16px;cursor:pointer}
.err{color:#c0392b;margin-bottom:10px}
</style></head><body>
<form method="post">
  <h1>Admin kirish</h1>
  <?php if ($error): ?><div class="err"><?= h($error) ?></div><?php endif; ?>
  <input type="password" name="password" placeholder="Parol" autofocus required>
  <button type="submit" name="login" value="1">Kirish</button>
</form>
</body></html>
<?php
    exit;
}

// ---------- Amallar (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $page = $_POST['page'] ?? 'products';
    try {
        switch ($_POST['action']) {
            case 'product_save':
                $id = (int)($_POST['id'] ?? 0);
                $vals = [
                    (int)$_POST['brand_id'],
                    trim($_POST['name']),
                    (int)$_POST['storage'],
                    (int)$_POST['price'],
                    (float)$_POST['rating'],
                    (int)$_POST['stock'],
                ];
                if ($id > 0) {
                    $pdo->prepare('UPDATE products SET brand_id=?, name=?, storage=?, price=?, rating=?, stock=? WHERE id=?')
                        ->execute([...$vals, $id]);
                } else {
                    $pdo->prepare('INSERT INTO products (brand_id, name, storage, price, rating, stock) VALUES (?,?,?,?,?,?)')
                        ->execute($vals);
                    $id = (int)$pdo->lastInsertId();
                }
                $msg = 'Telefon saqlandi';
                $page = 'products';
                $up = $_FILES['photo'] ?? null;
                if ($up && $up['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($up['error'] !== UPLOAD_ERR_OK) {
                        $error = 'Telefon saqlandi, lekin rasm yuklanmadi (xato kodi ' . $up['error'] . '). Fayl juda katta bo‘lishi mumkin (php.ini: upload_max_filesize).';
                    } elseif (!is_dir(IMG_DIR) && !mkdir(IMG_DIR, 0775, true)) {
                        $error = 'Telefon saqlandi, lekin images papkasi yaratilmadi.';
                    } elseif (!is_writable(IMG_DIR)) {
                        $error = 'Telefon saqlandi, lekin images papkasiga yozish ruxsati yo‘q.';
                    } elseif (!function_exists('imagecreatefromstring')) {
                        $error = 'Telefon saqlandi, lekin PHP GD kengaytmasi yoqilmagan (php.ini da extension=gd).';
                    } else {
                        $im = @imagecreatefromstring(file_get_contents($up['tmp_name']));
                        if (!$im) {
                            $error = 'Telefon saqlandi, lekin rasm formati noto‘g‘ri (JPG, PNG yoki WebP bo‘lishi kerak).';
                        } else {
                            // Har qanday formatni JPG ga aylantiramiz: shunda brauzerda doim ochiladi
                            $flat = imagecreatetruecolor(imagesx($im), imagesy($im));
                            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
                            imagecopy($flat, $im, 0, 0, 0, 0, imagesx($im), imagesy($im));
                            imagejpeg($flat, IMG_DIR . $id . '.jpg', 90);
                            imagedestroy($flat);
                            imagedestroy($im);
                            $msg = 'Telefon va rasm saqlandi';
                        }
                    }
                }
                break;

            case 'product_delete':
                $pdo->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_POST['id']]);
                $img = IMG_DIR . (int)$_POST['id'] . '.jpg';
                if (file_exists($img)) unlink($img);
                $msg = 'Telefon o‘chirildi';
                $page = 'products';
                break;

            case 'order_status':
                $status = $_POST['status'] ?? '';
                if (array_key_exists($status, ORDER_STATUSES)) {
                    $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$status, (int)$_POST['id']]);
                    $msg = 'Buyurtma holati yangilandi';
                }
                $page = 'orders';
                break;

            case 'photo_delete':
                $img = IMG_DIR . (int)$_POST['id'] . '.jpg';
                if (file_exists($img)) unlink($img);
                $msg = 'Rasm o‘chirildi';
                $page = 'products';
                break;

            case 'brand_add':
                $color = preg_match('/^#[0-9A-Fa-f]{6}$/', $_POST['color'] ?? '') ? $_POST['color'] : '#888888';
                $pdo->prepare('INSERT INTO brands (name, color) VALUES (?,?)')->execute([trim($_POST['name']), $color]);
                $msg = 'Brend qo‘shildi';
                $page = 'brands';
                break;

            case 'brand_delete':
                $pdo->prepare('DELETE FROM brands WHERE id=?')->execute([(int)$_POST['id']]);
                $msg = 'Brend o‘chirildi';
                $page = 'brands';
                break;
        }
        if (!$error) {
            header('Location: index.php?page=' . urlencode($page) . '&msg=' . urlencode($msg));
            exit;
        }
    } catch (PDOException $e) {
        $error = ($e->getCode() === '23000')
            ? 'Bu yozuvni o‘chirib bo‘lmaydi: u boshqa jadvalda (masalan buyurtmada) ishlatilgan.'
            : 'Xato: ' . $e->getMessage();
    }
}

// ---------- Ma’lumotlar ----------
$page = $_GET['page'] ?? 'products';
$stats = [
    'products' => (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders'   => (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'revenue'  => (int)$pdo->query('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn(),
];
$brands = $pdo->query('SELECT * FROM brands ORDER BY name')->fetchAll();

?>
<!DOCTYPE html>
<html lang="uz"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — Telefon Do‘koni</title>
<style>
  :root { --ink:#1A1433; --hot:#FF5A36; --sun:#FFC93C; --paper:#F7F4FF; --line:#E7E2F5; --muted:#6E6A85; }
  * { box-sizing:border-box; }
  body { margin:0; font-family:system-ui,sans-serif; background:var(--paper); color:var(--ink); font-size:15px; }
  header { background:var(--ink); color:#fff; padding:18px 24px; display:flex; align-items:center; gap:20px; flex-wrap:wrap; }
  header h1 { font-family:Georgia,serif; font-size:20px; margin:0; margin-right:auto; }
  nav a { color:#fff; text-decoration:none; padding:8px 14px; border-radius:10px; font-weight:600; }
  nav a.active, nav a:hover { background:var(--sun); color:var(--ink); }
  nav a.logout { color:#ffb3a3; }
  main { padding:24px; max-width:1300px; margin:0 auto; }
  .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:14px; margin-bottom:22px; }
  .stat { background:#fff; border-radius:14px; padding:16px 18px; box-shadow:0 4px 14px rgba(26,20,51,.06); }
  .stat b { display:block; font-size:24px; font-family:Georgia,serif; color:var(--hot); }
  .stat span { color:var(--muted); font-size:14px; }
  .card { background:#fff; border-radius:14px; padding:20px; box-shadow:0 4px 14px rgba(26,20,51,.06); margin-bottom:22px; }
  .card h2 { font-family:Georgia,serif; margin:0 0 14px; font-size:19px; }
  .notice { padding:12px 16px; border-radius:10px; margin-bottom:16px; font-weight:600; }
  .ok { background:#DFF7EE; color:#14694F; }
  .bad { background:#FDE3DD; color:#9C2A16; }
  form.grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:12px; align-items:end; }
  label { display:flex; flex-direction:column; gap:6px; font-size:13px; color:var(--muted); font-weight:600; }
  input, select { padding:10px 12px; border:1px solid var(--line); border-radius:10px; font:inherit; color:var(--ink); background:#fff; }
  input[type=file] { padding:8px; }
  button, .btn { padding:10px 16px; border:0; border-radius:10px; background:var(--hot); color:#fff; font-weight:700; cursor:pointer; text-decoration:none; display:inline-block; font:inherit; }
  button.secondary { background:var(--ink); }
  button.danger { background:#B42318; }
  .btn.ghost { background:#fff; color:var(--ink); border:1px solid var(--line); }
  table { width:100%; border-collapse:collapse; }
  th, td { text-align:left; padding:10px 12px; border-bottom:1px solid var(--line); vertical-align:middle; }
  th { font-size:13px; color:var(--muted); font-weight:700; background:#FBF9FF; }
  .thumb { width:44px; height:44px; border-radius:8px; object-fit:contain; background:#F1ECFD; display:block; }
  .dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:6px; vertical-align:middle; }
  .actions { display:flex; gap:6px; flex-wrap:wrap; }
  .search-row { display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap; }
  .search-row input { flex:1; min-width:220px; }
  .order { border:1px solid var(--line); border-radius:12px; padding:14px; margin-bottom:12px; }
  .order-head { display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; font-weight:700; }
  .order-head span { color:var(--muted); font-weight:400; }
  .order ul { margin:10px 0 0; padding-left:18px; color:var(--muted); }
  .muted { color:var(--muted); }
  @media (max-width:700px) { th:nth-child(n+6), td:nth-child(n+6) { display:none; } }
</style>
</head>
<body>

<header>
  <h1>Telefon Do‘koni — Admin</h1>
  <nav>
    <a href="?page=products" class="<?= $page==='products'?'active':'' ?>">Telefonlar</a>
    <a href="?page=orders" class="<?= $page==='orders'?'active':'' ?>">Buyurtmalar</a>
    <a href="?page=brands" class="<?= $page==='brands'?'active':'' ?>">Brendlar</a>
    <a href="../index.html" target="_blank">Do‘konni ochish</a>
    <a href="?logout=1" class="logout">Chiqish</a>
  </nav>
</header>

<main>
  <div class="stats">
    <div class="stat"><b><?= $stats['products'] ?></b><span>Telefonlar soni</span></div>
    <div class="stat"><b><?= $stats['orders'] ?></b><span>Buyurtmalar soni</span></div>
    <div class="stat"><b><?= money($stats['revenue']) ?></b><span>Jami tushum</span></div>
  </div>

  <?php if ($msg): ?><div class="notice ok"><?= h($msg) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="notice bad"><?= h($error) ?></div><?php endif; ?>

<?php if ($page === 'products'):
    $editId = (int)($_GET['edit'] ?? 0);
    $ep = ['id'=>0,'brand_id'=>'','name'=>'','storage'=>128,'price'=>'','rating'=>4.5,'stock'=>10];
    if ($editId) {
        $st = $pdo->prepare('SELECT * FROM products WHERE id=?');
        $st->execute([$editId]);
        $ep = $st->fetch() ?: $ep;
    }
    $q = trim($_GET['q'] ?? '');
    $st = $pdo->prepare('SELECT p.*, b.name AS brand, b.color FROM products p JOIN brands b ON b.id=p.brand_id
                         WHERE p.name LIKE ? OR b.name LIKE ? ORDER BY p.id');
    $st->execute(["%$q%", "%$q%"]);
    $list = $st->fetchAll();
?>
  <div class="card">
    <h2><?= $editId ? 'Telefonni tahrirlash #' . $editId : 'Yangi telefon qo‘shish' ?></h2>
    <form class="grid" method="post" enctype="multipart/form-data">
      <input type="hidden" name="action" value="product_save">
      <input type="hidden" name="page" value="products">
      <input type="hidden" name="id" value="<?= (int)$ep['id'] ?>">
      <label>Brend
        <select name="brand_id" required>
          <?php foreach ($brands as $b): ?>
            <option value="<?= $b['id'] ?>" <?= ((int)$ep['brand_id'] === (int)$b['id']) ? 'selected' : '' ?>><?= h($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Nomi<input name="name" value="<?= h($ep['name']) ?>" required></label>
      <label>Xotira (GB)
        <select name="storage">
          <?php foreach ([64,128,256,512,1024] as $gb): ?>
            <option value="<?= $gb ?>" <?= ((int)$ep['storage'] === $gb) ? 'selected' : '' ?>><?= $gb ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Narx (so‘m)<input type="number" name="price" min="0" step="50000" value="<?= h($ep['price']) ?>" required></label>
      <label>Reyting<input type="number" name="rating" min="0" max="5" step="0.1" value="<?= h($ep['rating']) ?>"></label>
      <label>Ombor (dona)<input type="number" name="stock" min="0" value="<?= h($ep['stock']) ?>"></label>
      <label>Rasm (JPG)<input type="file" name="photo" accept="image/*"></label>
      <?php if ($editId && file_exists(IMG_DIR . $editId . '.jpg')): ?>
      <div>
        <a href="../images/<?= $editId ?>.jpg" target="_blank" title="Katta ko‘rish"><img class="thumb" style="width:90px;height:90px" src="../images/<?= $editId ?>.jpg?v=<?= time() ?>" alt=""></a>
      </div>
      <?php endif; ?>
      <div class="actions">
        <button type="submit"><?= $editId ? 'Saqlash' : 'Qo‘shish' ?></button>
        <?php if ($editId): ?><a class="btn ghost" href="?page=products">Bekor qilish</a><?php endif; ?>
      </div>
    </form>
    <p class="muted" style="margin:10px 0 0">Rasm nomi telefon ID raqamiga qarab saqlanadi (masalan, 5-telefon uchun 5.jpg).</p>
  </div>

  <div class="card">
    <h2>Telefonlar (<?= count($list) ?>)</h2>
    <form class="search-row" method="get">
      <input type="hidden" name="page" value="products">
      <input name="q" value="<?= h($q) ?>" placeholder="Nomi yoki brend bo‘yicha qidirish">
      <button class="secondary" type="submit">Qidirish</button>
    </form>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>ID</th><th>Rasm</th><th>Brend</th><th>Nomi</th><th>Xotira</th><th>Narx</th><th>Reyting</th><th>Ombor</th><th>Amallar</th></tr></thead>
      <tbody>
      <?php foreach ($list as $p): $img = file_exists(IMG_DIR . $p['id'] . '.jpg'); ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?php if ($img): ?><a href="../images/<?= $p['id'] ?>.jpg" target="_blank" title="Katta ko‘rish"><img class="thumb" src="../images/<?= $p['id'] ?>.jpg" alt=""></a><?php else: ?><span class="dot" style="background:<?= h($p['color']) ?>;width:28px;height:28px;border-radius:8px"></span><?php endif; ?></td>
          <td><span class="dot" style="background:<?= h($p['color']) ?>"></span><?= h($p['brand']) ?></td>
          <td><?= h($p['name']) ?></td>
          <td><?= (int)$p['storage'] ?> GB</td>
          <td><?= money($p['price']) ?></td>
          <td><?= h($p['rating']) ?></td>
          <td><?= (int)$p['stock'] ?></td>
          <td>
            <div class="actions">
              <a class="btn ghost" href="?page=products&edit=<?= $p['id'] ?>">Tahrirlash</a>
              <?php if ($img): ?>
              <form method="post" onsubmit="return confirm('Faqat rasm o‘chirilsinmi? Telefon qoladi.')" style="margin:0">
                <input type="hidden" name="action" value="photo_delete">
                <input type="hidden" name="page" value="products">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button class="secondary" type="submit">Rasmni o‘chirish</button>
              </form>
              <?php endif; ?>
              <form method="post" onsubmit="return confirm('Telefon o‘chirilsinmi?')" style="margin:0">
                <input type="hidden" name="action" value="product_delete">
                <input type="hidden" name="page" value="products">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button class="danger" type="submit">O‘chirish</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>

<?php elseif ($page === 'orders'):
    $orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
    $itemsSt = $pdo->prepare('SELECT oi.qty, oi.price, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');
?>
  <div class="card">
    <h2>Buyurtmalar (<?= count($orders) ?>)</h2>
    <?php if (!$orders): ?><p class="muted">Hozircha buyurtma yo‘q.</p><?php endif; ?>
    <?php foreach ($orders as $o):
        $itemsSt->execute([$o['id']]);
        $items = $itemsSt->fetchAll(); ?>
      <div class="order">
        <div class="order-head">
          <div>Buyurtma #<?= $o['id'] ?> <span><?= h($o['created_at']) ?></span></div>
          <div><?= money($o['total']) ?> · <b><?= h(ORDER_STATUSES[$o['status']] ?? $o['status']) ?></b></div>
        </div>
        <div class="muted" style="margin-top:6px">
          <b style="color:var(--ink)"><?= h($o['customer_name'] ?: '—') ?></b> · <?= h($o['customer_phone'] ?: '—') ?><br>
          <?= h($o['address'] ?: '—') ?>
        </div>
        <ul>
          <?php foreach ($items as $it): ?>
            <li><?= h($it['name']) ?> — <?= (int)$it['qty'] ?> dona × <?= money($it['price']) ?></li>
          <?php endforeach; ?>
        </ul>
        <form method="post" class="search-row" style="margin:10px 0 0">
          <input type="hidden" name="action" value="order_status">
          <input type="hidden" name="page" value="orders">
          <input type="hidden" name="id" value="<?= $o['id'] ?>">
          <select name="status">
            <?php foreach (ORDER_STATUSES as $k => $label): ?>
              <option value="<?= $k ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= h($label) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="secondary">Holatni saqlash</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

<?php elseif ($page === 'brands'): ?>
  <div class="card">
    <h2>Yangi brend qo‘shish</h2>
    <form class="grid" method="post">
      <input type="hidden" name="action" value="brand_add">
      <input type="hidden" name="page" value="brands">
      <label>Nomi<input name="name" required></label>
      <label>Rang<input type="color" name="color" value="#888888"></label>
      <div><button type="submit">Qo‘shish</button></div>
    </form>
  </div>
  <div class="card">
    <h2>Brendlar (<?= count($brands) ?>)</h2>
    <table>
      <thead><tr><th>ID</th><th>Rang</th><th>Nomi</th><th>Amal</th></tr></thead>
      <tbody>
      <?php foreach ($brands as $b): ?>
        <tr>
          <td><?= $b['id'] ?></td>
          <td><span class="dot" style="background:<?= h($b['color']) ?>;width:22px;height:22px;border-radius:6px"></span></td>
          <td><?= h($b['name']) ?></td>
          <td>
            <form method="post" onsubmit="return confirm('Brend o‘chirilsinmi? (avval uning telefonlarini o‘chiring)')" style="margin:0">
              <input type="hidden" name="action" value="brand_delete">
              <input type="hidden" name="page" value="brands">
              <input type="hidden" name="id" value="<?= $b['id'] ?>">
              <button class="danger" type="submit">O‘chirish</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</main>
</body></html>
