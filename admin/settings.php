<?php
/**
 * Admin: School Settings Management
 */

declare(strict_types=1);

$adminPage  = 'settings';
$adminTitle = 'Maktab sozlamalari';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

    $fields = [
        'school_name'       => 'general',
        'school_short_name' => 'general',
        'school_tagline'    => 'general',
        'founded_year'      => 'general',
        'academic_year'     => 'general',
        'admission_status'  => 'general',
        'director_name'     => 'about',
        'director_title'    => 'about',
        'about_history'     => 'about',
        'about_mission'     => 'about',
        'about_vision'      => 'about',
        'stat_students'     => 'stats',
        'stat_teachers'     => 'stats',
        'stat_classrooms'   => 'stats',
        'stat_achievements' => 'stats',
        'contact_address'   => 'contact',
        'contact_phone'     => 'contact',
        'contact_phone_alt' => 'contact',
        'contact_email'     => 'contact',
        'working_hours'     => 'contact',
        'map_lat'           => 'map',
        'map_lng'           => 'map',
        'map_query'         => 'map',
        'social_telegram'   => 'social',
        'social_instagram'  => 'social',
        'social_youtube'    => 'social',
        'social_facebook'   => 'social',
    ];

    $stmt = db()->prepare(
        'INSERT INTO school_settings (setting_key, setting_value, setting_group)
         VALUES (:k, :v, :g)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group)'
    );

    foreach ($fields as $key => $group) {
        $val = trim((string)($_POST[$key] ?? ''));
        $stmt->execute([':k' => $key, ':v' => $val, ':g' => $group]);
    }

    // Handle Hero & About images
    $currentSettings = getSettings(true);
    $heroImg  = resolveAdminImageInput('hero_image_file', 'hero_image', $currentSettings['hero_image'] ?? '', 'media', $errors);
    $aboutImg = resolveAdminImageInput('about_image_file', 'about_image', $currentSettings['about_image'] ?? '', 'media', $errors);

    $stmt->execute([':k' => 'hero_image', ':v' => $heroImg, ':g' => 'media']);
    $stmt->execute([':k' => 'about_image', ':v' => $aboutImg, ':g' => 'media']);

    if (empty($errors)) {
        setFlash('success', 'Maktab sozlamalari muvaffaqiyatli saqlandi.');
        redirect('admin/settings.php');
    }
}

