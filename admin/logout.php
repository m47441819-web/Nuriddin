<?php
/**
 * Admin Logout
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

logoutAdmin();
redirect('admin/login.php?logged_out=1');
