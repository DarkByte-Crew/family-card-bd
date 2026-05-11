<?php
session_start();

define('SITE_NAME', 'Family Card BD');
define('SITE_URL', 'https://family-card-bd.kesug.com/'); // Change this to your domain
define('SITE_VERSION', '1.0.0');

define('DB_HOST', 'sql208.infinityfree.com');
define('DB_USER', 'if0_41889071');       // Change to your DB username
define('DB_PASS', 'OptNTuLaLHOp');           // Change to your DB password
define('DB_NAME', 'if0_41889071_family_card_bd');

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');         // Change to your Gmail
define('SMTP_PASS', '');         // Change to your Gmail App Password
define('SMTP_FROM_NAME', 'Family Card BD');

define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png']);

define('MIN_WITHDRAW', 100);
define('APPLICATION_FEE', 500);

define('ADMIN_SESSION_KEY', 'admin_logged_in');
define('USER_SESSION_KEY', 'user_logged_in');

error_reporting(0);
ini_set('display_errors', 0);
