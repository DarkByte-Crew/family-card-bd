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
if (!$user) { jsonResponse(['success'=>false,'message'=>'ইমেইল খুঁজে পাওয়া যায়নি।']); }
if ($user['email_verified']) { jsonResponse(['success'=>false,'message'=>'ইমেইল ইতোমধ্যে যাচাই করা হয়েছে।']); }

$code = generateCode(6);
$expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
$pdo->prepare("DELETE FROM email_verifications WHERE user_id=?")->execute([$user['id']]);
$pdo->prepare("INSERT INTO email_verifications (user_id,email,code,expires_at) VALUES (?,?,?,?)")->execute([$user['id'],$email,$code,$expires]);
sendVerificationEmail($email, $user['full_name'], $code);

jsonResponse(['success'=>true,'message'=>'নতুন ভেরিফিকেশন কোড পাঠানো হয়েছে।']);
