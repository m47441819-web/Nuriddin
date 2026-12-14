-- ============================================================================
-- Umumiy O'rta Ta'lim Maktabi — MySQL Database Schema & Seed Data
-- Charset: utf8mb4 | Engine: InnoDB
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `school_website`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `school_website`;

-- ----------------------------------------------------------------------------
-- 1. Admins
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `username` VARCHAR(60) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'editor') NOT NULL DEFAULT 'super_admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Login Attempts (Rate Limiting)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE `login_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `username` VARCHAR(60) NOT NULL DEFAULT '',
  `attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `was_successful` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts_ip_time` (`ip_address`, `attempted_at`),
  KEY `idx_login_attempts_user_time` (`username`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. School Settings (Key-Value Configuration)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `school_settings`;
CREATE TABLE `school_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(80) NOT NULL,
  `setting_value` TEXT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_school_settings_key` (`setting_key`),
  KEY `idx_school_settings_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Teachers
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `teachers`;
CREATE TABLE `teachers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(140) NOT NULL,
  `subject` VARCHAR(120) NOT NULL,
  `position` VARCHAR(140) NOT NULL,
  `department` VARCHAR(100) NOT NULL DEFAULT 'Aniq fanlar',
  `experience_years` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `qualification` VARCHAR(120) NOT NULL DEFAULT 'Oliy toifali o''qituvchi',
  `bio` TEXT NULL,
  `email` VARCHAR(150) NULL DEFAULT NULL,
  `phone` VARCHAR(40) NULL DEFAULT NULL,
  `photo_url` VARCHAR(500) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_teachers_status_order` (`status`, `display_order`),
  KEY `idx_teachers_department` (`department`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. News
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Maktab hayoti',
  `summary` VARCHAR(500) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `author_id` INT UNSIGNED NULL DEFAULT NULL,
  `author_name` VARCHAR(120) NOT NULL DEFAULT 'Maktab matbuot xizmati',
  `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `published_at` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_news_slug` (`slug`),
  KEY `idx_news_status_date` (`status`, `published_at`),
  KEY `idx_news_category` (`category`),
  KEY `fk_news_author` (`author_id`),
  CONSTRAINT `fk_news_author` FOREIGN KEY (`author_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Gallery
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Maktab hayoti',
  `caption` VARCHAR(400) NULL DEFAULT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `aspect_ratio` ENUM('landscape', 'portrait', 'square') NOT NULL DEFAULT 'landscape',
  `display_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active', 'hidden') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category_status` (`category`, `status`),
  KEY `idx_gallery_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Events
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Akademik tadbir',
  `description` TEXT NOT NULL,
  `event_date` DATE NOT NULL,
  `event_time` VARCHAR(40) NOT NULL DEFAULT '10:00',
  `location` VARCHAR(180) NOT NULL DEFAULT 'Maktab majlislar zali',
  `image_url` VARCHAR(500) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `status` ENUM('upcoming', 'completed', 'cancelled') NOT NULL DEFAULT 'upcoming',
  `created_by` INT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_date_status` (`event_date`, `status`),
  KEY `fk_events_creator` (`created_by`),
  CONSTRAINT `fk_events_creator` FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Achievements
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `achievements`;
CREATE TABLE `achievements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `student_name` VARCHAR(140) NOT NULL,
  `grade` VARCHAR(40) NOT NULL DEFAULT '10-sinf',
  `category` VARCHAR(80) NOT NULL DEFAULT 'Fan olimpiadasi',
  `award_level` VARCHAR(100) NOT NULL DEFAULT '1-o''rin (Oltin medal)',
  `year` YEAR NOT NULL DEFAULT '2026',
  `description` TEXT NOT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `teacher_id` INT UNSIGNED NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_achievements_year_category` (`year`, `category`),
  KEY `fk_achievements_teacher` (`teacher_id`),
  CONSTRAINT `fk_achievements_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Testimonials
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author_name` VARCHAR(140) NOT NULL,
  `author_role` VARCHAR(120) NOT NULL DEFAULT 'Ota-ona',
  `quote` TEXT NOT NULL,
  `avatar_url` VARCHAR(500) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `status` ENUM('published', 'hidden') NOT NULL DEFAULT 'published',
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_testimonials_status_order` (`status`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. Contact Messages
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(140) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'read', 'replied') NOT NULL DEFAULT 'new',
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_status_date` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA (Uzbek - Latin)
-- ============================================================================

INSERT INTO `school_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('school_name', 'Umumiy O''rta Ta''lim Maktabi', 'general'),
('school_short_name', '1-IDUM Maktab', 'general'),
('school_tagline', 'Bilimli avlod, yuksak kelajak va mustahkam qadriyatlar sari birgalikda.', 'general'),
('founded_year', '1998', 'general'),
('academic_year', '2026–2027 o''quv yili', 'general'),
('admission_status', 'Qabul ochiq — 1–11-sinflar', 'general'),
('about_history', '1998-yilda tashkil etilgan Umumiy O''rta Ta''lim Maktabi bugungi kunda zamonaviy ta''lim standartlari, chuqurlashtirilgan fan dasturlari va milliy qadriyatlar uyg''unligiga tayangan yetakchi ta''lim maskanidir. Maktabimizda har bir o''quvchining intellektual salohiyati, tanqidiy fikrlashi va ijodiy qobiliyatini ro''yobga chiqarish uchun barcha sharoitlar yaratilgan.', 'about'),
('about_mission', 'Har bir o''quvchiga chuqur akademik bilim, zamonaviy raqamli ko''nikmalar va mustahkam axloqiy tarbiya berish orqali global dunyoda raqobatbardosh, vatanparvar va tashabbuskor shaxslarni tarbiyalash.', 'about'),
('about_vision', 'Xalqaro ta''lim sifatiga mos, innovatsion pedagogik texnologiyalar joriy etilgan va respublika miqyosida eng yuqori natijalarni qayd etuvchi namunaviy maktab bo''lish.', 'about'),
('director_name', 'Karimov Dilshod Rustamovich', 'about'),
('director_title', 'Maktab direktori, Xalq ta''limi a''lochisi', 'about'),
('stat_students', '1480', 'stats'),
('stat_teachers', '96', 'stats'),
('stat_classrooms', '54', 'stats'),
('stat_achievements', '320', 'stats'),
('contact_address', 'Toshkent shahri, Yunusobod tumani, Amir Temur shoh ko''chasi, 108-uy', 'contact'),
('contact_phone', '+998 (71) 234-56-78', 'contact'),
('contact_phone_alt', '+998 (90) 912-34-56', 'contact'),
('contact_email', 'info@maktab-talim.uz', 'contact'),
('working_hours', 'Dushanba – Shanba: 08:00 – 17:30', 'contact'),
('map_lat', '41.338525', 'map'),
('map_lng', '69.284546', 'map'),
('map_query', 'Toshkent shahri, Yunusobod tumani, Amir Temur ko''chasi 108', 'map'),
('social_telegram', 'https://t.me/maktab_rasmiy', 'social'),
('social_instagram', 'https://instagram.com/maktab_rasmiy', 'social'),
('social_youtube', 'https://youtube.com/@maktab_rasmiy', 'social'),
('social_facebook', 'https://facebook.com/maktab_rasmiy', 'social'),
('hero_image', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1800&q=85', 'media'),
('about_image', 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1400&q=85', 'media');

INSERT INTO `teachers` (`full_name`, `subject`, `position`, `department`, `experience_years`, `qualification`, `bio`, `email`, `phone`, `photo_url`, `is_featured`, `display_order`) VALUES
('Rahimov Sardor Bahodirovich', 'Matematika', 'Matematika kafedrasi mudiri', 'Aniq fanlar', 16, 'Oliy toifali o''qituvchi', 'Respublika va xalqaro matematika olimpiadalari g''oliblarini tayyorlagan tajribali pedagog. Zamonaviy mantiqiy fikrlash metodikasi muallifi.', 's.rahimov@maktab-talim.uz', '+998 90 111-22-33', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=900&q=85', 1, 1),
('Tursunov Jahongir Alisherovich', 'Fizika va Astronomiya', 'Katta o''qituvchi, STEM laboratoriyasi rahbari', 'Aniq fanlar', 12, 'Oliy toifali o''qituvchi', 'Amaliy fizika va robototexnika to''garagi asoschisi. O''quvchilari STEM loyihalar tanlovlarida muntazam sovrinli o''rinlarni egallaydi.', 'j.tursunov@maktab-talim.uz', '+998 90 222-33-44', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=85', 1, 2),
('Sodiqov Shohruh Shuhratovich', 'Ingliz tili', 'Xorijiy tillar bo''limi boshlig''i (IELTS 8.5)', 'Xorijiy tillar', 10, 'Oliy toifali, TESOL sertifikatli', 'Kembridj o''quv dasturi asosida ingliz tilini chuqur o''qitish mutaxassisi. 40 dan ortiq bitiruvchilari IELTS 7.5+ natijaga erishgan.', 'sh.sodiqov@maktab-talim.uz', '+998 90 333-44-55', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=900&q=85', 1, 3),
('Qodirov Bobur Mansurovich', 'Informatika va AT', 'Axborot texnologiyalari o''qituvchisi', 'Raqamli texnologiyalar', 9, 'Birinchi toifali o''qituvchi', 'Dasturlash, algoritmlar va sun''iy intellekt asoslari bo''yicha mentor. Respublika dasturlash olimpiadalari hakamlar hay''ati a''zosi.', 'b.qodirov@maktab-talim.uz', '+998 90 444-55-66', 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=900&q=85', 1, 4),
('Yusupov Abdulaziz Anvarovich', 'Ona tili va adabiyot', 'Ijtimoiy-gumanitar fanlar ustozi', 'Gumanitar fanlar', 18, 'Oliy toifali, "Shuhrat" medali sohibi', 'Notiqlik san''ati va adabiy tahlil klubi rahbari. O''quvchilar orasida kitobxonlik madaniyatini rivojlantirish bo''yicha bir qator qo''llanmalar muallifi.', 'a.yusupov@maktab-talim.uz', '+998 90 555-66-77', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=85', 1, 5),
('Mirzayev Otabek Ravshanovich', 'Kimyo va Biologiya', 'Tabiiy fanlar laboratoriyasi mudiri', 'Tabiiy fanlar', 14, 'Oliy toifali o''qituvchi', 'Ekologiya va zamonaviy biotexnologiya yo''nalishida ilmiy-amaliy loyihalarga rahbarlik qiladi.', 'o.mirzayev@maktab-talim.uz', '+998 90 666-77-88', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=900&q=85', 1, 6);

INSERT INTO `news` (`title`, `slug`, `category`, `summary`, `content`, `image_url`, `author_name`, `views_count`, `is_featured`, `status`, `published_at`) VALUES
('Yangi o''quv yili uchun zamonaviy STEM laboratoriyasi foydalanishga topshirildi', 'yangi-stem-laboratoriyasi-topshirildi', 'Innovatsiya', 'Maktabimizda fizika, kimyo va robototexnika yo''nalishlarida amaliy mashg''ulotlar o''tkazishga mo''ljallangan eng so''nggi rusumdagi STEM laboratoriyasi ochildi.', '<p>Umumiy O''rta Ta''lim Maktabi o''quvchilarining amaliy bilimlarini mustahkamlash maqsadida to''liq jihozlangan yangi STEM laboratoriyasi ishga tushirildi. Ushbu majmuada 3D-printerlar, raqamli mikroskoplar, Arduino va robototexnika to''plamlari hamda interaktiv sensor doskalar o''rnatildi.</p><p>Laboratoriya rahbari Jahongir Tursunovning ta''kidlashicha, endilikda 7–11-sinf o''quvchilari nazariy bilimlarni bevosita ilmiy tajribalar orqali sinab ko''rish imkoniyatiga ega bo''ladilar. Haftaning shanba kunlari esa ochiq muhandislik klubi mashg''ulotlari tashkil etiladi.</p><p>Mazkur tashabbus o''quvchilarimizning xalqaro fan olimpiadalari va texnologik startap tanlovlaridagi ishtirokini yanada kuchaytirishga xizmat qiladi.</p>', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1400&q=85', 'Maktab matbuot xizmati', 412, 1, 'published', '2026-12-08'),
('O''quvchilarimiz Respublika matematika olimpiadasida 4 ta medalni qo''lga kiritdi', 'respublika-matematika-olimpiadasi-galabasi', 'Yutuqlar', 'Toshkentda bo''lib o''tgan fan olimpiadasining yakuniy bosqichida maktabimizning 9 va 11-sinf o''quvchilari 2 ta oltin va 2 ta kumush medal bilan taqdirlandi.', '<p>Joriy yilning dekabr oyida bo''lib o''tgan Respublika fan olimpiadasining final bosqichida Umumiy O''rta Ta''lim Maktabi jamoasi yuksak natija qayd etdi. Matematika fanidan 11-sinf o''quvchisi Aziza Karimova hamda 10-sinf o''quvchisi Sardorbek Alimov oltin medallarga sazovor bo''lishdi.</p><p>Shuningdek, fizika va informatika yo''nalishlarida qatnashgan o''quvchilarimiz ham kumush medallarni qo''lga kiritib, xalqaro saralash bosqichiga yo''llanma oldilar. Ustozlar va ota-onalar jamoasi g''oliblarni maktab tantanali yig''ilishida samimiy tabrikladi.</p>', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1400&q=85', 'Maktab matbuot xizmati', 368, 1, 'published', '2026-12-04'),
('Maktab kutubxonasi 2000 dan ortiq yangi badiiy va ilmiy adabiyotlar bilan boyitildi', 'maktab-kutubxonasi-yangi-kitoblar', 'Maktab hayoti', 'O''quvchilarning mutolaa madaniyatini oshirish doirasida kutubxona fondiga o''zbek va jahon adabiyotining sara asarlari hamda ensiklopediyalar keltirildi.', '<p>Bilim maskanimizning axborot-resurs markazi tubdan yangilanib, 2000 dan ziyod yangi bosma va elektron nashrlar bilan to''ldirildi. Endilikda o''quvchilar zamonaviy o''quv zali bilan birga elektron katalog tizimidan ham foydalanishlari mumkin.</p><p>Yangi adabiyotlar orasida matematika, dasturlash, tarix, ingliz tilidagi badiiy kitoblar hamda boshlang''ich sinflar uchun rang-barang ensiklopediyalar alohida o''rin egallagan.</p>', 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1400&q=85', 'Abdulaziz Yusupov', 284, 1, 'published', '2026-11-26'),
('2026–2027 o''quv yili uchun iqtidorli o''quvchilar qabuli va tayyorlov kurslari boshlandi', 'iqtidorli-oquvchilar-qabuli-boshlandi', 'Qabul', 'Yangi o''quv yiliga tayyorgarlik doirasida 1-sinfga hamda ixtisoslashtirilgan aniq va xorijiy tillar sinflariga hujjatlar qabuli davom etmoqda.', '<p>Maktabimizda kelgusi o''quv yili uchun qabul jarayoni va ochiq eshiklar haftaligi e''lon qilindi. Ota-onalar maktab infratuzilmasi, dars jadvali, to''garaklar tizimi va ustozlar jamoasi bilan bevosita tanishishlari mumkin.</p><p>1-sinfga qabul suhbat va umumiy rivojlanish mashg''ulotlari asosida, 5–10-sinflarga esa matematika va ingliz tili fanlaridan diagnostik test orqali amalga oshiriladi.</p>', 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1400&q=85', 'Qabul komissiyasi', 519, 0, 'published', '2026-11-18');

INSERT INTO `gallery` (`title`, `category`, `caption`, `image_url`, `aspect_ratio`, `display_order`) VALUES
('Zamonaviy maktab binosi va hovlisi', 'Maktab hayoti', 'Yorug'' va keng me''moriy yechimga ega bosh o''quv korpusi.', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1200&q=85', 'landscape', 1),
('Interaktiv matematika darsi', 'Dars jarayonlari', 'Yuqori sinf o''quvchilari bilan jamoaviy masala yechish mashg''uloti.', 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=85', 'portrait', 2),
('Axborot-resurs markazi va kutubxona', 'Maktab hayoti', 'Tinch mutolaa va ilmiy izlanishlar uchun jihozlangan o''quv zali.', 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=85', 'landscape', 3),
('Kimyo va fizika amaliy laboratoriyasi', 'Dars jarayonlari', 'O''quvchilar ilmiy tajribalarni ustoz nazorati ostida bajarishmoqda.', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1200&q=85', 'square', 4),
('Bitiruv kechasi va taqdirlash marosimi', 'Tadbirlar', 'O''quv yilining eng faol va a''lochi o''quvchilarini sharaflash tadbiri.', 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1200&q=85', 'landscape', 5),
('Sport majmuasidagi basketbol musobaqasi', 'Sport', 'Maktablararo do''stlik turnirining hal qiluvchi uchrashuvi.', 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=1200&q=85', 'portrait', 6),
('Boshlang''ich sinf ijodiy mashg''uloti', 'Dars jarayonlari', 'Kichik yoshdagi o''quvchilar bilan tasviriy san''at va mantiq darsi.', 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=85', 'landscape', 7),
('Yosh dasturchilar klubi uchrashuvi', 'Tadbirlar', 'Informatika xonasida web-dasturlash bo''yicha loyihalar taqdimoti.', 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=85', 'square', 8);

INSERT INTO `events` (`title`, `category`, `description`, `event_date`, `event_time`, `location`, `image_url`, `is_featured`, `status`) VALUES
('Ota-onalar uchun Ochiq eshiklar kuni va akademik ko''rgazma', 'Ochiq eshiklar kuni', 'Ota-onalar va bo''lajak o''quvchilar uchun maktab bo''ylab ekskursiya, ochiq darslar hamda ustozlar bilan muloqot uchrashuvi.', '2026-12-22', '10:00 – 14:00', 'Bosh o''quv binosi, 1-qavat foyesi', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=85', 1, 'upcoming'),
('Yosh muhandislar va STEM loyihalar festivali', 'Ilmiy festival', 'O''quvchilar tomonidan yaratilgan robototexnika, ekologik energiya va dasturiy mahsulotlar taqdimoti.', '2027-01-15', '11:00 – 16:00', 'STEM innovatsion markazi', 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85', 1, 'upcoming'),
('Maktablararo "Bilimlar bellashuvi" intellektual turniri', 'Olimpiada va tanlov', 'Matematika, ingliz tili va tarix fanlari bo''yicha tuman maktablari jamoalari o''rtasida bellashuv.', '2027-01-28', '09:30 – 15:00', 'Maktab majlislar zali', 'https://images.unsplash.com/photo-1511629091441-ee46146481b6?auto=format&fit=crop&w=1200&q=85', 1, 'upcoming'),
('Navro''z sayli va milliy madaniyat haftaligi', 'Madaniy tadbir', 'Milliy hunarmandchilik ko''rgazmasi, sahna ko''rinishlari va sport o''yinlaridan iborat bayram dasturi.', '2027-03-19', '10:00 – 15:30', 'Maktab markaziy maydoni', 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=85', 1, 'upcoming');

INSERT INTO `achievements` (`title`, `student_name`, `grade`, `category`, `award_level`, `year`, `description`, `image_url`, `teacher_id`, `is_featured`) VALUES
('Xalqaro matematika olimpiadasi (IMO saralash)', 'Karimova Aziza', '11-A sinf', 'Fan olimpiadasi', 'Oltin medal', '2026', 'Matematika fanidan respublika bosqichida eng yuqori ball to''plab, xalqaro terma jamoa tarkibiga kirdi.', 'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=1000&q=85', 1, 1),
('Respublika "Yosh dasturchilar" xakatoni', 'Alimov Sardorbek', '10-B sinf', 'Texnologiya va IT', '1-o''rin (Gran-pri)', '2026', 'Maktab o''quvchilari uchun interaktiv o''quv platformasi prototipini yaratib hakamlar hay''ati e''tirofiga sazovor bo''ldi.', 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1000&q=85', 4, 1),
('IELTS Academic xalqaro sertifikati (8.0 ball)', 'Rustamova Madina', '11-B sinf', 'Xorijiy tillar', 'IELTS 8.0 natija', '2026', 'Ingliz tilini mukammal o''zlashtirib, nufuzli xorijiy universitetlarga muddatidan oldin grant asosida qabul qilindi.', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1000&q=85', 3, 1),
('Respublika yoshlar shashka chempionati', 'To''xtayev Amirbek', '8-A sinf', 'Sport', '2-o''rin (Kumush medal)', '2026', '16 yoshgacha bo''lgan o''smirlar o''rtasidagi shashka musobaqasida maktab sharafini munosib himoya qildi.', 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?auto=format&fit=crop&w=1000&q=85', NULL, 1);

INSERT INTO `testimonials` (`author_name`, `author_role`, `quote`, `avatar_url`, `rating`, `status`, `display_order`) VALUES
('Akbarova Gulnora', 'Ona (9-sinf o''quvchisi onasi)', 'Farzandim bu maktabga o''tganidan beri darslarga qiziqishi keskin oshdi. Ustozlarning har bir o''quvchiga individual yondashuvi va tartibli muhit bizni juda quvontiradi.', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=85', 5, 'published', 1),
('Ismoilov Farrux', 'Ota (6 va 10-sinf o''quvchilari otasi)', 'Maktabdagi xavfsizlik, zamonaviy laboratoriyalar va chet tillarini o''qitish sifati xalqaro darajada. O''g''lim ingliz tili va robototexnika to''garaklariga katta ishtiyoq bilan qatnaydi.', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=85', 5, 'published', 2),
('Karimova Aziza', '11-sinf o''quvchisi, olimpiada g''olibasi', 'Maktabimiz menga nafaqat chuqur bilim, balki o''z kuchimga ishonch va ilmiy izlanish ko''nikmasini berdi. Ustozlarimning mehnati tufayli respublika olimpiadasida g''olib bo''ldim.', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=85', 5, 'published', 3),
('Nematov Rustam', 'Bitiruvchi (2025-yil), talaba', 'Ushbu maktabda olgan poydevor bilimlarim menga nufuzli universitetga grant asosida kirishimga katta yordam berdi. Maktab yillarimni doimo minnatdorlik bilan eslayman.', 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=85', 5, 'published', 4);

INSERT INTO `contact_messages` (`full_name`, `email`, `phone`, `subject`, `message`, `status`) VALUES
('Shermatov Ulug''bek', 'ulugbek.sh@example.uz', '+998 90 777-11-22', '1-sinfga qabul tartibi haqida', 'Assalomu alaykum! Farzandimni kelasi o''quv yilida 1-sinfga bermoqchi edim. Hujjat topshirish muddatlari va kerakli hujjatlar ro''yxati haqida ma''lumot bersangiz.', 'new'),
('Hamidova Sevara', 'sevara.h@example.uz', '+998 93 456-78-90', 'Matematika to''garagi jadvali', 'Assalomu alaykum. 7-sinf o''quvchilari uchun qo''shimcha matematika to''garagiga qanday yozilish mumkin?', 'read');

SET FOREIGN_KEY_CHECKS = 1;
