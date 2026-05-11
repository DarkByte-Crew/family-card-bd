<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireLogin();
$user = getUser();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';

if (!$current || !$new) { jsonResponse(['success'=>false,'message'=>'সকল ক্ষেত্র পূরণ করুন।']); }
if (strlen($new) < 6) { jsonResponse(['success'=>false,'message'=>'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।']); }
if (!password_verify($current, $user['password'])) { jsonResponse(['success'=>false,'message'=>'বর্তমান পাসওয়ার্ড সঠিক নয়।']); }

$hash = password_hash($new, PASSWORD_BCRYPT, ['cost'=>12]);
getDB()->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $user['id']]);
jsonResponse(['success'=>true,'message'=>'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।']);
