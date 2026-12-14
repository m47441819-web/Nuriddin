<?php
/**
 * REST API Endpoint: Contact Form Submission
 * POST /api/contact.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/models/SchoolRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Faqat POST so\'rovi qo\'llab-quvvatlanadi.'], 405);
}

requireCsrf(true);

$fullName = trim((string)($_POST['full_name'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$phone    = trim((string)($_POST['phone'] ?? ''));
$subject  = trim((string)($_POST['subject'] ?? ''));
$message  = trim((string)($_POST['message'] ?? ''));

$errors = [];

if (mb_strlen($fullName, 'UTF-8') < 3 || mb_strlen($fullName, 'UTF-8') > 140) {
    $errors['full_name'] = 'Ism va familiyangizni to\'liq kiriting (kamida 3 ta belgi).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, 'UTF-8') > 150) {
    $errors['email'] = 'Yaroqli elektron pochta manzilini kiriting.';
}
if (mb_strlen($phone, 'UTF-8') < 7 || mb_strlen($phone, 'UTF-8') > 40) {
    $errors['phone'] = 'Telefon raqamingizni to\'g\'ri kiriting.';
}
if (mb_strlen($subject, 'UTF-8') < 3 || mb_strlen($subject, 'UTF-8') > 180) {
    $errors['subject'] = 'Murojaat mavzusini kiriting.';
}
if (mb_strlen($message, 'UTF-8') < 10 || mb_strlen($message, 'UTF-8') > 3000) {
    $errors['message'] = 'Xabar matni kamida 10 ta belgidan iborat bo\'lishi kerak.';
}

if (!empty($errors)) {
    jsonResponse([
        'success' => false,
        'message' => 'Iltimos, shakldagi xatoliklarni to\'g\'rilang.',
        'errors'  => $errors,
    ], 422);
}

try {
    $id = SchoolRepository::saveContactMessage([
        'full_name' => $fullName,
        'email'     => $email,
        'phone'     => $phone,
        'subject'   => $subject,
        'message'   => $message,
    ]);

    jsonResponse([
        'success' => true,
        'id'      => $id,
        'message' => 'Murojaatingiz muvaffaqiyatli qabul qilindi! Tez orada ma\'muriyat siz bilan bog\'lanadi.',
    ], 201);
} catch (Throwable $e) {
    error_log('Contact submission error: ' . $e->getMessage());
    jsonResponse([
        'success' => false,
        'message' => 'Xabarni saqlashda texnik xatolik yuz berdi. Keyinroq urinib ko\'ring.',
    ], 500);
}
