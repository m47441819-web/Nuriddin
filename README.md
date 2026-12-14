# Umumiy O'rta Ta'lim Maktabi — Rasmiy Veb-sayti

- 🌐 **Sayt (GitHub Pages):** https://m47441819-web.github.io/Nuriddin/
- 💻 **Kod:** https://github.com/m47441819-web/Nuriddin

> GitHub Pages'dagi sayt — PHP saytning statik (HTML) nusxasi (`gh-pages` branch). Admin panel va aloqa formasi faqat PHP + MySQL serverda ishlaydi.
> Statik nusxani yangilash: `tools/static-export/` (`php tools/static-export/dump.php > tools/static-export/data.json`, keyin `python tools/static-export/build.py <papka>`).

---

# Umumiy O'rta Ta'lim Maktabi — Rasmiy Veb-sayt va Boshqaruv Tizimi

Zamonaviy xalqaro ta'lim standartlari ruhida ishlab chiqilgan, to'liq funksional maktab axborot portali va admin boshqaruv tizimi (**O'zbek tili — Lotin alifbosi**).

---

## Texnologiyalar

- **Frontend:** HTML5, CSS3 (Custom Editorial Design System), JavaScript (ES6+), jQuery, AJAX, GSAP + ScrollTrigger, Swiper.js, Font Awesome 6
- **Tipografiya:** Manrope, Plus Jakarta Sans, Playfair Display
- **Backend:** PHP 8+, MySQL (PDO tayyorlangan so'rovlar / Prepared Statements), REST-uslubidagi API endpointlar, Sessiya va CSRF himoyasi

---

## Loyiha tuzilmasi

```text
/school-website
├── /admin                  # Himoyalangan Admin Dashboard
│   ├── /includes           # Admin header, footer va CRUD yordamchi funksiyalar
│   ├── index.php           # Boshqaruv paneli statistikasi
│   ├── login.php           # Rate-limiting himoyali kirish sahifasi
│   ├── setup.php           # Birinchi administratorni qo'shish sahifasi
│   ├── logout.php          # Xavfsiz chiqish
│   ├── news.php            # Yangiliklar CRUD
│   ├── teachers.php        # O'qituvchilar CRUD
│   ├── gallery.php         # Galereya CRUD
│   ├── events.php          # Tadbirlar CRUD
│   ├── achievements.php    # Yutuqlar CRUD
│   ├── testimonials.php    # Fikrlar CRUD
│   ├── messages.php        # Aloqa murojaatlari boshqaruvi
│   └── settings.php        # Maktab sozlamalari, statistika va xarita koordinatalari
├── /api                    # REST-uslubidagi JSON endpointlar
│   ├── contact.php         # POST: Aloqa shaklini bazaga saqlash
│   ├── search.php          # GET: Global tezkor qidiruv
│   ├── news.php            # GET: Yangiliklar ro'yxati
│   ├── teachers.php        # GET: O'qituvchilar ro'yxati
│   └── gallery.php         # GET: Toifa bo'yicha galereya filtri
├── /assets
│   ├── /css                # main.css, admin.css
│   ├── /js                 # main.js, admin.js
│   └── /images             # Logotip va SVG zaxira rasmlar
├── /config
│   ├── config.php          # Muhit, baza va xavfsiz sessiya sozlamalari
│   └── database.php        # PDO Singleton ulanish menejeri
├── /database
│   └── database.sql        # To'liq MySQL sxema, indekslar, FK va namuna ma'lumotlar
├── /includes
│   ├── /models/SchoolRepository.php
│   ├── auth.php            # Autentifikatsiya va login rate limiting
│   ├── functions.php       # Escaping, CSRF, sana formatlash, pagination
│   ├── upload.php          # MIME/finfo tekshiruvli rasm yuklash
│   ├── header.php          # Umumiy navigatsiya, qidiruv modali, mobil menyu
│   ├── footer.php          # Lightbox va umumiy footer
│   └── contact-section.php # Aloqa shakli va Google Maps bloki
├── /uploads                # Yuklangan rasmlar (PHP ijrosi bloklangan)
├── index.php               # Bosh sahifa (11 bo'lim)
├── about.php               # Maktab haqida
├── news.php                # Yangiliklar ro'yxati
├── news-detail.php         # Yangilik tafsiloti
├── teachers.php            # O'qituvchilar katalogi
├── students.php            # O'quvchilar va Yutuqlar
├── gallery.php             # Fotogalereya (Masonry + Lightbox)
├── events.php              # Tadbirlar taqvimi
├── contact.php             # Aloqa sahifasi
└── .htaccess               # Xavfsizlik sarlavhalari va ichki papkalarni himoyalash
```

---

## O'rnatish va ishga tushirish

### 1. Talablar
- PHP **8.0+** (`pdo_mysql`, `mbstring`, `fileinfo`, `gd` kengaytmalari yoqilgan bo'lishi kerak)
- MySQL **8.0+** yoki MariaDB **10.4+**
- Apache (XAMPP / Laragon / OSPanel / Nginx + PHP-FPM) yoki PHP ichki serveri

### 2. Ma'lumotlar bazasini sozlash
1. MySQL serverni ishga tushiring (masalan, phpMyAdmin yoki terminal orqali).
2. `database/database.sql` faylini import qiling:
   ```bash
   mysql -u root -p < database/database.sql
   ```
   Bu buyruq `school_website` ma'lumotlar bazasini, barcha 10 ta jadvalni, tashqi kalitlarni (`FOREIGN KEY`), indekslarni va o'zbek tilidagi boshlang'ich namuna ma'lumotlarni o'rnatadi.

### 3. Ulanish sozlamalarini tekshirish
`config/config.php` faylida quyidagi konstantalarni serveringizga moslang (yoki muhit o'zgaruvchilari — `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` orqali bering):

```php
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'school_website');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
```

### 4. Serverda ishga tushirish
- **XAMPP / Laragon:** Loyiha papkasini `htdocs/school-website` (yoki `www/school-website`) ichiga joylashtiring va brauzerda `http://localhost/school-website/` manzilini oching.
- **PHP Built-in Server:** Loyiha ildiz papkasidan quyidagini ishga tushiring:
  ```bash
  php -S localhost:8000
  ```
  So'ng brauzerda `http://localhost:8000/` ni oching.

### 5. Birinchi Administratorni qo'shish (`/admin`)
Xavfsizlik nuqtai nazaridan kodda oldindan yozilgan (hardcoded) admin paroli mavjud **emas**:
1. Brauzerda `/admin` (`http://localhost:8000/admin/`) manziliga kiring.
2. Bazada hali administrator mavjud bo'lmagani uchun tizim avtomatik ravishda `/admin/setup.php` sahifasiga yo'naltiradi.
3. To'liq ism, login, email va kamida 8 belgili kuchli parolni kiriting — parol `password_hash()` bilan shifrlanib saqlanadi.
4. Shundan so'ng `/admin/setup.php` avtomatik yopiladi va keyingi kirishlar faqat `/admin/login.php` orqali amalga oshiriladi.

---

## Xavfsizlik choralari

- **SQL Injection himoyasi:** Barcha so'rovlar PDO Prepared Statements (`PDO::ATTR_EMULATE_PREPARES => false`) orqali bajariladi.
- **XSS himoyasi:** Barcha chiqishlar `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) funksiyasi bilan tozalanadi.
- **CSRF himoyasi:** Barcha POST shakllar va AJAX so'rovlar `csrfToken()` / `verifyCsrfToken()` bilan tekshiriladi.
- **Parol xavfsizligi:** `password_hash()` va `password_verify()`.
- **Brute-force himoyasi:** `login_attempts` jadvali orqali 5 ta xato urinishdan keyin 15 daqiqalik cheklov.
- **Fayl yuklash xavfsizligi:** `finfo` MIME tekshiruvi, `getimagesize()` tasdiqlash, 5 MB cheklov, tasodifiy fayl nomi va `/uploads/.htaccess` orqali skript ijrosini bloklash.
