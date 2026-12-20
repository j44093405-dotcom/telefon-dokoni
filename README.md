# Telefon Do‘koni

Telefon do‘koni veb-sayti: mahsulotlar katalogi, savatcha, buyurtma berish, buyurtma holatini kuzatish va admin paneli.

**Texnologiyalar:** HTML, CSS, JavaScript, PHP (PDO), MySQL / phpMyAdmin.

## O‘rnatish (XAMPP)

1. Papkani `C:\xampp\htdocs\telefon-dokoni` ichiga joylang.
2. XAMPP’da Apache va MySQL’ni ishga tushiring.
3. phpMyAdmin → **Import** → `database.sql`.
4. `http://localhost/telefon-dokoni/seed.php` ni bir marta oching, keyin faylni o‘chiring.
5. Mahsulot rasmlarini `images/` papkasiga qo‘ying. Nomi telefon ID raqami bo‘lsin: `1.jpg`, `2.jpg` ...
6. Do‘kon: `http://localhost/telefon-dokoni/`
7. Admin: `http://localhost/telefon-dokoni/admin/`

## Sozlamalar

- Baza ulanishi: `config.php` (yoki `config.local.example.php` dan nusxa olib, `config.local.php` nomi bilan).
- Admin paroli: `ADMIN_PASSWORD` muhit o‘zgaruvchisi orqali beriladi. Berilmasa, `CHANGE_ME` ishlatiladi. **Albatta o‘zgartiring.**

## Xavfsizlik

Bu loyiha mahalliy (localhost) ishlatish uchun tayyorlangan. Internetga chiqarishdan oldin:
- admin parolini kuchli qiling va HTTPS yoqing,
- `seed.php` ni o‘chiring,
- bazaga kirish parolini o‘zgartiring.

## Litsenziya

Muallif: Javoxir. Barcha huquqlar himoyalangan, foydalanishdan oldin muallifdan ruxsat so‘rang.
