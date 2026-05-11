<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mailer.php';

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$email) { jsonResponse(['success'=>false,'message'=>'সঠিক ইমেইল দিন।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) { jsonResponse(['success'=>false,'message'=>'এই ইমেইলে কোনো অ্যাকাউন্ট নেই।']); }

$code = generateCode(6);
$expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));
$pdo->prepare("DELETE FROM password_resets WHERE email=?")->execute([$email]);
$pdo->prepare("INSERT INTO password_resets (email,code,expires_at) VALUES (?,?,?)")->execute([$email,$code,$expires]);
sendPasswordResetEmail($email, $user['full_name'], $code);

jsonResponse(['success'=>true,'message'=>'পাসওয়ার্ড রিসেট কোড ইমেইলে পাঠানো হয়েছে।']);
