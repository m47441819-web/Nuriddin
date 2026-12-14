<?php
/**
 * Initial Admin Setup Mechanism (runs only when zero admins exist in DB)
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (hasAnyAdmin()) {
    redirect('admin/login.php');
}

$error = '';
$form  = ['full_name' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

    $form['full_name'] = trim((string)($_POST['full_name'] ?? ''));
    $form['username']  = trim((string)($_POST['username'] ?? ''));
    $form['email']     = trim((string)($_POST['email'] ?? ''));
    $password          = (string)($_POST['password'] ?? '');
    $confirm           = (string)($_POST['password_confirm'] ?? '');

    if (mb_strlen($form['full_name'], 'UTF-8') < 3) {
        $error = 'To\'liq ism kamida 3 ta belgidan iborat bo\'lishi kerak.';
    } elseif (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/', $form['username'])) {
        $error = 'Foydalanuvchi nomi faqat lotin harflari, raqamlar va _.- belgilaridan iborat bo\'lishi kerak (3–40 belgi).';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Yaroqli elektron pochta manzilini kiriting.';
    } elseif (strlen($password) < 8) {
        $error = 'Parol kamida 8 ta belgidan iborat bo\'lishi kerak.';
    } elseif ($password !== $confirm) {
        $error = 'Parollar bir-biriga mos kelmadi.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare(
                'INSERT INTO admins (full_name, username, email, password_hash, role, is_active)
                 VALUES (:full_name, :username, :email, :hash, "super_admin", 1)'
            );
            $stmt->execute([
                ':full_name' => $form['full_name'],
                ':username'  => $form['username'],
                ':email'     => $form['email'],
                ':hash'      => $hash,
            ]);

            setFlash('success', 'Bosh administrator hisobi yaratildi. Endi tizimga kirishingiz mumkin.');
            redirect('admin/login.php');
        } catch (Throwable $e) {
            error_log('Initial setup error: ' . $e->getMessage());
            $error = 'Administratorni yaratishda xatolik yuz berdi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dastlabki Admin Sozlash — Maktab</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="auth-page">
  <div class="auth-card">
    <div class="auth-brand">
      <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="" width="40" height="40">
      <div>
        <div style="font-weight: 700; font-size: 0.96rem;">Umumiy O'rta Ta'lim Maktabi</div>
        <div style="font-size: 0.78rem; color: var(--muted);">Birinchi marta ishga tushirish</div>
      </div>
    </div>

    <h1 class="auth-title">Bosh administratorni yaratish</h1>
    <p class="auth-sub">Tizimda hali administrator mavjud emas. Xavfsizlik uchun o'zingizning asosiy admin hisobingizni yarating.</p>

    <?php if ($error !== ''): ?>
      <div class="alert alert--error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('admin/setup.php')) ?>">
      <?= csrfField() ?>
      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="full_name">To'liq ism (F.I.Sh.)</label>
        <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e($form['full_name']) ?>" required>
      </div>
      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="username">Foydalanuvchi nomi (Login)</label>
        <input type="text" id="username" name="username" class="form-control" value="<?= e($form['username']) ?>" required>
      </div>
      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="email">Elektron pochta</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($form['email']) ?>" required>
      </div>
      <div class="form-group" style="margin-bottom: 14px;">
        <label class="form-label" for="password">Parol (kamida 8 belgi)</label>
        <input type="password" id="password" name="password" class="form-control" required minlength="8">
      </div>
      <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="password_confirm">Parolni tasdiqlang</label>
        <input type="password" id="password_confirm" name="password_confirm" class="form-control" required minlength="8">
      </div>
      <button type="submit" class="btn btn--primary" style="width: 100%; padding: 12px;">Hisobni yaratish</button>
    </form>
  </div>
</body>
</html>
