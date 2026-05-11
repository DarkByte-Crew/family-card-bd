<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$code = sanitize($_POST['code'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$code || !$password) { jsonResponse(['success'=>false,'message'=>'সকল তথ্য দিন।']); }
if (strlen($password) < 6) { jsonResponse(['success'=>false,'message'=>'পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE email=? AND code=? AND expires_at>NOW() AND used=0");
$stmt->execute([$email,$code]);
if (!$stmt->fetch()) { jsonResponse(['success'=>false,'message'=>'অনুরোধটি অবৈধ বা মেয়াদ উত্তীর্ণ।']); }

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]);
$pdo->prepare("UPDATE users SET password=? WHERE email=?")->execute([$hash,$email]);
$pdo->prepare("UPDATE password_resets SET used=1 WHERE email=? AND code=?")->execute([$email,$code]);

jsonResponse(['success'=>true,'message'=>'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে!']);