$s = getSettings(true);
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert--error"><?= implode('<br>', array_map('e', $errors)) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <?= csrfField() ?>

  <div class="panel">
    <div class="panel__head"><h2 class="panel__title">Asosiy ma'lumotlar va Statistika</h2></div>
    <div class="panel__body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="school_name">Maktab nomi</label>
          <input type="text" id="school_name" name="school_name" class="form-control" value="<?= e($s['school_name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="school_short_name">Qisqa nomi</label>
          <input type="text" id="school_short_name" name="school_short_name" class="form-control" value="<?= e($s['school_short_name']) ?>">
        </div>
        <div class="form-group form-group--full">
          <label class="form-label" for="school_tagline">Shior (Tagline)</label>
          <input type="text" id="school_tagline" name="school_tagline" class="form-control" value="<?= e($s['school_tagline']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="academic_year">O'quv yili</label>
          <input type="text" id="academic_year" name="academic_year" class="form-control" value="<?= e($s['academic_year']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="admission_status">Qabul holati</label>
          <input type="text" id="admission_status" name="admission_status" class="form-control" value="<?= e($s['admission_status']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="founded_year">Tashkil etilgan yil</label>
          <input type="text" id="founded_year" name="founded_year" class="form-control" value="<?= e($s['founded_year']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_students">O'quvchilar soni</label>
          <input type="number" id="stat_students" name="stat_students" class="form-control" value="<?= (int)$s['stat_students'] ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_teachers">O'qituvchilar soni</label>
          <input type="number" id="stat_teachers" name="stat_teachers" class="form-control" value="<?= (int)$s['stat_teachers'] ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_classrooms">Sinfxonalar soni</label>
          <input type="number" id="stat_classrooms" name="stat_classrooms" class="form-control" value="<?= (int)$s['stat_classrooms'] ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_achievements">Yutuqlar soni</label>
          <input type="number" id="stat_achievements" name="stat_achievements" class="form-control" value="<?= (int)$s['stat_achievements'] ?>">
        </div>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2 class="panel__title">Maktab haqida va Rasmlar</h2></div>
    <div class="panel__body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="director_name">Direktor F.I.Sh.</label>
          <input type="text" id="director_name" name="director_name" class="form-control" value="<?= e($s['director_name']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="director_title">Direktor lavozimi/unvoni</label>
          <input type="text" id="director_title" name="director_title" class="form-control" value="<?= e($s['director_title']) ?>">
        </div>
        <div class="form-group form-group--full">
          <label class="form-label" for="about_history">Maktab tarixi</label>
          <textarea id="about_history" name="about_history" rows="3" class="form-control"><?= e($s['about_history']) ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label" for="about_mission">Missiya</label>
          <textarea id="about_mission" name="about_mission" rows="3" class="form-control"><?= e($s['about_mission']) ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label" for="about_vision">Strategik maqsad (Vision)</label>
          <textarea id="about_vision" name="about_vision" rows="3" class="form-control"><?= e($s['about_vision']) ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label" for="hero_image_file">Hero rasmi (yuklash)</label>
          <input type="file" id="hero_image_file" name="hero_image_file" class="form-control" accept="image/*">
          <input type="text" name="hero_image" class="form-control" style="margin-top: 8px;" value="<?= e($s['hero_image']) ?>" placeholder="Yoki rasm URL">
        </div>
        <div class="form-group">
          <label class="form-label" for="about_image_file">Maktab haqida rasmi (yuklash)</label>
          <input type="file" id="about_image_file" name="about_image_file" class="form-control" accept="image/*">
          <input type="text" name="about_image" class="form-control" style="margin-top: 8px;" value="<?= e($s['about_image']) ?>" placeholder="Yoki rasm URL">
        </div>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2 class="panel__title">Aloqa, Xarita va Ijtimoiy tarmoqlar</h2></div>
    <div class="panel__body">
      <div class="form-grid">
        <div class="form-group form-group--full">
          <label class="form-label" for="contact_address">Manzil</label>
          <input type="text" id="contact_address" name="contact_address" class="form-control" value="<?= e($s['contact_address']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="contact_phone">Asosiy telefon</label>
          <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="<?= e($s['contact_phone']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="contact_phone_alt">Qo'shimcha telefon</label>
          <input type="text" id="contact_phone_alt" name="contact_phone_alt" class="form-control" value="<?= e($s['contact_phone_alt']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="contact_email">Email</label>
          <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?= e($s['contact_email']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="working_hours">Ish vaqti</label>
          <input type="text" id="working_hours" name="working_hours" class="form-control" value="<?= e($s['working_hours']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="map_lat">Google Maps Latitude</label>
          <input type="text" id="map_lat" name="map_lat" class="form-control" value="<?= e($s['map_lat']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="map_lng">Google Maps Longitude</label>
          <input type="text" id="map_lng" name="map_lng" class="form-control" value="<?= e($s['map_lng']) ?>">
        </div>
        <div class="form-group form-group--full">
          <label class="form-label" for="map_query">Xarita manzil so'rovi (ixtiyoriy zaxira)</label>
          <input type="text" id="map_query" name="map_query" class="form-control" value="<?= e($s['map_query']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="social_telegram">Telegram URL</label>
          <input type="url" id="social_telegram" name="social_telegram" class="form-control" value="<?= e($s['social_telegram']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="social_instagram">Instagram URL</label>
          <input type="url" id="social_instagram" name="social_instagram" class="form-control" value="<?= e($s['social_instagram']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="social_youtube">YouTube URL</label>
          <input type="url" id="social_youtube" name="social_youtube" class="form-control" value="<?= e($s['social_youtube']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="social_facebook">Facebook URL</label>
          <input type="url" id="social_facebook" name="social_facebook" class="form-control" value="<?= e($s['social_facebook']) ?>">
        </div>
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn btn--primary">Barcha sozlamalarni saqlash</button>
      </div>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
