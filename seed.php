<?php
// Bir marta ishga tushiring: http://localhost/telefon-dokoni/seed.php
// Ishlatgach bu faylni o‘chirib tashlang.
require __DIR__ . '/config.php';

$BRANDS = [
  ['Apple','#5B6770',9.0,['iPhone 15','iPhone 14','iPhone 13','iPhone 12','iPhone SE']],
  ['Samsung','#1F3A93',8.0,['Galaxy S24','Galaxy S23','Galaxy A55','Galaxy A35','Galaxy Z Flip5']],
  ['Xiaomi','#E8702A',6.0,['Xiaomi 14','Xiaomi 13T','Redmi Note 13','Redmi 13C','Poco X6']],
  ['Realme','#E9B400',5.0,['Realme 12','Realme 11','Realme C67','Realme GT 5','Realme Note 50']],
  ['Infinix','#2E8B57',3.5,['Zero 30','Note 40','Hot 40','Smart 8','GT 20']],
  ['Tecno','#7A3E9D',3.2,['Camon 30','Spark 20','Phantom V Fold','Pova 6','Pop 8']],
  ['Vivo','#3B82B8',6.5,['V30','V29','Y36','X100','Y17s']],
  ['Oppo','#2A7F62',6.0,['Reno 12','Reno 11','A78','A58','Find X7']],
  ['Huawei','#B3283B',8.0,['P60','Nova 12','Mate 60','Pura 70','Y9a']],
  ['Honor','#1C6E8C',6.0,['Magic6','Magic5','X8b','200','90']],
  ['Motorola','#4C5B8A',4.5,['Edge 50','Moto G84','Razr 40','G13','Moto G54']],
  ['Nokia','#2C5CA8',2.5,['G42','G22','C32','X30','C12']],
  ['OnePlus','#A31D2A',9.0,['12','11','Nord CE4','Nord 3','Open']],
  ['Google','#C7893B',8.0,['Pixel 8','Pixel 8a','Pixel 7','Pixel 7a','Pixel Fold']],
  ['Asus','#3A3F47',10.0,['ROG Phone 8','Zenfone 10','ROG Phone 7','Zenfone 9','ROG Phone 6']],
  ['Sony','#33506B',9.0,['Xperia 1 V','Xperia 10 V','Xperia 5 V','Xperia 1 IV','Xperia 10 IV']],
  ['ZTE','#5E6B2F',6.5,['Nubia Z60','Blade V50','Axon 40','Nubia Flip','Blade A73']],
  ['Meizu','#8B5E3C',5.0,['20','18','21 Note','Note 20','Pro 19']],
  ['Lenovo','#6B4FA0',4.0,['Legion Y70','K14 Plus','Tab P12','Z6 Pro','K13']],
  ['Itel','#4E8F8F',1.5,['S24','A70','Vision 3','P40','RS4']],
];

$seed = 20250101;
function rnd() {
    global $seed;
    $seed = ($seed * 16807) % 2147483647;
    return $seed / 2147483647;
}
$STORAGE = [[128, 1.00], [256, 1.10], [512, 1.25]];

$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
$pdo->exec('TRUNCATE products');
$pdo->exec('TRUNCATE brands');
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');

$insBrand = $pdo->prepare('INSERT INTO brands (name, color) VALUES (?, ?)');
$insProd  = $pdo->prepare('INSERT INTO products (brand_id, name, storage, price, rating, stock) VALUES (?, ?, ?, ?, ?, ?)');

$count = 0;
foreach ($BRANDS as [$bname, $color, $tier, $series]) {
    $insBrand->execute([$bname, $color]);
    $brandId = (int)$pdo->lastInsertId();
    foreach ($series as $si => $s) {
        foreach ([false, true] as $pro) {
            $st = $STORAGE[floor(rnd() * count($STORAGE))];
            $base = $tier * 1000000 * (1 - $si * 0.07) * ($pro ? 1.28 : 1);
            $jitter = 1 + (rnd() - 0.5) * 0.04;
            $price = (int)(round(($base * $jitter * $st[1]) / 50000) * 50000);
            $rating = round(3.9 + rnd() * 1.0, 1);
            $stock = 3 + floor(rnd() * 40);
            $name = $bname . ' ' . $s . ($pro ? ' Pro' : '');
            $insProd->execute([$brandId, $name, $st[0], $price, $rating, $stock]);
            $count++;
        }
    }
}
echo "Tayyor: $count ta telefon qo‘shildi. Endi bu faylni o‘chirib tashlang.";
