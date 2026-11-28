<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

start_secure_session();
logout_user();

set_flash('info', 'You have been safely logged out.');
redirect('login.php');
