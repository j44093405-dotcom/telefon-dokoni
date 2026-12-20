TELEFON DO‘KONI — O‘RNATISH (XAMPP)

1. Papkani C:\xampp\htdocs\ ichiga joylang, nomi: telefon-dokoni
2. XAMPP ichida Apache va MySQL ni ishga tushiring.
3. http://localhost/phpmyadmin oching -> Import -> database.sql faylini tanlang -> Go.
4. http://localhost/telefon-dokoni/seed.php oching (bir marta). 200 ta telefon qo‘shiladi.
   Keyin seed.php faylini o‘chirib tashlang.
5. Rasmlarni images papkasiga qo‘ying. Nomi telefon ID raqami bo‘lsin: 1.jpg, 2.jpg ... 200.jpg
   (ID raqamini phpMyAdmin -> products jadvalida ko‘rishingiz mumkin)
6. Do‘konni oching: http://localhost/telefon-dokoni/

Sozlamalar: config.php (parol bo‘sh bo‘lsa, shunday qoldiring).
Buyurtmalar phpMyAdmin -> orders va order_items jadvallarida ko‘rinadi.

ADMIN PANEL
-----------
Manzil: http://localhost/telefon-dokoni/admin/
Parol: admin/index.php faylidagi ADMIN_PASSWORD (standart: admin123). Albatta o‘zgartiring.
Imkoniyatlar: telefonlar, brendlar va buyurtmalarni ko‘rish; telefon qo‘shish, tahrirlash, o‘chirish (rasm yuklash bilan).

YANGILASH (mavjud baza uchun)
-----------------------------
phpMyAdmin > SQL: migrate.sql faylidagi kodni bir marta ishga tushiring.
Admin paroli: ADMIN_PASSWORD muhit o‘zgaruvchisi (standart: CHANGE_ME)
Mijoz buyurtma holatini "Buyurtmam holati" tugmasidan buyurtma raqami va telefon orqali kuzatadi.
