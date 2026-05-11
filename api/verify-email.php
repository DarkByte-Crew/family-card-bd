<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$code = sanitize($_POST['code'] ?? '');

if (!$email || !$code) { jsonResponse(['success'=>false,'message'=>'ইমেইল এবং কোড দিন।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) { jsonResponse(['success'=>false,'message'=>'ইমেইল খুঁজে পাওয়া যায়নি।']); }
if ($user['email_verified']) { jsonResponse(['success'=>false,'message'=>'ইমেইল ইতোমধ্যে যাচাই করা হয়েছে।']); }

$stmt = $pdo->prepare("SELECT * FROM email_verifications WHERE user_id=? AND code=? AND expires_at > NOW() ORDER BY id DESC LIMIT 1");
$stmt->execute([$user['id'], $code]);
$verify = $stmt->fetch();
if (!$verify) { jsonResponse(['success'=>false,'message'=>'কোডটি ভুল বা মেয়াদ উত্তীর্ণ হয়েছে।']); }

$pdo->prepare("UPDATE users SET email_verified=1 WHERE id=?")->execute([$user['id']]);
$pdo->prepare("DELETE FROM email_verifications WHERE user_id=?")->execute([$user['id']]);

jsonResponse(['success'=>true,'message'=>'ইমেইল সফলভাবে যাচাই হয়েছে! এখন লগইন করুন।']);
