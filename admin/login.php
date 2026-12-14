<?php
/**
 * Admin Login Page
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (!hasAnyAdmin()) {
    redirect('admin/setup.php');
}

if (currentAdmin() !== null) {
    redirect('admin/index.php');
}

$error    = '';
$username = '';
$flash    = getFlash();
if (!$flash && isset($_GET['logged_out'])) {
    $flash = ['type' => 'success', 'message' => 'Tizimdan xavfsiz chiqdingiz.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $result = attemptAdminLogin($username, $password);
    if ($result['success']) {
        redirect('admin/index.php');
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Kirish — Umumiy O'rta Ta'lim Maktabi</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="auth-page">
  <div class="auth-card">
    <div class="auth-brand">
      <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="" width="40" height="40">
      <div>
        <div style="font-weight: 700; font-size: 0.96rem;">Umumiy O'rta Ta'lim Maktabi</div>
        <div style="font-size: 0.78rem; color: var(--muted);">Boshqaruv tizimi</div>
      </div>
    </div>

    <h1 class="auth-title">Tizimga kirish</h1>
    <p class="auth-sub">Sayt ma'lumotlarini boshqarish uchun administrator hisobingiz bilan kiring.</p>

    <?php if ($flash): ?>
      <div class="alert alert--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
      <div class="alert alert--error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('admin/login.php')) ?>">
      <?= csrfField() ?>
      <div class="form-group" style="margin-bottom: 16px;">
        <label class="form-label" for="username">Login yoki Email</label>
        <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
      </div>
      <div class="form-group" style="margin-bottom: 22px;">
        <label class="form-label" for="password">Parol</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn--primary" style="width: 100%; padding: 12px;">
        <span>Kirish</span>
        <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <div style="margin-top: 22px; text-align: center; font-size: 0.86rem;">
      <a href="<?= e(url('index.php')) ?>" style="color: var(--royal); font-weight: 600;">&larr; Bosh sahifaga qaytish</a>
    </div>
  </div>
</body>
</html>
